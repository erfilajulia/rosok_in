@extends('layouts.app')
@section('title', 'Data Barang Rosok')

@section('content')
<div class="bg-white rounded-xl border border-gray-100 shadow-sm">
    <div class="flex items-center justify-between p-4 border-b border-gray-100">
        <form method="GET" id="barangFilterForm" class="flex items-center gap-2">
            <input type="text" name="q" id="barangSearchInput" value="{{ request('q') }}" placeholder="Cari barang..."
                autocomplete="off"
                class="px-3 py-2 border border-gray-300 rounded-lg text-sm w-64 outline-none focus:ring-2 focus:ring-primary-600">
                <div class="relative">
                    <select name="jenis" id="barangJenisSelect"
                        class="appearance-none pl-3 pr-11 py-2 border border-gray-300 rounded-lg text-sm outline-none bg-white">
                        <option value="">Semua Jenis</option>
                        <option value="Kertas" @selected(request('jenis')=='Kertas')>Kertas</option>
                        <option value="Plastik" @selected(request('jenis')=='Plastik')>Plastik</option>
                        <option value="Kaca" @selected(request('jenis')=='Kaca')>Kaca</option>
                        <option value="Logam" @selected(request('jenis')=='Logam')>Logam</option>
                        <option value="Lainnya" @selected(request('jenis')=='Lainnya')>Lainnya</option>
                    </select>
                    <i class="fa-solid fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-xs text-gray-400 pointer-events-none"></i>
                </div>            
                <div class="relative">
                <select name="status" id="barangStatusSelect" class="appearance-none pl-3 pr-11 py-2 border border-gray-300 rounded-lg text-sm outline-none bg-white">
                    <option value="">Semua Status</option>
                    <option value="Tersedia" @selected(request('status')=='Tersedia')>Tersedia</option>
                    <option value="Terjual" @selected(request('status')=='Terjual')>Terjual</option>
                </select>
                <i class="fa-solid fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-xs text-gray-400 pointer-events-none"></i>
            </div>
            <button type="submit" class="px-3 py-2 bg-gray-100 rounded-lg text-sm"><i class="fa-solid fa-search"></i></button>
            <i id="barangLoadingIcon" class="fa-solid fa-circle-notch fa-spin text-primary-600 text-sm hidden"></i>
        </form>
        <a href="{{ route('barang.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            <i class="fa-solid fa-plus mr-1"></i> Tambah Barang
        </a>
    </div>

    <div id="barangTableWrapper">
        @include('barang._table')
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
    const filterForm = document.getElementById('barangFilterForm');
    const searchInput = document.getElementById('barangSearchInput');
    const jenisSelect = document.getElementById('barangJenisSelect');
    const statusSelect = document.getElementById('barangStatusSelect');
    const wrapper = document.getElementById('barangTableWrapper');
    const loadingIcon = document.getElementById('barangLoadingIcon');
    const baseUrl = "{{ route('barang.index') }}";

    let debounceTimer = null;

    function currentParams(extra = {}) {
        const params = new URLSearchParams({
            q: searchInput.value.trim(),
            jenis: jenisSelect.value,
            status: statusSelect.value,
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
            window.showToast('Gagal memuat data barang.', 'error');
        } finally {
            loadingIcon.classList.add('hidden');
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => loadTable(currentParams({ page: 1 })), 400);
    });

    jenisSelect.addEventListener('change', function () {
        loadTable(currentParams({ page: 1 }));
    });

    statusSelect.addEventListener('change', function () {
        loadTable(currentParams({ page: 1 }));
    });

    filterForm.addEventListener('submit', function (e) {
        e.preventDefault();
        loadTable(currentParams({ page: 1 }));
    });

    wrapper.addEventListener('click', function (e) {
        const link = e.target.closest('#barangPagination a');
        if (!link) return;
        e.preventDefault();

        const url = new URL(link.href);
        loadTable(new URLSearchParams(url.search));
    });

    wrapper.addEventListener('click', async function (e) {
        const btn = e.target.closest('.ajax-delete-btn');
        if (!btn) return;

        const nama = btn.dataset.nama;
        if (!confirm(`Hapus data "${nama}"?`)) return;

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
                window.showToast(data.message || 'Gagal menghapus data.', 'error');
                return;
            }

            window.showToast(data.message || 'Data berhasil dihapus.', 'success');
            loadTable(currentParams());
        } catch (err) {
            window.showToast('Terjadi kesalahan jaringan.', 'error');
        }
    });
})();
</script>
@endsection