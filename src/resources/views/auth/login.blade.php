<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — SIAKAD Terpadu</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, -apple-system, sans-serif; }
        body { min-height: 100vh; background: #0f172a; display: flex; align-items: center; justify-content: center; padding: 24px 16px; overflow-x: hidden; position: relative; }
        .glow { position: absolute; width: 380px; height: 380px; border-radius: 50%; filter: blur(85px); pointer-events: none; z-index: 0; }
        .g1 { background: rgba(37, 99, 235, 0.35); top: -80px; left: -80px; animation: floatA 8s ease-in-out infinite; }
        .g2 { background: rgba(99, 102, 241, 0.3); bottom: -80px; right: -80px; animation: floatB 10s ease-in-out infinite; }
        @keyframes floatA { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(35px, 25px); } }
        @keyframes floatB { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(-35px, -25px); } }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .card { position: relative; z-index: 1; width: 100%; max-width: 430px; background: #ffffff; border-radius: 22px; padding: 32px 28px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); animation: fadeUp 0.5s ease-out forwards; }
        .head { text-align: center; margin-bottom: 22px; }
        .logo { width: 50px; height: 50px; margin: 0 auto 10px; border-radius: 14px; background: linear-gradient(135deg, #2563eb, #4f46e5); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 21px; box-shadow: 0 8px 18px rgba(37, 99, 235, 0.3); transition: transform 0.3s; }
        .logo:hover { transform: scale(1.08) rotate(-4deg); }
        .head h1 { font-size: 20px; color: #0f172a; font-weight: 700; }
        .head p { font-size: 13px; color: #64748b; margin-top: 3px; }
        .alert { padding: 10px 12px; border-radius: 10px; font-size: 12px; margin-bottom: 14px; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .group { margin-bottom: 14px; }
        .label-box { display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 12px; font-weight: 600; color: #334155; }
        .label-box a { color: #2563eb; text-decoration: none; font-weight: 500; }
        .pwd-wrap { position: relative; }
        input[type="email"], input[type="password"], input[type="text"] { width: 100%; padding: 10px 14px; font-size: 14px; background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 10px; outline: none; transition: 0.2s; }
        input:focus { background: #fff; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12); }
        .eye-btn { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #64748b; cursor: pointer; font-size: 12px; font-weight: 600; }
        .rem { display: flex; align-items: center; gap: 8px; margin-bottom: 16px; font-size: 12px; color: #475569; }
        .btn { width: 100%; padding: 11px; border: none; border-radius: 10px; background: linear-gradient(135deg, #2563eb, #4f46e5); color: #fff; font-size: 14px; font-weight: 600; cursor: pointer; box-shadow: 0 8px 18px rgba(37, 99, 235, 0.25); transition: 0.2s; }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 10px 22px rgba(37, 99, 235, 0.35); }
        .demo-box { margin-top: 18px; padding: 12px 14px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; font-size: 11.5px; color: #475569; }
        .demo-title { font-weight: 700; color: #1e293b; margin-bottom: 7px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.4px; }
        .demo-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; gap: 8px; }
        .demo-row code { background: #e2e8f0; color: #0f172a; padding: 1px 6px; border-radius: 5px; font-family: monospace; font-size: 11px; user-select: all; }
        .foot { text-align: center; margin-top: 18px; font-size: 12px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="glow g1"></div>
    <div class="glow g2"></div>

    <div class="card">
        <div class="head">
            <div class="logo">S</div>
            <h1>SIAKAD Portal</h1>
            <p>Sistem Informasi Akademik Terpadu</p>
        </div>

        @if ($errors->any())
            <div class="alert">Email atau kata sandi tidak sesuai.</div>
        @endif

        <form id="fLogin" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="group">
                <div class="label-box"><label for="email">Email Akademik</label></div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@siakad.ac.id">
            </div>

            <div class="group">
                <div class="label-box">
                    <label for="password">Kata Sandi</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Lupa sandi?</a>
                    @endif
                </div>
                <div class="pwd-wrap">
                    <input id="password" type="password" name="password" required placeholder="••••••••" style="padding-right: 52px;">
                    <button type="button" class="eye-btn" onclick="togglePwd()" id="eyeTxt">Lihat</button>
                </div>
            </div>

            <div class="rem">
                <input id="remember_me" type="checkbox" name="remember">
                <label for="remember_me">Ingat sesi saya</label>
            </div>

            <button id="btnSubmit" type="submit" class="btn">Masuk Sekarang</button>
        </form>

        <div class="demo-box">
            <div class="demo-title">Info Akun Demo (Semua Role)</div>
            <div class="demo-row">
                <span>Superadmin (BAAK):</span>
                <code>superadmin@siakad.ac.id</code>
            </div>
            <div class="demo-row">
                <span>Admin Fakultas (FTI):</span>
                <code>admin.fti@siakad.ac.id</code>
            </div>
            <div class="demo-row">
                <span>Admin Keuangan:</span>
                <code>keuangan@siakad.ac.id</code>
            </div>
            <div class="demo-row">
                <span>Dosen:</span>
                <code>dosen@siakad.ac.id</code>
            </div>
            <div class="demo-row">
                <span>Mahasiswa:</span>
                <code>mahasiswa@siakad.ac.id</code>
            </div>
            <div class="demo-row" style="margin-top: 6px; padding-top: 6px; border-top: 1px solid #e2e8f0;">
                <span><b>Password Semua Akun:</b></span>
                <code>password123</code>
            </div>
        </div>

        <div class="foot">&copy; {{ date('Y') }} SIAKAD Akademik • Febri | DeV477</div>
    </div>

    <script>
        function togglePwd() {
            const p = document.getElementById('password');
            const t = document.getElementById('eyeTxt');
            if (p.type === 'password') { p.type = 'text'; t.textContent = 'Tutup'; }
            else { p.type = 'password'; t.textContent = 'Lihat'; }
        }
        document.getElementById('fLogin').addEventListener('submit', function() {
            const b = document.getElementById('btnSubmit');
            b.textContent = 'Memverifikasi...';
            b.style.opacity = '0.75';
        });
    </script>
</body>
</html>
