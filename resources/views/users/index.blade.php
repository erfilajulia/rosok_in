@extends('layouts.app')
@section('title', 'Data Pengguna')

@section('content')
<div class="bg-white rounded-xl border border-gray-100 shadow-sm">
    <div class="flex items-center justify-end p-4 border-b border-gray-100">
        <a href="{{ route('users.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            <i class="fa-solid fa-plus mr-1"></i> Tambah Pengguna
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 border-b border-gray-100">
                    <th class="py-3 px-4">No</th>
                    <th class="py-3 px-4">Nama</th>
                    <th class="py-3 px-4">Username</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">No. Telepon</th>
                    <th class="py-3 px-4">Role</th>
                    <th class="py-3 px-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $u)
                <tr class="border-b border-gray-50 hover:bg-gray-50">
                    <td class="py-3 px-4">{{ $users->firstItem() + $i }}</td>
                    <td class="py-3 px-4 font-medium text-gray-700">{{ $u->name }}</td>
                    <td class="py-3 px-4">{{ $u->username }}</td>
                    <td class="py-3 px-4">{{ $u->email }}</td>
                    <td class="py-3 px-4">{{ $u->no_telepon ?: '-' }}</td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $u->role=='admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ ucfirst($u->role) }}
                        </span>
                    </td>
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-2 text-gray-400">
                            <a href="{{ route('users.edit', $u) }}" class="hover:text-primary-600"><i class="fa-solid fa-pen"></i></a>
                            @if($u->id !== auth()->id())
                            <form action="{{ route('users.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus pengguna {{ $u->name }}?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="hover:text-red-500"><i class="fa-solid fa-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="py-6 text-center text-gray-400">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $users->links() }}</div>
</div>
@endsection
