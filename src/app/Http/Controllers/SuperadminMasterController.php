<?php

namespace App\Http\Controllers;

use App\Models\Fakultas;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SuperadminMasterController extends Controller
{
    private const ADMIN_ROLES = ['superadmin', 'admin_fakultas', 'admin_keuangan'];

    // 1. FAKULTAS
    public function indexFakultas(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $fakultas = Fakultas::withCount('prodis')
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->whereLike('kode_fakultas', "%{$q}%")
                ->orWhereLike('nama_fakultas', "%{$q}%")
                ->orWhereLike('dekan', "%{$q}%")))
            ->latest()->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return view('superadmin.fakultas', compact('fakultas', 'q'));
    }

    public function storeFakultas(Request $request)
    {
        Fakultas::create($this->validateFakultas($request));
        return back()->with('success', 'Data Fakultas berhasil ditambahkan.');
    }

    public function editFakultas(Fakultas $fakultas)
    {
        return view('superadmin.fakultas-edit', compact('fakultas'));
    }

    public function updateFakultas(Request $request, Fakultas $fakultas)
    {
        $fakultas->update($this->validateFakultas($request, $fakultas));
        return redirect()->route('master.fakultas')->with('success', 'Data Fakultas berhasil diperbarui.');
    }

    public function destroyFakultas(Fakultas $fakultas)
    {
        $fakultas->delete();
        return back()->with('success', 'Data Fakultas berhasil dihapus.');
    }

    // 2. PROGRAM STUDI
    public function indexProdi(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $fakultas = Fakultas::orderBy('nama_fakultas')->get();

        $prodis = Prodi::with('fakultas')
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->whereLike('kode_prodi', "%{$q}%")
                ->orWhereLike('nama_prodi', "%{$q}%")
                ->orWhereHas('fakultas', fn ($f) => $f->whereLike('nama_fakultas', "%{$q}%"))))
            ->latest()->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return view('superadmin.prodi', compact('prodis', 'fakultas', 'q'));
    }

    public function storeProdi(Request $request)
    {
        Prodi::create($this->validateProdi($request));
        return back()->with('success', 'Program Studi berhasil ditambahkan.');
    }

    public function editProdi(Prodi $prodi)
    {
        $fakultas = Fakultas::orderBy('nama_fakultas')->get();
        return view('superadmin.prodi-edit', compact('prodi', 'fakultas'));
    }

    public function updateProdi(Request $request, Prodi $prodi)
    {
        $prodi->update($this->validateProdi($request, $prodi));
        return redirect()->route('master.prodi')->with('success', 'Program Studi berhasil diperbarui.');
    }

    public function destroyProdi(Prodi $prodi)
    {
        $prodi->delete();
        return back()->with('success', 'Program Studi berhasil dihapus.');
    }

    // 3. USER MANAGEMENT (ADMIN FAKULTAS & KEUANGAN)
    public function indexUsers(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $fakultas = Fakultas::orderBy('nama_fakultas')->get();

        $users = User::with('fakultas')
            ->whereIn('role', self::ADMIN_ROLES)
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->whereLike('name', "%{$q}%")
                ->orWhereLike('email', "%{$q}%")
                ->orWhereLike('nim_nip', "%{$q}%")))
            ->latest()->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return view('superadmin.users', compact('users', 'fakultas', 'q'));
    }

    public function storeUser(Request $request)
    {
        $data = $this->validateUser($request);
        $temporaryPassword = Str::password(12, symbols: false);

        User::create($data + [
            'password' => Hash::make($temporaryPassword),
            'must_change_password' => true,
        ]);

        return back()->with('success', "Akun pengelola berhasil dibuat. Password sementara (catat sekarang, hanya tampil sekali): {$temporaryPassword}");
    }

    public function editUser(User $user)
    {
        abort_unless(in_array($user->role, self::ADMIN_ROLES, true), 404);

        $fakultas = Fakultas::orderBy('nama_fakultas')->get();
        return view('superadmin.users-edit', compact('user', 'fakultas'));
    }

    public function updateUser(Request $request, User $user)
    {
        abort_unless(in_array($user->role, self::ADMIN_ROLES, true), 404);

        $data = $this->validateUser($request, $user);

        if ($user->id === auth()->id() && $data['role'] !== $user->role) {
            throw ValidationException::withMessages([
                'role' => 'Anda tidak dapat mengubah role akun sendiri.',
            ]);
        }

        $user->update($data);
        return redirect()->route('master.users')->with('success', 'Akun pengelola berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }
        $user->delete();
        return back()->with('success', 'Akun pengelola berhasil dihapus.');
    }

    // VALIDASI (dipakai tambah & edit)
    private function validateFakultas(Request $request, ?Fakultas $fakultas = null): array
    {
        return $request->validate([
            'kode_fakultas' => ['required', 'string', 'max:20', Rule::unique('fakultas', 'kode_fakultas')->ignore($fakultas?->id)],
            'nama_fakultas' => ['required', 'string', 'max:255'],
            'dekan' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function validateProdi(Request $request, ?Prodi $prodi = null): array
    {
        return $request->validate([
            'fakultas_id' => ['required', 'exists:fakultas,id'],
            'kode_prodi' => ['required', 'string', 'max:20', Rule::unique('prodis', 'kode_prodi')->ignore($prodi?->id)],
            'nama_prodi' => ['required', 'string', 'max:255'],
            'jenjang' => ['required', Rule::in(['D3', 'D4', 'S1', 'S2'])],
            'akreditasi' => ['required', Rule::in(['Unggul', 'Baik Sekali', 'Baik'])],
        ]);
    }

    private function validateUser(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'nim_nip' => ['required', 'string', 'max:30', Rule::unique('users', 'nim_nip')->ignore($user?->id)],
            'role' => ['required', Rule::in(self::ADMIN_ROLES)],
            'fakultas_id' => ['nullable', 'required_if:role,admin_fakultas', 'exists:fakultas,id'],
        ], [
            'fakultas_id.required_if' => 'Pilih unit fakultas untuk Admin Fakultas.',
        ]);

        // Hanya Admin Fakultas yang terikat ke fakultas.
        $data['fakultas_id'] = $data['role'] === 'admin_fakultas' ? $data['fakultas_id'] : null;

        return $data;
    }
}
