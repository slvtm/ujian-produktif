<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    protected $fillable = [
        'kode_buku', 'judul', 'pengarang', 'penerbit',
        'tahun_terbit', 'stok', 'kategori',
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }

    // 👇 TAMBAHKAN INI SEBAGAI ALIAS AGAR `peminjaman` BISA DIKENALI
    public function peminjaman()
    {
        return $this->hasMany(Transaksi::class, 'buku_id');
    }
}