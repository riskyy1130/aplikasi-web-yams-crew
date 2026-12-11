<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ruangkampus.test'],
            [
                'name'        => 'Admin Sarpras Kampus',
                'password'    => Hash::make('12345678'),
                'role'        => 'admin',
                'roles'       => ['user', 'admin'],
                'status_akun' => 'Admin Sarpras',
            ]
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa@ruangkampus.test'],
            [
                'name'        => 'Mahasiswa Peminjam',
                'password'    => Hash::make('12345678'),
                'role'        => 'mahasiswa',
                'roles'       => ['user'],
                'nim'         => '24051130001',
                'prodi'       => 'Teknologi Informasi',
                'fakultas'    => 'Fakultas Teknik',
                'status_akun' => 'Mahasiswa Aktif',
            ]
        );

        User::updateOrCreate(
            ['email' => 'dosen@ruangkampus.test'],
            [
                'name'        => 'Dosen Pengampu',
                'password'    => Hash::make('12345678'),
                'role'        => 'dosen',
                'roles'       => ['user'],
                'nim'         => '198501012010121001',
                'prodi'       => 'Pendidikan Teknik Informatika',
                'fakultas'    => 'Fakultas Teknik',
                'status_akun' => 'Dosen Aktif',
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf@ruangkampus.test'],
            [
                'name'        => 'Staf Akademik',
                'password'    => Hash::make('12345678'),
                'role'        => 'staf',
                'roles'       => ['user'],
                'fakultas'    => 'Fakultas Teknik',
                'status_akun' => 'Staf Kampus',
            ]
        );
    }
}
