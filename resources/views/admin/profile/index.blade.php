@extends('layouts.admin')

@section('title', 'My Profile')

@section('content')

{{-- Alert --}}
@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert-error">{{ $errors->first() }}</div>
@endif

{{-- Card: Info Profil --}}
<div class="card">
    <h3 class="card-title">👤 Informasi Profil</h3>

    <div class="profile-header">
        <div class="profile-avatar">
            {{ strtoupper(substr($user->nama ?? 'A', 0, 1)) }}
        </div>
        <div class="profile-info">
            <div class="profile-name">{{ $user->nama }}</div>
            <div class="profile-email">{{ $user->email }}</div>
            <span class="badge badge-green">Administrator</span>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.profile.update') }}">
        @csrf
        @method('PUT')

        <div class="form-row-2">
            <div>
                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required>
            </div>
            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">💾 Simpan Perubahan</button>
        </div>
    </form>
</div>

{{-- Card: Ganti Password --}}
<div class="card">
    <h3 class="card-title">🔒 Ganti Password</h3>

    <form method="POST" action="{{ route('admin.profile.password') }}">
        @csrf
        @method('PUT')

        <div class="form-row">
            <label>Password Lama</label>
            <input type="password" name="password_lama" required>
        </div>

        <div class="form-row-2">
            <div>
                <label>Password Baru</label>
                <input type="password" name="password_baru" required minlength="6">
            </div>
            <div>
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="password_baru_confirmation" required minlength="6">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">🔑 Ubah Password</button>
        </div>
    </form>
</div>

@endsection