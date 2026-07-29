<div class="overflow-x-auto">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-400 border-b border-gray-100">
                <th class="py-3 px-4">No</th>
                <th class="py-3 px-4">Nama Barang</th>
                <th class="py-3 px-4">Jenis</th>
                <th class="py-3 px-4">Berat (kg)</th>
                <th class="py-3 px-4">Harga/kg</th>
                <th class="py-3 px-4">Tanggal Masuk</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barang as $i => $item)
            <tr class="border-b border-gray-50 hover:bg-gray-50">
                <td class="py-3 px-4">{{ $barang->firstItem() + $i }}</td>
                <td class="py-3 px-4 font-medium text-gray-700">{{ $item->nama_barang }}</td>
                <td class="py-3 px-4">{{ $item->jenis_barang }}</td>
                <td class="py-3 px-4">{{ number_format($item->berat_kg, 0) }}</td>
                <td class="py-3 px-4">Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}</td>
                <td class="py-3 px-4">{{ $item->tanggal_masuk->format('d M Y') }}</td>
                <td class="py-3 px-4">
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $item->status == 'Tersedia' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                        {{ $item->status }}
                    </span>
                </td>
                <td class="py-3 px-4">
                    <div class="flex items-center gap-2 text-gray-400">
                        <a href="{{ route('barang.show', $item) }}" class="hover:text-blue-500" title="Detail"><i class="fa-solid fa-eye"></i></a>
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('barang.edit', $item) }}" class="hover:text-primary-600" title="Ubah"><i class="fa-solid fa-pen"></i></a>
                        <button type="button"
                            class="hover:text-red-500 ajax-delete-btn"
                            title="Hapus"
                            data-url="{{ route('barang.destroy', $item) }}"
                            data-nama="{{ $item->nama_barang }}">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="py-6 text-center text-gray-400">Belum ada data barang.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="p-4" id="barangPagination">
    {{ $barang->links() }}
</div>