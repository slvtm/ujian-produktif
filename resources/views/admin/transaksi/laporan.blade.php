@extends('layouts.admin')
@section('title', 'Laporan Hari Ini')

@section('content')
@php
    $labelStatus = [
        'dipinjam'            => 'Dipinjam',
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi Pengembalian',
        'dikembalikan'        => 'Dikembalikan',
        'telat'               => 'Terlambat',
    ];
    $tglIndo = $tanggal->copy()->locale('id')->translatedFormat('l, d F Y');

    $anakBaruList         = $anakBaru ?? collect();
    $bukuDipinjamList      = $bukuDipinjam ?? collect();
    $bukuDikembalikanList = $bukuDikembalikan ?? collect();
    $bukuTelatList        = $bukuTelat ?? collect();

    $tarifDendaPerHari = $tarifDendaPerHari ?? 1000;
    $totalDendaTelat   = 0;
@endphp

<div class="card" style="background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
        <div>
            <h3 class="card-title" style="margin: 0 0 4px 0; font-weight: bold; color: #333;">📊 Laporan Harian</h3>
            <p style="margin: 0; color: #64748b; font-size: 13.5px;">{{ $tglIndo }}</p>
        </div>

        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <a href="{{ route('admin.transaksi.laporan.excel', ['tanggal' => $tanggal->format('Y-m-d')]) }}"
               style="background-color: #16a34a; color: #fff; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none;">
                Export Excel
            </a>
            <a href="{{ route('admin.transaksi.laporan.word', ['tanggal' => $tanggal->format('Y-m-d')]) }}"
               style="background-color: #2563eb; color: #fff; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none;">
                Export Word
            </a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; margin-bottom: 24px;">
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px;">
            <div style="font-size: 12px; color: #64748b;">Anak Baru</div>
            <div style="font-size: 20px; font-weight: 700; color: #1e293b;">{{ $anakBaruList->count() }}</div>
        </div>
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px;">
            <div style="font-size: 12px; color: #64748b;">Buku Dipinjam</div>
            <div style="font-size: 20px; font-weight: 700; color: #1e293b;">{{ $bukuDipinjamList->count() }}</div>
        </div>
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px;">
            <div style="font-size: 12px; color: #64748b;">Buku Dikembalikan</div>
            <div style="font-size: 20px; font-weight: 700; color: #1e293b;">{{ $bukuDikembalikanList->count() }}</div>
        </div>
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px;">
            <div style="font-size: 12px; color: #64748b;">Buku Telat</div>
            <div style="font-size: 20px; font-weight: 700; color: #dc2626;">{{ $bukuTelatList->count() }}</div>
        </div>
    </div>

    {{-- 1. Data Anak yang Baru Dibuat --}}
    <h4 style="margin: 16px 0 8px; font-weight: 700; color: #1e293b;">1. Data Anak yang Baru Dibuat</h4>
    <div style="overflow-x: auto; margin-bottom: 22px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13.5px;">
            <thead>
                <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 10px 12px;">No</th>
                    <th style="padding: 10px 12px;">NISN</th>
                    <th style="padding: 10px 12px;">Nama Lengkap</th>
                    <th style="padding: 10px 12px;">Username</th>
                    <th style="padding: 10px 12px;">Telepon</th>
                    <th style="padding: 10px 12px;">Email</th>
                    <th style="padding: 10px 12px;">Waktu Daftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anakBaruList as $anak)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 10px 12px;">{{ $loop->iteration }}</td>
                        <td style="padding: 10px 12px;">{{ $anak->nisn ?? '-' }}</td>
                        <td style="padding: 10px 12px;">{{ $anak->nama ?? $anak->name ?? '-' }}</td>
                        <td style="padding: 10px 12px;">{{ $anak->username ?? '-' }}</td>
                        <td style="padding: 10px 12px;">{{ $anak->telepon ?? '-' }}</td>
                        <td style="padding: 10px 12px;">{{ $anak->email ?? '-' }}</td>
                        <td style="padding: 10px 12px;">{{ optional($anak->created_at)->format('d/m/Y H:i') ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 18px; color: #9ca3af;">Belum ada data anak baru hari ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 2. Data Buku Dipinjam --}}
    <h4 style="margin: 16px 0 8px; font-weight: 700; color: #1e293b;">2. Data Buku Dipinjam</h4>
    <div style="overflow-x: auto; margin-bottom: 22px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13.5px;">
            <thead>
                <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 10px 12px;">No</th>
                    <th style="padding: 10px 12px;">Peminjam</th>
                    <th style="padding: 10px 12px;">Buku</th>
                    <th style="padding: 10px 12px;">Tgl Pinjam</th>
                    <th style="padding: 10px 12px;">Batas Kembali</th>
                    <th style="padding: 10px 12px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukuDipinjamList as $t)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 10px 12px;">{{ $loop->iteration }}</td>
                        <td style="padding: 10px 12px;">{{ $t->user->nama ?? $t->user->name ?? '-' }}</td>
                        <td style="padding: 10px 12px;">{{ $t->buku->judul ?? '-' }}</td>
                        <td style="padding: 10px 12px;">{{ $t->tanggal_pinjam ? $t->tanggal_pinjam->format('d/m/Y') : '-' }}</td>
                        <td style="padding: 10px 12px;">{{ $t->tanggal_kembali ? $t->tanggal_kembali->format('d/m/Y') : '-' }}</td>
                        <td style="padding: 10px 12px;">{{ $labelStatus[$t->status] ?? ucfirst($t->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 18px; color: #9ca3af;">Belum ada buku yang dipinjam hari ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 3. Data Buku Dikembalikan --}}
    <h4 style="margin: 16px 0 8px; font-weight: 700; color: #1e293b;">3. Data Buku Dikembalikan</h4>
    <div style="overflow-x: auto; margin-bottom: 22px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13.5px;">
            <thead>
                <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 10px 12px;">No</th>
                    <th style="padding: 10px 12px;">Peminjam</th>
                    <th style="padding: 10px 12px;">Buku</th>
                    <th style="padding: 10px 12px;">Tgl Pinjam</th>
                    <th style="padding: 10px 12px;">Tgl Kembali</th>
                    <th style="padding: 10px 12px; text-align: right;">Denda</th>
                    <th style="padding: 10px 12px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukuDikembalikanList as $t)
                    @php
                        $tglDikembalikan = $t->tanggal_dikembalikan ?? $t->updated_at;
                        $dendaKembali = (int) ($t->denda ?? 0);
                    @endphp
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 10px 12px;">{{ $loop->iteration }}</td>
                        <td style="padding: 10px 12px;">{{ $t->user->nama ?? $t->user->name ?? '-' }}</td>
                        <td style="padding: 10px 12px;">{{ $t->buku->judul ?? '-' }}</td>
                        <td style="padding: 10px 12px;">{{ $t->tanggal_pinjam ? $t->tanggal_pinjam->format('d/m/Y') : '-' }}</td>
                        <td style="padding: 10px 12px;">{{ $tglDikembalikan ? $tglDikembalikan->format('d/m/Y') : '-' }}</td>
                        <td style="padding: 10px 12px; text-align: right;">Rp {{ number_format($dendaKembali, 0, ',', '.') }}</td>
                        <td style="padding: 10px 12px;">{{ $labelStatus[$t->status] ?? ucfirst($t->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 18px; color: #9ca3af;">Belum ada buku yang dikembalikan hari ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 4. Data Buku yang Telat --}}
    <h4 style="margin: 16px 0 8px; font-weight: 700; color: #1e293b;">4. Data Buku yang Telat</h4>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13.5px;">
            <thead>
                <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 10px 12px;">No</th>
                    <th style="padding: 10px 12px;">Peminjam</th>
                    <th style="padding: 10px 12px;">Buku</th>
                    <th style="padding: 10px 12px;">Tgl Pinjam</th>
                    <th style="padding: 10px 12px;">Batas Kembali</th>
                    <th style="padding: 10px 12px;">Keterlambatan</th>
                    <th style="padding: 10px 12px; text-align: right;">Denda</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukuTelatList as $t)
                    @php
                        $batas = $t->tanggal_kembali ? $t->tanggal_kembali->copy()->startOfDay() : null;
                        $acuan = ($t->tanggal_dikembalikan ?? $tanggal)->copy()->startOfDay();
                        $hariTelat = ($batas && $acuan->gt($batas)) ? $batas->diffInDays($acuan) : 0;

                        $dendaItem = isset($t->denda) && (int) $t->denda > 0
                            ? (int) $t->denda
                            : ($hariTelat * $tarifDendaPerHari);

                        $totalDendaTelat += $dendaItem;
                    @endphp
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 10px 12px;">{{ $loop->iteration }}</td>
                        <td style="padding: 10px 12px;">{{ $t->user->nama ?? $t->user->name ?? '-' }}</td>
                        <td style="padding: 10px 12px;">{{ $t->buku->judul ?? '-' }}</td>
                        <td style="padding: 10px 12px;">{{ $t->tanggal_pinjam ? $t->tanggal_pinjam->format('d/m/Y') : '-' }}</td>
                        <td style="padding: 10px 12px;">{{ $t->tanggal_kembali ? $t->tanggal_kembali->format('d/m/Y') : '-' }}</td>
                        <td style="padding: 10px 12px;">{{ $hariTelat > 0 ? $hariTelat . ' hari' : 'Terlambat' }}</td>
                        <td style="padding: 10px 12px; text-align: right;">Rp {{ number_format($dendaItem, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 18px; color: #9ca3af;">Tidak ada buku yang telat pada tanggal ini.</td>
                    </tr>
                @endforelse
                @if($bukuTelatList->count() > 0)
                    <tr style="background-color: #f8fafc; font-weight: bold;">
                        <td colspan="6" style="padding: 10px 12px; text-align: right;">Total Denda Keterlambatan</td>
                        <td style="padding: 10px 12px; text-align: right;">Rp {{ number_format($totalDendaTelat, 0, ',', '.') }}</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection