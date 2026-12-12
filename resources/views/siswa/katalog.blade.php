@extends('layouts.siswa')

@section('title', 'Katalog Buku')

@section('content')
    {{-- Header --}}
    <div style="margin-bottom: 20px;">
        <h2 style="font-size: 20px; font-weight: 700; color: #1f2937;">
            📚 Katalog Buku Perpustakaan
        </h2>
        <p style="font-size: 13px; color: #6b7280; margin-top: 4px;">
            Temukan buku favoritmu dan ajukan peminjaman.
        </p>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    {{-- Filter & Pencarian --}}
    <div class="card" style="padding: 16px;">
        <form method="GET" style="display: flex; flex-wrap: wrap; gap: 8px;">
            <input type="text" name="q"
                   placeholder="🔍 Cari judul / pengarang / kode buku..."
                   value="{{ request('q') }}"
                   style="flex: 1; min-width: 200px; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; font-family: inherit;">

            <select name="kategori"
                    style="padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; font-family: inherit; background: #fff;">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>
                        {{ $kat }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn-primary" style="padding: 10px 20px;">
                Cari
            </button>

            @if(request()->hasAny(['q', 'kategori']))
                <a href="{{ route('siswa.katalog') }}" class="btn-secondary" style="padding: 10px 20px;">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Hasil --}}
    @if($bukus->count() > 0)
        <p style="font-size: 13px; color: #6b7280; margin-bottom: 12px;">
            Menampilkan {{ $bukus->count() }} dari {{ $bukus->total() }} buku
        </p>

        <div class="book-grid">
            @foreach($bukus as $buku)
                @php
                    $ulasanBuku = $buku->peminjaman
                        ? $buku->peminjaman
                            ->whereNotNull('ulasan')
                            ->filter(fn ($trx) => trim((string) $trx->ulasan) !== '')
                            ->values()
                        : collect();
                @endphp

                <div class="book-card">
                    {{-- Cover --}}
                    <div class="book-cover">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 48px; height: 48px; color: rgba(255,255,255,0.85);">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>

                        <span class="book-stock {{ $buku->stok > 0 ? 'book-stock-ok' : 'book-stock-empty' }}">
                            {{ $buku->stok > 0 ? 'Stok: '.$buku->stok : 'Habis' }}
                        </span>

                        @if($buku->kategori)
                            <span class="book-category">{{ $buku->kategori }}</span>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="book-info">
                        <h3 class="book-title">{{ $buku->judul }}</h3>
                        <p class="book-author">{{ $buku->pengarang }}</p>
                        <div class="book-meta">
                            <p>{{ $buku->penerbit }} · {{ $buku->tahun_terbit }}</p>
                            <p style="font-family: monospace;">{{ $buku->kode_buku }}</p>
                        </div>

                        {{-- Action --}}
                        <div class="book-action">
                            @if($buku->stok > 0)
                                <button type="button"
                                        class="btn-primary"
                                        style="width: 100%;"
                                        onclick="openPinjamModal({{ $buku->id }}, @js($buku->judul), @js($buku->pengarang), @js($ulasanBuku))">
                                    📖 Ajukan Pinjam
                                </button>
                            @else
                                <button disabled class="btn-disabled" style="width: 100%;">
                                    Stok Habis
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="margin-top: 24px;">
            {{ $bukus->links() }}
        </div>
    @else
        <div class="card" style="text-align: center; padding: 48px 24px;">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"
                 style="width: 64px; height: 64px; color: #d1d5db; margin: 0 auto 12px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <h3 style="font-size: 18px; font-weight: 700; color: #1f2937;">Buku tidak ditemukan</h3>
            <p style="font-size: 14px; color: #6b7280; margin-top: 4px;">
                Coba ubah kata kunci atau filter kategori.
            </p>
            <a href="{{ route('siswa.katalog') }}" class="btn-primary" style="margin-top: 16px; display: inline-block;">
                Lihat Semua Buku
            </a>
        </div>
    @endif

    {{-- ===== MODAL KONFIRMASI PINJAM ===== --}}
    <div id="pinjamModal" class="modal-overlay" style="display: none;">
        <div class="modal-box">
            <div class="modal-header">
                <h3>📖 Ajukan Peminjaman</h3>
                <button type="button" onclick="closePinjamModal()" class="modal-close">&times;</button>
            </div>

            <form id="pinjamForm" method="POST" action="">
                @csrf

                <div class="modal-body">
                    {{-- Info Buku --}}
                    <div class="modal-book-info">
                        <div class="modal-book-icon">📚</div>
                        <div>
                            <div class="modal-book-title" id="modalJudul">-</div>
                            <div class="modal-book-author" id="modalPengarang">-</div>
                        </div>
                    </div>

                    {{-- Nama Peminjam --}}
                    <div class="form-group">
                        <label>Nama Peminjam</label>
                        <input type="text" value="{{ Auth::user()->nama ?? Auth::user()->name ?? 'Siswa' }}" readonly
                               style="background: #f9fafb; color: #6b7280;">
                    </div>

                    {{-- Tanggal Pinjam --}}
                    <div class="form-group">
                        <label>Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" id="inputTglPinjam"
                               value="{{ date('Y-m-d') }}" required>
                    </div>

                    {{-- Tanggal Kembali --}}
                    <div class="form-group">
                        <label>Tanggal Kembali <span style="color: #dc2626;">*</span></label>
                        <input type="date" name="tanggal_kembali" id="inputTglKembali"
                               value="{{ date('Y-m-d', strtotime('+2 days')) }}" required>
                        <small style="color: #6b7280; font-size: 12px; display: block; margin-top: 4px;">
                            Maksimal 2 hari dari tanggal pinjam. Melebihi batas waktu akan dikenakan denda.
                        </small>
                    </div>

                    {{-- Keterangan --}}
                    <div class="form-group">
                        <label>Keterangan (opsional)</label>
                        <textarea name="keterangan" rows="2"
                                  placeholder="Contoh: Untuk tugas sekolah..."
                                  style="resize: vertical;"></textarea>
                    </div>

                    {{-- HASIL ULASAN ORANG LAIN --}}
                    <div class="form-group">
                        <label>💬 Ulasan Pembaca Lain</label>
                        <div id="modalUlasanContainer" style="max-height: 150px; overflow-y: auto; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 10px;">
                            <p style="font-size: 12px; color: #9ca3af; text-align: center; margin: 0;">Memuat ulasan...</p>
                        </div>
                    </div>

                    <div class="modal-alert" style="margin-top: 14px;">
                        ⚠️ Ini baru pengajuan. Buku resmi dipinjam setelah disetujui admin, dan batas pengembalian 2 hari dihitung sejak disetujui. Keterlambatan akan dikenakan denda sesuai ketentuan.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" onclick="closePinjamModal()" class="btn-secondary">
                        Batal
                    </button>
                    <button type="submit" class="btn-primary">
                        ✓ Ajukan Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- CSS Khusus Katalog --}}
    <style>
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 16px;
        }
        .book-card {
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            transition: all 0.15s;
            display: flex;
            flex-direction: column;
        }
        .book-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }
        .book-cover {
            height: 140px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .book-stock {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .book-stock-ok { background: #fff; color: #059669; }
        .book-stock-empty { background: #dc2626; color: #fff; }
        .book-category {
            position: absolute;
            top: 10px;
            left: 10px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            background: rgba(255,255,255,0.9);
            color: #374151;
        }
        .book-info {
            padding: 16px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .book-title {
            font-size: 15px;
            font-weight: 700;
            color: #1f2937;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .book-author {
            font-size: 13px;
            color: #6b7280;
            margin-top: 4px;
        }
        .book-meta {
            margin-top: 8px;
            font-size: 12px;
            color: #9ca3af;
            line-height: 1.5;
        }
        .book-action {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid #f3f4f6;
        }
        .btn-disabled {
            padding: 9px 18px;
            background: #e5e7eb;
            color: #9ca3af;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: not-allowed;
            font-family: inherit;
        }

        /* ===== MODAL ===== */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 20px;
            animation: fadeIn 0.15s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .modal-box {
            background: #fff;
            border-radius: 14px;
            width: 100%;
            max-width: 480px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
            animation: slideUp 0.2s ease;
        }
        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 24px;
            border-bottom: 1px solid #e5e7eb;
        }
        .modal-header h3 {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
        }
        .modal-close {
            background: none;
            border: none;
            font-size: 26px;
            color: #9ca3af;
            cursor: pointer;
            line-height: 1;
            padding: 0 4px;
        }
        .modal-close:hover { color: #1f2937; }
        .modal-body { padding: 20px 24px; }
        .modal-book-info {
            display: flex;
            gap: 12px;
            padding: 12px;
            background: #eef2ff;
            border-radius: 10px;
            margin-bottom: 16px;
        }
        .modal-book-icon {
            width: 44px;
            height: 44px;
            background: #4f46e5;
            color: #fff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .modal-book-title {
            font-size: 14px;
            font-weight: 700;
            color: #1f2937;
            line-height: 1.3;
        }
        .modal-book-author {
            font-size: 12px;
            color: #6b7280;
            margin-top: 2px;
        }
        .form-group { margin-bottom: 14px; }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: #1f2937;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        .modal-alert {
            padding: 10px 12px;
            background: #fef3c7;
            color: #92400e;
            border-radius: 8px;
            font-size: 12px;
            line-height: 1.5;
        }
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 16px 24px;
            border-top: 1px solid #e5e7eb;
            background: #f9fafb;
        }
    </style>

    {{-- SCRIPT MODAL --}}
    <script>
        function openPinjamModal(bukuId, judul, pengarang, ulasanList) {
            document.getElementById('modalJudul').textContent = judul;
            document.getElementById('modalPengarang').textContent = pengarang;
            document.getElementById('pinjamForm').action = '/siswa/pinjam/' + bukuId;

            const container = document.getElementById('modalUlasanContainer');
            container.innerHTML = '';

            const items = Array.isArray(ulasanList)
                ? ulasanList
                : Object.values(ulasanList || {});

            if (items.length > 0) {
                items.forEach((item, index) => {
                    const div = document.createElement('div');
                    div.style.cssText = 'padding: 6px 0; font-size: 12px; color: #374151;' +
                        (index < items.length - 1 ? ' border-bottom: 1px solid #e5e7eb;' : '');

                    const namaPengulas = item.user?.nama || item.user?.name || 'Siswa';
                    const ratingText = item.rating ? `⭐ ${item.rating}/5 · ` : '';

                    const header = document.createElement('div');
                    header.style.cssText = 'font-weight: 600; color: #1f2937; margin-bottom: 2px;';
                    header.textContent = `${ratingText}${namaPengulas}`;

                    const body = document.createElement('p');
                    body.style.cssText = 'margin: 0; color: #4b5563;';
                    body.textContent = `"${item.ulasan}"`;

                    div.appendChild(header);
                    div.appendChild(body);
                    container.appendChild(div);
                });
            } else {
                const empty = document.createElement('p');
                empty.style.cssText = 'font-size: 12px; color: #9ca3af; text-align: center; margin: 4px 0;';
                empty.textContent = 'Belum ada ulasan untuk buku ini.';
                container.appendChild(empty);
            }

            document.getElementById('pinjamModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closePinjamModal() {
            document.getElementById('pinjamModal').style.display = 'none';
            document.body.style.overflow = '';
        }

        document.getElementById('pinjamModal')?.addEventListener('click', function (e) {
            if (e.target === this) closePinjamModal();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closePinjamModal();
        });

        document.getElementById('inputTglPinjam')?.addEventListener('change', function () {
            const tglPinjam = new Date(this.value);
            if (!isNaN(tglPinjam.getTime())) {
                tglPinjam.setDate(tglPinjam.getDate() + 2);
                document.getElementById('inputTglKembali').value =
                    tglPinjam.toISOString().split('T')[0];
            }
        });
    </script>
@endsection