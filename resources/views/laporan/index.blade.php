@extends('layouts.app')
@section('title', 'Laporan Bulanan')

@section('content')
<form method="GET" class="flex flex-wrap items-center gap-2 mb-4">
    <div class="relative">
        <select name="bulan" class="appearance-none pl-3 pr-9 py-2 border border-gray-300 rounded-lg text-sm bg-white">
            @foreach(range(1,12) as $m)
                <option value="{{ $m }}" @selected($bulan==$m)>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
            @endforeach
        </select>
        <i class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 pointer-events-none"></i>
    </div>
    <div class="relative">
        <select name="tahun" class="appearance-none pl-3 pr-9 py-2 border border-gray-300 rounded-lg text-sm bg-white">
            @foreach(range(now()->year, now()->year - 4) as $y)
                <option value="{{ $y }}" @selected($tahun==$y)>{{ $y }}</option>
            @endforeach
        </select>
        <i class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 pointer-events-none"></i>
    </div>
    <button class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-lg text-sm font-medium">Tampilkan Laporan</button>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('laporan.export', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600">
        <i class="fa-solid fa-file-pdf mr-1"></i> Export PDF
    </a>
    @endif
</form>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
        <div class="text-xs text-gray-400">Total Jenis Rosok</div>
        <div class="text-2xl font-bold text-gray-800">{{ $totalJenis }} <span class="text-sm font-normal text-gray-400">Jenis</span></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
        <div class="text-xs text-gray-400">Total Berat</div>
        <div class="text-2xl font-bold text-gray-800">{{ number_format($totalBerat, 0) }} <span class="text-sm font-normal text-gray-400">kg</span></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
        <div class="text-xs text-gray-400">Total Penjualan</div>
        <div class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
        <div class="text-xs text-gray-400">Total Transaksi</div>
        <div class="text-2xl font-bold text-gray-800">{{ $totalTransaksi }} <span class="text-sm font-normal text-gray-400">Transaksi</span></div>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
    <div class="font-semibold text-gray-700 mb-3">Ringkasan Penjualan - {{ $namaBulan }} {{ $tahun }}</div>
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-400 border-b border-gray-100">
                <th class="py-2">No</th>
                <th class="py-2">Barang</th>
                <th class="py-2">Total Berat (kg)</th>
                <th class="py-2">Total Pendapatan (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ringkasan as $i => $r)
            <tr class="border-b border-gray-50">
                <td class="py-2">{{ $i + 1 }}</td>
                <td class="py-2">{{ $r['jenis'] }}</td>
                <td class="py-2">{{ number_format($r['total_berat'], 0) }}</td>
                <td class="py-2">Rp {{ number_format($r['total_pendapatan'], 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="py-6 text-center text-gray-400">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
        </tbody>
        @if($ringkasan->count())
        <tfoot>
            <tr class="font-semibold border-t border-gray-200">
                <td colspan="2" class="py-2">Total</td>
                <td class="py-2">{{ number_format($totalBerat, 0) }}</td>
                <td class="py-2">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
        @endif
    </table>
</div>
@endsection
