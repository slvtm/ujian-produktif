@extends('layouts.admin')
@section('title', 'Tambah Buku')

@section('content')
    <div class="card">
        <h3 class="card-title">➕ Tambah Buku Baru</h3>

        @if($errors->any())
            <div class="alert-error">
                <ul style="margin:0; padding-left:20px;">
                    @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.buku.store') }}" method="POST">
            @csrf

            <div class="form-row">
                <label>Judul Buku</label>
                <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Laskar Pelangi" required>
            </div>

            <div class="form-row">
                <label>Pengarang</label>
                <input type="text" name="pengarang" value="{{ old('pengarang') }}" placeholder="Contoh: Andrea Hirata" required>
            </div>

            <div class="form-row">
                <label>Penerbit</label>
                <input type="text" name="penerbit" value="{{ old('penerbit') }}" placeholder="Contoh: Bentang Pustaka" required>
            </div>

            <div class="form-row">
                <label>Kategori</label>
                <select name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Fiksi" {{ old('kategori') == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                    <option value="Non-Fiksi" {{ old('kategori') == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                    <option value="Pelajaran" {{ old('kategori') == 'Pelajaran' ? 'selected' : '' }}>Pelajaran</option>
                    <option value="Komik" {{ old('kategori') == 'Komik' ? 'selected' : '' }}>Komik</option>
                    <option value="Novel" {{ old('kategori') == 'Novel' ? 'selected' : '' }}>Novel</option>
                    <option value="Referensi" {{ old('kategori') == 'Referensi' ? 'selected' : '' }}>Referensi</option>
                    <option value="Sejarah" {{ old('kategori') == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                    <option value="Agama" {{ old('kategori') == 'Agama' ? 'selected' : '' }}>Agama</option>
                </select>
            </div>

            <div class="form-row-2">
                <div>
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', date('Y')) }}" min="1900" max="2099" required>
                </div>
                <div>
                    <label>Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', 1) }}" min="0" required>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Simpan</button>
                <a href="{{ route('admin.buku.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection