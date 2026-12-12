<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {    // ← langsung cek kolom role
            $totalBuku     = Buku::sum('stok');
            $totalAnggota  = User::where('role', 'siswa')->count();
            $totalDipinjam = Transaksi::where('status', 'dipinjam')->count();
            return view('admin.dashboard', compact('totalBuku', 'totalAnggota', 'totalDipinjam'));
        }

        $pinjamanAktif = Transaksi::with('buku')
            ->where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->get();

        return view('siswa.dashboard', compact('pinjamanAktif'));
    }
}