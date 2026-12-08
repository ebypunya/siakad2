@extends('layouts.siakad')
@section('title', 'Edit Akun Admin')
@section('content')
    @if($errors->any())
        <div style="background:#fee2e2;color:#dc2626;padding:12px 16px;border-radius:10px;margin-bottom:16px;">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <div class="box-card" style="max-width:520px;">
        <form method="POST" action="{{ route('master.users.update', $user->id) }}" style="display:grid;gap:12px;">
            @csrf @method('PUT')
            <label>ID Pegawai / NIP
                <input type="text" name="nim_nip" value="{{ old('nim_nip', $user->nim_nip) }}" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
            </label>
            <label>Nama Lengkap
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
            </label>
            <label>Email Login
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
            </label>
            <label>Role
                <select name="role" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;">
                    @foreach(['admin_fakultas' => 'Admin Fakultas', 'admin_keuangan' => 'Admin Keuangan', 'superadmin' => 'Superadmin BAAK'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label>Unit Fakultas (wajib untuk Admin Fakultas)
                <select name="fakultas_id" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;">
                    <option value="">-- Semua / Pusat --</option>
                    @foreach($fakultas as $f)
                        <option value="{{ $f->id }}" @selected(old('fakultas_id', $user->fakultas_id) == $f->id)>{{ $f->nama_fakultas }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" style="padding:10px;background:#1e3a8a;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;">Simpan Perubahan</button>
            <a href="{{ route('master.users') }}" style="text-align:center;color:#64748b;">Batal</a>
        </form>
    </div>
@endsection
