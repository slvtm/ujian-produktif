<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; // Tambahkan Carbon untuk manipulasi tanggal

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        // ... kode index tetap sama ...
        $query = Transaksi::with(['user', 'buku']);

        if (Auth::user()->role === 'siswa') {
            $query->where('user_id', Auth::id());
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('kode_transaksi', 'like', "%{$cari}%")
                  ->orWhereHas('buku', fn($b) => $b->where('judul', 'like', "%{$cari}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transaksi = $query->latest()->paginate(10);
        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $buku = Buku::where('stok', '>', 0)->get();
        return view('transaksi.create', compact('buku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku_id'        => 'required|exists:buku,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali'=> 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok < 1) {
            return back()->with('error', 'Stok buku habis.');
        }

        $kode = 'TRX-' . date('Ymd') . '-' . str_pad(
            Transaksi::whereDate('created_at', today())->count() + 1,
            4, '0', STR_PAD_LEFT
        );

        Transaksi::create([
            'kode_transaksi' => $kode,
            'user_id'        => Auth::id(),
            'buku_id'        => $buku->id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali'=> $request->tanggal_kembali,
            'status'         => 'dipinjam',
        ]);

        $buku->decrement('stok');

        return redirect()->route('siswa.dashboard')
            ->with('success', 'Peminjaman berhasil!');
    }

    public function kembalikan(Transaksi $transaksi)
    {
        if ($transaksi->status === 'dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        // --- LOGIKA PERHITUNGAN DENDA DIMULAI DI SINI ---
        
        $tanggalKembaliSeharusnya = Carbon::parse($transaksi->tanggal_kembali);
        $tanggalDikembalikanSekarang = Carbon::now();
        $denda = 0;
        $pesanDenda = '';

        // Cek apakah terlambat
        if ($tanggalDikembalikanSekarang->greaterThan($tanggalKembaliSeharusnya)) {
            $selisihHari = $tanggalDikembalikanSekarang->diffInDays($tanggalKembaliSeharusnya);
            $dendaPerHari = 1000; // Ubah sesuai kebutuhan (misal Rp 1.000/hari)
            $denda = $selisihHari * $dendaPerHari;
            
            $pesanDenda = " Terlambat {$selisihHari} hari. Denda: Rp " . number_format($denda, 0, ',', '.');
        }

        // Update data transaksi
        // Pastikan tabel 'transaksis' memiliki kolom 'denda' (integer) dan 'tanggal_dikembalikan' (date/datetime)
        $transaksi->update([
            'status'               => 'dikembalikan',
            'tanggal_dikembalikan' => $tanggalDikembalikanSekarang,
            'denda'                => $denda, // Simpan nominal denda ke database
        ]);

        $transaksi->buku->increment('stok');

        // Kembalikan dengan pesan sukses + info denda
        return back()->with('success', 'Buku berhasil dikembalikan.' . $pesanDenda);
    }
}