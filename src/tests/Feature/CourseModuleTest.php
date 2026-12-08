<?php

namespace Tests\Feature;

use App\Models\Fakultas;
use App\Models\Prodi;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseModuleTest extends TestCase
{
    use RefreshDatabase;

    private function prodi(): Prodi
    {
        $fakultas = Fakultas::create([
            'kode_fakultas' => 'FTI',
            'nama_fakultas' => 'Teknologi Informasi',
        ]);

        return Prodi::create([
            'fakultas_id' => $fakultas->id,
            'kode_prodi' => '55201',
            'nama_prodi' => 'Teknik Informatika',
            'jenjang' => 'S1',
            'akreditasi' => 'Unggul',
        ]);
    }

    public function test_superadmin_can_manage_courses_and_prerequisites(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin']);
        $prodi = $this->prodi();

        $this->actingAs($admin)->post('/academic/courses', [
            'prodi_id' => $prodi->id,
            'code' => 'IFB101',
            'name' => 'Algoritma',
            'sks' => 3,
            'semester' => 1,
        ])->assertSessionHasNoErrors();

        $prerequisite = Course::where('code', 'IFB101')->firstOrFail();

        $this->actingAs($admin)->post('/academic/courses', [
            'prodi_id' => $prodi->id,
            'code' => 'IFB201',
            'name' => 'Pemrograman Web',
            'sks' => 4,
            'semester' => 3,
            'prerequisite_ids' => [$prerequisite->id],
        ])->assertSessionHasNoErrors();

        $course = Course::where('code', 'IFB201')->firstOrFail();
        $this->assertTrue($course->prerequisites->contains($prerequisite->id));

        $this->actingAs($admin)->get('/academic/courses')->assertOk()->assertSee('Pemrograman Web');
        $this->actingAs($admin)->get("/academic/courses/{$course->id}/edit")->assertOk();
    }

    public function test_course_prerequisite_must_use_same_prodi(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin']);
        $prodiA = $this->prodi();
        $prodiB = Prodi::create([
            'fakultas_id' => $prodiA->fakultas_id,
            'kode_prodi' => '55001',
            'nama_prodi' => 'Sistem Informasi',
            'jenjang' => 'S1',
            'akreditasi' => 'Baik',
        ]);

        $courseA = Course::create([
            'prodi_id' => $prodiA->id, 'code' => 'IFB101',
            'name' => 'Algoritma', 'sks' => 3, 'semester' => 1,
        ]);

        $this->actingAs($admin)->post('/academic/courses', [
            'prodi_id' => $prodiB->id,
            'code' => 'SIB101',
            'name' => 'Analisis Sistem',
            'sks' => 3,
            'semester' => 2,
            'prerequisite_ids' => [$courseA->id],
        ])->assertStatus(422);
    }

    public function test_admin_fakultas_only_accesses_own_prodi_courses(): void
    {
        $prodi = $this->prodi();
        $admin = User::factory()->create([
            'role' => 'admin_fakultas',
            'fakultas_id' => $prodi->fakultas_id,
        ]);
        $course = Course::create([
            'prodi_id' => $prodi->id, 'code' => 'IFB101',
            'name' => 'Algoritma', 'sks' => 3, 'semester' => 1,
        ]);

        $this->actingAs($admin)->get('/academic/courses')->assertOk()->assertSee('Algoritma');
        $this->actingAs($admin)->get("/academic/courses/{$course->id}/edit")->assertOk();
    }

    public function test_mahasiswa_cannot_access_course_management(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($student)->get('/academic/courses')->assertForbidden();
    }
}
