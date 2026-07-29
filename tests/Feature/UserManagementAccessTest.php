<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * White Box Testing: menguji jalur logika akses UserController.
 * Sesuai use case diagram: "Kelola Data Pengguna" hanya milik Admin.
 */
class UserManagementAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_bisa_melihat_daftar_pengguna(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->count(3)->create();

        $response = $this->actingAs($admin)->get(route('users.index'));

        $response->assertStatus(200);
    }

    public function test_pengelola_tidak_bisa_mengakses_daftar_pengguna(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $response = $this->actingAs($pengelola)->get(route('users.index'));

        $response->assertStatus(403);
    }

    public function test_admin_bisa_menambah_pengguna_baru(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Pengelola Baru',
            'username' => 'pengelola_baru',
            'email' => 'pengelolabaru@rosok.in',
            'no_telepon' => '0812000000',
            'role' => 'pengelola',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['username' => 'pengelola_baru', 'role' => 'pengelola']);
    }

    public function test_pengelola_tidak_bisa_menambah_pengguna(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $response = $this->actingAs($pengelola)->post(route('users.store'), [
            'name' => 'Coba Tambah',
            'username' => 'coba_tambah',
            'email' => 'cobatambah@rosok.in',
            'role' => 'admin',
            'password' => 'password123',
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('users', ['username' => 'coba_tambah']);
    }

    public function test_admin_tidak_bisa_menghapus_akun_sendiri(): void
    {
        $admin = User::factory()->admin()->create();

        // Jalur logika: cek `$user->id === auth()->id()` di UserController@destroy
        $response = $this->actingAs($admin)->delete(route('users.destroy', $admin));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_bisa_menghapus_pengguna_lain(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->pengelola()->create();

        $response = $this->actingAs($admin)->delete(route('users.destroy', $target));

        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }
}
