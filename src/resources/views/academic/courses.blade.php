@extends('layouts.siakad')
@section('title', 'Data Mata Kuliah')
@section('content')
    @include('superadmin.partials.alerts')

    <div class="box-card" style="margin-bottom:18px;">
        <div class="box-head"><h3>Tambah Mata Kuliah</h3></div>
        <form method="POST" action="{{ route('academic.courses.store') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;align-items:end;">
            @csrf
            <div>
                <label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Program Studi</label>
                <select id="courseProdi" name="prodi_id" required style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;">
                    <option value="">-- Pilih Prodi --</option>
                    @foreach($prodis as $prodi)<option value="{{ $prodi->id }}" @selected(old('prodi_id') == $prodi->id)>{{ $prodi->kode_prodi }} - {{ $prodi->nama_prodi }}</option>@endforeach
                </select>
            </div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Kode Mata Kuliah</label><input name="code" value="{{ old('code') }}" required maxlength="20" placeholder="IFB001" style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Nama Mata Kuliah</label><input name="name" value="{{ old('name') }}" required maxlength="255" placeholder="Pemrograman Web" style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">SKS</label><input type="number" name="sks" value="{{ old('sks', 3) }}" min="1" max="8" required style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Semester</label><select name="semester" required style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;">@for($semester = 1; $semester <= 14; $semester++)<option value="{{ $semester }}" @selected(old('semester', 1) == $semester)>Semester {{ $semester }}</option>@endfor</select></div>
            <div style="grid-column:1/-1">
                <label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Prasyarat</label>
                <select name="prerequisite_ids[]" multiple size="5" style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:8px;">
                    @foreach($prodis as $prodi)
                        @foreach($prodi->courses()->orderBy('semester')->orderBy('name')->get() as $course)
                            <option value="{{ $course->id }}" data-prodi="{{ $prodi->id }}" @selected(is_array(old('prerequisite_ids')) && in_array($course->id, old('prerequisite_ids')))>{{ $course->code }} - {{ $course->name }} (Sem. {{ $course->semester }})</option>
                        @endforeach
                    @endforeach
                </select>
                <small style="color:#64748b;">Gunakan Ctrl/Cmd untuk memilih lebih dari satu mata kuliah.</small>
            </div>
            <div><button type="submit" style="width:100%;padding:10px;background:#1e3a8a;color:#fff;border:none;border-radius:8px;font-weight:600;">Simpan Mata Kuliah</button></div>
        </form>
    </div>

    <div class="box-card" style="overflow-x:auto;">
        <div class="box-head"><h3>Daftar Mata Kuliah</h3></div>
        @include('superadmin.partials.search', ['placeholder' => 'Cari kode, mata kuliah, atau prodi...'])
        <table style="width:100%;border-collapse:collapse;text-align:left;">
            <thead><tr style="border-bottom:1px solid #e2e8f0;color:#64748b;font-size:12px;"><th style="padding:10px;">Kode</th><th style="padding:10px;">Mata Kuliah</th><th style="padding:10px;">Prodi</th><th style="padding:10px;">SKS</th><th style="padding:10px;">Semester</th><th style="padding:10px;">Prasyarat</th><th style="padding:10px;">Aksi</th></tr></thead>
            <tbody>
            @forelse($courses as $course)
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:11px;"><b>{{ $course->code }}</b></td>
                    <td style="padding:11px;">{{ $course->name }}</td>
                    <td style="padding:11px;">{{ $course->prodi->kode_prodi }} - {{ $course->prodi->nama_prodi }}</td>
                    <td style="padding:11px;">{{ $course->sks }}</td>
                    <td style="padding:11px;">{{ $course->semester }}</td>
                    <td style="padding:11px;">{{ $course->prerequisites->isEmpty() ? '-' : $course->prerequisites->pluck('name')->join(', ') }}</td>
                    <td style="padding:11px;">
                        <a href="{{ route('academic.courses.edit', $course) }}" style="color:#1d4ed8;font-weight:600;">Edit</a>
                        <form method="POST" action="{{ route('academic.courses.destroy', $course) }}" onsubmit="return confirm('Hapus mata kuliah ini?')">@csrf @method('DELETE')<button type="submit" style="background:#fee2e2;color:#dc2626;border:none;padding:5px 10px;border-radius:6px;font-size:12px;font-weight:600;">Hapus</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" style="padding:16px;text-align:center;color:#64748b;">Belum ada mata kuliah.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $courses->links('superadmin.partials.pagination') }}
    </div>

    <script>
        const prodiSelect = document.getElementById('courseProdi');
        const prerequisiteSelect = document.querySelector('select[name="prerequisite_ids[]"]');
        function filterPrerequisites() {
            const prodiId = prodiSelect.value;
            prerequisiteSelect.querySelectorAll('option').forEach(option => {
                option.hidden = prodiId === '' || option.dataset.prodi !== prodiId;
                if (option.hidden) option.selected = false;
            });
        }
        prodiSelect.addEventListener('change', filterPrerequisites);
        filterPrerequisites();
    </script>
@endsection
