<?php

namespace App\Http\Controllers;

use App\Models\Fakultas;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SuperadminMasterController extends Controller
{
    // 1. FAKULTAS
    public function indexFakultas()
    {
        $fakultas = Fakultas::withCount('prodis')->latest()->get();
        return view('superadmin.fakultas', compact('fakultas'));
    }

    public function storeFakultas(Request $request)
    {
        $request->validate([
            'kode_fakultas' => 'required|unique:fakultas,kode_fakultas|max:20',
            'nama_fakultas' => 'required|string|max:255',
            'dekan' => 'nullable|string|max:255',
        ]);

        Fakultas::create($request->all());
        return back()->with('success', 'Data Fakultas berhasil ditambahkan.');
    }

    public function destroyFakultas(Fakultas $fakultas)
    {
        $fakultas->delete();
        return back()->with('success', 'Data Fakultas berhasil dihapus.');
    }

    // 2. PROGRAM STUDI
    public function indexProdi()
    {
        $fakultas = Fakultas::orderBy('nama_fakultas')->get();
        $prodis = Prodi::with('fakultas')->latest()->get();
        return view('superadmin.prodi', compact('prodis', 'fakultas'));
    }

    public function storeProdi(Request $request)
    {
        $request->validate([
            'fakultas_id' => 'required|exists:fakultas,id',
            'kode_prodi' => 'required|unique:prodis,kode_prodi|max:20',
            'nama_prodi' => 'required|string|max:255',
            'jenjang' => 'required|string|max:10',
            'akreditasi' => 'required|string|max:20',
        ]);

        Prodi::create($request->all());
        return back()->with('success', 'Program Studi berhasil ditambahkan.');
    }

    public function destroyProdi(Prodi $prodi)
    {
        $prodi->delete();
        return back()->with('success', 'Program Studi berhasil dihapus.');
    }

    // 3. USER MANAGEMENT (ADMIN FAKULTAS & KEUANGAN)
    public function indexUsers()
    {
        $fakultas = Fakultas::orderBy('nama_fakultas')->get();
        $users = User::with('fakultas')->whereIn('role', ['superadmin', 'admin_fakultas', 'admin_keuangan'])->latest()->get();
        return view('superadmin.users', compact('users', 'fakultas'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nim_nip' => 'required|unique:users,nim_nip|max:30',
            'role' => 'required|in:superadmin,admin_fakultas,admin_keuangan',
            'fakultas_id' => 'nullable|exists:fakultas,id',
        ]);

        $temporaryPassword = Str::password(12, symbols: false);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nim_nip' => $request->nim_nip,
            'role' => $request->role,
            'fakultas_id' => $request->role === 'admin_fakultas' ? $request->fakultas_id : null,
            'password' => Hash::make($temporaryPassword),
            'must_change_password' => true,
        ]);

        return back()->with('success', "Akun pengelola berhasil dibuat. Password sementara (catat sekarang, hanya tampil sekali): {$temporaryPassword}");
    }

    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }
        $user->delete();
        return back()->with('success', 'Akun pengelola berhasil dihapus.');
    }
}
