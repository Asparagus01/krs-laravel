<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'password' => Hash::make('123456'),
            'nama_lengkap' => 'Administrator',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);
        
        User::create([
            'username' => 'dosen1',
            'password' => Hash::make('123456'),
            'nama_lengkap' => 'Dosen Satu',
            'email' => 'dosen1@example.com',
            'role' => 'dosen',
        ]);

        User::create([
            'username' => 'mahasiswa1',
            'password' => Hash::make('123456'),
            'nama_lengkap' => 'Mahasiswa Satu',
            'email' => 'mhs1@example.com',
            'role' => 'mahasiswa',
        ]);
    }
}
