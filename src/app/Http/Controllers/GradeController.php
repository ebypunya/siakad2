<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AcademicPeriod;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Validation\Rule;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $periods = AcademicPeriod::orderByDesc('start_date')->get();
        $students = User::where('role', 'mahasiswa')->orderBy('name')->get();
        $periodId = $request->integer('academic_period_id') ?: ($periods->firstWhere('is_active', true)?->id);

        $grades = Grade::with(['student', 'academicPeriod'])
            ->when($periodId, fn ($query) => $query->where('academic_period_id', $periodId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('academic.grades', compact('periods', 'students', 'grades', 'periodId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'academic_period_id' => ['required', 'exists:academic_periods,id'],
            'student_id' => ['required', 'exists:users,id'],
            'course_name' => ['required', 'string', 'max:255'],
            'sks' => ['required', 'integer', 'between:1,8'],
            'letter_grade' => ['required', Rule::in(['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'D', 'E'])],
            'score' => ['nullable', 'numeric', 'between:0,100'],
        ]);

        abort_unless(User::whereKey($data['student_id'])->where('role', 'mahasiswa')->exists(), 422, 'Mahasiswa tidak valid.');

        $data['grade_point'] = $this->gradePoint($data['letter_grade']);

        Grade::updateOrCreate(
            [
                'academic_period_id' => $data['academic_period_id'],
                'student_id' => $data['student_id'],
                'course_name' => $data['course_name'],
            ],
            $data,
        );

        return back()->with('success', 'Nilai mahasiswa berhasil disimpan.');
    }

    public function khs()
    {
        $grades = Grade::with('academicPeriod')
            ->where('student_id', auth()->id())
            ->latest('id')
            ->get();

        $periods = $grades->groupBy('academic_period_id');
        return view('academic.khs', compact('grades', 'periods'));
    }

    private function gradePoint(string $grade): float
    {
        return match ($grade) {
            'A' => 4.00,
            'A-' => 3.70,
            'B+' => 3.30,
            'B' => 3.00,
            'B-' => 2.70,
            'C+' => 2.30,
            'C' => 2.00,
            'D' => 1.00,
            default => 0.00,
        };
    }
}
