@extends('layouts.siakad')
@section('title', 'Tahun & Periode Akademik')
@section('content')
    @include('superadmin.partials.alerts')

    <div class="box-card" style="margin-bottom:18px;">
        <div class="box-head"><h3>Tambah Periode Akademik</h3></div>
        <form method="POST" action="{{ route('academic.periods.store') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
            @csrf
            <div><label>Tahun Akademik</label><input name="name" value="{{ old('name') }}" placeholder="2026/2027" required style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label>Semester</label><select name="semester" required style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"><option value="Ganjil">Ganjil</option><option value="Genap">Genap</option></select></div>
            <div><label>Mulai Semester</label><input type="date" name="start_date" value="{{ old('start_date') }}" required style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label>Selesai Semester</label><input type="date" name="end_date" value="{{ old('end_date') }}" required style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label>Buka KRS</label><input type="date" name="krs_start_date" value="{{ old('krs_start_date') }}" required style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label>Tutup KRS</label><input type="date" name="krs_end_date" value="{{ old('krs_end_date') }}" required style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <label style="display:flex;align-items:center;gap:8px;"><input type="checkbox" name="is_active" value="1"> Jadikan semester aktif</label>
            <button type="submit" style="padding:10px;background:#1e3a8a;color:#fff;border:none;border-radius:8px;font-weight:600;">Simpan Periode</button>
        </form>
    </div>

    <div class="box-card" style="overflow-x:auto;">
        <div class="box-head"><h3>Daftar Periode Akademik</h3></div>
        <table style="width:100%;border-collapse:collapse;">
            <thead><tr style="text-align:left;color:#64748b;font-size:12px;"><th>Periode</th><th>Semester</th><th>Periode KRS</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($periods as $period)
                <tr style="border-top:1px solid #f1f5f9;">
                    <td style="padding:12px;"><b>{{ $period->name }}</b><br><span style="color:#64748b;font-size:12px;">{{ $period->start_date->format('d/m/Y') }} - {{ $period->end_date->format('d/m/Y') }}</span></td>
                    <td style="padding:12px;">{{ $period->semester }}</td>
                    <td style="padding:12px;">{{ $period->krs_start_date->format('d/m/Y') }} - {{ $period->krs_end_date->format('d/m/Y') }}</td>
                    <td style="padding:12px;">{!! $period->is_active ? '<span class="stat-badge bg-green">Aktif</span>' : '<span class="stat-badge" style="background:#e2e8f0;color:#475569;">Tidak Aktif</span>' !!}</td>
                    <td style="padding:12px;display:flex;gap:8px;">
                        @if(!$period->is_active)
                            <form method="POST" action="{{ route('academic.periods.activate', $period) }}">@csrf @method('PATCH')<button class="quick-btn" style="padding:7px 10px;">Aktifkan</button></form>
                        @endif
                        <form method="POST" action="{{ route('academic.periods.destroy', $period) }}" onsubmit="return confirm('Hapus periode ini beserta nilai terkait?')">@csrf @method('DELETE')<button style="padding:7px 10px;border:0;border-radius:8px;background:#fee2e2;color:#dc2626;">Hapus</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="padding:16px;text-align:center;color:#64748b;">Belum ada periode akademik.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $periods->links('superadmin.partials.pagination') }}
    </div>
@endsection
