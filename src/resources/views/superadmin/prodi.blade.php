@extends('layouts.siakad')
@section('title', 'Data Master Program Studi')
@section('content')
    @if(session('success'))
        <div style="background:#dcfce7;color:#15803d;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-weight:600;">{{ session('success') }}</div>
    @endif

    <div class="box-card" style="margin-bottom:18px;">
        <div class="box-head"><h3>Tambah Program Studi Baru</h3></div>
        <form method="POST" action="{{ route('master.prodi.store') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(175px,1fr));gap:12px;align-items:end;">
            @csrf
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Fakultas</label>
                <select name="fakultas_id" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;">
                    <option value="">-- Pilih Fakultas --</option>
                    @foreach($fakultas as $f)<option value="{{ $f->id }}">{{ $f->nama_fakultas }}</option>@endforeach
                </select>
            </div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Kode Prodi</label><input type="text" name="kode_prodi" required placeholder="55201" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Nama Prodi</label><input type="text" name="nama_prodi" required placeholder="Teknik Informatika" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Jenjang</label>
                <select name="jenjang" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;">
                    <option value="D3">D3</option><option value="D4">D4</option><option value="S1" selected>S1</option><option value="S2">S2</option>
                </select>
            </div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Akreditasi</label>
                <select name="akreditasi" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;">
                    <option value="Unggul">Unggul</option><option value="Baik Sekali">Baik Sekali</option><option value="Baik" selected>Baik</option>
                </select>
            </div>
            <div><button type="submit" style="width:100%;padding:10px;background:#1e3a8a;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;">+ Simpan Prodi</button></div>
        </form>
    </div>

    <div class="box-card" style="overflow-x:auto;">
        <div class="box-head"><h3>Daftar Program Studi</h3></div>
        <table style="width:100%;border-collapse:collapse;text-align:left;">
            <thead><tr style="border-bottom:1px solid #e2e8f0;color:#64748b;font-size:12px;">
                <th style="padding:10px;">Kode</th><th style="padding:10px;">Program Studi</th><th style="padding:10px;">Fakultas</th><th style="padding:10px;">Akreditasi</th><th style="padding:10px;">Aksi</th>
            </tr></thead>
            <tbody>
                @forelse($prodis as $p)
                    <tr style="border-bottom:1px solid #f1f5f9;">
                        <td style="padding:11px;"><b>{{ $p->kode_prodi }}</b></td>
                        <td style="padding:11px;">{{ $p->jenjang }} - {{ $p->nama_prodi }}</td>
                        <td style="padding:11px;">{{ $p->fakultas->nama_fakultas }}</td>
                        <td style="padding:11px;"><span class="stat-badge bg-green">{{ $p->akreditasi }}</span></td>
                        <td style="padding:11px;">
                            <a href="{{ route('master.prodi.edit', $p->id) }}" style="color:#1d4ed8;font-weight:600;">Edit</a>
                            <form method="POST" action="{{ route('master.prodi.destroy', $p->id) }}" onsubmit="return confirm('Hapus prodi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" style="background:#fee2e2;color:#dc2626;border:none;padding:5px 10px;border-radius:6px;font-size:12px;font-weight:600;cursor:pointer;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:16px;text-align:center;color:#64748b;">Belum ada data program studi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
