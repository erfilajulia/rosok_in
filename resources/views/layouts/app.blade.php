<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Rosok.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0fdf4', 100:'#dcfce7', 500:'#22c55e',
                            600:'#16a34a', 700:'#15803d', 800:'#166534'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-gray-200 flex-shrink-0 sticky top-0 h-screen overflow-y-auto">
            <div class="flex items-center gap-2 px-5 py-5 border-b border-gray-100">
                <i class="fa-solid fa-recycle text-primary-600 text-2xl"></i>
                <div>
                    <div class="font-bold text-gray-800 leading-tight">Rosok<span class="text-primary-600">.in</span></div>
                    <div class="text-[11px] text-gray-400 leading-tight">Bank Rosok Kosong Songo</div>
                </div>
            </div>
            <nav class="p-3 space-y-1 text-sm">
                @php $user = auth()->user(); @endphp

                @if($user->isAdmin())
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-primary-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-gauge w-4"></i> Dashboard
                </a>
                @endif

                <a href="{{ route('barang.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('barang.*') ? 'bg-primary-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-box w-4"></i> Data Barang
                </a>

                <a href="{{ route('penjualan.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('penjualan.*') ? 'bg-primary-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-cart-shopping w-4"></i> Penjualan
                </a>

                <a href="{{ route('laporan.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('laporan.*') ? 'bg-primary-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-chart-column w-4"></i> Laporan Bulanan
                </a>

                @if($user->isAdmin())
                <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('users.*') ? 'bg-primary-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-users w-4"></i> Data Pengguna
                </a>
                @endif

            </nav>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col">
            <!-- Topbar -->
            <header class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between">
                <h1 class="text-lg font-semibold text-gray-800">@yield('title', 'Dashboard')</h1>
  <div class="relative" id="profileMenuWrapper">
    <button type="button" id="profileMenuButton" class="flex items-center gap-3 rounded-lg px-2 py-1.5 hover:bg-gray-100 transition-colors">
        <div class="w-9 h-9 rounded-full bg-primary-100 flex items-center justify-center text-primary-700">
            <i class="fa-solid fa-user"></i>
        </div>
        <div class="text-sm text-left">
            <div class="font-medium text-gray-800">{{ auth()->user()->name }}</div>
            <div class="text-xs text-gray-400">{{ ucfirst(auth()->user()->role) }}</div>
        </div>
        <i class="fa-solid fa-chevron-down text-xs text-gray-400"></i>
    </button>

    <div id="profileMenuDropdown" class="hidden absolute right-0 mt-2 w-52 bg-white rounded-lg border border-gray-200 shadow-lg py-1 z-50">
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
            <i class="fa-solid fa-user w-4"></i> Profil Saya
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-500 hover:bg-red-50">
                <i class="fa-solid fa-right-from-bracket w-4"></i> Logout
            </button>
        </form>
    </div>
</div>
            </header>

            <main class="p-6 flex-1">
                @if(session('success'))
                    <div class="mb-4 px-4 py-3 rounded-lg bg-green-50 text-green-700 border border-green-200 text-sm">
                        <i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 border border-red-200 text-sm">
                        <i class="fa-solid fa-circle-exclamation mr-1"></i> {{ session('error') }}
                    </div>
                @endif
                @if(session('info'))
                    <div class="mb-4 px-4 py-3 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-sm">
                        <i class="fa-solid fa-circle-info mr-1"></i> {{ session('info') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
    (function () {
        const btn = document.getElementById('profileMenuButton');
        const dropdown = document.getElementById('profileMenuDropdown');
        const wrapper = document.getElementById('profileMenuWrapper');
        if (!btn || !dropdown || !wrapper) return;

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            dropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', function (e) {
            if (!wrapper.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') dropdown.classList.add('hidden');
        });
    })();
</script>
<!-- Toast container untuk notifikasi hasil aksi AJAX -->
<div id="toastContainer" class="fixed bottom-5 right-5 z-[100] flex flex-col gap-2 items-end"></div>

<script>
    window.showToast = function (message, type = 'success') {
        const colors = {
            success: 'bg-green-50 text-green-700 border-green-200',
            error: 'bg-red-50 text-red-700 border-red-200',
        };
        const icons = {
            success: 'fa-circle-check',
            error: 'fa-circle-exclamation',
        };

        const toast = document.createElement('div');
        toast.className = `flex items-center gap-2 px-4 py-3 rounded-lg border text-sm shadow-lg transition-opacity duration-300 ${colors[type] || colors.success}`;
        toast.innerHTML = `<i class="fa-solid ${icons[type] || icons.success}"></i><span>${message}</span>`;

        const container = document.getElementById('toastContainer');
        container.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    };

    window.getCsrfToken = function () {
        return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    };
    </script>

    @yield('scripts')
</body>
</html>
