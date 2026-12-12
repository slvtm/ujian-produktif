<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminTransaksiController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Siswa\ProfileController as SiswaProfileController;
use App\Http\Controllers\Siswa\SettingsController as SiswaSettingsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Models\Buku;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Notifikasi;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Root → tampilkan landing page
Route::get('/', function () {
    $totalBuku = Buku::count();
    $totalAnggota = User::where('role', 'siswa')->count();
    $totalDipinjam = Transaksi::where('status', 'dipinjam')->count();
    $bukuTerbaru = Buku::latest()->take(3)->get();

    return view('landing', compact(
        'totalBuku',
        'totalAnggota',
        'totalDipinjam',
        'bukuTerbaru'
    ));
})->name('landing');

// Halaman Login: selalu tampilkan form login dulu (logout sesi lama jika ada agar tidak langsung ke dashboard)
Route::get('/login', function (Request $request) {
    if (Auth::check()) {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    return app(AuthenticatedSessionController::class)->create();
})->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest');

// ============================================
// ROUTE DEBUG (HAPUS SETELAH SELESAI!)
// ============================================
Route::get('/debug-login', function () {
    $user = User::where('email', 'admin@admin.com')->first();

    if (!$user) {
        return '❌ User admin@admin.com TIDAK DITEMUKAN. Cek database & .env';
    }

    $user->password = Hash::make('password123');
    $user->save();

    return response()->json([
        'status' => '✅ Password direset',
        'email'  => $user->email,
        'role'   => $user->role,
        'cek'    => Hash::check('password123', $user->password) ? '✅ COCOK' : '❌ TIDAK COCOK',
    ]);
});
// ============================================
// END ROUTE DEBUG
// ============================================

// ============================================
// AUTH: REGISTER (Guest only)
// ============================================
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

// Redirect dashboard berdasarkan role setelah login
Route::middleware(['auth'])->get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if (Auth::user()->role === 'siswa') {
        return redirect()->route('siswa.dashboard');
    }

    return redirect()->route('landing');
})->name('dashboard');

// === PROFILE (semua user login) ===
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// === ADMIN ===
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // CRUD Buku
    Route::resource('buku', BukuController::class);

    // Kelola Anggota (parameter disamakan menjadi {anggota})
    Route::resource('anggota', AnggotaController::class)->parameters([
        'anggota' => 'anggota',
    ]);

    // Transaksi
    Route::get('/transaksi', [AdminTransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/create', [AdminTransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [AdminTransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/laporan-hari-ini', [AdminTransaksiController::class, 'laporanHariIni'])->name('transaksi.laporan');
    Route::get('/transaksi/laporan-hari-ini/excel', [AdminTransaksiController::class, 'exportExcel'])->name('transaksi.laporan.excel');
    Route::get('/transaksi/laporan-hari-ini/word', [AdminTransaksiController::class, 'exportWord'])->name('transaksi.laporan.word');
    Route::post('/transaksi/{transaksi}/setujui', [AdminTransaksiController::class, 'setujui'])->name('transaksi.setujui');
    Route::post('/transaksi/{transaksi}/tolak', [AdminTransaksiController::class, 'tolak'])->name('transaksi.tolak');
    Route::post('/transaksi/{transaksi}/kembali', [AdminTransaksiController::class, 'prosesKembali'])->name('transaksi.kembali');
    Route::post('/transaksi/{transaksi}/bayar-denda', [AdminTransaksiController::class, 'bayarDenda'])->name('transaksi.bayarDenda');

    // MY PROFILE (Admin)
    Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');

    // SETTINGS (Admin)
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // NOTIFIKASI (Admin)
    Route::post('/notif/read-all', function () {
        Notifikasi::where('is_read', false)->update(['is_read' => true]);
        return back();
    })->name('notif.readAll');

    Route::get('/notif/count', function () {
        return response()->json([
            'count' => Notifikasi::where('is_read', false)->count(),
        ]);
    })->name('notif.count');
});

// === SISWA ===
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'index'])->name('dashboard');
    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
    Route::get('/pinjaman', [SiswaController::class, 'pinjaman'])->name('pinjaman');

    // Ulasan
    Route::get('/ulasan', [PeminjamanController::class, 'ulasanIndex'])->name('ulasan.index');
    Route::post('/peminjaman/{id}/ulasan', [PeminjamanController::class, 'storeUlasan'])->name('peminjaman.ulasan');

    Route::post('/pinjam/{buku}', [PeminjamanController::class, 'store'])->name('pinjam');
    Route::post('/ajukan-kembali/{transaksi}', [PeminjamanController::class, 'ajukanPengembalian'])->name('ajukanKembali');
    Route::post('/kembali/{transaksi}', [PeminjamanController::class, 'kembalikan'])->name('kembali');

    // MY PROFILE (Siswa)
    Route::get('/profile', [SiswaProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [SiswaProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [SiswaProfileController::class, 'updatePassword'])->name('profile.password');

    // SETTINGS (Siswa)
    Route::get('/settings', [SiswaSettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SiswaSettingsController::class, 'update'])->name('settings.update');
});

require __DIR__.'/auth.php';