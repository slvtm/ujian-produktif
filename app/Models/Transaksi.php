<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'kode_transaksi',
        'user_id',
        'buku_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'tanggal_dikembalikan',
        'denda',
        'denda_dibayar',
        'status',
        'rating',
        'ulasan',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
        'tanggal_dikembalikan' => 'date',
        'denda_dibayar' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    // Apakah terlambat?
    public function getIsTerlambatAttribute()
    {
        if ($this->status === 'dikembalikan') {
            return false;
        }

        // Guard: jika tanggal_kembali null, anggap belum terlambat
        if (is_null($this->tanggal_kembali)) {
            return false;
        }

        return now()->greaterThan($this->tanggal_kembali);
    }

    // Apakah denda BELUM dibayar?
    public function getDendaBelumDibayarAttribute()
    {
        return $this->is_terlambat && !$this->denda_dibayar;
    }

    // Nilai denda berjalan
    public function getDendaAttribute()
    {
        // Jika sudah dikembalikan, ambil nilai denda yang tersimpan di database
        if ($this->status === 'dikembalikan') {
            return $this->attributes['denda'] ?? 0;
        }

        // Guard: jika tanggal_kembali null, tidak ada denda
        if (is_null($this->tanggal_kembali)) {
            return 0;
        }

        // Jika masih dipinjam dan sudah melewati tanggal kembali
        if (now()->greaterThan($this->tanggal_kembali)) {
            $selisihHari = $this->tanggal_kembali->diffInDays(now());
            return (int) $selisihHari * 1000;
        }

        return 0;
    }
}