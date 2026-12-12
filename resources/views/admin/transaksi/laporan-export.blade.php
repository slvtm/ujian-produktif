<!DOCTYPE html>
@php
    use Carbon\Carbon;

    $labelStatus = [
        'dipinjam'            => 'Dipinjam',
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi Pengembalian',
        'dikembalikan'        => 'Dikembalikan',
        'telat'               => 'Terlambat',
    ];

    $tglCarbon = $tanggal instanceof Carbon ? $tanggal->copy() : Carbon::parse($tanggal ?? now());
    $tglIndo   = $tglCarbon->locale('id')->translatedFormat('l, d F Y');

    $anakBaruList         = $anakBaru ?? collect();
    $bukuDipinjamList      = $bukuDipinjam ?? collect();
    $bukuDikembalikanList = $bukuDikembalikan ?? collect();
    $bukuTelatList        = $bukuTelat ?? collect();

    $tarifDendaPerHari = (int) ($tarifDendaPerHari ?? 1000);
    $totalDendaKembali = 0;
    $totalDendaTelat   = 0;

    $formatTanggal = function ($nilai) {
        if (empty($nilai)) {
            return '-';
        }
        try {
            return ($nilai instanceof Carbon ? $nilai : Carbon::parse($nilai))->format('d/m/Y');
        } catch (\Throwable $e) {
            return '-';
        }
    };

    $formatDatetime = function ($nilai) {
        if (empty($nilai)) {
            return '-';
        }
        try {
            return ($nilai instanceof Carbon ? $nilai : Carbon::parse($nilai))->format('d/m/Y H:i');
        } catch (\Throwable $e) {
            return '-';
        }
    };
