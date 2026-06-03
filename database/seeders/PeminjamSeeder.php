<?php

namespace Database\Seeders;

use App\Models\Peminjam;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class PeminjamSeeder extends Seeder
{
    public function run(): void
    {
        Peminjam::updateOrCreate(
            ['email' => 'admin@tefa.com'],
            [
                'nama_peminjam' => 'Admin Lab',
                'kelas' => 'Admin',
                'jurusan' => 'Admin',
                'no_hp' => '081234567890',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        Peminjam::updateOrCreate(
            ['email' => 'ahmad@tefa.com'],
            [
                'nama_peminjam' => 'Ahmad Fauzan',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'no_hp' => '081200000001',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );

        Peminjam::updateOrCreate(
            ['email' => 'rizky@tefa.com'],
            [
                'nama_peminjam' => 'Rizky Pratama',
                'kelas' => 'XI PPLG 2',
                'jurusan' => 'PPLG',
                'no_hp' => '081200000002',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );

        Peminjam::updateOrCreate(
            ['email' => 'dinda@tefa.com'],
            [
                'nama_peminjam' => 'Dinda Putri',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'no_hp' => '081200000003',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );
    }
}
