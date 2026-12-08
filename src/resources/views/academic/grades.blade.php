@extends('layouts.siakad')
@section('title', 'Input Nilai Mahasiswa')
@section('content')
    @include('superadmin.partials.alerts')

    <div class="box-card" style="margin-bottom:18px;">
        <div class="box-head"><h3>Input / Perbarui Nilai</h3></div>
        <form method="POST" action="{{ route('academic.grades.store') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
            @csrf
            <div><label>Periode</label><select name="academic_period_id" required style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;">@foreach($periods as $period)<option value="{{ $period->id }}" {{ (int)$periodId === $period->id ? 'selected' : '' }}>{{ $period->name }} - {{ $period->semester }}</option>@endforeach</select></div>
            <div><label>Mahasiswa</label><select name="student_id" required style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"><option value="">Pilih mahasiswa</option>@foreach($students as $student)<option value="{{ $student->id }}">{{ $student->nim_nip }} - {{ $student->name }}</option>@endforeach</select></div>
            <div><label>Mata Kuliah</label><input name="course_name" value="{{ old('course_name') }}" required placeholder="Nama mata kuliah" style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label>SKS</label><input type="number" name="sks" value="{{ old('sks', 3) }}" min="1" max="8" required style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label>Nilai Huruf</label><select name="letter_grade" required style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"><option>A</option><option>A-</option><option>B+</option><option>B</option><option>B-</option><option>C+</option><option>C</option><option>D</option><option>E</option></select></div>
            <div><label>Nilai Angka</label><input type="number" name="score" value="{{ old('score') }}" min="0" max="100" step="0.01" style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <button type="submit" style="padding:10px;background:#1e3a8a;color:#fff;border:none;border-radius:8px;font-weight:600;">Simpan Nilai</button>
        </form>
    </div>

    <div class="box-card" style="overflow-x:auto;">
        <div class="box-head"><h3>Daftar Nilai</h3></div>
        <table style="width:100%;border-collapse:collapse;">
            <thead><tr style="text-align:left;color:#64748b;font-size:12px;"><th>Mahasiswa</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai</th><th>Bobot</th><th>Periode</th></tr></thead>
            <tbody>
            @forelse($grades as $grade)
                <tr style="border-top:1px solid #f1f5f9;"><td style="padding:12px;">{{ $grade->student->name }}<br><small>{{ $grade->student->nim_nip }}</small></td><td style="padding:12px;">{{ $grade->course_name }}</td><td>{{ $grade->sks }}</td><td><b>{{ $grade->letter_grade }}</b>{{ $grade->score !== null ? ' (' . $grade->score . ')' : '' }}</td><td>{{ number_format($grade->grade_point, 2) }}</td><td>{{ $grade->academicPeriod->name }} - {{ $grade->academicPeriod->semester }}</td></tr>
            @empty
                <tr><td colspan="6" style="padding:16px;text-align:center;color:#64748b;">Belum ada nilai pada periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $grades->links('superadmin.partials.pagination') }}
    </div>
@endsection