@endphp
<html xmlns:o="urn:schemas-microsoft-com:office:office"
      @if(($format ?? 'word') === 'excel')
          xmlns:x="urn:schemas-microsoft-com:office:excel"
      @else
          xmlns:w="urn:schemas-microsoft-com:word"
      @endif
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta charset="UTF-8">
    <title>Laporan Harian Perpustakaan</title>
    <style>
        @if(($format ?? 'word') === 'word')
        @page Section1 { size: 841.9pt 595.3pt; mso-page-orientation: landscape; margin: 1.5cm; }
        div.Section1 { page: Section1; }
        @endif
        body { font-family: Arial, sans-serif; font-size: 11pt; color: #111827; }
        h2 { margin: 0 0 4px 0; font-size: 15pt; }
        h3 { margin: 18px 0 6px 0; font-size: 12pt; }
        p { margin: 0 0 12px 0; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 14px; }
        th, td { border: 1px solid #000; padding: 5px 8px; vertical-align: top; }
        th { background: #e5e7eb; text-align: left; }
        td.teks { mso-number-format: "\@"; }
        td.angka, th.angka { text-align: right; }
        tr.total-row td { background: #f3f4f6; font-weight: bold; }
    </style>
</head>
<body>
<div class="Section1">
    <h2>Laporan Harian Perpustakaan</h2>
    <p>
        {{ $tglIndo }} &mdash;
        Anak Baru: {{ $anakBaruList->count() }} |
        Dipinjam: {{ $bukuDipinjamList->count() }} |
        Dikembalikan: {{ $bukuDikembalikanList->count() }} |
        Telat: {{ $bukuTelatList->count() }}
    </p>

    {{-- 1. Data Anak yang Baru Dibuat --}}
    <h3>1. Data Anak yang Baru Dibuat</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NISN</th>
                <th>Nama Lengkap</th>
                <th>Username</th>
                <th>Telepon</th>
                <th>Email</th>
                <th>Waktu Daftar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($anakBaruList as $anak)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="teks">{{ $anak->nisn ?? '-' }}</td>
                    <td>{{ $anak->nama ?? $anak->name ?? '-' }}</td>
                    <td>{{ $anak->username ?? '-' }}</td>
                    <td class="teks">{{ $anak->telepon ?? '-' }}</td>
                    <td>{{ $anak->email ?? '-' }}</td>
                    <td>{{ $formatDatetime($anak->created_at ?? null) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Belum ada data anak baru hari ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- 2. Data Buku Dipinjam --}}
    <h3>2. Data Buku Dipinjam</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Peminjam</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bukuDipinjamList as $t)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="teks">{{ $t->kode_transaksi ?? '-' }}</td>
                    <td>{{ $t->user->nama ?? $t->user->name ?? '-' }}</td>
                    <td class="teks">{{ $t->buku->kode_buku ?? '-' }}</td>
                    <td>{{ $t->buku->judul ?? '-' }}</td>
                    <td>{{ $formatTanggal($t->tanggal_pinjam ?? null) }}</td>
                    <td>{{ $formatTanggal($t->tanggal_kembali ?? null) }}</td>
                    <td>{{ $labelStatus[$t->status ?? ''] ?? ucfirst((string) ($t->status ?? '-')) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;">Belum ada buku yang dipinjam hari ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- 3. Data Buku Dikembalikan --}}
    <h3>3. Data Buku Dikembalikan</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Peminjam</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th class="angka">Denda</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bukuDikembalikanList as $t)
                @php
                    $tglDikembalikan = $t->tanggal_dikembalikan ?? ($t->updated_at ?? null);
                    $dendaKembali    = max(0, (int) ($t->denda ?? 0));
                    $totalDendaKembali += $dendaKembali;
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="teks">{{ $t->kode_transaksi ?? '-' }}</td>
                    <td>{{ $t->user->nama ?? $t->user->name ?? '-' }}</td>
                    <td class="teks">{{ $t->buku->kode_buku ?? '-' }}</td>
                    <td>{{ $t->buku->judul ?? '-' }}</td>
                    <td>{{ $formatTanggal($t->tanggal_pinjam ?? null) }}</td>
                    <td>{{ $formatTanggal($tglDikembalikan) }}</td>
                    <td class="angka">Rp {{ number_format($dendaKembali, 0, ',', '.') }}</td>
                    <td>{{ $labelStatus[$t->status ?? ''] ?? ucfirst((string) ($t->status ?? '-')) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;">Belum ada buku yang dikembalikan hari ini.</td>
                </tr>
            @endforelse
            @if($bukuDikembalikanList->count() > 0)
                <tr class="total-row">
                    <td colspan="7" class="angka">Total Denda Pengembalian</td>
                    <td class="angka">Rp {{ number_format($totalDendaKembali, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            @endif
        </tbody>
    </table>

    {{-- 4. Data Buku yang Telat --}}
    <h3>4. Data Buku yang Telat</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Peminjam</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                <th>Keterlambatan</th>
                <th class="angka">Denda</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bukuTelatList as $t)
                @php
                    $batas = !empty($t->tanggal_kembali)
                        ? ($t->tanggal_kembali instanceof Carbon ? $t->tanggal_kembali->copy() : Carbon::parse($t->tanggal_kembali))->startOfDay()
                        : null;

                    $acuanRaw = $t->tanggal_dikembalikan ?? $tglCarbon;
                    $acuan    = ($acuanRaw instanceof Carbon ? $acuanRaw->copy() : Carbon::parse($acuanRaw))->startOfDay();

                    $hariTelat = ($batas && $acuan->gt($batas))
                        ? max(0, (int) $batas->diffInDays($acuan, false))
                        : 0;

                    $dendaTersimpan = max(0, (int) ($t->denda ?? 0));
                    $dendaItem      = $dendaTersimpan > 0 ? $dendaTersimpan : ($hariTelat * $tarifDendaPerHari);

                    $totalDendaTelat += $dendaItem;
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="teks">{{ $t->kode_transaksi ?? '-' }}</td>
                    <td>{{ $t->user->nama ?? $t->user->name ?? '-' }}</td>
                    <td class="teks">{{ $t->buku->kode_buku ?? '-' }}</td>
                    <td>{{ $t->buku->judul ?? '-' }}</td>
                    <td>{{ $formatTanggal($t->tanggal_pinjam ?? null) }}</td>
                    <td>{{ $formatTanggal($t->tanggal_kembali ?? null) }}</td>
                    <td>{{ $hariTelat > 0 ? $hariTelat . ' hari' : 'Terlambat' }}</td>
                    <td class="angka">Rp {{ number_format($dendaItem, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;">Tidak ada buku yang telat pada tanggal ini.</td>
                </tr>
            @endforelse
            @if($bukuTelatList->count() > 0)
                <tr class="total-row">
                    <td colspan="8" class="angka">Total Denda Keterlambatan</td>
                    <td class="angka">Rp {{ number_format($totalDendaTelat, 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
</body>
</html>