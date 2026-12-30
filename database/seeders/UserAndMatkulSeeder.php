<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserAndMatkulSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // =========================
        // Seeder untuk User
        // =========================
        DB::table('user')->insert([
            [
                'username' => 'admin',
                'password' => Hash::make('123'),
                'nama_lengkap' => 'Admin Sistem',
                'email' => 'admin@example.com',
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'daffa',
                'password' => Hash::make('123'),
                'nama_lengkap' => 'Daffa Kuswardana',
                'email' => 'daffa@example.com',
                'role' => 'dosen',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'siti',
                'password' => Hash::make('123'),
                'nama_lengkap' => 'Siti Disyah',
                'email' => 'siti@example.com',
                'role' => 'mahasiswa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // =========================
        // Seeder untuk Matakuliah
        // =========================
        DB::table('matakuliah')->insert([
            [
                'kode_mk' => 'MK001',
                'nama_mk' => 'Algoritma dan Pemrograman',
                'sks' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'MK002',
                'nama_mk' => 'Struktur Data',
                'sks' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'MK003',
                'nama_mk' => 'Basis Data',
                'sks' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'MK004',
                'nama_mk' => 'Pemrograman Web',
                'sks' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'MK005',
                'nama_mk' => 'Jaringan Komputer',
                'sks' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'MK006',
                'nama_mk' => 'Sistem Operasi',
                'sks' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
