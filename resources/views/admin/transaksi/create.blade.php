@extends('layouts.admin')
@section('title', 'Tambah Transaksi')

@section('content')
    <div class="card" style="background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); max-width: 720px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
            <h3 class="card-title" style="margin: 0; font-weight: bold; color: #333;">➕ Tambah Transaksi</h3>
            <a href="{{ route('admin.transaksi.index') }}"
               style="color: #64748b; text-decoration: none; font-size: 13.5px; font-weight: 500;">
                &larr; Kembali
            </a>
        </div>

        @if($errors->any())
            <div style="background-color: #fee2e2; color: #991b1b; padding: 14px; border-radius: 8px; margin-bottom: 18px; border: 1px solid #fecaca;">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.transaksi.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 16px;">
            @csrf

            <div>
                <label for="user_id" style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Peminjam</label>
                <select name="user_id" id="user_id" required
                        style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;">
                    <option value="">-- Pilih Peminjam --</option>
                    @foreach($anggota as $a)
                        <option value="{{ $a->id }}" {{ old('user_id') == $a->id ? 'selected' : '' }}>
                            {{ $a->nama ?? $a->name }} {{ !empty($a->nisn) ? '(' . $a->nisn . ')' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="buku_id" style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Buku</label>
                <select name="buku_id" id="buku_id" required
                        style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;">
                    <option value="">-- Pilih Buku --</option>
                    @foreach($buku as $b)
                        <option value="{{ $b->id }}" {{ old('buku_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->judul }} {{ isset($b->stok) ? '(Stok: ' . $b->stok . ')' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                <div>
                    <label for="tanggal_pinjam" style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam"
                           value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required
                           style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;">
                </div>

                <div>
                    <label for="tanggal_kembali" style="display: block; font-weight: 600; margin-bottom: 6px; color: #374151;">Batas / Tgl Kembali</label>
                    <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                           value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+3 days'))) }}" required
                           style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;">
                </div>
            </div>

            <div style="margin-top: 8px; display: flex; justify-content: flex-end; gap: 10px;">
                <a href="{{ route('admin.transaksi.index') }}"
                   style="background-color: #e5e7eb; color: #374151; padding: 10px 16px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 500;">
                    Batal
                </a>
                <button type="submit"
                        style="background-color: #4f46e5; color: #fff; border: none; padding: 10px 18px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;">
                    Simpan Transaksi
                </button>
            </div>
        </form>
    </div>
@endsection