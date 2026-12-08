<?php

namespace Tests\Feature;

use App\Models\Fakultas;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterEditTest extends TestCase
{
    use RefreshDatabase;

    private function superadmin(): User
    {
        return User::factory()->create(['role' => 'superadmin', 'nim_nip' => 'SUP001']);
    }

    public function test_fakultas_and_prodi_can_be_updated(): void
    {
        $admin = $this->superadmin();
        $fakultas = Fakultas::create(['kode_fakultas' => 'FTI', 'nama_fakultas' => 'Lama']);
        $prodi = Prodi::create([
            'fakultas_id' => $fakultas->id, 'kode_prodi' => '55201',
            'nama_prodi' => 'Informatika', 'jenjang' => 'S1', 'akreditasi' => 'Baik',
        ]);

        $this->actingAs($admin)->get("/master/fakultas/{$fakultas->id}/edit")->assertOk();
        $this->actingAs($admin)->put("/master/fakultas/{$fakultas->id}", [
            'kode_fakultas' => 'FTI', 'nama_fakultas' => 'Baru',
        ])->assertSessionHasNoErrors()->assertRedirect(route('master.fakultas'));

        $this->actingAs($admin)->get("/master/prodi/{$prodi->id}/edit")->assertOk();
        $this->actingAs($admin)->put("/master/prodi/{$prodi->id}", [
            'fakultas_id' => $fakultas->id, 'kode_prodi' => '55201',
            'nama_prodi' => 'Teknik Informatika', 'jenjang' => 'S1', 'akreditasi' => 'Unggul',
        ])->assertSessionHasNoErrors()->assertRedirect(route('master.prodi'));

        $this->assertSame('Baru', $fakultas->refresh()->nama_fakultas);
        $this->assertSame('Unggul', $prodi->refresh()->akreditasi);
    }

    public function test_superadmin_cannot_change_own_role(): void
    {
        $admin = $this->superadmin();

        $this->actingAs($admin)->put("/master/users/{$admin->id}", [
            'name' => $admin->name, 'email' => $admin->email,
            'nim_nip' => 'SUP001', 'role' => 'admin_keuangan',
        ])->assertSessionHasErrors('role');

        $this->assertSame('superadmin', $admin->refresh()->role);
    }

    public function test_mahasiswa_cannot_be_edited_as_admin(): void
    {
        $admin = $this->superadmin();
        $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($admin)->get("/master/users/{$mahasiswa->id}/edit")->assertNotFound();
    }
}
