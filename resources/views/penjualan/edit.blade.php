@extends('layouts.app')
@section('title', 'Ubah Penjualan')

@section('content')

<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 w-full">

<form method="POST"
      action="{{ route('penjualan.update',$penjualan) }}"
      id="formPenjualan">

    @csrf
    @method('PUT')

    <!-- Tanggal -->
    <div class="mb-6">

        <label class="block text-sm font-medium text-gray-700 mb-2">
            Tanggal Jual
        </label>

        <input
            type="date"
            name="tanggal"
            value="{{ old('tanggal',$penjualan->tanggal->format('Y-m-d')) }}"
            required
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">

    </div>

    <!-- Header -->
    <div class="flex justify-between items-center mb-4">

        <h3 class="text-xl font-semibold text-gray-700">
            Item Barang Rosok
        </h3>

        <button
            type="button"
            id="btnTambah"
            class="text-green-600 hover:text-green-700 font-semibold">

            + Tambah Item

        </button>

    </div>

    <!-- Container -->
    <div class="border border-gray-200 rounded-xl p-4">

        <div id="itemContainer">

        @foreach($penjualan->details as $detail)

        <div class="grid grid-cols-12 gap-3 item-row mb-4">

            <!-- Barang -->
            <div class="col-span-6">

                <label class="block text-sm text-gray-500 mb-2">
                    Barang Rosok
                </label>

                <select
                    name="barang_rosok_id[]"
                    class="barangSelect w-full px-4 py-3 border rounded-lg">

                    <option value="">
                        Pilih Rosok
                    </option>

                    @foreach($barangTersedia as $b)

                    <option
                        value="{{ $b->id }}"
                        data-harga="{{ $b->harga_per_kg }}"
                        data-berat="{{ $b->berat_kg + ($detail->barang_rosok_id==$b->id ? $detail->berat_kg : 0) }}"
                        @selected($detail->barang_rosok_id==$b->id)>

                        {{ $b->nama_barang }}

                    </option>

                    @endforeach

                </select>

            </div>

            <!-- Berat -->
            <div class="col-span-2">

                <label class="block text-sm text-gray-500 mb-2">
                    Jumlah (kg)
                </label>

                <input
                    type="number"
                    min="0"
                    step="0.01"
                    name="berat_kg[]"
                    value="{{ $detail->berat_kg }}"
                    class="beratInput w-full px-4 py-3 border rounded-lg">

            </div>

            <!-- Harga -->
            <div class="col-span-2">

                <label class="block text-sm text-gray-500 mb-2">
                    Harga Satuan
                </label>

                <input
                    type="number"
                    min="0"
                    name="harga_jual_per_kg[]"
                    value="{{ $detail->harga_jual_per_kg }}"
                    class="hargaInput w-full px-4 py-3 border rounded-lg">

            </div>

            <!-- Subtotal -->
            <div class="col-span-1">

                <label class="block text-sm text-gray-500 mb-2">
                    Subtotal
                </label>

                <div
                    class="subtotal h-[50px] flex items-center font-semibold text-gray-700">

                    Rp {{ number_format($detail->subtotal,0,',','.') }}

                </div>

            </div>

            <!-- Hapus -->
            <div class="col-span-1">

                <label class="block text-transparent mb-2">
                    Hapus
                </label>

                <div class="h-[50px] flex items-center justify-center">

                    <button
                        type="button"
                        class="btnHapus text-gray-400 hover:text-red-500">

                        <i class="fa-solid fa-trash text-lg"></i>

                    </button>

                </div>

            </div>

        </div>

        @endforeach

        </div>

    </div>
    <!-- Total -->
    <div class="mt-6 bg-green-50 rounded-xl p-6">

        <div class="text-gray-500 text-sm">
            Total Pendapatan
        </div>

        <div
            id="grandTotal"
            class="text-4xl font-bold text-green-700 mt-2">

            Rp {{ number_format($penjualan->total,0,',','.') }}

        </div>

    </div>

    <!-- Tombol -->
    <div class="flex justify-end gap-3 mt-6">

        <a
            href="{{ route('penjualan.index') }}"
            class="px-6 py-3 border rounded-lg">

            Batal

        </a>

        <button
            type="submit"
            class="bg-green-600 hover:bg-green-700 text-white px-7 py-3 rounded-lg font-semibold">

            Simpan Perubahan

        </button>

    </div>

</form>

<script>

const itemContainer = document.getElementById("itemContainer");
const btnTambah = document.getElementById("btnTambah");
const grandTotal = document.getElementById("grandTotal");

function hitungSemua(){

    let total = 0;

    document.querySelectorAll(".item-row").forEach(function(row){

        const barang = row.querySelector(".barangSelect");
        const berat = row.querySelector(".beratInput");
        const harga = row.querySelector(".hargaInput");
        const subtotal = row.querySelector(".subtotal");

        if(barang.selectedIndex >= 0){

            const option = barang.options[barang.selectedIndex];

            if(option.dataset.harga){
                harga.value = option.dataset.harga;
            }

            if(option.dataset.berat){
                berat.max = option.dataset.berat;
            }

        }

        const nilai =
            (parseFloat(berat.value)||0) *
            (parseFloat(harga.value)||0);

        subtotal.innerHTML =
            "Rp " + nilai.toLocaleString("id-ID");

        total += nilai;

    });

    grandTotal.innerHTML =
        "Rp " + total.toLocaleString("id-ID");

}

function pasangEvent(row){

    row.querySelector(".barangSelect")
        .addEventListener("change", hitungSemua);

    row.querySelector(".beratInput")
        .addEventListener("input", hitungSemua);

    row.querySelector(".hargaInput")
        .addEventListener("input", hitungSemua);

    row.querySelector(".btnHapus")
        .addEventListener("click",function(){

            if(document.querySelectorAll(".item-row").length > 1){

                row.remove();

                hitungSemua();

            }

        });

}

document.querySelectorAll(".item-row").forEach(function(row){

    pasangEvent(row);

});

btnTambah.addEventListener("click",function(){

    const pertama = document.querySelector(".item-row");

    const clone = pertama.cloneNode(true);

    clone.querySelector(".barangSelect").selectedIndex = 0;

    clone.querySelector(".beratInput").value = "";

    clone.querySelector(".hargaInput").value = "";

    clone.querySelector(".subtotal").textContent = "Rp 0";

    itemContainer.appendChild(clone);

    pasangEvent(clone);

    hitungSemua();

});

hitungSemua();

</script>

@endsection