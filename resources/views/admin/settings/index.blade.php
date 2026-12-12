@extends('layouts.admin')

@section('title', 'Settings')

@section('content')

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

{{-- Card: Pengaturan Aplikasi --}}
<div class="card">
    <h3 class="card-title">⚙️ Pengaturan Aplikasi</h3>

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="form-row-2">
            <div>
                <label>Nama Perpustakaan</label>
                <input type="text" name="nama_perpus" value="{{ old('nama_perpus', 'Perpustakaan Digital') }}">
            </div>
            <div>
                <label>Email Perpustakaan</label>
                <input type="email" name="email_perpus" value="{{ old('email_perpus', 'admin@perpus.com') }}">
            </div>
        </div>

        <div class="form-row">
            <label>Alamat</label>
            <textarea name="alamat" rows="3">{{ old('alamat', 'Jl. Contoh No. 123, Kota') }}</textarea>
        </div>

        <div class="form-row-2">
            <div>
                <label>Durasi Peminjaman (hari)</label>
                <input type="number" name="durasi_pinjam" value="{{ old('durasi_pinjam', 7) }}">
            </div>
            <div>
                <label>Denda per Hari (Rp)</label>
                <input type="number" name="denda_per_hari" value="{{ old('denda_per_hari', 1000) }}">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">💾 Simpan Pengaturan</button>
        </div>
    </form>
</div>

{{-- Card: Notifikasi --}}
<div class="card">
    <h3 class="card-title">🔔 Pengaturan Notifikasi</h3>

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="checkbox-group">
            <label class="checkbox-item">
                <input type="checkbox" name="notif_pinjam" checked>
                <span>Tampilkan notifikasi saat ada peminjaman buku</span>
            </label>
            <label class="checkbox-item">
                <input type="checkbox" name="notif_kembali" checked>
                <span>Tampilkan notifikasi saat ada pengembalian buku</span>
            </label>
            <label class="checkbox-item">
                <input type="checkbox" name="notif_terlambat" checked>
                <span>Tampilkan notifikasi saat ada keterlambatan</span>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">💾 Simpan</button>
        </div>
    </form>
</div>

{{-- Card: Info Sistem --}}
<div class="card">
    <h3 class="card-title">ℹ️ Info Sistem</h3>
    <div class="table-wrapper">
        <table class="table">
            <tbody>
                <tr>
                    <td style="width: 200px; font-weight: 600;">Versi Aplikasi</td>
                    <td>v1.0.0</td>
                </tr>
                <tr>
                    <td style="font-weight: 600;">Laravel</td>
                    <td>{{ app()->version() }}</td>
                </tr>
                <tr>
                    <td style="font-weight: 600;">PHP</td>
                    <td>{{ phpversion() }}</td>
                </tr>
                <tr>
                    <td style="font-weight: 600;">Terakhir Login</td>
                    <td>{{ now()->format('d M Y, H:i') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection