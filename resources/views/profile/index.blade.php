@extends('layouts.app')
@section('title', 'Profil Pengguna')

@section('content')
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 w-full">
    <div class="flex items-center gap-4 mb-6">
        <div class="w-16 h-16 rounded-full bg-primary-100 flex items-center justify-center">
            <i class="fa-solid fa-user text-primary-600 text-2xl"></i>
        </div>
        <div>
            <div class="font-semibold text-gray-800">{{ $user->name }}</div>
            <div class="text-sm text-gray-400">{{ ucfirst($user->role) }}</div>
        </div>
    </div>

    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-primary-600">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
            <input type="text" value="{{ $user->username }}" disabled class="w-full px-4 py-2.5 border border-gray-200 rounded-lg bg-gray-50 text-gray-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-primary-600">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
            <input type="text" name="no_telepon" value="{{ old('no_telepon', $user->no_telepon) }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-primary-600">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password baru (opsional)</label>
            <input type="password" name="password" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-primary-600" placeholder="Kosongkan jika tidak diubah">
        </div>
        <div class="flex justify-end pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium">Ubah Profil</button>
        </div>
    </form>
</div>
@endsection
