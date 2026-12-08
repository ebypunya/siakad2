@extends('layouts.siakad')
@section('title', 'Edit Program Studi')
@section('content')
    @if($errors->any())
        <div style="background:#fee2e2;color:#dc2626;padding:12px 16px;border-radius:10px;margin-bottom:16px;">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <div class="box-card" style="max-width:520px;">
        <form method="POST" action="{{ route('master.prodi.update', $prodi->id) }}" style="display:grid;gap:12px;">
            @csrf @method('PUT')
            <label>Fakultas
                <select name="fakultas_id" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;">
                    @foreach($fakultas as $f)
                        <option value="{{ $f->id }}" @selected(old('fakultas_id', $prodi->fakultas_id) == $f->id)>{{ $f->nama_fakultas }}</option>
                    @endforeach
                </select>
            </label>
            <label>Kode Prodi
                <input type="text" name="kode_prodi" value="{{ old('kode_prodi', $prodi->kode_prodi) }}" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
            </label>
            <label>Nama Prodi
                <input type="text" name="nama_prodi" value="{{ old('nama_prodi', $prodi->nama_prodi) }}" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
            </label>
            <label>Jenjang
                <select name="jenjang" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;">
                    @foreach(['D3', 'D4', 'S1', 'S2'] as $jenjang)
                        <option value="{{ $jenjang }}" @selected(old('jenjang', $prodi->jenjang) === $jenjang)>{{ $jenjang }}</option>
                    @endforeach
                </select>
            </label>
            <label>Akreditasi
                <select name="akreditasi" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;">
                    @foreach(['Unggul', 'Baik Sekali', 'Baik'] as $akreditasi)
                        <option value="{{ $akreditasi }}" @selected(old('akreditasi', $prodi->akreditasi) === $akreditasi)>{{ $akreditasi }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" style="padding:10px;background:#1e3a8a;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;">Simpan Perubahan</button>
            <a href="{{ route('master.prodi') }}" style="text-align:center;color:#64748b;">Batal</a>
        </form>
    </div>
@endsection
