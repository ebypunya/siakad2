@extends('layouts.siakad')
@section('title', 'Edit Mata Kuliah')
@section('content')
    @include('superadmin.partials.alerts')

    <div class="box-card">
        <div class="box-head"><h3>Edit Mata Kuliah</h3></div>
        <form method="POST" action="{{ route('academic.courses.update', $course) }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
            @csrf @method('PUT')
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Program Studi</label><select name="prodi_id" required style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;">@foreach($prodis as $prodi)<option value="{{ $prodi->id }}" @selected(old('prodi_id', $course->prodi_id) == $prodi->id)>{{ $prodi->kode_prodi }} - {{ $prodi->nama_prodi }}</option>@endforeach</select></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Kode Mata Kuliah</label><input name="code" value="{{ old('code', $course->code) }}" required maxlength="20" style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Nama Mata Kuliah</label><input name="name" value="{{ old('name', $course->name) }}" required maxlength="255" style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">SKS</label><input type="number" name="sks" value="{{ old('sks', $course->sks) }}" min="1" max="8" required style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Semester</label><select name="semester" required style="width:100%;padding:9px;border:1px solid #cbd5e1;border-radius:8px;">@for($semester = 1; $semester <= 14; $semester++)<option value="{{ $semester }}" @selected(old('semester', $course->semester) == $semester)>Semester {{ $semester }}</option>@endfor</select></div>
            <div style="grid-column:1/-1"><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Prasyarat</label><select name="prerequisite_ids[]" multiple size="5" style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:8px;">@foreach($prerequisites as $prerequisite)<option value="{{ $prerequisite->id }}" @selected($course->prerequisites->contains($prerequisite->id))>{{ $prerequisite->code }} - {{ $prerequisite->name }} (Sem. {{ $prerequisite->semester }})</option>@endforeach</select></div>
            <div><button type="submit" style="padding:10px 18px;background:#1e3a8a;color:#fff;border:none;border-radius:8px;font-weight:600;">Simpan Perubahan</button></div>
        </form>
    </div>
@endsection
