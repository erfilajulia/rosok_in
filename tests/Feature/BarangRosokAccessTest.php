<?php

namespace Tests\Feature;

use App\Models\BarangRosok;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * White Box Testing: menguji setiap cabang logika akses pada BarangRosokController.
 * Sesuai use case diagram:
 *  - Admin: Kelola Data Barang Rosok (include Tambah/Ubah/Hapus)
 *  - Pengelola: Input Data Barang Rosok + Lihat Status Barang Rosok (tanpa Ubah/Hapus)
 */
class BarangRosokAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_bisa_melihat_daftar_barang(): void
    {
        $admin = User::factory()->admin()->create();
        BarangRosok::factory()->count(3)->create();

        $response = $this->actingAs($admin)->get(route('barang.index'));

        $response->assertStatus(200);
    }

    public function test_pengelola_bisa_melihat_daftar_barang(): void
    {
        $pengelola = User::factory()->pengelola()->create();
        BarangRosok::factory()->count(3)->create();

        $response = $this->actingAs($pengelola)->get(route('barang.index'));

        $response->assertStatus(200);
    }

    public function test_pengelola_bisa_menambah_barang(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $response = $this->actingAs($pengelola)->post(route('barang.store'), [
            'nama_barang' => 'Kardus Bekas',
            'jenis_barang' => 'Kertas',
            'berat_kg' => 25,
            'harga_per_kg' => 1500,
            'tanggal_masuk' => now()->format('Y-m-d'),
            'status' => 'Tersedia',
        ]);

        $response->assertRedirect(route('barang.index'));
        $this->assertDatabaseHas('barang_rosoks', [
            'nama_barang' => 'Kardus Bekas',
            'input_by' => $pengelola->id,
        ]);
    }

    public function test_admin_bisa_mengubah_barang(): void
    {
        $admin = User::factory()->admin()->create();
        $barang = BarangRosok::factory()->create(['nama_barang' => 'Nama Lama']);

        $response = $this->actingAs($admin)->put(route('barang.update', $barang), [
            'nama_barang' => 'Nama Baru',
            'jenis_barang' => $barang->jenis_barang,
            'berat_kg' => $barang->berat_kg,
            'harga_per_kg' => $barang->harga_per_kg,
            'tanggal_masuk' => $barang->tanggal_masuk->format('Y-m-d'),
            'status' => $barang->status,
        ]);

        $response->assertRedirect(route('barang.index'));
        $this->assertDatabaseHas('barang_rosoks', ['nama_barang' => 'Nama Baru']);
    }

    public function test_pengelola_tidak_bisa_membuka_halaman_ubah_barang(): void
    {
        $pengelola = User::factory()->pengelola()->create();
        $barang = BarangRosok::factory()->create();

        $response = $this->actingAs($pengelola)->get(route('barang.edit', $barang));

        // Jalur logika authorizeAdminOnly() harus melempar 403
        $response->assertStatus(403);
    }

    public function test_pengelola_tidak_bisa_mengirim_request_update_barang(): void
    {
        $pengelola = User::factory()->pengelola()->create();
        $barang = BarangRosok::factory()->create(['nama_barang' => 'Tetap Sama']);

        $response = $this->actingAs($pengelola)->put(route('barang.update', $barang), [
            'nama_barang' => 'Coba Diubah Paksa',
            'jenis_barang' => $barang->jenis_barang,
            'berat_kg' => $barang->berat_kg,
            'harga_per_kg' => $barang->harga_per_kg,
            'tanggal_masuk' => $barang->tanggal_masuk->format('Y-m-d'),
            'status' => $barang->status,
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseHas('barang_rosoks', ['nama_barang' => 'Tetap Sama']);
    }

    public function test_pengelola_tidak_bisa_menghapus_barang(): void
    {
        $pengelola = User::factory()->pengelola()->create();
        $barang = BarangRosok::factory()->create();

        $response = $this->actingAs($pengelola)->delete(route('barang.destroy', $barang));

        $response->assertStatus(403);
        $this->assertDatabaseHas('barang_rosoks', ['id' => $barang->id]);
    }

    public function test_admin_bisa_menghapus_barang(): void
    {
        $admin = User::factory()->admin()->create();
        $barang = BarangRosok::factory()->create();

        $response = $this->actingAs($admin)->delete(route('barang.destroy', $barang));

        $response->assertRedirect(route('barang.index'));
        $this->assertDatabaseMissing('barang_rosoks', ['id' => $barang->id]);
    }
}
