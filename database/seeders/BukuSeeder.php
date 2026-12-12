<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $buku = [
            ['BK001', 'Pemrograman Laravel untuk Pemula', 'Andi Pratama', 'Elex Media', 2023, 5, 'Teknologi'],
            ['BK002', 'Algoritma & Struktur Data', 'Budi Santoso', 'Andi Publisher', 2022, 3, 'Teknologi'],
            ['BK003', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Lentera Dipantara', 2005, 4, 'Novel'],
            ['BK004', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 6, 'Novel'],
            ['BK005', 'Matematika Dasar SMA', 'Sri Wahyuni', 'Erlangga', 2021, 8, 'Pelajaran'],
        ];

        foreach ($buku as $b) {
            Buku::create([
                'kode_buku'    => $b[0],
                'judul'        => $b[1],
                'pengarang'    => $b[2],
                'penerbit'     => $b[3],
                'tahun_terbit' => $b[4],
                'stok'         => $b[5],
                'kategori'     => $b[6],
            ]);
        }
    }
}