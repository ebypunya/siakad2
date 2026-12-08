@extends('layouts.siakad')

@section('title', 'Dashboard Overview')

@section('content')
    @php
        $user = Auth::user();
        $role = $user->role ?? 'mahasiswa';
    @endphp

    <div class="hero-banner">
        <div>
            <h1>Selamat Datang, {{ $user->name }}!</h1>
            <p>ID Akademik: {{ $user->nim_nip ?? '-' }} • Portal Sistem Informasi Akademik Terpadu</p>
        </div>
        @php
            $dashboardPeriod = \App\Models\AcademicPeriod::where('is_active', true)->first();
            $krsAktif = $dashboardPeriod
                && now()->betweenIncluded($dashboardPeriod->krs_start_date, $dashboardPeriod->krs_end_date);
        @endphp
        <div class="hero-status">
            @if($dashboardPeriod)
                {{ $krsAktif ? '🟢 Periode KRS Aktif' : '🟡 Periode Akademik Aktif' }}
                • {{ $dashboardPeriod->semester }} {{ $dashboardPeriod->name }}
            @else
                🔴 Belum Ada Semester Aktif
            @endif
        </div>
    </div>

    @if($role === 'superadmin' || $role === 'admin_fakultas')
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-blue">🏛️</div><div><div class="stat-num">{{ $role === 'superadmin' ? '4' : '1' }}</div><div class="stat-title">Fakultas</div></div></div><span class="stat-badge bg-blue">Aktif</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-indigo">🎓</div><div><div class="stat-num">{{ $role === 'superadmin' ? '16' : '4' }}</div><div class="stat-title">Program Studi</div></div></div><span class="stat-badge bg-green">Terakreditasi</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-emerald">👨‍🎓</div><div><div class="stat-num">{{ $role === 'superadmin' ? '3.240' : '840' }}</div><div class="stat-title">Mahasiswa</div></div></div><span class="stat-badge bg-green">+12%</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-amber">👨‍🏫</div><div><div class="stat-num">{{ $role === 'superadmin' ? '185' : '42' }}</div><div class="stat-title">Dosen</div></div></div><span class="stat-badge bg-amber">Homebase</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-purple">📚</div><div><div class="stat-num">{{ $role === 'superadmin' ? '320' : '86' }}</div><div class="stat-title">Mata Kuliah</div></div></div><span class="stat-badge bg-blue">Kurikulum</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-cyan">🏫</div><div><div class="stat-num">{{ $role === 'superadmin' ? '142' : '38' }}</div><div class="stat-title">Kelas Kuliah</div></div></div><span class="stat-badge bg-green">Ganjil 2026</span></div>
        </div>
    @elseif($role === 'admin_keuangan')
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-emerald">✅</div><div><div class="stat-num">1.180</div><div class="stat-title">Lunas UKT</div></div></div><span class="stat-badge bg-green">83%</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-amber">⏳</div><div><div class="stat-num">240</div><div class="stat-title">Belum Lunas</div></div></div><span class="stat-badge bg-amber">Terkunci</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-blue">🧾</div><div><div class="stat-num">18</div><div class="stat-title">Perlu Validasi</div></div></div><span class="stat-badge bg-blue">Baru</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-indigo">💰</div><div><div class="stat-num">Rp 4,2 M</div><div class="stat-title">Penerimaan</div></div></div><span class="stat-badge bg-green">Semester Ini</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-purple">🔓</div><div><div class="stat-num">12</div><div class="stat-title">Dispensasi KRS</div></div></div><span class="stat-badge bg-blue">Aktif</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-cyan">📊</div><div><div class="stat-num">16</div><div class="stat-title">Skema Tarif</div></div></div><span class="stat-badge bg-green">UKT/SPP</span></div>
        </div>
    @elseif($role === 'dosen')
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-blue">📖</div><div><div class="stat-num">4</div><div class="stat-title">Kelas Diampu</div></div></div><span class="stat-badge bg-blue">12 SKS</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-indigo">👥</div><div><div class="stat-num">28</div><div class="stat-title">Mhs Perwalian</div></div></div><span class="stat-badge bg-green">PA Aktif</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-amber">📝</div><div><div class="stat-num">5</div><div class="stat-title">KRS Pending</div></div></div><span class="stat-badge bg-amber">Perlu ACC</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-emerald">📅</div><div><div class="stat-num">14</div><div class="stat-title">Pertemuan</div></div></div><span class="stat-badge bg-green">87%</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-purple">🎓</div><div><div class="stat-num">6</div><div class="stat-title">Bimbingan TA</div></div></div><span class="stat-badge bg-blue">Berjalan</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-cyan">✍️</div><div><div class="stat-num">75%</div><div class="stat-title">Input Nilai</div></div></div><span class="stat-badge bg-green">3/4 Kelas</span></div>
        </div>
    @else
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-emerald">💳</div><div><div class="stat-num" style="color:#059669;">LUNAS</div><div class="stat-title">Status UKT</div></div></div><span class="stat-badge bg-green">KRS Terbuka</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-blue">🏆</div><div><div class="stat-num">3.78</div><div class="stat-title">IPK Kumulatif</div></div></div><span class="stat-badge bg-blue">Cumlaude</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-indigo">📚</div><div><div class="stat-num">84</div><div class="stat-title">SKS Lulus</div></div></div><span class="stat-badge bg-green">Dari 144</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-purple">📋</div><div><div class="stat-num">20</div><div class="stat-title">SKS Diambil</div></div></div><span class="stat-badge bg-blue">Disetujui</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-amber">🗓️</div><div><div class="stat-num">7</div><div class="stat-title">Mata Kuliah</div></div></div><span class="stat-badge bg-amber">Semester 5</span></div>
            <div class="stat-card"><div class="stat-left"><div class="stat-icon ic-cyan">✅</div><div><div class="stat-num">96%</div><div class="stat-title">Kehadiran</div></div></div><span class="stat-badge bg-green">Aman Ujian</span></div>
        </div>
    @endif
    <div class="mid-grid">
        <div class="box-card">
            <div class="box-head"><h3>Distribusi Nilai Akademik</h3><span style="font-size:11px; color:#64748b;">Mockup</span></div>
            <div style="display:flex; align-items:center; justify-content:space-around;">
                <div style="position:relative; width:125px; height:125px;">
                    <svg viewBox="0 0 36 36" style="width:100%; height:100%; transform:rotate(-90deg);">
                        <circle cx="18" cy="18" r="14" fill="transparent" stroke="#e2e8f0" stroke-width="5"></circle>
                        <circle cx="18" cy="18" r="14" fill="transparent" stroke="#1d4ed8" stroke-width="5" stroke-dasharray="42 100" stroke-dashoffset="0"></circle>
                        <circle cx="18" cy="18" r="14" fill="transparent" stroke="#4f46e5" stroke-width="5" stroke-dasharray="28 100" stroke-dashoffset="-42"></circle>
                        <circle cx="18" cy="18" r="14" fill="transparent" stroke="#0891b2" stroke-width="5" stroke-dasharray="18 100" stroke-dashoffset="-70"></circle>
                        <circle cx="18" cy="18" r="14" fill="transparent" stroke="#10b981" stroke-width="5" stroke-dasharray="12 100" stroke-dashoffset="-88"></circle>
                    </svg>
                    <div style="position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center;">
                        <b style="font-size:15px;">100%</b><span style="font-size:10px; color:#64748b;">Lulus</span>
                    </div>
                </div>
                <div style="font-size:12px; display:flex; flex-direction:column; gap:7px;">
                    <div><span style="color:#1d4ed8;">■</span> Nilai A (42%)</div>
                    <div><span style="color:#4f46e5;">■</span> Nilai A- (28%)</div>
                    <div><span style="color:#0891b2;">■</span> Nilai B+ (18%)</div>
                    <div><span style="color:#10b981;">■</span> Nilai B (12%)</div>
                </div>
            </div>
        </div>

        <div class="box-card">
            <div class="box-head"><h3>Mahasiswa per Prodi</h3><span style="font-size:11px; color:#64748b;">Aktif</span></div>
            <div class="prog-item"><div class="prog-top"><span>S1 Teknik Informatika</span><b>1.240</b></div><div class="prog-track"><div class="prog-fill" style="width:82%; background:#2563eb;"></div></div></div>
            <div class="prog-item"><div class="prog-top"><span>S1 Sistem Informasi</span><b>980</b></div><div class="prog-track"><div class="prog-fill" style="width:65%; background:#4f46e5;"></div></div></div>
            <div class="prog-item"><div class="prog-top"><span>D4 Rekayasa Perangkat Lunak</span><b>620</b></div><div class="prog-track"><div class="prog-fill" style="width:45%; background:#0891b2;"></div></div></div>
            <div class="prog-item"><div class="prog-top"><span>D3 Manajemen Informatika</span><b>400</b></div><div class="prog-track"><div class="prog-fill" style="width:30%; background:#10b981;"></div></div></div>
        </div>

        <div class="box-card">
            <div class="box-head"><h3>Dosen per Prodi</h3><span style="font-size:11px; color:#64748b;">Homebase</span></div>
            <div class="prog-item"><div class="prog-top"><span>S1 Teknik Informatika</span><b>68</b></div><div class="prog-track"><div class="prog-fill" style="width:78%; background:#d97706;"></div></div></div>
            <div class="prog-item"><div class="prog-top"><span>S1 Sistem Informasi</span><b>54</b></div><div class="prog-track"><div class="prog-fill" style="width:62%; background:#7e22ce;"></div></div></div>
            <div class="prog-item"><div class="prog-top"><span>D4 Rekayasa Perangkat Lunak</span><b>38</b></div><div class="prog-track"><div class="prog-fill" style="width:44%; background:#2563eb;"></div></div></div>
            <div class="prog-item"><div class="prog-top"><span>D3 Manajemen Informatika</span><b>25</b></div><div class="prog-track"><div class="prog-fill" style="width:28%; background:#059669;"></div></div></div>
        </div>
    </div>

        <div class="quick-grid">
        @if($role === 'superadmin')
            <a href="{{ route('master.fakultas') }}" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">+</span> Kelola Fakultas</span><span class="quick-arrow">→</span></a>
            <a href="{{ route('master.prodi') }}" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">+</span> Kelola Prodi</span><span class="quick-arrow">→</span></a>
            <a href="{{ route('academic.periods') }}" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">+</span> Semester & Periode KRS</span><span class="quick-arrow">→</span></a>
            <button type="button" onclick="showToast('Modul Kelola Mahasiswa belum tersedia')" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">+</span> Kelola Mahasiswa</span><span class="quick-arrow">→</span></button>
        @elseif($role === 'admin_fakultas')
            <button type="button" onclick="showToast('Modul Mata Kuliah belum tersedia')" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">+</span> Tambah Mata Kuliah</span><span class="quick-arrow">→</span></button>
            <button type="button" onclick="showToast('Modul Jadwal Kelas belum tersedia')" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">+</span> Buat Jadwal Kelas</span><span class="quick-arrow">→</span></button>
            <button type="button" onclick="showToast('Modul Mahasiswa Fakultas belum tersedia')" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">+</span> Kelola Mahasiswa</span><span class="quick-arrow">→</span></button>
            <button type="button" onclick="showToast('Modul Dosen Fakultas belum tersedia')" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">+</span> Kelola Dosen</span><span class="quick-arrow">→</span></button>
        @elseif($role === 'admin_keuangan')
            <button type="button" onclick="showToast('Modul Tarif UKT belum tersedia')" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">+</span> Atur Tarif UKT</span><span class="quick-arrow">→</span></button>
            <button type="button" onclick="showToast('Modul Tagihan Semester belum tersedia')" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">+</span> Terbitkan Tagihan</span><span class="quick-arrow">→</span></button>
            <button type="button" onclick="showToast('Modul Validasi Pembayaran belum tersedia')" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">✓</span> Validasi Pembayaran</span><span class="quick-arrow">→</span></button>
            <button type="button" onclick="showToast('Modul Dispensasi KRS belum tersedia')" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">🔓</span> Dispensasi KRS</span><span class="quick-arrow">→</span></button>
        @elseif($role === 'dosen')
            <button type="button" onclick="showToast('Modul ACC KRS Perwalian belum tersedia')" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">✓</span> ACC KRS Perwalian</span><span class="quick-arrow">→</span></button>
            <button type="button" onclick="showToast('Modul Presensi Kelas belum tersedia')" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">+</span> Input Presensi Kelas</span><span class="quick-arrow">→</span></button>
            <a href="{{ route('academic.grades') }}" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">+</span> Input Nilai Akhir</span><span class="quick-arrow">→</span></a>
            <button type="button" onclick="showToast('Modul Jadwal Mengajar belum tersedia')" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">📋</span> Jadwal Mengajar</span><span class="quick-arrow">→</span></button>
        @else
            <button type="button" onclick="showToast('Modul Pengisian KRS belum tersedia')" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">+</span> Isi KRS Online</span><span class="quick-arrow">→</span></button>
            <button type="button" onclick="showToast('Modul Tagihan UKT belum tersedia')" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">💳</span> Cek Tagihan UKT</span><span class="quick-arrow">→</span></button>
            <a href="{{ route('academic.khs') }}" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">📄</span> Lihat KHS Semester</span><span class="quick-arrow">→</span></a>
            <button type="button" onclick="showToast('Modul Jadwal Kuliah belum tersedia')" class="quick-btn"><span class="quick-btn-left"><span class="quick-plus">🗓️</span> Jadwal Kuliah</span><span class="quick-arrow">→</span></button>
        @endif
    </div>
@endsection


