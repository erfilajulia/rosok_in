<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BarangRosokController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

// ===== Guest routes =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ===== Authenticated routes =====
Route::middleware('auth')->group(function () {

    // 1. Dashboard - Admin only ("Lihat Dashboard" is an Admin use case)
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin')
        ->name('dashboard');

    // 2. Data Barang Rosok - both roles view, only admin edits/deletes
    Route::prefix('data-barang')->name('barang.')->group(function () {
        Route::get('/', [BarangRosokController::class, 'index'])
            ->middleware('role:admin,pengelola')->name('index');
        Route::get('/tambah', [BarangRosokController::class, 'create'])
            ->middleware('role:admin,pengelola')->name('create');
        Route::post('/', [BarangRosokController::class, 'store'])
            ->middleware('role:admin,pengelola')->name('store');
        Route::get('/{barang}', [BarangRosokController::class, 'show'])
            ->middleware('role:admin,pengelola')->name('show');
        Route::get('/{barang}/ubah', [BarangRosokController::class, 'edit'])
            ->middleware('role:admin')->name('edit');
        Route::put('/{barang}', [BarangRosokController::class, 'update'])
            ->middleware('role:admin')->name('update');
        Route::delete('/{barang}', [BarangRosokController::class, 'destroy'])
            ->middleware('role:admin')->name('destroy');
    });

    // 3. Data Penjualan - both roles view, only admin creates ("Kelola Transaksi Penjualan")
    Route::prefix('penjualan')->name('penjualan.')->group(function () {
        Route::get('/', [PenjualanController::class, 'index'])
            ->middleware('role:admin,pengelola')->name('index');

        Route::get('/tambah', [PenjualanController::class, 'create'])
            ->middleware('role:admin')->name('create');
        Route::post('/', [PenjualanController::class, 'store'])
            ->middleware('role:admin')->name('store');
        Route::get('/{penjualan}/ubah', [PenjualanController::class, 'edit'])
            ->middleware('role:admin')->name('edit');
        Route::put('/{penjualan}', [PenjualanController::class, 'update'])
            ->middleware('role:admin')->name('update');
        Route::delete('/{penjualan}', [PenjualanController::class, 'destroy'])
            ->middleware('role:admin')->name('destroy');
    });

    // 4. Laporan Bulanan - both roles view, only admin exports ("Kelola Laporan Bulanan")
    Route::prefix('laporan-bulanan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])
            ->middleware('role:admin,pengelola')->name('index');
        Route::get('/export', [LaporanController::class, 'export'])
            ->middleware('role:admin')->name('export');
    });

    // 5. Kelola Data Pengguna - Admin only
    Route::resource('pengguna', UserController::class)
        ->except(['show'])
        ->middleware('role:admin')
        ->names('users')
        ->parameters(['pengguna' => 'user']);

    // 6. Profil Pengguna - both roles, own profile only
    Route::get('/profil', [ProfileController::class, 'edit'])
        ->middleware('role:admin,pengelola')->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])
        ->middleware('role:admin,pengelola')->name('profile.update');
});
