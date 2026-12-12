@extends('layouts.admin')
@section('title', 'Lihat Transaksi')

@section('content')
    <div class="card" style="background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
            <h3 class="card-title" style="margin: 0; font-weight: bold; color: #333;">📋 Daftar Transaksi</h3>
            <a href="{{ route('admin.transaksi.create') }}"
               style="display: inline-flex; align-items: center; gap: 6px; background-color: #4f46e5; color: #fff; padding: 9px 16px; border-radius: 8px; font-size: 13.5px; font-weight: 600; text-decoration: none; box-shadow: 0 2px 6px rgba(79, 70, 229, 0.25);">
                <span>+ Tambah Transaksi</span>
            </a>
        </div>

        @if(session('success'))
            <div style="background-color: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #bbf7d0;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background-color: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fecaca;">
                {{ session('error') }}
            </div>
        @endif

        @if(($jumlahPengajuan ?? 0) > 0)
            <div style="background-color: #ede9fe; color: #5b21b6; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #ddd6fe;">
                <strong>📥 {{ $jumlahPengajuan }} pengajuan peminjaman</strong> menunggu persetujuan Anda.
            </div>
        @endif

        {{-- Notifikasi Global --}}
        @php
            $adaDendaBelumDibayar = $transaksi->contains(function ($t) {
                return $t->status === 'dipinjam' && $t->denda > 0 && !$t->denda_dibayar;
            });
        @endphp

        @if($adaDendaBelumDibayar)
            <div style="background-color: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fecaca;">
                <strong>⚠️ Perhatian!</strong> Terdapat transaksi yang melewati batas waktu pengembalian dan dendanya belum dibayar. Harap segera tindak lanjuti.
            </div>
        @endif

        {{-- Pembungkus Tabel --}}
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 12px 15px; color: #64748b; font-weight: 600;">No</th>
                        <th style="padding: 12px 15px; color: #64748b; font-weight: 600;">Peminjam</th>
                        <th style="padding: 12px 15px; color: #64748b; font-weight: 600;">Buku</th>
                        <th style="padding: 12px 15px; color: #64748b; font-weight: 600;">Tgl Pinjam</th>
                        <th style="padding: 12px 15px; color: #64748b; font-weight: 600;">Tgl Kembali</th>
                        <th style="padding: 12px 15px; color: #64748b; font-weight: 600;">Status</th>
                        <th style="padding: 12px 15px; color: #64748b; font-weight: 600;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $t)
                        @php
                            $dendaBelumDibayar = ($t->status === 'dipinjam' && $t->denda > 0 && !$t->denda_dibayar);
                            $isTerlambat = ($t->tanggal_kembali && \Carbon\Carbon::now()->greaterThan($t->tanggal_kembali));
                        @endphp

                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px 15px; color: #333;">{{ $transaksi->firstItem() + $loop->index }}</td>
                            <td style="padding: 12px 15px; color: #333;">{{ $t->user->nama ?? $t->user->name ?? '-' }}</td>
                            <td style="padding: 12px 15px; color: #333;">{{ $t->buku->judul ?? '-' }}</td>
                            <td style="padding: 12px 15px; color: #333;">{{ $t->tanggal_pinjam ? $t->tanggal_pinjam->format('d/m/Y') : '-' }}</td>

                            <td style="padding: 12px 15px; color: #333;">
                                {{ $t->tanggal_kembali ? $t->tanggal_kembali->format('d/m/Y') : '-' }}

                                @if($dendaBelumDibayar)
                                    <br>
                                    <small style="color: #dc2626; font-weight: 600;">
                                        Terlambat! Denda: Rp {{ number_format($t->denda ?? 0, 0, ',', '.') }}
                                    </small>
                                @elseif($isTerlambat && $t->denda_dibayar)
                                    <br>
                                    <small style="color: #16a34a; font-weight: 600;">
                                        ✓ Denda sudah dibayar
                                    </small>
                                @endif
                            </td>

                            <td style="padding: 12px 15px;">
                                @if($t->status === 'dipinjam')
                                    @if($dendaBelumDibayar)
                                        <span style="background-color: #ef4444; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">Terlambat</span>
                                    @elseif($isTerlambat && $t->denda_dibayar)
                                        <span style="background-color: #16a34a; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">Denda Dibayar</span>
                                    @else
                                        <span style="background-color: #f59e0b; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">Dipinjam</span>
                                    @endif
                                @elseif($t->status === 'menunggu_persetujuan')
                                    <span style="background-color: #3b82f6; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">Pengajuan Pinjam</span>
                                @elseif($t->status === 'ditolak')
                                    <span style="background-color: #6b7280; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">Ditolak</span>
                                @elseif($t->status === 'menunggu_konfirmasi')
                                    <span style="background-color: #8b5cf6; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">Menunggu Konfirmasi</span>
                                @elseif($t->status === 'dikembalikan')
                                    <span style="background-color: #10b981; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">Dikembalikan</span>
                                @else
                                    <span style="background-color: #64748b; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;">{{ ucfirst($t->status) }}</span>
                                @endif
                            </td>

                            <td style="padding: 12px 15px;">
                                @if($t->status === 'menunggu_persetujuan')
                                    <form action="{{ route('admin.transaksi.setujui', $t) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit"
                                                style="background-color: #16a34a; color: white; border: none; padding: 8px 15px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer;"
                                                onclick="return confirm('Setujui pengajuan peminjaman ini?')">
                                            Setujui
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.transaksi.tolak', $t) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit"
                                                style="background-color: #dc2626; color: white; border: none; padding: 8px 15px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer;"
                                                onclick="return confirm('Tolak pengajuan peminjaman ini?')">
                                            Tolak
                                        </button>
                                    </form>
                                @elseif($t->status === 'menunggu_konfirmasi')
                                    <form action="{{ route('admin.transaksi.kembali', $t) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit"
                                                style="background-color: #16a34a; color: white; border: none; padding: 8px 15px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; transition: 0.2s;"
                                                onclick="return confirm('Konfirmasi pengembalian buku ini?')">
                                            Konfirmasi
                                        </button>
                                    </form>
                                @elseif($t->status === 'dipinjam')
                                    @if($dendaBelumDibayar)
                                        <form action="{{ route('admin.transaksi.bayarDenda', $t) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit"
                                                    style="background-color: #f59e0b; color: white; border: none; padding: 8px 15px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; transition: 0.2s;"
                                                    onclick="return confirm('Konfirmasi pembayaran denda sebesar Rp {{ number_format($t->denda ?? 0, 0, ',', '.') }}?')">
                                                Bayar Denda
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.transaksi.kembali', $t) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit"
                                                    style="background-color: #4f46e5; color: white; border: none; padding: 8px 15px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; transition: 0.2s;"
                                                    onclick="return confirm('Proses pengembalian buku?')">
                                                Kembalikan
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <span style="color:#9ca3af;">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; padding:30px; color:#9ca3af;">
                                Belum ada transaksi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div style="margin-top: 20px;">
            @if ($transaksi->hasPages())
                <ul style="display: flex; justify-content: flex-end; gap: 6px; list-style: none; padding: 0; margin: 0;">
                    @if ($transaksi->onFirstPage())
                        <li><span style="display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 10px; border-radius: 8px; font-size: 14px; font-weight: 500; color: #9ca3af; background: #f9fafb; border: 1px solid #e5e7eb;">&laquo;</span></li>
                    @else
                        <li><a href="{{ $transaksi->previousPageUrl() }}" style="display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 10px; border-radius: 8px; font-size: 14px; font-weight: 500; color: #4b5563; background: #fff; border: 1px solid #e5e7eb; text-decoration: none;">&laquo;</a></li>
                    @endif

                    @foreach ($transaksi->getUrlRange(1, $transaksi->lastPage()) as $page => $url)
                        @if ($page == $transaksi->currentPage())
                            <li><span style="display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 10px; border-radius: 8px; font-size: 14px; font-weight: 500; background: #4f46e5; color: #fff; border: 1px solid #4f46e5;">{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}" style="display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 10px; border-radius: 8px; font-size: 14px; font-weight: 500; color: #4b5563; background: #fff; border: 1px solid #e5e7eb; text-decoration: none;">{{ $page }}</a></li>
                        @endif
                    @endforeach

                    @if ($transaksi->hasMorePages())
                        <li><a href="{{ $transaksi->nextPageUrl() }}" style="display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 10px; border-radius: 8px; font-size: 14px; font-weight: 500; color: #4b5563; background: #fff; border: 1px solid #e5e7eb; text-decoration: none;">&raquo;</a></li>
                    @else
                        <li><span style="display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 10px; border-radius: 8px; font-size: 14px; font-weight: 500; color: #9ca3af; background: #f9fafb; border: 1px solid #e5e7eb;">&raquo;</span></li>
                    @endif
                </ul>
            @endif
        </div>
    </div>
@endsection