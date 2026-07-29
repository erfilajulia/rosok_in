<?php

namespace App\Http\Controllers;

use App\Models\BarangRosok;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $query = Penjualan::with(['details.barangRosok', 'oleh']);

        if ($request->filled('dari')) {
            $query->where('tanggal', '>=', $request->get('dari'));
        }

        if ($request->filled('sampai')) {
            $query->where('tanggal', '<=', $request->get('sampai'));
        }

        if ($search = $request->get('q')) {
            $query->whereHas('details.barangRosok', function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%");
            });
        }

        $penjualan = $query->latest('tanggal')->paginate(10)->withQueryString();

        // Jika request AJAX, cukup kembalikan potongan HTML tabelnya saja
        // supaya pencarian & filter tanggal tidak perlu reload seluruh halaman.
        if ($request->ajax() || $request->wantsJson()) {
            return view('penjualan._table', compact('penjualan'));
        }

        return view('penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $this->authorizeAdminOnly();

        $barangTersedia = BarangRosok::where('status','Tersedia')
            ->where('berat_kg','>',0)
            ->orderBy('nama_barang')
            ->get();

        return view('penjualan.create',compact('barangTersedia'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdminOnly();

        $request->validate([
            'tanggal' => 'required|date',
            'barang_rosok_id' => 'required|array',
            'barang_rosok_id.*' => 'exists:barang_rosoks,id',
            'berat_kg' => 'required|array',
            'harga_jual_per_kg' => 'required|array',
        ]);

        DB::beginTransaction();

        try {

            $penjualan = Penjualan::create([
                'tanggal'=>$request->tanggal,
                'total'=>0,
                'oleh_user_id'=>auth()->id()
            ]);

            $grandTotal = 0;

            foreach($request->barang_rosok_id as $i=>$barangId){

                $barang = BarangRosok::findOrFail($barangId);

                $berat = $request->berat_kg[$i];
                $harga = $request->harga_jual_per_kg[$i];

                if($berat > $barang->berat_kg){

                    throw new \Exception(
                        "Stok {$barang->nama_barang} tidak cukup."
                    );

                }

                $subtotal = $berat * $harga;

                DetailPenjualan::create([

                    'penjualan_id'=>$penjualan->id,
                    'barang_rosok_id'=>$barangId,
                    'berat_kg'=>$berat,
                    'harga_jual_per_kg'=>$harga,
                    'subtotal'=>$subtotal,

                ]);

                $grandTotal += $subtotal;

                $this->syncStokBarang($barang,-$berat);

            }

            $penjualan->update([
                'total'=>$grandTotal
            ]);

            DB::commit();

            return redirect()
                ->route('penjualan.index')
                ->with('success','Transaksi berhasil.');

        }catch(\Exception $e){

            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors($e->getMessage());

        }
    }

    public function edit(Penjualan $penjualan)
    {
        $this->authorizeAdminOnly();

        $penjualan->load('details');

        $barangTersedia = BarangRosok::orderBy('nama_barang')->get();

        return view('penjualan.edit', compact('penjualan', 'barangTersedia'));
    }

   public function update(Request $request, Penjualan $penjualan)
{
    $this->authorizeAdminOnly();

    $request->validate([
        'tanggal' => 'required|date',
        'barang_rosok_id' => 'required|array',
        'barang_rosok_id.*' => 'exists:barang_rosoks,id',
        'berat_kg' => 'required|array',
        'harga_jual_per_kg' => 'required|array',
    ]);

    DB::beginTransaction();

    try {

        // Kembalikan stok dari detail lama
        foreach ($penjualan->details as $detail) {
            $this->syncStokBarang($detail->barangRosok, $detail->berat_kg);
        }

        // Hapus detail lama
        $penjualan->details()->delete();

        $grandTotal = 0;

        foreach ($request->barang_rosok_id as $i => $barangId) {

            $barang = BarangRosok::findOrFail($barangId);

            $berat = $request->berat_kg[$i];
            $harga = $request->harga_jual_per_kg[$i];

            if ($berat > $barang->berat_kg) {
                throw new \Exception("Stok {$barang->nama_barang} tidak cukup.");
            }

            $subtotal = $berat * $harga;

            DetailPenjualan::create([
                'penjualan_id' => $penjualan->id,
                'barang_rosok_id' => $barangId,
                'berat_kg' => $berat,
                'harga_jual_per_kg' => $harga,
                'subtotal' => $subtotal,
            ]);

            $this->syncStokBarang($barang, -$berat);

            $grandTotal += $subtotal;
        }

        $penjualan->update([
            'tanggal' => $request->tanggal,
            'total' => $grandTotal,
        ]);

        DB::commit();

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Transaksi penjualan berhasil diperbarui.');

    } catch (\Exception $e) {

        DB::rollBack();

        return back()
            ->withInput()
            ->withErrors($e->getMessage());
    }
}

    public function destroy(Request $request, Penjualan $penjualan)
    {
        if (!auth()->user()->isAdmin()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['message' => 'Hanya admin yang dapat mengelola transaksi penjualan.'], 403);
            }
            abort(403, 'Hanya admin yang dapat mengelola transaksi penjualan.');
        }

        // Kembalikan stok untuk setiap barang yang ada di transaksi ini
        // (satu transaksi bisa berisi beberapa barang lewat detail_penjualans).
        foreach ($penjualan->details as $detail) {
            if ($detail->barangRosok) {
                $this->syncStokBarang($detail->barangRosok, $detail->berat_kg);
            }
        }

        $penjualan->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => 'Transaksi penjualan berhasil dihapus. Stok barang telah dikembalikan.']);
        }

        return redirect()->route('penjualan.index')->with('success', 'Transaksi penjualan berhasil dihapus.');
    }

    private function syncStokBarang(BarangRosok $barang, float $delta): void
    {
        $barang->refresh();
        $sisa = round($barang->berat_kg + $delta, 2);

        if ($sisa <= 0) {
            $barang->berat_kg = 0;
            $barang->status = 'Terjual';
        } else {
            $barang->berat_kg = $sisa;
            $barang->status = 'Tersedia';
        }

        $barang->save();
    }

    private function authorizeAdminOnly(): void
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat mengelola transaksi penjualan.');
        }
    }
}