<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        if (Auth::check()) {
            return redirect()->to(Auth::user()->isAdmin() ? route('dashboard') : route('barang.index'));
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // Registrasi publik selalu dikunci sebagai "pengelola".
        // Akun "admin" hanya boleh dibuat oleh admin lain lewat menu Data Pengguna,
        // supaya orang luar tidak bisa daftar sendiri jadi admin.
        $user = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'no_telepon' => $data['no_telepon'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'pengelola',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('barang.index')->with('success', 'Registrasi berhasil, selamat datang!');
    }
}