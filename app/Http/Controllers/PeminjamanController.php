<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Notifikasi;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PeminjamanController extends Controller
{
    public function store($bukuId)
    {
        $buku = Buku::findOrFail($bukuId);
        $user = Auth::user();

        if ($buku->stok <= 0) {
            return redirect()->back()->with('error', 'Stok buku habis!');
        }

        // Cegah pengajuan ganda / meminjam buku yang sama yang masih aktif
        $sudahAda = Transaksi::where('user_id', $user->id)
            ->where('buku_id', $buku->id)
            ->whereIn('status', ['menunggu_persetujuan', 'dipinjam', 'menunggu_konfirmasi'])
            ->exists();

        if ($sudahAda) {
            return redirect()->back()->with(
                'error',
                'Anda sudah mengajukan atau sedang meminjam buku ini.'
            );
        }

        $kodeTransaksi = 'TRX-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        // Hanya PENGAJUAN: stok belum berkurang, tanggal pinjam/kembali
        // resmi baru ditentukan saat admin menyetujui.
        Transaksi::create([
            'kode_transaksi'  => $kodeTransaksi,
            'user_id'         => $user->id,
            'buku_id'         => $buku->id,
            'status'          => 'menunggu_persetujuan',
            'tanggal_pinjam'  => Carbon::today(),
            'tanggal_kembali' => null,
        ]);

        Notifikasi::kirimPengajuan($user->name ?? $user->nama ?? 'Siswa', $buku->judul);

        return redirect()->back()->with(
            'success',
            'Pengajuan peminjaman berhasil dikirim! Menunggu persetujuan admin.'
        );
    }

    /**
     * Siswa mengajukan pengembalian -> status menjadi 'menunggu_konfirmasi'
     */
    public function ajukanPengembalian($transaksiId)
    {
        $transaksi = Transaksi::with(['buku', 'user'])->findOrFail($transaksiId);

        if ((int) $transaksi->user_id !== (int) Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if ($transaksi->status === 'dikembalikan') {
            return redirect()->back()->with('error', 'Buku ini sudah dikembalikan!');
        }

        if ($transaksi->status === 'menunggu_konfirmasi') {
            return redirect()->back()->with(
                'info',
                'Pengajuan pengembalian sudah dikirim dan sedang menunggu konfirmasi admin.'
            );
        }

        $transaksi->update([
            'status' => 'menunggu_konfirmasi',
        ]);

        $namaUser = $transaksi->user->name ?? $transaksi->user->nama ?? 'Siswa';
        $judulBuku = $transaksi->buku->judul ?? 'Buku';

        Notifikasi::create([
            'judul'   => 'Konfirmasi Pengembalian Buku',
            'pesan'   => "{$namaUser} mengajukan pengembalian buku \"{$judulBuku}\" (Menunggu Konfirmasi).",
            'is_read' => false,
        ]);

        return redirect()->back()->with(
            'success',
            'Pengajuan pengembalian berhasil dikirim! Menunggu konfirmasi admin.'
        );
    }

    /**
     * Konfirmasi pengembalian oleh admin -> status menjadi 'dikembalikan' & stok bertambah
     */
    public function kembalikan($transaksiId)
    {
        $transaksi = Transaksi::with(['buku', 'user'])->findOrFail($transaksiId);

        if ($transaksi->status === 'dikembalikan') {
            return redirect()->back()->with('info', 'Buku ini sudah dikonfirmasi dikembalikan.');
        }

        DB::transaction(function () use ($transaksi) {
            $transaksi->update([
                'status'          => 'dikembalikan',
                'tanggal_kembali' => now(),
            ]);

            if ($transaksi->buku) {
                $transaksi->buku->increment('stok');
            }
        });

        $namaUser = $transaksi->user->name ?? $transaksi->user->nama ?? 'Siswa';
        $judulBuku = $transaksi->buku->judul ?? 'Buku';

        if (method_exists(Notifikasi::class, 'kirimKembali')) {
            Notifikasi::kirimKembali($namaUser, $judulBuku . ' (Sudah Dikembalikan)');
        } else {
            Notifikasi::create([
                'judul'   => 'Buku Dikembalikan',
                'pesan'   => "Pengembalian buku \"{$judulBuku}\" oleh {$namaUser} telah dikonfirmasi.",
                'is_read' => false,
            ]);
        }

        return redirect()->back()->with('success', 'Pengembalian buku berhasil dikonfirmasi!');
    }

    public function storeUlasan(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'required|string|max:1000',
        ]);

        $transaksi = Transaksi::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $transaksi->update([
            'rating' => $request->rating,
            'ulasan' => trim($request->ulasan),
        ]);

        return redirect()->back()->with('success', 'Ulasan berhasil dikirimkan!');
    }

    public function ulasanIndex()
    {
        $ulasanList = Transaksi::with(['buku', 'user'])
            ->whereNotNull('rating')
            ->latest()
            ->paginate(10);

        return view('siswa.ulasan.index', compact('ulasanList'));
    }
}