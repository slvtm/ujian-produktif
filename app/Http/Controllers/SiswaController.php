<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SiswaController extends Controller
{
    /**
     * Dashboard Siswa
     */
    public function index()
    {
        $userId = Auth::id();
        $statusAktif = ['dipinjam', 'menunggu_konfirmasi'];

        $totalDipinjam = Transaksi::where('user_id', $userId)
            ->whereIn('status', $statusAktif)
            ->count();

        $totalDikembalikan = Transaksi::where('user_id', $userId)
            ->where('status', 'dikembalikan')
            ->count();

        $totalJatuhTempo = Transaksi::where('user_id', $userId)
            ->where('status', 'dipinjam')
            ->where('tanggal_kembali', '<', Carbon::now())
            ->count();

        $totalRiwayat = Transaksi::where('user_id', $userId)->count();

        $bukuDipinjam = Transaksi::with('buku')
            ->where('user_id', $userId)
            ->whereIn('status', $statusAktif)
            ->orderBy('tanggal_kembali', 'asc')
            ->get();

        return view('siswa.dashboard', compact(
            'totalDipinjam',
            'totalDikembalikan',
            'totalJatuhTempo',
            'totalRiwayat',
            'bukuDipinjam'
        ));
    }

    /**
     * Halaman Daftar Buku yang Sedang Dipinjam
     */
    public function pinjaman()
    {
        $userId = Auth::id();
        $statusAktif = ['dipinjam', 'menunggu_konfirmasi'];

        $bukuDipinjam = Transaksi::with('buku')
            ->where('user_id', $userId)
            ->whereIn('status', $statusAktif)
            ->orderBy('tanggal_kembali', 'asc')
            ->get();

        // Pengajuan peminjaman (menunggu persetujuan admin) & yang baru ditolak
        $pengajuan = Transaksi::with('buku')
            ->where('user_id', $userId)
            ->whereIn('status', ['menunggu_persetujuan', 'ditolak'])
            ->latest()
            ->take(10)
            ->get();

        return view('siswa.pinjaman', compact('bukuDipinjam', 'pengajuan'));
    }
}