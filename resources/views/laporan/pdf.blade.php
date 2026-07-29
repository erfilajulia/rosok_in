<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Bulanan - {{ $namaBulan }} {{ $tahun }}</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: 'Helvetica', Arial, sans-serif; color: #1f2937; font-size: 12px; }
        .header { display: table; width: 100%; margin-bottom: 18px; border-bottom: 2px solid #16a34a; padding-bottom: 10px; }
        .header .brand { font-size: 18px; font-weight: bold; color: #16a34a; }
        .header .subtitle { font-size: 10px; color: #6b7280; }
        .title { font-size: 15px; font-weight: bold; margin: 14px 0 4px; color: #111827; }
        .period { font-size: 11px; color: #6b7280; margin-bottom: 16px; }

        .summary { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .summary td { width: 25%; padding: 10px 12px; border: 1px solid #e5e7eb; }
        .summary .label { font-size: 9px; color: #9ca3af; text-transform: uppercase; }
        .summary .value { font-size: 15px; font-weight: bold; color: #111827; margin-top: 3px; }

        table.data { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.data th { background: #f0fdf4; color: #166534; text-align: left; padding: 7px 8px; font-size: 10.5px; border-bottom: 1px solid #d1fae5; }
        table.data td { padding: 7px 8px; border-bottom: 1px solid #f3f4f6; font-size: 11px; }
        table.data tfoot td { font-weight: bold; border-top: 2px solid #d1d5db; background: #f9fafb; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .footer { margin-top: 26px; font-size: 9px; color: #9ca3af; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">Rosok.in</div>
        <div class="subtitle">Bank Rosok Kosong Songo &mdash; Laporan Penjualan Bulanan</div>
    </div>

    <div class="title">Laporan Bulanan</div>
    <div class="period">Periode: {{ $namaBulan }} {{ $tahun }} &middot; Dicetak: {{ now()->translatedFormat('d F Y H:i') }}</div>

    <table class="summary">
        <tr>
            <td>
                <div class="label">Total Jenis Rosok</div>
                <div class="value">{{ $totalJenis }} Jenis</div>
            </td>
            <td>
                <div class="label">Total Berat</div>
                <div class="value">{{ number_format($totalBerat, 0, ',', '.') }} kg</div>
            </td>
            <td>
                <div class="label">Total Penjualan</div>
                <div class="value">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="label">Total Transaksi</div>
                <div class="value">{{ $totalTransaksi }} Transaksi</div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width:8%">No</th>
                <th>Jenis Barang</th>
                <th class="text-right" style="width:22%">Total Berat (kg)</th>
                <th class="text-right" style="width:28%">Total Pendapatan (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ringkasan as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $r['jenis'] }}</td>
                <td class="text-right">{{ number_format($r['total_berat'], 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($r['total_pendapatan'], 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
        </tbody>
        @if($ringkasan->count())
        <tfoot>
            <tr>
                <td colspan="2">Total</td>
                <td class="text-right">{{ number_format($totalBerat, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($totalPenjualan, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">Dokumen ini dibuat otomatis oleh sistem Rosok.in</div>
</body>
</html>