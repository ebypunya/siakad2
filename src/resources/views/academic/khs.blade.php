@extends('layouts.siakad')
@section('title', 'Kartu Hasil Studi')
@section('content')
    @include('superadmin.partials.alerts')

    @forelse($periods as $periodId => $periodGrades)
        @php($period = $periodGrades->first()->academicPeriod)
        @php($totalSks = $periodGrades->sum('sks'))
        @php($ips = $totalSks > 0 ? $periodGrades->sum(fn ($grade) => $grade->sks * $grade->grade_point) / $totalSks : 0)
        <div class="box-card" style="margin-bottom:18px;overflow-x:auto;">
            <div class="box-head"><h3>{{ $period->name }} - {{ $period->semester }}</h3><span class="stat-badge bg-blue">IPS {{ number_format($ips, 2) }}</span></div>
            <table style="width:100%;border-collapse:collapse;">
                <thead><tr style="text-align:left;color:#64748b;font-size:12px;"><th>Mata Kuliah</th><th>SKS</th><th>Nilai Angka</th><th>Nilai Huruf</th><th>Bobot</th></tr></thead>
                <tbody>
                @foreach($periodGrades as $grade)
                    <tr style="border-top:1px solid #f1f5f9;"><td style="padding:12px;">{{ $grade->course_name }}</td><td>{{ $grade->sks }}</td><td>{{ $grade->score ?? '-' }}</td><td><b>{{ $grade->letter_grade }}</b></td><td>{{ number_format($grade->grade_point, 2) }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @empty
        <div class="box-card" style="padding:30px;text-align:center;color:#64748b;">Belum ada nilai yang diterbitkan.</div>
    @endforelse
@endsection
