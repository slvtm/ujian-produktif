@extends('layouts.siswa')

@section('title', 'Dashboard Siswa')

@section('content')
    {{-- Kartu Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-5 rounded-xl shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Total Buku</p>
                    <p class="text-3xl font-bold mt-1">{{ $totalBuku ?? 0 }}</p>
                </div>
                <svg class="w-10 h-10 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
        </div>

        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 text-white p-5 rounded-xl shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Total Transaksi</p>
                    <p class="text-3xl font-bold mt-1">{{ $totalTransaksi ?? 0 }}</p>
                </div>
                <svg class="w-10 h-10 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
        </div>

        <div class="bg-gradient-to-br from-amber-500 to-amber-600 text-white p-5 rounded-xl shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Sedang Dipinjam</p>
                    <p class="text-3xl font-bold mt-1">{{ $totalPinjam ?? 0 }}</p>
                </div>
                <svg class="w-10 h-10 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-5 rounded-xl shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Dikembalikan</p>
                    <p class="text-3xl font-bold mt-1">{{ $totalDikembalikan ?? 0 }}</p>
                </div>
                <svg class="w-10 h-10 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Aksi Cepat --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <h3 class="font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <a href="{{ route('siswa.katalog') }}"
               class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition">
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-800">Cari Buku</p>
                    <p class="text-xs text-gray-500">Lihat katalog buku</p>
                </div>
            </a>

            <a href="{{ route('siswa.katalog') }}"
               class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg hover:border-indigo-500 hover:bg-indigo-50 transition">
                <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-800">Pencarian Buku</p>
                    <p class="text-xs text-gray-500">Cari judul / pengarang</p>
                </div>
            </a>

            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg hover:border-emerald-500 hover:bg-emerald-50 transition">
                <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-800">Kelola Profil</p>
                    <p class="text-xs text-gray-500">Ubah data diri</p>
                </div>
            </a>
        </div>
    </div>

    {{-- Transaksi Terbaru --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800">Transaksi Terbaru</h3>
            <a href="{{ route('siswa.katalog') }}" class="text-sm text-indigo-600 hover:underline">Lihat Katalog →</a>
        </div>

        @if(isset($transaksis) && $transaksis->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Buku</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tgl Pinjam</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tgl Kembali</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($transaksis as $trx)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm">
                                <div class="font-medium text-gray-800">{{ $trx->buku->judul ?? '-' }}</div>
                                <div class="text-xs text-gray-500">{{ $trx->buku->pengarang ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $trx->tanggal_pinjam ? \Carbon\Carbon::parse($trx->tanggal_pinjam)->format('d/m/Y') : '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $trx->tanggal_kembali ? \Carbon\Carbon::parse($trx->tanggal_kembali)->format('d/m/Y') : '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($trx->status === 'dipinjam')
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">Dipinjam</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Dikembalikan</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($trx->status === 'dipinjam')
                                    <form action="{{ route('siswa.kembali', $trx) }}" method="POST" onsubmit="return confirm('Ajukan pengembalian buku ini?')">
                                        @csrf
                                        <button type="submit" class="text-indigo-600 hover:underline font-medium">Kembalikan</button>
                                    </form>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <p>Belum ada transaksi.</p>
                <a href="{{ route('siswa.katalog') }}" class="mt-2 inline-block text-indigo-600 hover:underline">Cari buku sekarang →</a>
            </div>
        @endif
    </div>

    {{-- Info Selamat Datang --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-800 mb-2">
            Selamat datang, {{ Auth::user()->nama }}! 👋
        </h3>
        <p class="text-sm text-gray-600">
            Anda login sebagai <span class="font-semibold text-indigo-600">Siswa</span>.
            Cari buku favoritmu di <a href="{{ route('siswa.katalog') }}" class="text-indigo-600 hover:underline">Katalog Buku</a>,
            lalu klik tombol <strong>Pinjam</strong> untuk mengajukan peminjaman.
        </p>
    </div>
@endsection