@extends('layouts.siakad')
@section('title', 'Data Master Fakultas')
@section('content')
    @include('superadmin.partials.alerts')

    <div class="box-card" style="margin-bottom:18px;">
        <div class="box-head"><h3>Tambah Fakultas Baru</h3></div>
        <form method="POST" action="{{ route('master.fakultas.store') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;align-items:end;">
            @csrf
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Kode Fakultas</label><input type="text" name="kode_fakultas" value="{{ old('kode_fakultas') }}" required placeholder="Contoh: FEB" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Nama Fakultas</label><input type="text" name="nama_fakultas" value="{{ old('nama_fakultas') }}" required placeholder="Fakultas Ekonomi & Bisnis" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:5px;">Nama Dekan</label><input type="text" name="dekan" value="{{ old('dekan') }}" placeholder="Nama lengkap & gelar" style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;"></div>
            <div><button type="submit" style="width:100%;padding:10px;background:#1e3a8a;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;">+ Simpan Fakultas</button></div>
        </form>
    </div>

    <div class="box-card" style="overflow-x:auto;">
        <div class="box-head"><h3>Daftar Fakultas</h3></div>
        @include('superadmin.partials.search', ['placeholder' => 'Cari kode, nama, atau dekan...'])
        <table style="width:100%;border-collapse:collapse;text-align:left;">
            <thead><tr style="border-bottom:1px solid #e2e8f0;color:#64748b;font-size:12px;">
                <th style="padding:10px;">Kode</th><th style="padding:10px;">Nama Fakultas</th><th style="padding:10px;">Dekan</th><th style="padding:10px;">Jumlah Prodi</th><th style="padding:10px;">Aksi</th>
            </tr></thead>
            <tbody>
                @forelse($fakultas as $f)
                    <tr style="border-bottom:1px solid #f1f5f9;">
                        <td style="padding:11px;"><b>{{ $f->kode_fakultas }}</b></td>
                        <td style="padding:11px;">{{ $f->nama_fakultas }}</td>
                        <td style="padding:11px;">{{ $f->dekan ?? '-' }}</td>
                        <td style="padding:11px;"><span class="stat-badge bg-blue">{{ $f->prodis_count }} Prodi</span></td>
                        <td style="padding:11px;">
                            <a href="{{ route('master.fakultas.edit', $f->id) }}" style="color:#1d4ed8;font-weight:600;">Edit</a>
                            <form method="POST" action="{{ route('master.fakultas.destroy', $f->id) }}" onsubmit="return confirm('Hapus fakultas ini? Semua prodi di dalamnya ikut terhapus.')">
                                @csrf @method('DELETE')
                                <button type="submit" style="background:#fee2e2;color:#dc2626;border:none;padding:5px 10px;border-radius:6px;font-size:12px;font-weight:600;cursor:pointer;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:16px;text-align:center;color:#64748b;">Data fakultas tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $fakultas->links('superadmin.partials.pagination') }}
    </div>
@endsection
