<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * White Box Testing: menguji cabang logika akses LaporanController.
 * Sesuai use case diagram: Admin = Kelola Laporan Bulanan (include Cetak Laporan),
 * Pengelola = Lihat Laporan Bulanan (tanpa cetak/export).
 */
class LaporanAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_bisa_melihat_laporan_bulanan(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('laporan.index'));

        $response->assertStatus(200);
    }

    public function test_pengelola_bisa_melihat_laporan_bulanan(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $response = $this->actingAs($pengelola)->get(route('laporan.index'));

        $response->assertStatus(200);
    }

    public function test_pengelola_tidak_bisa_mengekspor_laporan(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $response = $this->actingAs($pengelola)->get(route('laporan.export'));

        // Jalur logika: LaporanController@export -> abort(403) untuk non-admin
        $response->assertStatus(403);
    }

    public function test_admin_bisa_mengakses_endpoint_export(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('laporan.export'));

        $response->assertRedirect(route('laporan.index'));
        $response->assertSessionHas('info');
    }
}
