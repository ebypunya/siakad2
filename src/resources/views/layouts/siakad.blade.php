<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — SIAKAD</title>
    <link rel="stylesheet" href="{{ asset('css/siakad.css') }}">
</head>
<body>
    @php
        $user = Auth::user();
        $role = $user->role ?? 'mahasiswa';
        $roleLabels = [
            'superadmin' => 'Superadmin',
            'admin_fakultas' => 'Admin ' . ($user->fakultas->kode_fakultas ?? 'Fakultas'),
            'admin_keuangan' => 'Admin Keuangan',
            'dosen' => 'Dosen',
            'mahasiswa' => 'Mahasiswa',
        ];
        $roleLabel = $roleLabels[$role] ?? ucfirst($role);
        $activePeriod = \App\Models\AcademicPeriod::where('is_active', true)->first();
    @endphp

    <div id="sidebarOverlay" class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <aside id="sidebarMenu" class="sidebar">
        <div class="brand">
            <div class="brand-left">
                <div class="brand-logo">S</div>
                <div class="brand-text"><h2>SIAKAD</h2><span>Academic Management</span></div>
            </div>
            <button type="button" class="btn-close-menu" onclick="toggleSidebar()">✕</button>
        </div>

        <nav class="menu">
            <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard Panel</a>

                        @if($role === 'superadmin')
                <div class="menu-label">Master Data</div>
                <a href="{{ route('master.fakultas') }}" class="menu-item {{ request()->routeIs('master.fakultas') ? 'active' : '' }}">Fakultas</a>
                <a href="{{ route('master.prodi') }}" class="menu-item {{ request()->routeIs('master.prodi') ? 'active' : '' }}">Program Studi</a>
                <a href="{{ route('academic.periods') }}" class="menu-item {{ request()->routeIs('academic.periods') ? 'active' : '' }}">Tahun & Periode Akademik</a>
                <a href="{{ route('master.users') }}" class="menu-item {{ request()->routeIs('master.users') ? 'active' : '' }}">User Management</a>
                <a href="{{ route('academic.courses') }}" class="menu-item {{ request()->routeIs('academic.courses') ? 'active' : '' }}">Mata Kuliah</a>
                <div class="menu-label">Manajemen</div>
                <a href="#" class="menu-item">Data Mahasiswa</a>
                <a href="#" class="menu-item">Data Dosen</a>
            @elseif($role === 'admin_fakultas')
                <div class="menu-label">Master Fakultas</div>
                <a href="#" class="menu-item">Program Studi</a>
                <a href="{{ route('academic.courses') }}" class="menu-item {{ request()->routeIs('academic.courses') ? 'active' : '' }}">Mata Kuliah</a>
                <a href="#" class="menu-item">Kelas & Jadwal</a>
                <div class="menu-label">SDM Fakultas</div>
                <a href="#" class="menu-item">Data Mahasiswa</a>
                <a href="#" class="menu-item">Data Dosen</a>
            @elseif($role === 'admin_keuangan')
                <div class="menu-label">Keuangan</div>
                <a href="#" class="menu-item">Tarif UKT & SPP</a>
                <a href="#" class="menu-item">Tagihan Semester</a>
                <a href="#" class="menu-item">Validasi Pembayaran</a>
                <a href="#" class="menu-item">Dispensasi KRS</a>
            @elseif($role === 'dosen')
                <div class="menu-label">Perkuliahan</div>
                <a href="#" class="menu-item">Jadwal Mengajar</a>
                <a href="#" class="menu-item">Presensi Kelas</a>
                <a href="{{ route('academic.grades') }}" class="menu-item {{ request()->routeIs('academic.grades') ? 'active' : '' }}">Input Nilai (KHS)</a>
                <a href="#" class="menu-item">Perwalian KRS</a>
            @else
                <div class="menu-label">Akademik</div>
                <a href="#" class="menu-item">Tagihan & Pembayaran</a>
                <a href="#" class="menu-item">KRS Online</a>
                <a href="#" class="menu-item">Jadwal Kuliah</a>
                <a href="{{ route('academic.khs') }}" class="menu-item {{ request()->routeIs('academic.khs') ? 'active' : '' }}">Kartu Hasil Studi (KHS)</a>
            @endif

            <div class="menu-label">Pengaturan</div>
            <a href="{{ route('profile.edit') }}" class="menu-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}">Profil & Sandi</a>
        </nav>

        <div class="sidebar-foot">
            <div class="user-mini">
                <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <div class="user-mini-info">
                    <h4>{{ $user->name }}</h4>
                    <span>{{ $roleLabel }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-exit">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div class="top-left">
                <button type="button" class="btn-hamburger" onclick="toggleSidebar()" aria-label="Buka Menu">☰</button>
                <div class="page-title">@yield('title', 'Dashboard')</div>
            </div>
            <div class="top-right">
                <div class="clock-box">
                    <span class="clock-dot"></span>
                    <span id="liveClock">00:00:00</span> WIB
                </div>
                <span class="ta-pill">TA 2026/2027 • Ganjil</span>
                <div class="top-user">
                    <span class="name">{{ $user->name }}</span>
                    <span class="date">{{ now()->format('d M Y') }}</span>
                </div>
            </div>
        </header>

        <main class="content">
            @yield('content')
        </main>

        <footer class="main-footer">
            <span>&copy; {{ date('Y') }} <b>SIAKAD Terpadu</b> — Sistem Informasi Akademik</span>
            <span>Developed by <b>Febri | DeV477</b></span>
        </footer>
    </div>

    <div id="toastBox" class="toast-notif"></div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebarMenu').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }

        function updateClock() {
            const now = new Date();
            const jam = String(now.getHours()).padStart(2, '0');
            const menit = String(now.getMinutes()).padStart(2, '0');
            const detik = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('liveClock').textContent = `${jam}:${menit}:${detik}`;
        }
        setInterval(updateClock, 1000);
        updateClock();

        function showToast(pesan) {
            const toast = document.getElementById('toastBox');
            toast.textContent = pesan;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 2800);
        }

                // Efek gerak menu saat disentuh di layar HP
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('touchstart', () => item.classList.add('touch-hover'), { passive: true });
            item.addEventListener('touchend', () => setTimeout(() => item.classList.remove('touch-hover'), 220));
        });

    </script>
</body>
</html>
