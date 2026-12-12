<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nis_nip'  => 'ADM001',
            'nama'     => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'telepon'  => '081234567890',
            'alamat'   => 'Jl. Admin No. 1',
        ]);

        User::create([
            'nis_nip'  => '2024001',
            'nama'     => 'Siswa Contoh',
            'username' => 'siswa',
            'password' => Hash::make('password'),
            'role'     => 'siswa',
            'telepon'  => '081298765432',
            'alamat'   => 'Jl. Siswa No. 2',
        ]);
    }
}