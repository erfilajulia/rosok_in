@extends('layouts.app')
@section('title', 'Data Penjualan')

@section('content')
<div class="bg-white rounded-xl border border-gray-100 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 p-4 border-b border-gray-100">
        <form method="GET" id="penjualanFilterForm" class="flex items-center gap-2 flex-wrap">
            <input type="date" name="dari" id="penjualanDariInput" value="{{ request('dari') }}" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
            <span class="text-gray-400 text-sm">s/d</span>
            <input type="date" name="sampai" id="penjualanSampaiInput" value="{{ request('sampai') }}" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
            <input type="text" name="q" id="penjualanSearchInput" value="{{ request('q') }}" placeholder="Cari transaksi..." autocomplete="off" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
            <button type="submit" class="px-3 py-2 bg-gray-100 rounded-lg text-sm"><i class="fa-solid fa-search"></i></button>
            <i id="penjualanLoadingIcon" class="fa-solid fa-circle-notch fa-spin text-primary-600 text-sm hidden"></i>
        </form>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('penjualan.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            <i class="fa-solid fa-plus mr-1"></i> Tambah Penjualan
        </a>
        @endif
    </div>

    <div id="penjualanTableWrapper">
        @include('penjualan._table')
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
    const filterForm = document.getElementById('penjualanFilterForm');
    const dariInput = document.getElementById('penjualanDariInput');
    const sampaiInput = document.getElementById('penjualanSampaiInput');
    const searchInput = document.getElementById('penjualanSearchInput');
    const wrapper = document.getElementById('penjualanTableWrapper');
    const loadingIcon = document.getElementById('penjualanLoadingIcon');
    const baseUrl = "{{ route('penjualan.index') }}";

    let debounceTimer = null;

    function currentParams(extra = {}) {
        const params = new URLSearchParams({
            dari: dariInput.value,
            sampai: sampaiInput.value,
            q: searchInput.value.trim(),
            ...extra,
        });
        [...params.keys()].forEach((key) => {
            if (!params.get(key)) params.delete(key);
        });
        return params;
    }

    async function loadTable(params) {
        loadingIcon.classList.remove('hidden');
        try {
            const url = `${baseUrl}?${params.toString()}`;
            const res = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error('Gagal memuat data.');

            const html = await res.text();
            wrapper.innerHTML = html;

            window.history.replaceState({}, '', `${window.location.pathname}?${params.toString()}`);
        } catch (err) {
            window.showToast('Gagal memuat data penjualan.', 'error');
        } finally {
            loadingIcon.classList.add('hidden');
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => loadTable(currentParams({ page: 1 })), 400);
    });

    [dariInput, sampaiInput].forEach((el) => {
        el.addEventListener('change', function () {
            loadTable(currentParams({ page: 1 }));
        });
    });

    filterForm.addEventListener('submit', function (e) {
        e.preventDefault();
        loadTable(currentParams({ page: 1 }));
    });

    wrapper.addEventListener('click', function (e) {
        const link = e.target.closest('#penjualanPagination a');
        if (!link) return;
        e.preventDefault();

        const url = new URL(link.href);
        loadTable(new URLSearchParams(url.search));
    });

    wrapper.addEventListener('click', async function (e) {
        const btn = e.target.closest('.ajax-delete-btn');
        if (!btn) return;

        const nama = btn.dataset.nama;
        if (!confirm(`Hapus transaksi penjualan "${nama}" ini? Stok barang akan dikembalikan.`)) return;

        try {
            const res = await fetch(btn.dataset.url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': window.getCsrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            const data = await res.json().catch(() => ({}));

            if (!res.ok) {
                window.showToast(data.message || 'Gagal menghapus transaksi.', 'error');
                return;
            }

            window.showToast(data.message || 'Transaksi berhasil dihapus.', 'success');
            loadTable(currentParams());
        } catch (err) {
            window.showToast('Terjadi kesalahan jaringan.', 'error');
        }
    });
})();
</script>
@endsection