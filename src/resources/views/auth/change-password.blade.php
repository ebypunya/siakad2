<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ganti Kata Sandi — SIAKAD</title>
    <link rel="stylesheet" href="{{ asset('css/siakad.css') }}">
</head>
<body style="align-items:center;justify-content:center;padding:16px;">
    <div class="box-card" style="width:100%;max-width:420px;">
        <div class="box-head"><h3>Ganti Kata Sandi</h3></div>
        <p style="margin-bottom:14px;color:#64748b;">Demi keamanan, ganti kata sandi sementara Anda sebelum melanjutkan.</p>

        @if($errors->updatePassword->any())
            <div style="background:#fee2e2;color:#dc2626;padding:10px 12px;border-radius:8px;margin-bottom:14px;">
                @foreach($errors->updatePassword->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" style="display:grid;gap:12px;">
            @csrf
            @method('PUT')
            <label>Kata sandi saat ini
                <input type="password" name="current_password" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
            </label>
            <label>Kata sandi baru (minimal 8 karakter)
                <input type="password" name="password" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
            </label>
            <label>Ulangi kata sandi baru
                <input type="password" name="password_confirmation" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;">
            </label>
            <button type="submit" style="padding:10px;background:#1e3a8a;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;">Simpan</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" style="margin-top:12px;">
            @csrf
            <button type="submit" class="btn-exit">Keluar</button>
        </form>
    </div>
</body>
</html>
