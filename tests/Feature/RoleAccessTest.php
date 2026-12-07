<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_anggota_perpus_hanya_bisa_akses_pinjam_buku(): void
    {
        $this->post('/perpus/register', [
            'name' => 'Anggota Satu',
            'email' => 'anggota@kampus.ac.id',
            'password' => 'secret123',
            'role' => 'anggota',
        ])->assertRedirect('/perpus/login');

        $user = User::where('email', 'anggota@kampus.ac.id')->firstOrFail();
        $this->assertSame('anggota', $user->role);

        $this->actingAs($user);
        $this->get('/perpus/pinjam-buku')->assertStatus(200);
        $this->get('/perpus/kelola-buku')->assertStatus(403);
    }

    public function test_pustakawan_perpus_hanya_bisa_akses_kelola_buku(): void
    {
        $this->post('/perpus/register', [
            'name' => 'Pustakawan Satu',
            'email' => 'pustakawan@kampus.ac.id',
            'password' => 'secret123',
            'role' => 'pustakawan',
        ])->assertRedirect('/perpus/login');

        $user = User::where('email', 'pustakawan@kampus.ac.id')->firstOrFail();
        $this->assertSame('pustakawan', $user->role);

        $this->actingAs($user);
        $this->get('/perpus/kelola-buku')->assertStatus(200);
        $this->get('/perpus/pinjam-buku')->assertStatus(403);
    }

    public function test_admin_hanya_bisa_akses_panel_admin(): void
    {
        $this->post('/register', [
            'name' => 'Admin Kampus',
            'email' => 'admin@kampus.ac.id',
            'password' => 'secret123',
            'role' => 'admin',
        ])->assertRedirect('/login');

        $user = User::where('email', 'admin@kampus.ac.id')->firstOrFail();
        $this->assertSame('admin', $user->role);

        $this->actingAs($user);
        $this->get('/panel-admin')->assertStatus(200);
        $this->get('/krs-mahasiswa')->assertStatus(403);
    }

    public function test_mahasiswa_hanya_bisa_akses_krs_mahasiswa(): void
    {
        $this->post('/register', [
            'name' => 'Mahasiswa Satu',
            'email' => 'mhs@kampus.ac.id',
            'password' => 'secret123',
            'role' => 'mahasiswa',
        ])->assertRedirect('/login');

        $user = User::where('email', 'mhs@kampus.ac.id')->firstOrFail();
        $this->assertSame('mahasiswa', $user->role);

        $this->actingAs($user);
        $this->get('/krs-mahasiswa')->assertStatus(200);
        $this->get('/panel-admin')->assertStatus(403);
    }
}
