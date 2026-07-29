<?php

namespace App\Http\Controllers;

use App\Models\BarangRosok;
use Illuminate\Http\Request;

class BarangRosokController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangRosok::query();

        if ($search = $request->get('q')) {
            $query->where('nama_barang', 'like', "%{$search}%");
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $barang = $query->latest('tanggal_masuk')->paginate(10)->withQueryString();

        // Jika request AJAX, cukup kembalikan potongan HTML tabelnya saja
        // supaya pencarian & filter tidak perlu reload seluruh halaman.
        if ($request->ajax() || $request->wantsJson()) {
            return view('barang._table', compact('barang'));
        }

        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['input_by'] = $request->user()->id;

        BarangRosok::create($data);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function show(BarangRosok $barang)
    {
        return view('barang.show', compact('barang'));
    }

    public function edit(BarangRosok $barang)
    {
        $this->authorizeAdminOnly();

        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, BarangRosok $barang)
    {
        $this->authorizeAdminOnly();

        $barang->update($this->validateData($request));

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

   public function destroy(Request $request, BarangRosok $barang)
    {
        if (!auth()->user()->isAdmin()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['message' => 'Hanya admin yang dapat menghapus data barang.'], 403);
            }
            abort(403, 'Hanya admin yang dapat menghapus data barang.');
        }

        $nama = $barang->nama_barang;
        $barang->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => "Data barang \"{$nama}\" berhasil dihapus."]);
        }

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'nama_barang' => ['required', 'string', 'max:255'],
            'jenis_barang' => ['required', 'in:Kertas,Plastik,Kaca,Logam,Lainnya'],
            'berat_kg' => ['required', 'numeric', 'min:0'],
            'harga_per_kg' => ['required', 'numeric', 'min:0'],
            'tanggal_masuk' => ['required', 'date'],
            'status' => ['required', 'in:Tersedia,Terjual'],
            'keterangan' => ['nullable', 'string'],
        ]);
    }

    private function authorizeAdminOnly(): void
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat mengubah atau menghapus data barang.');
        }
    }
}
