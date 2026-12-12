<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Transaksi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminTransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with(['user', 'buku'])
            ->latest()
            ->paginate(10);

        $jumlahPengajuan = Transaksi::where('status', 'menunggu_persetujuan')->count();

        return view('admin.transaksi.index', compact('transaksi', 'jumlahPengajuan'));
    }

    public function create()
    {
        $anggota = User::where('role', 'siswa')
            ->orderBy('nama')
            ->get();

        $buku = Buku::where('stok', '>', 0)
            ->orderBy('judul')
            ->get();

        return view('admin.transaksi.create', compact('anggota', 'buku'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'         => ['required', 'exists:users,id'],
            'buku_id'         => ['required', 'exists:buku,id'],
            'tanggal_pinjam'  => ['required', 'date'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
        ]);

        $buku = Buku::findOrFail($validated['buku_id']);
        if (($buku->stok ?? 1) <= 0) {
            return back()->withInput()->with('error', 'Stok buku tidak tersedia.');
        }

        DB::transaction(function () use ($validated, $buku) {
            $kodeTransaksi = $this->generateKodeTransaksi();

            Transaksi::create([
                'kode_transaksi'  => $kodeTransaksi,
                'user_id'         => $validated['user_id'],
                'buku_id'         => $validated['buku_id'],
                'tanggal_pinjam'  => $validated['tanggal_pinjam'],
                'tanggal_kembali' => $validated['tanggal_kembali'],
                'status'          => 'dipinjam',
            ]);

            if (isset($buku->stok)) {
                $buku->decrement('stok');
            }
        });

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi peminjaman berhasil ditambahkan.');
    }

    public function setujui(Transaksi $transaksi)
    {
        if ($transaksi->status !== 'menunggu_persetujuan') {
            return back()->with('error', 'Status transaksi tidak valid untuk disetujui.');
        }

        $buku = $transaksi->buku;
        if ($buku && isset($buku->stok) && $buku->stok <= 0) {
            return back()->with('error', 'Stok buku habis, pengajuan tidak dapat disetujui.');
        }

        DB::transaction(function () use ($transaksi, $buku) {
            $transaksi->update([
                'status' => 'dipinjam',
            ]);

            if ($buku && isset($buku->stok)) {
                $buku->decrement('stok');
            }
        });

        return back()->with('success', 'Pengajuan peminjaman berhasil disetujui.');
    }

    public function tolak(Transaksi $transaksi)
    {
        if ($transaksi->status !== 'menunggu_persetujuan') {
            return back()->with('error', 'Status transaksi tidak valid untuk ditolak.');
        }

        $transaksi->update([
            'status' => 'ditolak',
        ]);

        return back()->with('success', 'Pengajuan peminjaman telah ditolak.');
    }

    public function prosesKembali(Transaksi $transaksi)
    {
        if ($transaksi->status === 'dikembalikan') {
            return back()->with('error', 'Buku pada transaksi ini sudah dikembalikan.');
        }

        $tarifDendaPerHari = 1000;
        $denda = max(0, (int) ($transaksi->denda ?? 0));

        if ($transaksi->tanggal_kembali) {
            $batas = Carbon::parse($transaksi->tanggal_kembali)->startOfDay();
            $hariIni = now()->startOfDay();

            if ($hariIni->gt($batas)) {
                $hariTelat = max(0, (int) $batas->diffInDays($hariIni, false));
                $denda = max($denda, $hariTelat * $tarifDendaPerHari);
            }
        }

        DB::transaction(function () use ($transaksi, $denda) {
            $transaksi->update([
                'status'               => 'dikembalikan',
                'tanggal_dikembalikan' => now()->toDateString(),
                'denda'                => $denda,
            ]);

            if ($transaksi->buku && isset($transaksi->buku->stok)) {
                $transaksi->buku->increment('stok');
            }
        });

        return back()->with('success', 'Pengembalian buku berhasil diproses.');
    }

    public function bayarDenda(Transaksi $transaksi)
    {
        $transaksi->update([
            'denda_dibayar' => true,
        ]);

        return back()->with('success', 'Pembayaran denda berhasil dikonfirmasi.');
    }

    public function laporanHariIni(Request $request)
    {
        $data = $this->buildDataLaporan($request);

        return view('admin.transaksi.laporan', array_merge($data, [
            'format' => 'web',
        ]));
    }

    public function exportExcel(Request $request)
    {
        $data = $this->buildDataLaporan($request);
        $html = view('admin.transaksi.laporan-export', array_merge($data, [
            'format' => 'excel',
        ]))->render();

        $filename = 'laporan-harian-' . $data['tanggal']->format('Y-m-d') . '.xls';

        return response($html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function exportWord(Request $request)
    {
        $data = $this->buildDataLaporan($request);
        $html = view('admin.transaksi.laporan-export', array_merge($data, [
            'format' => 'word',
        ]))->render();

        $filename = 'laporan-harian-' . $data['tanggal']->format('Y-m-d') . '.doc';

        return response($html, 200, [
            'Content-Type'        => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    private function generateKodeTransaksi(): string
    {
        do {
            $kode = 'TRX-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Transaksi::where('kode_transaksi', $kode)->exists());

        return $kode;
    }

    private function buildDataLaporan(Request $request): array
    {
        $tanggal = $request->filled('tanggal')
            ? Carbon::parse($request->input('tanggal'))
            : now();

        $tarifDendaPerHari = 1000;

        $anakBaru = User::where('role', 'siswa')
            ->whereDate('created_at', $tanggal)
            ->latest()
            ->get();

        $bukuDipinjam = Transaksi::with(['user', 'buku'])
            ->whereDate('tanggal_pinjam', $tanggal)
            ->latest()
            ->get();

        $bukuDikembalikan = Transaksi::with(['user', 'buku'])
            ->where('status', 'dikembalikan')
            ->whereDate('updated_at', $tanggal)
            ->latest()
            ->get();

        $bukuTelat = Transaksi::with(['user', 'buku'])
            ->where('status', '!=', 'dikembalikan')
            ->whereDate('tanggal_kembali', '<', $tanggal)
            ->orderBy('tanggal_kembali')
            ->get();

        return [
            'tanggal'           => $tanggal,
            'anakBaru'          => $anakBaru,
            'bukuDipinjam'      => $bukuDipinjam,
            'bukuDikembalikan'  => $bukuDikembalikan,
            'bukuTelat'         => $bukuTelat,
            'tarifDendaPerHari' => $tarifDendaPerHari,
        ];
    }
}