<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatakuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('matakuliah')->insert([
            [
                'kode_mk' => 'MK001',
                'nama_mahasiswa' => null,
                'nama_mk' => 'Algoritma dan Pemrograman',
                'sks' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'MK002',
                'nama_mahasiswa' => null,
                'nama_mk' => 'Struktur Data',
                'sks' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'MK003',
                'nama_mahasiswa' => null,
                'nama_mk' => 'Basis Data',
                'sks' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'MK004',
                'nama_mahasiswa' => null,
                'nama_mk' => 'Pemrograman Web',
                'sks' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'MK005',
                'nama_mahasiswa' => null,
                'nama_mk' => 'Jaringan Komputer',
                'sks' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'MK006',
                'nama_mahasiswa' => null,
                'nama_mk' => 'Sistem Operasi',
                'sks' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
