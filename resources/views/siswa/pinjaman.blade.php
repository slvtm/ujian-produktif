@extends('layouts.siswa')

@section('title', 'Buku Dipinjam')

@section('content')
    {{-- Header --}}
    <div style="margin-bottom: 24px;">
        <h2 style="font-size: 22px; font-weight: 700; color: #1f2937; letter-spacing: -0.3px;">
            📚 Buku yang Sedang Dipinjam
        </h2>
        <p style="font-size: 13px; color: #6b7280; margin-top: 6px;">
            Pantau tanggal jatuh tempo, ajukan pengembalian, dan berikan ulasan untuk buku yang kamu pinjam.
        </p>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if(session('info'))
        <div class="alert-info">{{ session('info') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @php
        $totalDipinjam  = $bukuDipinjam->count();
        $totalTerlambat = $bukuDipinjam->filter(
            fn($t) => $t->status !== 'menunggu_konfirmasi' && \Carbon\Carbon::parse($t->tanggal_kembali)->startOfDay()->isPast()
        )->count();
        $totalAktif = $totalDipinjam - $totalTerlambat;
    @endphp

    {{-- Statistik --}}
    <div class="stat-grid" style="margin-bottom: 24px;">
        <div class="stat-card blue">
            <div>
                <div class="stat-label">Total Dipinjam</div>
                <div class="stat-value">{{ $totalDipinjam }}</div>
            </div>
            <svg class="stat-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
        </div>

        <div class="stat-card green">
            <div>
                <div class="stat-label">Aktif</div>
                <div class="stat-value">{{ $totalAktif }}</div>
            </div>
            <svg class="stat-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <div class="stat-card amber">
            <div>
                <div class="stat-label">Terlambat</div>
                <div class="stat-value">{{ $totalTerlambat }}</div>
            </div>
            <svg class="stat-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
    </div>

    {{-- Pengajuan Peminjaman --}}
    @if(($pengajuan ?? collect())->count() > 0)
        <div style="background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px 20px; margin-bottom: 20px;">
            <div style="font-weight: 600; color: #374151; margin-bottom: 10px;">📥 Pengajuan Peminjaman</div>
            @foreach($pengajuan as $p)
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 10px 0; border-top: 1px solid #f3f4f6;">
                    <div>
                        <div style="font-weight: 500; color: #111827;">{{ $p->buku->judul ?? '-' }}</div>
                        <div style="font-size: 12px; color: #6b7280;">Diajukan {{ $p->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    @if($p->status === 'menunggu_persetujuan')
                        <span style="background: #dbeafe; color: #1e40af; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500; white-space: nowrap;">⏳ Menunggu Persetujuan Admin</span>
                    @else
                        <span style="background: #f3f4f6; color: #4b5563; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500; white-space: nowrap;">Ditolak</span>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    {{-- Daftar Pinjaman --}}
    @if($bukuDipinjam->count() > 0)
        <div class="pinjam-list">
            @foreach($bukuDipinjam as $pinjam)
                @php
                    $tglPinjam   = \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->startOfDay();
                    $tglKembali  = \Carbon\Carbon::parse($pinjam->tanggal_kembali)->startOfDay();
                    $hariIni     = \Carbon\Carbon::now()->startOfDay();

                    $isMenungguKonfirmasi = $pinjam->status === 'menunggu_konfirmasi';
                    $isTerlambat = !$isMenungguKonfirmasi && $hariIni->greaterThan($tglKembali);
                    $selisihHari = $hariIni->diffInDays($tglKembali, false);
                @endphp

                <div class="pinjam-card {{ $isTerlambat ? 'pinjam-card-late' : ($isMenungguKonfirmasi ? 'pinjam-card-pending' : '') }}">
                    {{-- Header: cover + judul + badge --}}
                    <div class="pinjam-top">
                        <div class="pinjam-cover">
                            <div class="pinjam-cover-inner">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                        </div>

                        <div class="pinjam-title-box">
                            <h3 class="pinjam-title">{{ $pinjam->buku->judul ?? 'Buku tidak ditemukan' }}</h3>
                            <p class="pinjam-author">{{ $pinjam->buku->pengarang ?? '-' }}</p>
                        </div>

                        {{-- Badge Status --}}
                        @if($isMenungguKonfirmasi)
                            <div class="status-badge status-pending">
                                <span class="status-dot"></span>
                                Menunggu Admin
                            </div>
                        @elseif($isTerlambat)
                            <div class="status-badge status-late">
                                <span class="status-dot"></span>
                                Terlambat {{ abs($selisihHari) }}h
                            </div>
                        @elseif($selisihHari == 0)
                            <div class="status-badge status-late" style="background:#fef3c7; color:#92400e;">
                                <span class="status-dot"></span>
                                Hari ini
                            </div>
                        @else
                            <div class="status-badge status-ok">
                                <span class="status-dot"></span>
                                Sisa {{ $selisihHari }}h
                            </div>
                        @endif
                    </div>

                    {{-- Timeline --}}
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-dot timeline-dot-start"></div>
                            <div class="timeline-content">
                                <div class="timeline-label">Pinjam</div>
                                <div class="timeline-value">{{ $tglPinjam->format('d M Y') }}</div>
                            </div>
                        </div>

                        <div class="timeline-item">
                            <div class="timeline-dot {{ $isTerlambat ? 'timeline-dot-late' : 'timeline-dot-end' }}"></div>
                            <div class="timeline-content">
                                <div class="timeline-label">Jatuh Tempo</div>
                                <div class="timeline-value {{ $isTerlambat ? 'text-red' : '' }}">
                                    {{ $tglKembali->format('d M Y') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Keterangan --}}
                    @if($pinjam->keterangan)
                        <div class="keterangan-box">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                            </svg>
                            <span>{{ $pinjam->keterangan }}</span>
                        </div>
                    @endif

                    {{-- Action: Ajukan Pengembalian --}}
                    <div class="pengembalian-box">
                        @if($isMenungguKonfirmasi)
                            <div class="pending-notice">
                                ⏳ Pengajuan pengembalian sudah dikirim dan sedang menunggu konfirmasi admin.
                            </div>
                        @else
                            <form action="{{ route('siswa.ajukanKembali', $pinjam->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="btn-ajukan-kembali"
                                        onclick="return confirm('Ajukan pengembalian buku ini? Status akan menjadi menunggu konfirmasi admin.')">
                                    ↩ Ajukan Pengembalian
                                </button>
                            </form>
                        @endif
                    </div>

                    {{-- Action: Form Ulasan --}}
                    <div class="pinjam-action">
                        @if($pinjam->rating)
                            <div style="background: #fef3c7; padding: 10px; border-radius: 10px; font-size: 12px; color: #92400e; font-family: inherit;">
                                ⭐ <b>{{ $pinjam->rating }}/5</b> - "{{ $pinjam->ulasan }}"
                            </div>
                        @else
                            <form action="{{ route('siswa.peminjaman.ulasan', $pinjam->id) }}" method="POST">
                                @csrf
                                <div style="margin-bottom: 8px;">
                                    <select name="rating" class="form-input-ulasan" required>
                                        <option value="">-- Pilih Rating --</option>
                                        <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Bagus)</option>
                                        <option value="4">⭐⭐⭐⭐ (4 - Bagus)</option>
                                        <option value="3">⭐⭐⭐ (3 - Cukup)</option>
                                        <option value="2">⭐⭐ (2 - Kurang)</option>
                                        <option value="1">⭐ (1 - Sangat Kurang)</option>
                                    </select>
                                </div>
                                <div style="margin-bottom: 8px;">
                                    <textarea name="ulasan" rows="2" class="form-input-ulasan" placeholder="Tulis ulasan buku di sini..." required></textarea>
                                </div>
                                <button type="submit" class="btn-ulasan">
                                    ⭐ Kirim Ulasan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <h3 class="empty-title">Belum ada buku yang dipinjam</h3>
            <p class="empty-desc">Jelajahi katalog dan temukan buku favoritmu.</p>
            <a href="{{ route('siswa.katalog') }}" class="btn-primary" style="display: inline-block; margin-top: 16px;">
                📚 Jelajahi Katalog
            </a>
        </div>
    @endif

    <style>
        .alert-info {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
            font-weight: 500;
        }

        .pinjam-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 16px;
            max-width: 1100px;
        }

        .pinjam-card {
            background: #fff;
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            border-left: 4px solid #4f46e5;
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .pinjam-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(0,0,0,0.08);
        }
        .pinjam-card-late { border-left-color: #dc2626; }
        .pinjam-card-pending { border-left-color: #7c3aed; }

        .pinjam-top {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .pinjam-cover {
            flex-shrink: 0;
        }
        .pinjam-cover-inner {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 8px rgba(79,70,229,0.25);
        }
        .pinjam-cover-inner svg {
            width: 24px;
            height: 24px;
            color: #fff;
        }
        .pinjam-card-late .pinjam-cover-inner {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            box-shadow: 0 3px 8px rgba(220,38,38,0.25);
        }

        .pinjam-title-box {
            flex: 1;
            min-width: 0;
        }
        .pinjam-title {
            font-size: 14px;
            font-weight: 700;
            color: #1f2937;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .pinjam-author {
            font-size: 12px;
            color: #6b7280;
            margin-top: 3px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .status-ok { background: #fef3c7; color: #92400e; }
        .status-late { background: #fee2e2; color: #991b1b; }
        .status-pending { background: #ede9fe; color: #5b21b6; }
        .status-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
        }

        .timeline {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            padding: 10px 12px;
            background: #f9fafb;
            border-radius: 10px;
        }
        .timeline-item {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            min-width: 0;
        }
        .timeline-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
            margin-top: 3px;
            border: 2px solid #fff;
            box-shadow: 0 0 0 1.5px currentColor;
        }
        .timeline-dot-start { color: #4f46e5; background: #4f46e5; }
        .timeline-dot-end   { color: #f59e0b; background: #f59e0b; }
        .timeline-dot-late  { color: #dc2626; background: #dc2626; }
        .timeline-content { min-width: 0; }
        .timeline-label {
            font-size: 10px;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            font-weight: 700;
        }
        .timeline-value {
            font-size: 12px;
            color: #1f2937;
            font-weight: 700;
            margin-top: 1px;
            white-space: nowrap;
        }
        .text-red { color: #dc2626 !important; }

        .keterangan-box {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            padding: 8px 10px;
            background: #eef2ff;
            border-radius: 8px;
            font-size: 12px;
            color: #4338ca;
            line-height: 1.4;
        }

        .pengembalian-box {
            padding-top: 2px;
        }
        .btn-ajukan-kembali {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 2px 6px rgba(124, 58, 237, 0.25);
        }
        .btn-ajukan-kembali:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(124, 58, 237, 0.35);
        }
        .pending-notice {
            background: #f5f3ff;
            border: 1px solid #ddd6fe;
            color: #5b21b6;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.45;
        }

        .pinjam-action {
            padding-top: 4px;
        }
        .form-input-ulasan {
            width: 100%;
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            font-size: 12px;
            font-family: inherit;
            color: #1f2937;
            background: #fff;
            outline: none;
            transition: all 0.2s;
        }
        .form-input-ulasan:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }
        .btn-ulasan {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 2px 6px rgba(245,158,11,0.25);
        }
        .btn-ulasan:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(245,158,11,0.35);
            color: #fff;
        }

        .empty-state {
            background: #fff;
            border-radius: 16px;
            padding: 48px 24px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            max-width: 500px;
        }
        .empty-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, #eef2ff, #e0e7ff);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            color: #4f46e5;
        }
        .empty-icon svg { width: 36px; height: 36px; }
        .empty-title {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
        }
        .empty-desc {
            font-size: 13px;
            color: #6b7280;
            margin-top: 4px;
        }
    </style>
@endsection