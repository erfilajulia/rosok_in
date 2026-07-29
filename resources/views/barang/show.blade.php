@extends('layouts.app')
@section('title', 'Detail Data Barang')

@section('content')
<a href="{{ route('barang.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 mb-4 hover:text-gray-700">
    <i class="fa-solid fa-arrow-left"></i> Kembali
</a>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 max-w-xl">
    <div class="flex items-center gap-4 mb-6">
        <div class="w-16 h-16 rounded-xl bg-primary-50 flex items-center justify-center">
            <i class="fa-solid fa-box text-primary-600 text-2xl"></i>
        </div>
    </div>
    <dl class="space-y-3 text-sm">
        <div class="flex justify-between"><dt class="text-gray-400">Nama Barang</dt><dd class="font-medium text-gray-700">{{ $barang->nama_barang }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-400">Jenis Barang</dt><dd class="font-medium text-gray-700">{{ $barang->jenis_barang }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-400">Berat (kg)</dt><dd class="font-medium text-gray-700">{{ number_format($barang->berat_kg, 0) }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-400">Harga per Kg</dt><dd class="font-medium text-gray-700">Rp {{ number_format($barang->harga_per_kg, 0, ',', '.') }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-400">Tanggal Masuk</dt><dd class="font-medium text-gray-700">{{ $barang->tanggal_masuk->format('d M Y') }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-400">Status</dt><dd class="font-medium text-gray-700">{{ $barang->status }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-400">Keterangan</dt><dd class="font-medium text-gray-700">{{ $barang->keterangan ?: '-' }}</dd></div>
    </dl>

    @if(auth()->user()->isAdmin())
    <div class="flex gap-2 mt-6">
        <a href="{{ route('barang.edit', $barang) }}" class="px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium">
            <i class="fa-solid fa-pen mr-1"></i> Edit
        </a>
        <form action="{{ route('barang.destroy', $barang) }}" method="POST" onsubmit="return confirm('Hapus data ini?');">
            @csrf @method('DELETE')
            <button type="submit" class="px-4 py-2 rounded-lg border border-red-300 text-red-500 text-sm font-medium">
                <i class="fa-solid fa-trash mr-1"></i> Hapus
            </button>
        </form>
    </div>
    @endif
</div>
@endsection
