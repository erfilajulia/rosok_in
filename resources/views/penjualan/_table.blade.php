<div class="overflow-x-auto">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-400 border-b border-gray-100">
                <th class="py-3 px-4">No</th>
                <th class="py-3 px-4">Tanggal</th>
                <th class="py-3 px-4">Barang</th>
                <th class="py-3 px-4">Berat (kg)</th>
                <th class="py-3 px-4">Harga Jual/kg</th>
                <th class="py-3 px-4">Total</th>
                <th class="py-3 px-4">Oleh</th>
                @if(auth()->user()->isAdmin())
                <th class="py-3 px-4">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($penjualan as $i => $p)
            <tr class="border-b border-gray-50 hover:bg-gray-50">
                <td class="py-3 px-4">{{ $penjualan->firstItem() + $i }}</td>
                <td class="py-3 px-4">{{ $p->tanggal->format('d M Y') }}</td>
                <td class="py-3 px-4 font-medium text-gray-700">
                    @forelse($p->details as $detail)
                        <div>{{ $detail->barangRosok->nama_barang }}</div>
                    @empty
                        -
                    @endforelse
                </td>
                <td class="py-3 px-4">
                    @forelse($p->details as $detail)
                        <div>{{ number_format($detail->berat_kg, 0) }} kg</div>
                    @empty
                        -
                    @endforelse    
                </td>
                <td class="py-3 px-4">
                    @forelse($p->details as $detail)
                        <div>Rp {{ number_format($detail->harga_jual_per_kg, 0, ',', '.') }}</div>
                    @empty
                        -
                    @endforelse
                </td>
                <td class="py-3 px-4 font-medium">
                    @forelse($p->details as $detail)
                        <div>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</div>
                    @empty
                        Rp {{ number_format($p->total, 0, ',', '.') }}
                    @endforelse    
                </td>
                
                <td class="py-3 px-4">{{ $p->oleh->name ?? '-' }}</td>
                @if(auth()->user()->isAdmin())
                <td class="py-3 px-4">
                    <div class="flex items-center gap-2 text-gray-400">
                        <a href="{{ route('penjualan.edit', $p) }}" class="hover:text-primary-600" title="Ubah"><i class="fa-solid fa-pen"></i></a>
                        <button type="button"
                            class="hover:text-red-500 ajax-delete-btn"
                            title="Hapus"
                            data-url="{{ route('penjualan.destroy', $p) }}"
                            data-nama="{{ $p->details->pluck('barangRosok.nama_barang')->filter()->join(', ') }}">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </td>
                @endif
            </tr>
            @empty
            <tr><td colspan="7" class="py-6 text-center text-gray-400">Belum ada transaksi penjualan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="p-4" id="penjualanPagination">
    {{ $penjualan->links() }}
</div>