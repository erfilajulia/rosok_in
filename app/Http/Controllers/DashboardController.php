<?php

namespace App\Http\Controllers;

use App\Models\BarangRosok;
use App\Models\Penjualan;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalJenis = BarangRosok::distinct('jenis_barang')->count('jenis_barang');
        $totalBerat = BarangRosok::sum('berat_kg');

        $bulanIni = Carbon::now()->startOfMonth();
        $totalPenjualanBulanIni = Penjualan::where('tanggal', '>=', $bulanIni)->sum('total');
        $totalTransaksiBulanIni = Penjualan::where('tanggal', '>=', $bulanIni)->count();

        // Grafik penjualan 6 bulan terakhir
        $grafik = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $grafik[] = [
                'label' => $bulan->translatedFormat('M'),
                'total' => (float) Penjualan::whereYear('tanggal', $bulan->year)
                    ->whereMonth('tanggal', $bulan->month)
                    ->sum('total'),
            ];
        }

        // Komposisi jenis rosok berdasarkan berat
        $komposisi = BarangRosok::selectRaw('jenis_barang, SUM(berat_kg) as total_berat')
            ->groupBy('jenis_barang')
            ->orderByDesc('total_berat')
            ->get();

       $transaksiTerbaru = Penjualan::with(['details.barangRosok', 'oleh'])
            ->latest('tanggal')
            ->latest('id')
            ->paginate(10, ['*'], 'transaksi_page');

        return view('dashboard', compact(
            'totalJenis',
            'totalBerat',
            'totalPenjualanBulanIni',
            'totalTransaksiBulanIni',
            'grafik',
            'komposisi',
            'transaksiTerbaru'
        ));
    }
}
