<?php

namespace Tests\Feature;

use App\Models\BarangRosok;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * White Box Testing: menguji cabang logika akses PenjualanController
 * dan logika perhitungan total (berat_kg * harga_jual_per_kg).
 */
class PenjualanAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengelola_bisa_melihat_daftar_penjualan(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $response = $this->actingAs($pengelola)->get(route('penjualan.index'));

        $response->assertStatus(200);
    }

    public function test_pengelola_tidak_bisa_membuka_form_tambah_penjualan(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $response = $this->actingAs($pengelola)->get(route('penjualan.create'));

        $response->assertStatus(403);
    }

    public function test_pengelola_tidak_bisa_mengirim_transaksi_penjualan(): void
    {
        $pengelola = User::factory()->pengelola()->create();
        $barang = BarangRosok::factory()->create();

        $response = $this->actingAs($pengelola)->post(route('penjualan.store'), [
            'barang_rosok_id' => $barang->id,
            'tanggal' => now()->format('Y-m-d'),
            'berat_kg' => 10,
            'harga_jual_per_kg' => 2000,
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseCount('penjualans', 0);
    }

    public function test_admin_bisa_membuat_transaksi_dan_total_dihitung_otomatis(): void
    {
        $admin = User::factory()->admin()->create();
        $barang = BarangRosok::factory()->create(['status' => 'Tersedia']);

        $response = $this->actingAs($admin)->post(route('penjualan.store'), [
            'barang_rosok_id' => $barang->id,
            'tanggal' => now()->format('Y-m-d'),
            'berat_kg' => 50,
            'harga_jual_per_kg' => 3000,
        ]);

        $response->assertRedirect(route('penjualan.index'));

        // Jalur logika: total harus = berat_kg * harga_jual_per_kg (50 * 3000 = 150000)
        $this->assertDatabaseHas('penjualans', [
            'barang_rosok_id' => $barang->id,
            'berat_kg' => 50,
            'harga_jual_per_kg' => 3000,
            'total' => 150000,
        ]);
    }

    public function test_status_barang_berubah_jadi_terjual_setelah_transaksi(): void
    {
        $admin = User::factory()->admin()->create();
        $barang = BarangRosok::factory()->create(['status' => 'Tersedia']);

        $this->actingAs($admin)->post(route('penjualan.store'), [
            'barang_rosok_id' => $barang->id,
            'tanggal' => now()->format('Y-m-d'),
            'berat_kg' => 20,
            'harga_jual_per_kg' => 1000,
        ]);

        // Jalur logika: BarangRosok::where(...)->update(['status' => 'Terjual'])
        $this->assertDatabaseHas('barang_rosoks', [
            'id' => $barang->id,
            'status' => 'Terjual',
        ]);
    }

    public function test_validasi_menolak_berat_nol_atau_negatif(): void
    {
        $admin = User::factory()->admin()->create();
        $barang = BarangRosok::factory()->create();

        $response = $this->actingAs($admin)->post(route('penjualan.store'), [
            'barang_rosok_id' => $barang->id,
            'tanggal' => now()->format('Y-m-d'),
            'berat_kg' => 0,
            'harga_jual_per_kg' => 1000,
        ]);

        $response->assertSessionHasErrors('berat_kg');
        $this->assertDatabaseCount('penjualans', 0);
    }
}
