<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Production: hanya satu superadmin dengan password acak, tanpa akun demo.
        if (app()->isProduction()) {
            $password = Str::password(16, symbols: false);

            User::create([
                'name' => 'Superadmin BAAK Pusat',
                'email' => 'superadmin@siakad.ac.id',
                'nim_nip' => 'SUP001',
                'role' => 'superadmin',
                'password' => Hash::make($password),
                'must_change_password' => true,
            ]);

            $this->command?->warn("Password sementara superadmin: {$password}");

            return;
        }

        $fti = Fakultas::create([
            'kode_fakultas' => 'FTI',
            'nama_fakultas' => 'Fakultas Teknologi Informasi',
            'dekan' => 'Prof. Dr. Ir. Hendra Wijaya, M.T.',
        ]);

        User::create([
            'name' => 'Superadmin BAAK Pusat',
            'email' => 'superadmin@siakad.ac.id',
            'nim_nip' => 'SUP001',
            'role' => 'superadmin',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Admin Fakultas FTI',
            'email' => 'admin.fti@siakad.ac.id',
            'nim_nip' => 'ADMFTI01',
            'role' => 'admin_fakultas',
            'fakultas_id' => $fti->id,
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Staf Keuangan BAUK',
            'email' => 'keuangan@siakad.ac.id',
            'nim_nip' => 'KEU001',
            'role' => 'admin_keuangan',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Dr. Budi Santoso, M.Kom.',
            'email' => 'dosen@siakad.ac.id',
            'nim_nip' => '198501012010011001',
            'role' => 'dosen',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Andi Pratama',
            'email' => 'mahasiswa@siakad.ac.id',
            'nim_nip' => '2026101001',
            'role' => 'mahasiswa',
            'password' => Hash::make('password123'),
        ]);
    }
}
