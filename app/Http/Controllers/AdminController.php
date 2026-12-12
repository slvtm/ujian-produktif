<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Notifikasi;

class AdminController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalAnggota = User::where('role', 'siswa')->count();
        $totalDipinjam = Transaksi::where('status', 'dipinjam')->count();
        $totalDikembalikan = Transaksi::where('status', 'dikembalikan')->count();

        $notifications = Notifikasi::where('is_read', false)
                            ->orderBy('created_at', 'desc')
                            ->take(5)
                            ->get();

        $unreadCount = $notifications->count();

        return view('admin.dashboard', compact(
            'totalBuku',
            'totalAnggota',
            'totalDipinjam',
            'totalDikembalikan',
            'notifications',
            'unreadCount'
        ));
    }
}