@extends('layouts.siswa')

@section('title', 'Dashboard Siswa')

@section('content')
    {{-- Kartu Statistik --}}
    <div class="stat-grid">
        <div class="stat-card blue">
            <div>
                <div class="stat-label">Buku Dipinjam</div>
                <div class="stat-value">{{ $totalDipinjam }}</div>
            </div>
            <svg class="stat-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
        </div>

        <div class="stat-card green">
            <div>
                <div class="stat-label">Sudah Dikembalikan</div>
                <div class="stat-value">{{ $totalDikembalikan }}</div>
            </div>
            <svg class="stat-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <div class="stat-card amber">
            <div>
                <div class="stat-label">Jatuh Tempo</div>
                <div class="stat-value">{{ $totalJatuhTempo }}</div>
            </div>
            <svg class="stat-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <div class="stat-card purple">
            <div>
                <div class="stat-label">Total Riwayat</div>
                <div class="stat-value">{{ $totalRiwayat }}</div>
            </div>
            <svg class="stat-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
        </div>
    </div>

    {{-- Aksi Cepat --}}
    <div class="card">
        <h3 class="card-title">⚡ Aksi Cepat</h3>
        <div class="action-grid">
            <a href="{{ route('siswa.katalog') }}" class="action-item">
                <div class="action-icon blue">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="action-title">Cari Buku</div>
                    <div class="action-desc">Telusuri koleksi</div>
                </div>
            </a>

            <a href="{{ route('siswa.pinjaman') }}" class="action-item">
                <div class="action-icon indigo">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <div class="action-title">Buku Dipinjam</div>
                    <div class="action-desc">Lihat pinjaman aktif</div>
                </div>
            </a>
        </div>
    </div>

    {{-- Buku Dipinjam Saat Ini --}}
    <div class="card">
        <h3 class="card-title">📚 Buku yang Sedang Dipinjam</h3>
        @if($bukuDipinjam->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bukuDipinjam as $pinjam)
                        <tr>
                            <td>{{ $pinjam->buku->judul ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y') }}</td>
                            <td>
                                @if(\Carbon\Carbon::parse($pinjam->tanggal_kembali)->isPast())
                                    <span class="badge badge-red">Terlambat</span>
                                @else
                                    <span class="badge badge-amber">Dipinjam</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="font-size: 14px; color: #6b7280;">Tidak ada buku yang sedang dipinjam. 📖</p>
        @endif
    </div>

    {{-- Welcome --}}
    <div class="welcome-box">
        <h3>Selamat datang, {{ Auth::user()->nama ?? 'Siswa' }}! 👋</h3>
        <p>
            Anda login sebagai <span class="badge">Siswa</span>.
            Jelajahi koleksi buku, ajukan peminjaman, dan pantau riwayat bacaan Anda dari menu di sebelah kiri.
        </p>
    </div>
@endsection