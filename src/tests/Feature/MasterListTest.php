<?php

namespace Tests\Feature;

use App\Models\Fakultas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterListTest extends TestCase
{
    use RefreshDatabase;

    private function superadmin(): User
    {
        return User::factory()->create(['role' => 'superadmin', 'name' => 'Admin Pusat']);
    }

    public function test_fakultas_can_be_searched(): void
    {
        Fakultas::create(['kode_fakultas' => 'FTI', 'nama_fakultas' => 'Teknologi Informasi']);
        Fakultas::create(['kode_fakultas' => 'FEB', 'nama_fakultas' => 'Ekonomi dan Bisnis']);

        $response = $this->actingAs($this->superadmin())->get('/master/fakultas?q=ekonomi')->assertOk();

        $this->assertSame(['FEB'], $response->viewData('fakultas')->pluck('kode_fakultas')->all());
    }

    public function test_fakultas_is_paginated_by_ten(): void
    {
        foreach (range(1, 12) as $i) {
            Fakultas::create(['kode_fakultas' => "F{$i}", 'nama_fakultas' => "Fakultas {$i}"]);
        }
        $admin = $this->superadmin();

        $first = $this->actingAs($admin)->get('/master/fakultas')->assertOk();
        $second = $this->actingAs($admin)->get('/master/fakultas?page=2')->assertOk();

        $this->assertCount(10, $first->viewData('fakultas')->items());
        $this->assertCount(2, $second->viewData('fakultas')->items());
    }

    public function test_user_search_never_includes_mahasiswa(): void
    {
        $admin = $this->superadmin();
        User::factory()->create(['role' => 'mahasiswa', 'name' => 'Budi Mahasiswa']);
        User::factory()->create(['role' => 'admin_keuangan', 'name' => 'Budi Keuangan']);

        $response = $this->actingAs($admin)->get('/master/users?q=budi')->assertOk();

        $this->assertSame(['Budi Keuangan'], $response->viewData('users')->pluck('name')->all());
    }

    public function test_validation_error_is_shown(): void
    {
        $this->actingAs($this->superadmin())
            ->from('/master/users')
            ->followingRedirects()
            ->post('/master/users', [
                'name' => 'Tanpa Fakultas', 'email' => 'tf@example.com',
                'nim_nip' => 'ADM009', 'role' => 'admin_fakultas',
            ])
            ->assertSee('Pilih unit fakultas untuk Admin Fakultas.');
    }
}
