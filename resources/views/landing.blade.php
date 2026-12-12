<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pustaka Digital — Sistem Peminjaman Buku Online</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #faf8ff;
            color: #1e1b4b;
            line-height: 1.65;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 22px;
        }

        /* Navbar */
        header {
            background-color: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #ede9fe;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 72px;
            gap: 16px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 1.2rem;
            font-weight: 800;
            color: #1e1b4b;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            box-shadow: 0 8px 20px -6px rgba(124, 58, 237, 0.55);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
            font-size: 0.95rem;
            font-weight: 500;
            color: #5b527a;
        }

        .nav-links a:hover {
            color: #7c3aed;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.93rem;
            cursor: pointer;
            transition: transform 0.15s ease, background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .btn:active {
            transform: scale(0.98);
        }

        .btn-primary {
            background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
            color: #ffffff;
            border: 1px solid #6d28d9;
            box-shadow: 0 10px 22px -8px rgba(124, 58, 237, 0.65);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #6d28d9 0%, #5b21b6 100%);
            transform: translateY(-1px);
        }

        .btn-outline {
            border: 1px solid #ddd6fe;
            color: #1e1b4b;
            background-color: #ffffff;
        }

        .btn-outline:hover {
            background-color: #f5f3ff;
            border-color: #c4b5fd;
        }

        .btn-light {
            background-color: #ffffff;
            color: #5b21b6;
            border: 1px solid #ffffff;
            box-shadow: 0 10px 24px -8px rgba(30, 27, 75, 0.35);
        }

        .btn-light:hover {
            background-color: #f5f3ff;
            transform: translateY(-1px);
        }

        /* Hero Section */
        .hero-wrap {
            background:
                radial-gradient(circle at 12% 18%, rgba(124, 58, 237, 0.14), transparent 42%),
                radial-gradient(circle at 88% 12%, rgba(168, 85, 247, 0.15), transparent 38%),
                linear-gradient(180deg, #ffffff 0%, #faf8ff 100%);
            border-bottom: 1px solid #ede9fe;
            padding: 40px 0 74px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.12fr 0.98fr;
            gap: 44px;
            align-items: center;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #f5f3ff;
            border: 1px solid #ddd6fe;
            color: #6d28d9;
            font-size: 0.82rem;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 18px;
        }

        .hero-content h1 {
            font-size: 2.7rem;
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: #1e1b4b;
            margin-bottom: 18px;
        }

        .hero-content h1 span {
            background: linear-gradient(135deg, #7c3aed 0%, #c026d3 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-content p {
            font-size: 1.05rem;
            color: #5b527a;
            margin-bottom: 28px;
            max-width: 560px;
        }

        .hero-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .hero-metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(120px, 1fr));
            gap: 14px;
            padding-top: 22px;
            border-top: 1px solid #ede9fe;
        }

        .metric-box {
            background: #ffffff;
            border: 1px solid #ede9fe;
            border-radius: 14px;
            padding: 14px 16px;
        }

        .metric-box strong {
            display: block;
            font-size: 1.45rem;
            line-height: 1.2;
            color: #6d28d9;
        }

        .metric-box span {
            font-size: 0.82rem;
            color: #6b628a;
            font-weight: 500;
        }

        /* Hero Preview Card */
        .preview-card {
            background: #ffffff;
            border: 1px solid #ede9fe;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 24px 50px -18px rgba(76, 29, 149, 0.15);
        }

        .preview-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 16px;
            margin-bottom: 16px;
            border-bottom: 1px solid #f3e8ff;
        }

        .preview-title {
            font-weight: 700;
            font-size: 0.98rem;
            color: #1e1b4b;
        }

        .status-pill {
            background: #f3e8ff;
            color: #6d28d9;
            font-size: 0.76rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .summary-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 16px;
        }

        .summary-tile {
            padding: 14px 16px;
            border-radius: 14px;
            background: #faf8ff;
            border: 1px solid #ede9fe;
        }

        .summary-tile small {
            display: block;
            font-size: 0.78rem;
            color: #6b628a;
            margin-bottom: 4px;
        }

        .summary-tile strong {
            font-size: 1.35rem;
            color: #1e1b4b;
        }

        .book-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 12px;
            background: #faf8ff;
            border: 1px solid #f3e8ff;
            margin-bottom: 10px;
        }

        .book-row:last-of-type {
            margin-bottom: 0;
        }

        .book-meta strong {
            display: block;
            font-size: 0.9rem;
            color: #1e1b4b;
        }

        .book-meta small {
            color: #6b628a;
            font-size: 0.79rem;
        }

        .tag-purple {
            background: #ede9fe;
            color: #6d28d9;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 8px;
            white-space: nowrap;
        }

        .tag-plum {
            background: #fae8ff;
            color: #a21caf;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 8px;
            white-space: nowrap;
        }

        .preview-note {
            margin-top: 14px;
            padding: 12px 14px;
            border-radius: 12px;
            background: #f5f3ff;
            color: #5b21b6;
            font-size: 0.83rem;
            font-weight: 500;
        }

        /* Sections */
        .section {
            padding: 72px 0;
        }

        .section-header {
            text-align: center;
            max-width: 620px;
            margin: 0 auto 44px;
        }

        .section-kicker {
            display: inline-block;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #7c3aed;
            margin-bottom: 8px;
        }

        .section-header h2 {
            font-size: 2rem;
            line-height: 1.25;
            margin-bottom: 10px;
            color: #1e1b4b;
        }

        .section-header p {
            color: #6b628a;
            font-size: 1rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }

        .card {
            background-color: #ffffff;
            border: 1px solid #ede9fe;
            border-radius: 16px;
            padding: 28px 24px;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 34px -16px rgba(76, 29, 149, 0.14);
            border-color: #c4b5fd;
        }

        .icon-box {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: #f5f3ff;
            color: #7c3aed;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .card h3 {
            font-size: 1.18rem;
            margin-bottom: 10px;
            color: #1e1b4b;
        }

        .card p {
            color: #5b527a;
            font-size: 0.95rem;
        }

        .step-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.92rem;
            margin-bottom: 16px;
        }

        /* CTA Banner */
        .cta-box {
            background: linear-gradient(135deg, #4c1d95 0%, #6d28d9 55%, #9333ea 100%);
            color: #ffffff;
            border-radius: 22px;
            padding: 52px 32px;
            text-align: center;
            box-shadow: 0 24px 48px -18px rgba(76, 29, 149, 0.45);
        }

        .cta-box h2 {
            font-size: 2rem;
            margin-bottom: 12px;
        }

        .cta-box p {
            color: #f3e8ff;
            max-width: 580px;
            margin: 0 auto 26px;
            font-size: 1rem;
        }

        /* Footer */
        footer {
            border-top: 1px solid #ede9fe;
            background-color: #ffffff;
            padding: 26px 0;
            margin-top: 32px;
            text-align: center;
            font-size: 0.9rem;
            color: #6b628a;
        }

        @media (max-width: 900px) {
            .hero-grid {
                grid-template-columns: 1fr;
            }

            .hero-content h1 {
                font-size: 2.2rem;
            }
        }

        @media (max-width: 640px) {
            .nav-links {
                display: none;
            }

            .hero-content h1 {
                font-size: 1.85rem;
            }

            .hero-metrics {
                grid-template-columns: 1fr;
            }

            .cta-box {
                padding: 38px 20px;
            }
        }
    </style>
</head>
<body>
    @php
        $jumlahAnggotaTampil = $jumlahAnggota ?? ($totalAnggota ?? 0);
        $jumlahMeminjamTampil = $jumlahMeminjam ?? ($totalDipinjam ?? ($pinjamanAktif ?? 0));
        $totalBukuTampil = $totalBuku ?? 0;
        $loginUrl = Route::has('login') ? route('login') : url('/login');
    @endphp

    <header>
        <div class="container nav">
            <a href="{{ url('/') }}" class="brand">
                <span class="brand-mark">📚</span>
                <span>Pustaka Digital</span>
            </a>

            <nav class="nav-links">
                <a href="#fitur">Fitur Unggulan</a>
                <a href="#alur">Cara Pinjam</a>
            </nav>

            <div>
                <a href="{{ $loginUrl }}" class="btn btn-primary">Login</a>
            </div>
        </div>
    </header>

    <main>
        <section class="hero-wrap">
            <div class="container hero-grid">
                <div class="hero-content">
                    <span class="badge">✨ Perpustakaan Modern &amp; Terintegrasi</span>
                    <h1>Pinjam &amp; Kelola Buku Jadi <span>Lebih Mudah</span></h1>
                    <p>
                        Jelajahi katalog buku, ajukan peminjaman secara praktis, dan pantau status
                        serta jadwal pengembalian dalam satu dashboard yang rapi.
                    </p>

                    <div class="hero-buttons">
                        <a href="#fitur" class="btn btn-primary">Jelajahi Fitur</a>
                    </div>

                    <div class="hero-metrics">
                        <div class="metric-box">
                            <strong>{{ number_format($jumlahAnggotaTampil) }}</strong>
                            <span>Jumlah Anggota</span>
                        </div>
                        <div class="metric-box">
                            <strong>{{ number_format($jumlahMeminjamTampil) }}</strong>
                            <span>Sedang Meminjam</span>
                        </div>
                        <div class="metric-box">
                            <strong>{{ number_format($totalBukuTampil) }}</strong>
                            <span>Koleksi Buku</span>
                        </div>
                    </div>
                </div>

                <div class="preview-card">
                    <div class="preview-top">
                        <span class="preview-title">Ringkasan Aktivitas Perpustakaan</span>
                        <span class="status-pill">Aktif Saat Ini</span>
                    </div>

                    <div class="summary-stats">
                        <div class="summary-tile">
                            <small>Anggota Terdaftar</small>
                            <strong>{{ number_format($jumlahAnggotaTampil) }} Anggota</strong>
                        </div>
                        <div class="summary-tile">
                            <small>Transaksi Meminjam</small>
                            <strong>{{ number_format($jumlahMeminjamTampil) }} Pinjaman</strong>
                        </div>
                    </div>

                    @forelse ($bukuTerbaru ?? [] as $buku)
                        @php
                            $judul = data_get($buku, 'judul') ?? data_get($buku, 'title') ?? 'Judul Buku';
                            $penulis = data_get($buku, 'penulis') ?? data_get($buku, 'author') ?? data_get($buku, 'kategori') ?? 'Koleksi Perpustakaan';
                            $stok = data_get($buku, 'stok') ?? data_get($buku, 'stock') ?? null;
                        @endphp
                        <div class="book-row">
                            <div class="book-meta">
                                <strong>{{ $judul }}</strong>
                                <small>{{ $penulis }}</small>
                            </div>
                            @if (!is_null($stok))
                                <span class="{{ (int) $stok > 0 ? 'tag-purple' : 'tag-plum' }}">
                                    {{ (int) $stok > 0 ? 'Stok: ' . $stok : 'Habis' }}
                                </span>
                            @else
                                <span class="tag-purple">Tersedia</span>
                            @endif
                        </div>
                    @empty
                        <div class="book-row">
                            <div class="book-meta">
                                <strong>Belum ada data buku tercatat</strong>
                                <small>Koleksi buku akan tampil otomatis setelah ditambahkan</small>
                            </div>
                            <span class="tag-plum">Kosong</span>
                        </div>
                    @endforelse

                    <div class="preview-note">
                        Saat ini terdapat <strong>{{ number_format($jumlahAnggotaTampil) }}</strong> anggota dan
                        <strong>{{ number_format($jumlahMeminjamTampil) }}</strong> peminjaman aktif pada sistem.
                    </div>
                </div>
            </div>
        </section>

        <section id="fitur" class="section">
            <div class="container">
                <div class="section-header">
                    <span class="section-kicker">Fitur Utama</span>
                    <h2>Semua Kebutuhan Peminjaman di Satu Tempat</h2>
                    <p>Dirancang agar proses baca, pinjam, dan pengelolaan data berjalan lebih tertib.</p>
                </div>

                <div class="grid-3">
                    <div class="card">
                        <div class="icon-box">📖</div>
                        <h3>Katalog &amp; Cek Stok</h3>
                        <p>Cari judul buku yang dibutuhkan dan cek ketersediaannya sebelum meminjam.</p>
                    </div>
                    <div class="card">
                        <div class="icon-box">📋</div>
                        <h3>Pencatatan Rapi</h3>
                        <p>Setiap peminjaman dan pengembalian tercatat otomatis sehingga mudah ditelusuri.</p>
                    </div>
                    <div class="card">
                        <div class="icon-box">⏰</div>
                        <h3>Pantau Tenggat Waktu</h3>
                        <p>Ketahui batas waktu pengembalian buku aktif agar terhindar dari keterlambatan.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="alur" class="section" style="padding-top: 12px;">
            <div class="container">
                <div class="section-header">
                    <span class="section-kicker">Langkah Singkat</span>
                    <h2>Cara Meminjam Buku</h2>
                    <p>Tiga langkah sederhana untuk mulai menggunakan layanan perpustakaan</p>
                </div>

                <div class="grid-3">
                    <div class="card">
                        <div class="step-badge">01</div>
                        <h3>Login ke Akun</h3>
                        <p>Masuk memakai akun terdaftar sesuai peran Anda di dalam sistem.</p>
                    </div>
                    <div class="card">
                        <div class="step-badge">02</div>
                        <h3>Pilih &amp; Ajukan Buku</h3>
                        <p>Temukan buku pilihan pada katalog dan lakukan proses peminjaman.</p>
                    </div>
                    <div class="card">
                        <div class="step-badge">03</div>
                        <h3>Kembalikan Tepat Waktu</h3>
                        <p>Pantau jadwal pengembalian dan selesaikan transaksi sesuai ketentuan.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" style="padding-top: 20px;">
            <div class="container">
                <div class="cta-box">
                    <h2>Mulai Akses Perpustakaan Sekarang</h2>
                    <p>Login untuk membuka dashboard, melihat katalog buku, dan memantau riwayat peminjaman Anda.</p>
                    <a href="{{ $loginUrl }}" class="btn btn-light">Login ke Akun</a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            &copy; {{ date('Y') }} Pustaka Digital. Seluruh hak cipta dilindungi.
        </div>
    </footer>
</body>
</html>