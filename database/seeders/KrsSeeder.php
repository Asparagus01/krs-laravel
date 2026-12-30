<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KrsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('krs')->insert([
            [
                'id_krs' => 75,
                'kode_mk' => 'MK002',
                'nama_mk' => 'Struktur Data',
                'mahasiswa' => 'Daffa Kuswardana',
                'username' => 'daffa',
                'nim' => null, // kalau ada NIM, isi di sini
                'matakuliah' => 'Struktur Data',
                'sks' => '3',
                'status' => 'disetujui',
                'tanggal_pengajuan' => '2025-08-04 00:22:43',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_krs' => 77,
                'kode_mk' => 'MK005',
                'nama_mk' => 'Jaringan Komputer',
                'mahasiswa' => 'Daffa Kuswardana',
                'username' => 'daffa',
                'nim' => null,
                'matakuliah' => 'Jaringan Komputer',
                'sks' => '2',
                'status' => 'disetujui',
                'tanggal_pengajuan' => '2025-08-04 00:22:43',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_krs' => 78,
                'kode_mk' => 'MK001',
                'nama_mk' => 'Algoritma dan Pemrograman',
                'mahasiswa' => 'Daffa Kuswardana',
                'username' => 'daffa',
                'nim' => null,
                'matakuliah' => 'Algoritma dan Pemrograman',
                'sks' => '3',
                'status' => 'menunggu',
                'tanggal_pengajuan' => '2025-08-04 01:14:31',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_krs' => 79,
                'kode_mk' => 'MK006',
                'nama_mk' => 'Sistem Operasi',
                'mahasiswa' => 'Daffa Kuswardana',
                'username' => 'daffa',
                'nim' => null,
                'matakuliah' => 'Sistem Operasi',
                'sks' => '2',
                'status' => 'menunggu',
                'tanggal_pengajuan' => '2025-08-04 01:14:31',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_krs' => 80,
                'kode_mk' => 'MK003',
                'nama_mk' => 'Basis Data',
                'mahasiswa' => 'Daffa Kuswardana',
                'username' => 'daffa',
                'nim' => null,
                'matakuliah' => 'Basis Data',
                'sks' => '3',
                'status' => 'disetujui',
                'tanggal_pengajuan' => '2025-08-04 01:18:42',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_krs' => 81,
                'kode_mk' => 'MK004',
                'nama_mk' => 'Pemrograman Web',
                'mahasiswa' => 'Daffa Kuswardana',
                'username' => 'daffa',
                'nim' => null,
                'matakuliah' => 'Pemrograman Web',
                'sks' => '3',
                'status' => 'menunggu',
                'tanggal_pengajuan' => '2025-08-04 01:24:34',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
