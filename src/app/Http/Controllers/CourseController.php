<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Prodi;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $prodis = $this->accessibleProdis();

        $courses = Course::with(['prodi.fakultas', 'prerequisites'])
            ->whereIn('prodi_id', $prodis->modelKeys())
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->whereLike('code', "%{$q}%")
                ->orWhereLike('name', "%{$q}%")
                ->orWhereHas('prodi', fn ($p) => $p->whereLike('nama_prodi', "%{$q}%"))))
            ->latest()->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('academic.courses', compact('courses', 'prodis', 'q'));
    }

    public function store(Request $request)
    {
        $data = $this->validateCourse($request);
        $prerequisites = $data['prerequisite_ids'] ?? [];
        unset($data['prerequisite_ids']);

        $course = Course::create($data);
        $course->prerequisites()->sync($prerequisites);

        return back()->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(Course $course)
    {
        abort_unless($this->canAccessCourse($course), 404);

        $prodis = $this->accessibleProdis();
        $prerequisites = Course::where('prodi_id', $course->prodi_id)
            ->whereKeyNot($course->id)
            ->orderBy('semester')
            ->orderBy('name')
            ->get();

        return view('academic.courses-edit', compact('course', 'prodis', 'prerequisites'));
    }

    public function update(Request $request, Course $course)
    {
        abort_unless($this->canAccessCourse($course), 404);

        $data = $this->validateCourse($request, $course);
        $prerequisites = $data['prerequisite_ids'] ?? [];
        unset($data['prerequisite_ids']);

        $course->update($data);
        $course->prerequisites()->sync($prerequisites);

        return redirect()->route('academic.courses')->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        abort_unless($this->canAccessCourse($course), 404);

        $course->delete();
        return back()->with('success', 'Mata kuliah berhasil dihapus.');
    }

    private function validateCourse(Request $request, ?Course $course = null): array
    {
        $prodis = $this->accessibleProdis();

        $data = $request->validate([
            'prodi_id' => ['required', Rule::in($prodis->modelKeys())],
            'code' => ['required', 'string', 'max:20', Rule::unique('courses', 'code')->ignore($course?->id)],
            'name' => ['required', 'string', 'max:255'],
            'sks' => ['required', 'integer', 'between:1,8'],
            'semester' => ['required', 'integer', 'between:1,14'],
            'prerequisite_ids' => ['nullable', 'array'],
            'prerequisite_ids.*' => ['integer', 'exists:courses,id'],
        ]);

        if (!empty($data['prerequisite_ids'])) {
            $invalid = Course::whereIn('id', $data['prerequisite_ids'])
                ->where('prodi_id', '!=', $data['prodi_id'])
                ->exists();

            if ($invalid || ($course && in_array($course->id, $data['prerequisite_ids'], true))) {
                abort(422, 'Prasyarat harus mata kuliah lain dalam Program Studi yang sama.');
            }
        }

        return $data;
    }

    private function accessibleProdis()
    {
        $user = auth()->user();

        if ($user->role === 'admin_fakultas') {
            return Prodi::where('fakultas_id', $user->fakultas_id)->orderBy('nama_prodi')->get();
        }

        return Prodi::orderBy('nama_prodi')->get();
    }

    private function canAccessCourse(Course $course): bool
    {
        $user = auth()->user();

        if ($user->role === 'superadmin') {
            return true;
        }

        return $user->role === 'admin_fakultas'
            && $course->prodi?->fakultas_id === $user->fakultas_id;
    }
}
