<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_dapat_diakses(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Selamat Datang!');
    }

    public function test_admin_bisa_login_dengan_kredensial_benar(): void
    {
        $admin = User::factory()->admin()->create([
            'username' => 'admin_test',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'username' => 'admin_test',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('dashboard'));
    }

    public function test_pengelola_bisa_login_dan_diarahkan_ke_data_barang(): void
    {
        $pengelola = User::factory()->pengelola()->create([
            'username' => 'pengelola_test',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'username' => 'pengelola_test',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($pengelola);
        $response->assertRedirect(route('barang.index'));
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        User::factory()->create([
            'username' => 'user_test',
            'password' => bcrypt('password_benar'),
        ]);

        $response = $this->post('/login', [
            'username' => 'user_test',
            'password' => 'password_salah',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('username');
    }

    public function test_user_bisa_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }
}
