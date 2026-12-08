<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_manage_academic_period(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin']);

        $this->actingAs($admin)->post('/academic/periods', [
            'name' => '2026/2027',
            'semester' => 'Ganjil',
            'start_date' => '2026-09-01',
            'end_date' => '2027-01-31',
            'krs_start_date' => '2026-08-10',
            'krs_end_date' => '2026-08-20',
            'is_active' => '1',
        ])->assertSessionHasNoErrors();

        $period = AcademicPeriod::firstOrFail();
        $this->assertTrue($period->is_active);
        $this->assertSame('2026/2027', $period->name);
    }

    public function test_only_one_academic_period_can_be_active(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin']);
        $first = AcademicPeriod::create([
            'name' => '2025/2026', 'semester' => 'Genap',
            'start_date' => '2026-02-01', 'end_date' => '2026-07-31',
            'krs_start_date' => '2026-01-10', 'krs_end_date' => '2026-01-20',
            'is_active' => true,
        ]);
        $second = AcademicPeriod::create([
            'name' => '2026/2027', 'semester' => 'Ganjil',
            'start_date' => '2026-09-01', 'end_date' => '2027-01-31',
            'krs_start_date' => '2026-08-10', 'krs_end_date' => '2026-08-20',
            'is_active' => false,
        ]);

        $this->actingAs($admin)->patch("/academic/periods/{$second->id}/activate")->assertSessionHasNoErrors();

        $this->assertFalse((bool) $first->refresh()->is_active);
        $this->assertTrue((bool) $second->refresh()->is_active);
    }

    public function test_dosen_can_input_grade_and_student_can_view_khs(): void
    {
        $dosen = User::factory()->create(['role' => 'dosen']);
        $student = User::factory()->create(['role' => 'mahasiswa', 'nim_nip' => 'MHS001']);
        $period = AcademicPeriod::create([
            'name' => '2026/2027', 'semester' => 'Ganjil',
            'start_date' => '2026-09-01', 'end_date' => '2027-01-31',
            'krs_start_date' => '2026-08-10', 'krs_end_date' => '2026-08-20',
            'is_active' => true,
        ]);

        $this->actingAs($dosen)->post('/academic/grades', [
            'academic_period_id' => $period->id,
            'student_id' => $student->id,
            'course_name' => 'Pemrograman Web',
            'sks' => 3,
            'letter_grade' => 'A',
            'score' => 92,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('grades', [
            'student_id' => $student->id,
            'course_name' => 'Pemrograman Web',
            'letter_grade' => 'A',
        ]);

        $this->actingAs($student)->get('/academic/khs')
            ->assertOk()
            ->assertSee('Pemrograman Web');
    }

    public function test_mahasiswa_cannot_input_grade(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($student)->get('/academic/grades')->assertForbidden();
    }
}
