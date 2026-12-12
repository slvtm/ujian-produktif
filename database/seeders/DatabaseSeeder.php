<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
       // Admin
        User::create([
            'nama'     => 'Administrator',
            'username' => 'admin',
            'nisn'     => 'ADM001',             
            'email'    => 'admin@perpus.local', 
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'telepon'  => '081234567890',
        ]);

        // Siswa
        User::create([
            'nama'     => 'Siswa Demo',
            'username' => 'siswa',
            'nisn'     => '2025001',            
            'email'    => 'siswa@perpus.local',     
            'password' => Hash::make('password'),
            'role'     => 'siswa',
            'telepon'  => '081234567891',
        ]);

        // Buku contoh
        Buku::create([
            'kode_buku' => 'BK-001',
            'judul' => 'Pemrograman Laravel untuk Pemula',
            'pengarang' => 'Budi Raharjo',
            'penerbit' => 'Informatika',
            'tahun_terbit' => 2024,
            'stok' => 5,
            'kategori' => 'Teknologi',
        ]);

        Buku::create([
            'kode_buku' => 'BK-002',
            'judul' => 'Algoritma dan Struktur Data',
            'pengarang' => 'Rinaldi Munir',
            'penerbit' => 'Andi Offset',
            'tahun_terbit' => 2023,
            'stok' => 3,
            'kategori' => 'Teknologi',
        ]);

        Buku::create([
            'kode_buku' => 'BK-003',
            'judul' => 'Laskar Pelangi',
            'pengarang' => 'Andrea Hirata',
            'penerbit' => 'Bentang Pustaka',
            'tahun_terbit' => 2005,
            'stok' => 4,
            'kategori' => 'Fiksi',
        ]);
    }
}