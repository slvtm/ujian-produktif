@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

    {{-- ============================================ --}}
    {{-- KARTU STATISTIK --}}
    {{-- ============================================ --}}
    <div class="stat-grid">
        <div class="stat-card blue">
            <div>
                <div class="stat-label">Total Buku</div>
                <div class="stat-value">{{ $totalBuku }}</div>
            </div>
            <svg class="stat-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
        </div>

        <div class="stat-card green">
            <div>
                <div class="stat-label">Total Anggota</div>
                <div class="stat-value">{{ $totalAnggota }}</div>
            </div>
            <svg class="stat-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-5.13a4 4 0 11-8 0 4 4 0 018 0zm6 0a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>

        <div class="stat-card amber">
            <div>
                <div class="stat-label">Sedang Dipinjam</div>
                <div class="stat-value">{{ $totalDipinjam }}</div>
            </div>
            <svg class="stat-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <div class="stat-card purple">
            <div>
                <div class="stat-label">Dikembalikan</div>
                <div class="stat-value">{{ $totalDikembalikan }}</div>
            </div>
            <svg class="stat-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
    </div>

    {{-- ============================================ --}}
    {{-- AKSI CEPAT --}}
    {{-- ============================================ --}}
    <div class="card">
        <h3 class="card-title">⚡ Aksi Cepat</h3>
        <div class="action-grid">
            <a href="{{ route('admin.buku.create') }}" class="action-item">
                <div class="action-icon blue">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <div>
                    <div class="action-title">Tambah Buku</div>
                    <div class="action-desc">Input buku baru</div>
                </div>
            </a>

            <a href="{{ route('admin.buku.index') }}" class="action-item">
                <div class="action-icon indigo">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <div class="action-title">Kelola Buku</div>
                    <div class="action-desc">Lihat & edit buku</div>
                </div>
            </a>

            <a href="{{ route('admin.transaksi.index') }}" class="action-item">
                <div class="action-icon green">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <div class="action-title">Lihat Transaksi</div>
                    <div class="action-desc">Peminjaman & pengembalian</div>
                </div>
            </a>
        </div>
    </div>

    {{-- ============================================ --}}
    {{-- WELCOME BOX --}}
    {{-- ============================================ --}}
    <div class="welcome-box">
        <h3>Selamat datang, {{ Auth::user()->nama ?? 'Administrator' }}! 👋</h3>
        <p>
            Anda login sebagai <span class="badge">Administrator</span>.
            Kelola data buku, anggota, dan transaksi peminjaman dari sidebar di sebelah kiri.
        </p>
    </div>

@endsection