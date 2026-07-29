<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Rosok.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { primary: { 600:'#16a34a', 700:'#15803d' } } } } }
    </script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center py-10">
    <div class="w-full max-w-4xl grid md:grid-cols-2 bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-b from-green-50 to-white p-10 hidden md:flex flex-col justify-center">
            <div class="flex items-center gap-2 mb-4">
                <i class="fa-solid fa-recycle text-primary-600 text-4xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Rosok<span class="text-primary-600">.in</span></h1>
            <p class="text-sm text-gray-500 mb-6">Bank Rosok Kosong Songo</p>
            <p class="text-xs text-gray-400">Sistem Informasi Pengelolaan Rosok Bulanan</p>
        </div>

        <div class="p-10 flex flex-col justify-center">
            <h2 class="text-xl font-bold text-gray-800 mb-1">Buat Akun Pengelola</h2>
            <p class="text-sm text-gray-500 mb-6">Daftar untuk mulai mengelola data rosok</p>

            @if ($errors->any())
                <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 border border-red-200 text-sm">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.attempt') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-primary-600 outline-none"
                        placeholder="Masukkan nama lengkap">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-primary-600 outline-none"
                            placeholder="Username">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-primary-600 outline-none"
                            placeholder="Email">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon (opsional)</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon') }}"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-primary-600 outline-none"
                        placeholder="Contoh: 0812xxxxxxx">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="password" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-primary-600 outline-none"
                            placeholder="Minimal 8 karakter">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-primary-600 outline-none"
                            placeholder="Ulangi password">
                    </div>
                </div>
                <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-medium py-2.5 rounded-lg transition">
                    Daftar
                </button>
            </form>

            <p class="text-sm text-gray-500 text-center mt-6">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-primary-600 font-medium hover:underline">Login di sini</a>
            </p>
        </div>
    </div>
</body>
</html>