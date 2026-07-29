@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm flex items-center justify-between">
        <div>
            <div class="text-xs text-gray-400">Total Jenis Rosok</div>
            <div class="text-2xl font-bold text-gray-800">{{ $totalJenis }} <span class="text-sm font-normal text-gray-400">Jenis</span></div>
        </div>
        <i class="fa-solid fa-recycle text-primary-600 text-xl"></i>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm flex items-center justify-between">
        <div>
            <div class="text-xs text-gray-400">Total Berat Rosok</div>
            <div class="text-2xl font-bold text-gray-800">{{ number_format($totalBerat, 0, ',', '.') }} <span class="text-sm font-normal text-gray-400">kg</span></div>
        </div>
        <i class="fa-solid fa-weight-scale text-blue-500 text-xl"></i>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm flex items-center justify-between">
        <div>
            <div class="text-xs text-gray-400">Total Penjualan (Bulan Ini)</div>
            <div class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalPenjualanBulanIni, 0, ',', '.') }}</div>
        </div>
        <i class="fa-solid fa-chart-line text-purple-500 text-xl"></i>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm flex items-center justify-between">
        <div>
            <div class="text-xs text-gray-400">Total Transaksi (Bulan Ini)</div>
            <div class="text-2xl font-bold text-gray-800">{{ $totalTransaksiBulanIni }} <span class="text-sm font-normal text-gray-400">Transaksi</span></div>
        </div>
        <i class="fa-solid fa-cart-shopping text-orange-500 text-xl"></i>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
        <div class="font-semibold text-gray-700 mb-3">Grafik Penjualan (6 Bulan Terakhir)</div>
        <canvas id="grafikPenjualan" height="120"></canvas>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
        <div class="font-semibold text-gray-700 mb-3">Komposisi Jenis Rosok</div>
        <canvas id="komposisiChart" height="180"></canvas>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
    <div class="font-semibold text-gray-700 mb-3">Transaksi Terbaru</div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 border-b border-gray-100">
                    <th class="py-2">Tanggal</th>
                    <th class="py-2">Barang</th>
                    <th class="py-2">Berat (kg)</th>
                    <th class="py-2">Total</th>
                    <th class="py-2">Oleh</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiTerbaru as $t)
                <tr class="border-b border-gray-50">
                    <td class="py-2">{{ $t->tanggal->format('d M Y') }}</td>
                    <!-- Barang -->
                    <td class="py-2">

                        @foreach($t->details as $detail)

                            <div>{{ $detail->barangRosok->nama_barang }}</div>

                        @endforeach

                    </td>

                    <!-- Berat -->
                    <td class="py-2">

                        @foreach($t->details as $detail)

                            <div>{{ number_format($detail->berat_kg, 2) }} kg</div>

                        @endforeach

                    </td>
                    <td class="py-2">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                    <td class="py-2">{{ $t->oleh->name ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-4 text-center text-gray-400">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $transaksiTerbaru->links() }}
    </div>    
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
new Chart(document.getElementById('grafikPenjualan'), {
    type: 'line',
    data: {
        labels: @json(collect($grafik)->pluck('label')),
        datasets: [{
            label: 'Penjualan (Rp)',
            data: @json(collect($grafik)->pluck('total')),
            borderColor: '#16a34a',
            backgroundColor: 'rgba(22,163,74,0.1)',
            tension: 0.3,
            fill: true,
        }]
    },
    options: { plugins: { legend: { display: false } } }
});

new Chart(document.getElementById('komposisiChart'), {
    type: 'doughnut',
    data: {
        labels: @json($komposisi->pluck('jenis_barang')),
        datasets: [{
            data: @json($komposisi->pluck('total_berat')),
            backgroundColor: ['#16a34a', '#a855f7', '#3b82f6', '#f97316', '#94a3b8'],
        }]
    }
});
</script>
@endsection
