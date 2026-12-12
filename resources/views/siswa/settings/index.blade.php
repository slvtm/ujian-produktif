@extends('layouts.siswa')

@section('title', 'Settings')

@section('content')

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <h3 class="card-title">🎨 Pengaturan Tampilan</h3>

    <form method="POST" action="{{ route('siswa.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="form-row">
            <label>Tema</label>
            <select name="tema" style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:8px;">
                <option value="light" {{ session('tema', 'light') === 'light' ? 'selected' : '' }}>☀️ Light</option>
                <option value="dark" {{ session('tema', 'light') === 'dark' ? 'selected' : '' }}>🌙 Dark</option>
                <option value="auto" {{ session('tema', 'light') === 'auto' ? 'selected' : '' }}>💻 Auto</option>
            </select>
        </div>

        <div class="form-row">
            <label>Bahasa</label>
            <select name="bahasa" style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:8px;">
                <option value="id" {{ session('bahasa', 'id') === 'id' ? 'selected' : '' }}>🇮🇩 Indonesia</option>
                <option value="en" {{ session('bahasa', 'id') === 'en' ? 'selected' : '' }}>🇬🇧 English</option>
            </select>
        </div>

        <button type="submit" class="btn-primary">💾 Simpan</button>
    </form>
</div>

@endsection