@extends('layouts.siakad')
@section('title', 'Edit Fakultas')
@section('content')
    @if($errors->any())
        <div style="background:#fee2e2;color:#dc2626;padding:12px 16px;border-radius:10px;margin-bottom:16px;">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <div class="box-card" style="max-width:520px;">
        <form method="POST" action="{{ route('master.fakultas.update', $fakultas->id) }}" style="display:grid;gap:12px;">
            @csrf @method('PUT')
            <label>Kode Fakultas
                <input type="text" name="kode_fakultas" value="{{ old('kode_fakultas', $fakultas->kode_fakultas) }}" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
            </label>
            <label>Nama Fakultas
                <input type="text" name="nama_fakultas" value="{{ old('nama_fakultas', $fakultas->nama_fakultas) }}" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
            </label>
            <label>Nama Dekan
                <input type="text" name="dekan" value="{{ old('dekan', $fakultas->dekan) }}" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
            </label>
            <button type="submit" style="padding:10px;background:#1e3a8a;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;">Simpan Perubahan</button>
            <a href="{{ route('master.fakultas') }}" style="text-align:center;color:#64748b;">Batal</a>
        </form>
    </div>
@endsection
