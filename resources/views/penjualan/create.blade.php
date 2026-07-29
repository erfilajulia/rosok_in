@extends('layouts.app')
@section('title', 'Tambah Penjualan')

@section('content')
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 w-full">
  <form method="POST" action="{{ route('penjualan.store') }}" id="formPenjualan">
    @csrf

    <!-- Tanggal -->
    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Tanggal Jual
        </label>

        <input
            type="date"
            name="tanggal"
            value="{{ old('tanggal', date('Y-m-d')) }}"
            required
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
    </div>

    <!-- Header Item -->
    <div class="flex justify-between items-center mb-3">
        <h3 class="text-xl font-semibold text-gray-700">
            Item Barang Rosok
        </h3>

        <button
            type="button"
            id="btnTambah"
            class="text-green-600 font-semibold hover:text-green-700">

            + Tambah Item

        </button>
    </div>

    <!-- Container Item -->
    <div class="border border-gray-200 rounded-xl p-4">

        <div id="itemContainer">

            <!-- ITEM PERTAMA -->
            <div class="grid grid-cols-12 gap-3 item-row mb-4">

                <!-- Barang -->
               <div class="col-span-6">

                    <label class="block text-sm text-gray-500 mb-2">
                        Barang Rosok
                    </label>

                    <div class="relative">

                        <select
                            name="barang_rosok_id[]"
                            class="barangSelect appearance-none w-full px-4 pr-10 py-3 border rounded-lg bg-white">

                            <option value="">Pilih Rosok</option>

                            @foreach($barangTersedia as $b)

                            <option
                                value="{{ $b->id }}"
                                data-harga="{{ $b->harga_per_kg }}"
                                data-berat="{{ $b->berat_kg }}">

                                {{ $b->nama_barang }}

                            </option>

                            @endforeach

                        </select>

                        <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none"></i>

                    </div>

                </div>

                <!-- Jumlah -->
                <div class="col-span-2">

                    <label class="block text-sm text-gray-500 mb-2">
                        Jumlah (kg)
                    </label>

                    <input
                        type="number"
                        min="0"
                        step="0.01"
                        name="berat_kg[]"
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
                        class="hargaInput w-full px-4 py-3 border rounded-lg">

                </div>

                <!-- Subtotal -->
                <div class="col-span-1">

                    <label class="block text-sm text-gray-500 mb-2">
                        Subtotal
                    </label>

                    <div class="subtotal h-[50px] flex items-center font-semibold text-gray-700">

                        Rp 0

                    </div>

                </div>

                <!-- Hapus -->
                <!-- Hapus -->
                <div class="col-span-1">

                    <label class="block text-transparent mb-2">
                        Hapus
                    </label>

                    <div class="h-[50px] flex items-center justify-start pl-2">

                        <button
                            type="button"
                            class="btnHapus text-gray-400 hover:text-red-500">

                            <i class="fa-solid fa-trash text-lg"></i>

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Total -->
    <div class="mt-6 bg-green-50 rounded-xl p-6">

        <div class="text-gray-500">
            Total Pendapatan
        </div>

        <div
            id="grandTotal"
            class="text-4xl font-bold text-green-700 mt-2">

            Rp 0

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

            Simpan

        </button>

    </div>

</form>

<script>
const itemContainer = document.getElementById("itemContainer");
const btnTambah = document.getElementById("btnTambah");
const grandTotal = document.getElementById("grandTotal");

// Hitung subtotal & total
function hitungSemua() {

    let total = 0;

    document.querySelectorAll(".item-row").forEach(function(row){

        const barang = row.querySelector(".barangSelect");
        const berat = row.querySelector(".beratInput");
        const harga = row.querySelector(".hargaInput");
        const subtotal = row.querySelector(".subtotal");

        // otomatis isi harga ketika pilih barang
        if(barang.selectedIndex >= 0){

            let option = barang.options[barang.selectedIndex];

            if(option.dataset.harga){
                harga.value = option.dataset.harga;
            }

            if(option.dataset.berat){
                berat.max = option.dataset.berat;
            }

        }

        let nilai =
            (parseFloat(berat.value)||0) *
            (parseFloat(harga.value)||0);

        subtotal.innerHTML =
            "Rp " + nilai.toLocaleString("id-ID");

        total += nilai;

    });

    grandTotal.innerHTML =
        "Rp " + total.toLocaleString("id-ID");

}

// Event semua input
function pasangEvent(row){

    row.querySelector(".barangSelect")
        .addEventListener("change", hitungSemua);

    row.querySelector(".beratInput")
        .addEventListener("input", hitungSemua);

    row.querySelector(".hargaInput")
        .addEventListener("input", hitungSemua);

    row.querySelector(".btnHapus")
        .addEventListener("click", function(){

            if(document.querySelectorAll(".item-row").length>1){

                row.remove();

                hitungSemua();

            }

        });

}

// event pertama
pasangEvent(document.querySelector(".item-row"));


// tombol tambah item
btnTambah.addEventListener("click",function(){

    const pertama = document.querySelector(".item-row");

    const clone = pertama.cloneNode(true);

    clone.querySelector(".barangSelect").selectedIndex = 0;

    clone.querySelector(".beratInput").value="";

    clone.querySelector(".hargaInput").value="";

   clone.querySelector(".subtotal").textContent = "Rp 0";

    itemContainer.appendChild(clone);

    pasangEvent(clone);

    hitungSemua();

});

hitungSemua();
</script>
@endsection
