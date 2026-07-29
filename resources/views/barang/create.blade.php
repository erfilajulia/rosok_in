@extends('layouts.app')
@section('title', 'Tambah Data Barang')

@section('content')
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 w-full">
    <form method="POST" action="{{ route('barang.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Barang</label>
            <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" required
                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-primary-600"
                placeholder="Masukkan nama barang">
            @error('nama_barang') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Barang</label>
            <div class="relative">
                    <select name="jenis_barang" required class="appearance-none w-full pl-4 pr-11 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-primary-600 bg-white">
                        <option value="">Pilih jenis barang</option>
                        @foreach(['Kertas','Plastik','Kaca','Logam','Lainnya'] as $j)
                            <option value="{{ $j }}" @selected(old('jenis_barang')==$j)>{{ $j }}</option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-xs text-gray-400 pointer-events-none"></i>
                </div>
            @error('jenis_barang') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Berat (kg)</label>
                <input type="number" step="0.01" name="berat_kg" value="{{ old('berat_kg') }}" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-primary-600"
                    placeholder="Masukkan berat">
                @error('berat_kg') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga per Kg (Rp)</label>
                <input type="number" step="0.01" name="harga_per_kg" value="{{ old('harga_per_kg') }}" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-primary-600"
                    placeholder="Masukkan harga per kg">
                @error('harga_per_kg') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', date('Y-m-d')) }}" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-primary-600">
                @error('tanggal_masuk') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <div class="relative">
                    <select name="status" required class="appearance-none w-full pl-4 pr-11 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-primary-600 bg-white">
                        <option value="Tersedia" @selected(old('status')=='Tersedia')>Tersedia</option>
                        <option value="Terjual" @selected(old('status')=='Terjual')>Terjual</option>
                    </select>
                    <i class="fa-solid fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-xs text-gray-400 pointer-events-none"></i>
                </div>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan (opsional)</label>
            <textarea name="keterangan" rows="2" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-primary-600">{{ old('keterangan') }}</textarea>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('barang.index') }}" class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-600 text-sm">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium">Simpan</button>
        </div>
    </form>
</div>
@endsection
