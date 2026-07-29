<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) $request->get('bulan', now()->month);
        $tahun = (int) $request->get('tahun', now()->year);

        $data = $this->hitungLaporan($bulan, $tahun);

        return view('laporan.index', $data);
    }

    public function export(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat mengekspor laporan.');
        }

        $bulan = (int) $request->get('bulan', now()->month);
        $tahun = (int) $request->get('tahun', now()->year);

        $data = $this->hitungLaporan($bulan, $tahun);

        $pdf = Pdf::loadView('laporan.pdf', $data)->setPaper('a4', 'portrait');

        $namaFile = 'laporan-bulanan-' . $tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->download($namaFile);
    }

    /**
     * Hitung data ringkasan laporan bulanan berdasarkan bulan & tahun,
     * dipakai bersama oleh tampilan halaman (index) maupun ekspor PDF (export)
     * supaya keduanya selalu konsisten.
     */
   private function hitungLaporan(int $bulan, int $tahun): array
{
    $penjualanBulanan = Penjualan::with('details.barangRosok')
        ->whereYear('tanggal', $tahun)
        ->whereMonth('tanggal', $bulan)
        ->get();

    $details = $penjualanBulanan->flatMap(function ($penjualan) {
        return $penjualan->details;
    });

    $totalJenis = $details
        ->pluck('barangRosok.jenis_barang')
        ->unique()
        ->count();

    $totalBerat = $details->sum('berat_kg');

    $totalPenjualan = $penjualanBulanan->sum('total');

    $totalTransaksi = $penjualanBulanan->count();

    $ringkasan = $details
        ->groupBy('barangRosok.jenis_barang')
        ->map(function ($items, $jenis) {

            return [
                'jenis' => $jenis,
                'total_berat' => $items->sum('berat_kg'),
                'total_pendapatan' => $items->sum('subtotal'),
            ];

        })
        ->values();

    $namaBulan = Carbon::create($tahun, $bulan, 1)
        ->translatedFormat('F');

    return compact(
        'bulan',
        'tahun',
        'namaBulan',
        'totalJenis',
        'totalBerat',
        'totalPenjualan',
        'totalTransaksi',
        'ringkasan'
    );
}
}