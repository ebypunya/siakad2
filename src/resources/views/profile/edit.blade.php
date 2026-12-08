@extends('layouts.siakad')
@section('title', 'Profil & Sandi')
@section('content')
    @if(session('status') === 'profile-updated' || session('status') === 'password-updated')
        <div style="background:#dcfce7;color:#15803d;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-weight:600;">
            {{ session('status') === 'profile-updated' ? 'Profil berhasil diperbarui.' : 'Kata sandi berhasil diperbarui.' }}
        </div>
    @endif

    @if($errors->any() || $errors->updatePassword->any())
        <div style="background:#fee2e2;color:#dc2626;padding:12px 16px;border-radius:10px;margin-bottom:16px;">
            @foreach(array_merge($errors->all(), $errors->updatePassword->all()) as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;align-items:start;">
        <div class="box-card">
            <div class="box-head"><h3>Informasi Profil</h3></div>
            <form method="POST" action="{{ route('profile.update') }}" style="display:grid;gap:12px;">
                @csrf @method('PATCH')
                <label>Nama Lengkap
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </label>
                <label>Email
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </label>
                <button type="submit" style="padding:10px;background:#1e3a8a;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;">Simpan Profil</button>
            </form>
        </div>

        <div class="box-card">
            <div class="box-head"><h3>Ganti Kata Sandi</h3></div>
            <form method="POST" action="{{ route('password.update') }}" style="display:grid;gap:12px;">
                @csrf @method('PUT')
                <label>Kata sandi saat ini
                    <input type="password" name="current_password" required autocomplete="current-password" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </label>
                <label>Kata sandi baru
                    <input type="password" name="password" required autocomplete="new-password" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </label>
                <label>Ulangi kata sandi baru
                    <input type="password" name="password_confirmation" required autocomplete="new-password" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
                </label>
                <button type="submit" style="padding:10px;background:#1e3a8a;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;">Perbarui Sandi</button>
            </form>
        </div>
    </div>
@endsection
