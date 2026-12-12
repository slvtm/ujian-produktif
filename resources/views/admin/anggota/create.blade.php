@extends('layouts.admin')
@section('title', 'Tambah Anggota')

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h3 style="margin-bottom: 20px;">➕ Tambah Anggota Baru</h3>
        
        {{-- Tampilkan error validasi jika ada --}}
        @if ($errors->any())
            <div style="background: #fee2e2; color: #dc2626; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.anggota.store') }}" method="POST" autocomplete="off">
            @csrf
            
            <input type="text" name="fake_username" style="display:none;" autocomplete="username">
            <input type="password" name="fake_password" style="display:none;" autocomplete="current-password">

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama') }}" class="form-control" style="width: 100%; padding: 8px;" required>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" class="form-control" style="width: 100%; padding: 8px;" autocomplete="off" readonly onfocus="this.removeAttribute('readonly');" required>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Password</label>
                <input type="password" name="password" class="form-control" style="width: 100%; padding: 8px;" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');" required>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">NISN</label>
                <input type="text" name="nisn" value="{{ old('nisn') }}" class="form-control" style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon') }}" class="form-control" style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px;">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" style="width: 100%; padding: 8px;" autocomplete="off">
            </div>

            <div>
                <button type="submit" class="btn-primary">Simpan</button>
                <a href="{{ route('admin.anggota.index') }}" class="btn-secondary" style="margin-left: 10px;">Kembali</a>
            </div>
        </form>
    </div>
@endsection