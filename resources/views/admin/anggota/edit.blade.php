@extends('layouts.admin')
@section('title', 'Edit Anggota')

@section('content')
    <div class="card">
        <h3 class="card-title">✏️ Edit Anggota</h3>

        @if($errors->any())
            <div class="alert-error">
                <ul style="margin:0; padding-left:20px;">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.anggota.update', $anggota) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-row">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $anggota->nama) }}" required>
            </div>

            <div class="form-row">
                <label>NISN</label>
                <input type="text" name="nisn" value="{{ old('nisn', $anggota->nisn) }}">
            </div>

            <div class="form-row">
                <label>Username</label>
                <input type="text" name="username" value="{{ old('username', $anggota->username) }}" required>
            </div>

            <div class="form-row">
                <label>Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon', $anggota->telepon) }}">
            </div>

            <div class="form-row">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $anggota->email) }}">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Update</button>
                <a href="{{ route('admin.anggota.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection