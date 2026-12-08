@extends('layouts.siakad')
@section('title', 'Manajemen Akun Admin')
@section('content')
    @include('superadmin.partials.alerts')

    <div class="box-card" style="margin-bottom:18px;">
        <div class="box-head"><h3>Tambah Akun Admin Fakultas / Keuangan</h3></div>
        <form method="POST" action="{{ route('master.users.store') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;align-items:end;">
            @csrf
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">ID Pegawai / NIP</label><input type="text" name="nim_nip" value="{{ old('nim_nip') }}" required placeholder="ADM002" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Nama Lengkap</label><input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama Pengelola" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Email Login</label><input type="email" name="email" value="{{ old('email') }}" required placeholder="admin.feb@siakad.ac.id" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Peran (Role)</label>
                <select name="role" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;">
                    @foreach(['admin_fakultas' => 'Admin Fakultas', 'admin_keuangan' => 'Admin Keuangan', 'superadmin' => 'Superadmin BAAK'] as $value => $label)<option value="{{ $value }}" @selected(old('role') === $value)>{{ $label }}</option>@endforeach
                </select>
            </div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Unit Fakultas (Khusus Adm. Fakultas)</label>
                <select name="fakultas_id" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;">
                    <option value="">-- Semua / Pusat --</option>
                    @foreach($fakultas as $f)<option value="{{ $f->id }}" @selected(old('fakultas_id') == $f->id)>{{ $f->nama_fakultas }}</option>@endforeach
                </select>
            </div>
            <div><button type="submit" style="width:100%;padding:10px;background:#1e3a8a;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;">+ Buat Akun</button></div>
        </form>
    </div>

    <div class="box-card" style="overflow-x:auto;">
        <div class="box-head"><h3>Daftar Akun Pengelola Sistem</h3></div>
        @include('superadmin.partials.search', ['placeholder' => 'Cari nama, email, atau NIP...'])
        <table style="width:100%;border-collapse:collapse;text-align:left;">
            <thead><tr style="border-bottom:1px solid #e2e8f0;color:#64748b;font-size:12px;">
                <th style="padding:10px;">ID / NIP</th><th style="padding:10px;">Nama & Email</th><th style="padding:10px;">Role</th><th style="padding:10px;">Unit Fakultas</th><th style="padding:10px;">Aksi</th>
            </tr></thead>
            <tbody>
                @forelse($users as $u)
                    <tr style="border-bottom:1px solid #f1f5f9;">
                        <td style="padding:11px;"><b>{{ $u->nim_nip }}</b></td>
                        <td style="padding:11px;">{{ $u->name }}<br><small style="color:#64748b;">{{ $u->email }}</small></td>
                        <td style="padding:11px;"><span class="stat-badge bg-blue">{{ strtoupper($u->role) }}</span></td>
                        <td style="padding:11px;">{{ $u->fakultas->nama_fakultas ?? 'Pusat / Universitas' }}</td>
                        <td style="padding:11px;">
                            <a href="{{ route('master.users.edit', $u->id) }}" style="color:#1d4ed8;font-weight:600;">Edit</a>
                            @if($u->id !== auth()->id())
                                <form method="POST" action="{{ route('master.users.destroy', $u->id) }}" onsubmit="return confirm('Hapus akun ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="background:#fee2e2;color:#dc2626;border:none;padding:5px 10px;border-radius:6px;font-size:12px;font-weight:600;cursor:pointer;">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:16px;text-align:center;color:#64748b;">Akun tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $users->links('superadmin.partials.pagination') }}
    </div>
@endsection
