<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AcademicPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AcademicPeriodController extends Controller
{
    public function index()
    {
        $periods = AcademicPeriod::latest('start_date')->paginate(10);
        return view('superadmin.academic-periods', compact('periods'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePeriod($request);
        $data['is_active'] = $request->boolean('is_active');

        DB::transaction(function () use ($data) {
            if ($data['is_active']) {
                AcademicPeriod::where('is_active', true)->update(['is_active' => false]);
            }
            AcademicPeriod::create($data);
        });

        return back()->with('success', 'Periode akademik berhasil ditambahkan.');
    }

    public function activate(AcademicPeriod $period)
    {
        DB::transaction(function () use ($period) {
            AcademicPeriod::where('is_active', true)->update(['is_active' => false]);
            $period->update(['is_active' => true]);
        });

        return back()->with('success', "Periode {$period->name} - {$period->semester} sekarang aktif.");
    }

    public function destroy(AcademicPeriod $period)
    {
        $period->delete();
        return back()->with('success', 'Periode akademik berhasil dihapus.');
    }

    private function validatePeriod(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:20', 'regex:/^\d{4}\/\d{4}$/'],
            'semester' => ['required', Rule::in(['Ganjil', 'Genap'])],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'krs_start_date' => ['required', 'date', 'before_or_equal:end_date'],
            'krs_end_date' => ['required', 'date', 'after_or_equal:krs_start_date', 'before_or_equal:end_date'],
        ], [
            'name.regex' => 'Format Tahun Akademik harus 2026/2027.',
        ]);
    }
}
