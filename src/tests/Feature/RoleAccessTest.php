<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private const MASTER_PAGES = ['/master/fakultas', '/master/prodi', '/master/users'];

    public function test_superadmin_can_open_master_pages(): void
    {
        $user = User::factory()->create(['role' => 'superadmin']);

        foreach (self::MASTER_PAGES as $page) {
            $this->actingAs($user)->get($page)->assertOk();
        }
    }

    public function test_other_roles_are_forbidden(): void
    {
        foreach (['admin_fakultas', 'admin_keuangan', 'dosen', 'mahasiswa'] as $role) {
            $user = User::factory()->create(['role' => $role]);

            foreach (self::MASTER_PAGES as $page) {
                $this->actingAs($user)->get($page)->assertForbidden();
            }
        }
    }

    public function test_mahasiswa_cannot_create_superadmin(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($user)->post('/master/users', [
            'name' => 'Penyusup',
            'email' => 'penyusup@example.com',
            'nim_nip' => 'X001',
            'role' => 'superadmin',
        ])->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'penyusup@example.com']);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/master/users')->assertRedirect(route('login'));
    }

    public function test_superadmin_quick_buttons_link_to_available_master_pages(): void
    {
        $user = User::factory()->create(['role' => 'superadmin']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('href="'.route('master.fakultas').'"', false);
        $response->assertSee('href="'.route('master.prodi').'"', false);
    }
}
