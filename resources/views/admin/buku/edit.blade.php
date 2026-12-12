@extends('layouts.admin')
@section('title', 'Edit Buku')

@section('content')
    <div class="card">
        <h3 class="card-title">✏️ Edit Buku</h3>

        @if($errors->any())
            <div class="alert-error">
                <ul style="margin:0; padding-left:20px;">
                    @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.buku.update', $buku) }}" method="POST">
            @csrf @method('PUT')

            <div class="form-row">
                <label>Judul Buku</label>
                <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}" required>
            </div>

            <div class="form-row">
                <label>Pengarang</label>
                <input type="text" name="pengarang" value="{{ old('pengarang', $buku->pengarang) }}" required>
            </div>

            <div class="form-row">
                <label>Penerbit</label>
                <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" required>
            </div>

            <div class="form-row">
                <label>Kategori</label>
                <select name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Fiksi" {{ old('kategori', $buku->kategori) == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                    <option value="Non-Fiksi" {{ old('kategori', $buku->kategori) == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                    <option value="Pelajaran" {{ old('kategori', $buku->kategori) == 'Pelajaran' ? 'selected' : '' }}>Pelajaran</option>
                    <option value="Komik" {{ old('kategori', $buku->kategori) == 'Komik' ? 'selected' : '' }}>Komik</option>
                    <option value="Novel" {{ old('kategori', $buku->kategori) == 'Novel' ? 'selected' : '' }}>Novel</option>
                    <option value="Referensi" {{ old('kategori', $buku->kategori) == 'Referensi' ? 'selected' : '' }}>Referensi</option>
                    <option value="Sejarah" {{ old('kategori', $buku->kategori) == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                    <option value="Agama" {{ old('kategori', $buku->kategori) == 'Agama' ? 'selected' : '' }}>Agama</option>
                </select>
            </div>

            <div class="form-row-2">
                <div>
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" min="1900" max="2099" required>
                </div>
                <div>
                    <label>Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', $buku->stok) }}" min="0" required>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Update</button>
                <a href="{{ route('admin.buku.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection