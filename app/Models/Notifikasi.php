<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $fillable = ['judul', 'pesan', 'tipe', 'is_read', 'link'];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    /**
     * Kirim notifikasi peminjaman buku
     */
    public static function kirimPinjam($namaAnggota, $judulBuku)
    {
        return self::create([
            'judul'   => 'Buku Dipinjam',
            'pesan'   => $namaAnggota . ' meminjam buku "' . $judulBuku . '"',
            'tipe'    => 'pinjam',
            'is_read' => false,
            'link'    => route('admin.transaksi.index'),
        ]);
    }

    /**
     * Kirim notifikasi pengajuan peminjaman buku (menunggu persetujuan admin)
     */
    public static function kirimPengajuan($namaAnggota, $judulBuku)
    {
        return self::create([
            'judul'   => 'Pengajuan Peminjaman Buku',
            'pesan'   => $namaAnggota . ' mengajukan peminjaman buku "' . $judulBuku . '" (menunggu persetujuan)',
            'tipe'    => 'pinjam',
            'is_read' => false,
            'link'    => route('admin.transaksi.index'),
        ]);
    }

    /**
     * Kirim notifikasi pengembalian buku
     */
    public static function kirimKembali($namaAnggota, $judulBuku)
    {
        return self::create([
            'judul'   => 'Buku Dikembalikan',
            'pesan'   => $namaAnggota . ' mengembalikan buku "' . $judulBuku . '"',
            'tipe'    => 'kembali',
            'is_read' => false,
            'link'    => route('admin.transaksi.index'),
        ]);
    }
}