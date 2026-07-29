<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * White Box Testing: menguji jalur logika middleware `role:admin`
 * pada route /dashboard sesuai use case diagram ("Lihat Dashboard" = Admin only).
 */
class DashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_bisa_akses_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
    }

    public function test_pengelola_tidak_bisa_akses_dashboard(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $response = $this->actingAs($pengelola)->get('/dashboard');

        // Jalur logika: middleware role harus menolak dengan 403, bukan redirect diam-diam
        $response->assertStatus(403);
    }

    public function test_guest_tidak_bisa_akses_dashboard_dan_diarahkan_ke_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }
}
