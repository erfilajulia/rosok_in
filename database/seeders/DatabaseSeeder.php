<?php

namespace Database\Seeders;

use App\Models\BarangRosok;
use App\Models\Penjualan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@rosok.in',
            'role' => 'admin',
            'no_telepon' => '0812-3456-7890',
            'password' => Hash::make('password'),
        ]);

        $pengelola = User::create([
            'name' => 'Pengelola 1',
            'username' => 'pengelola1',
            'email' => 'pengelola1@rosok.in',
            'role' => 'pengelola',
            'no_telepon' => '0813-1111-2222',
            'password' => Hash::make('password'),
        ]);

        $items = [
            ['nama_barang' => 'Kertas HVS', 'jenis_barang' => 'Kertas', 'berat_kg' => 120, 'harga_per_kg' => 2000, 'tanggal_masuk' => '2025-05-24', 'status' => 'Tersedia'],
            ['nama_barang' => 'Plastik PET', 'jenis_barang' => 'Plastik', 'berat_kg' => 80, 'harga_per_kg' => 1500, 'tanggal_masuk' => '2025-05-23', 'status' => 'Tersedia'],
            ['nama_barang' => 'Botol Kaca', 'jenis_barang' => 'Kaca', 'berat_kg' => 50, 'harga_per_kg' => 800, 'tanggal_masuk' => '2025-05-23', 'status' => 'Tersedia'],
            ['nama_barang' => 'Aluminium', 'jenis_barang' => 'Logam', 'berat_kg' => 40, 'harga_per_kg' => 15000, 'tanggal_masuk' => '2025-05-22', 'status' => 'Tersedia'],
            ['nama_barang' => 'Besi', 'jenis_barang' => 'Logam', 'berat_kg' => 100, 'harga_per_kg' => 4000, 'tanggal_masuk' => '2025-05-21', 'status' => 'Terjual'],
        ];

        foreach ($items as $item) {
            $item['input_by'] = $pengelola->id;
            BarangRosok::create($item);
        }

        $terjual = BarangRosok::where('nama_barang', 'Besi')->first();
        Penjualan::create([
            'barang_rosok_id' => $terjual->id,
            'tanggal' => '2025-05-24',
            'berat_kg' => 100,
            'harga_jual_per_kg' => 6400,
            'total' => 640000,
            'oleh_user_id' => $admin->id,
        ]);

        
    }
}
