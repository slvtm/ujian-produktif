@extends('layouts.siswa')

@section('title', 'My Profile')

@section('content')

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert-error">{{ $errors->first() }}</div>
@endif

{{-- ===== HERO PROFILE CARD ===== --}}
<div class="profile-hero">
    <div class="profile-hero-bg"></div>
    <div class="profile-hero-content">
        <div class="profile-hero-avatar">
            {{ strtoupper(substr($user->nama ?? 'S', 0, 1)) }}
        </div>
        <div class="profile-hero-info">
            <h2 class="profile-hero-name">{{ $user->nama }}</h2>
            <p class="profile-hero-email">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                {{ $user->email }}
            </p>
            <div class="profile-hero-badges">
                <span class="hero-badge">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Siswa
                </span>
                <span class="hero-badge secondary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/>
                    </svg>
                    NISN: {{ $user->nisn ?? '-' }}
                </span>
            </div>
        </div>
    </div>
</div>


{{-- ===== FORM EDIT PROFIL ===== --}}
<div class="card">
    <div class="card-header-icon">
        <div class="card-header-icon-box blue">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </div>
        <div>
            <h3 class="card-title" style="margin-bottom:0;">Informasi Profil</h3>
            <p class="card-subtitle">Perbarui data diri Anda di sini</p>
        </div>
    </div>

    <form method="POST" action="{{ route('siswa.profile.update') }}" class="profile-form">
        @csrf
        @method('PUT')

        <div class="form-row-2">
            <div class="form-field-icon">
                <label>Nama Lengkap</label>
                <div class="input-icon-wrapper">
                    <span class="field-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </span>
                    <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required placeholder="Masukkan nama lengkap">
                </div>
            </div>

            <div class="form-field-icon">
                <label>Email</label>
                <div class="input-icon-wrapper">
                    <span class="field-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </span>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required placeholder="nama@email.com">
                </div>
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-field-icon">
                <label>NISN</label>
                <div class="input-icon-wrapper">
                    <span class="field-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/>
                        </svg>
                    </span>
                    <input type="text" name="nisn" value="{{ old('nis_nip', $user->nisn ?? '') }}" placeholder="NISN">
                </div>
            </div>

            <div class="form-field-icon">
                <label>Telepon</label>
                <div class="input-icon-wrapper">
                    <span class="field-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </span>
                    <input type="text" name="telepon" value="{{ old('telepon', $user->telepon ?? '') }}" placeholder="08xx xxxx xxxx">
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 8px;">
            <button type="submit" class="btn-primary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Perubahan
            </button>
            <button type="reset" class="btn-secondary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Reset
            </button>
        </div>
    </form>
</div>

{{-- ===== FORM GANTI PASSWORD ===== --}}
<div class="card">
    <div class="card-header-icon">
        <div class="card-header-icon-box amber">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <div>
            <h3 class="card-title" style="margin-bottom:0;">Ganti Password</h3>
            <p class="card-subtitle">Pastikan password baru Anda mudah diingat</p>
        </div>
    </div>

    <form method="POST" action="{{ route('siswa.profile.password') }}">
        @csrf
        @method('PUT')

        <div class="form-row-2">
            <div class="form-field-icon">
                <label>Password Lama</label>
                <div class="input-icon-wrapper">
                    <span class="field-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </span>
                    <input type="password" name="password_lama" required placeholder="Password lama Anda">
                </div>
            </div>

            <div></div>

            <div class="form-field-icon">
                <label>Password Baru</label>
                <div class="input-icon-wrapper">
                    <span class="field-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                    </span>
                    <input type="password" name="password_baru" required minlength="6" placeholder="Minimal 6 karakter">
                </div>
            </div>

            <div class="form-field-icon">
                <label>Konfirmasi Password</label>
                <div class="input-icon-wrapper">
                    <span class="field-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </span>
                    <input type="password" name="password_baru_confirmation" required minlength="6" placeholder="Ulangi password baru">
                </div>
            </div>
        </div>

        <button type="submit" class="btn-primary">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
            </svg>
            Ubah Password
        </button>
    </form>
</div>

{{-- ===== STYLE TAMBAHAN ===== --}}
<style>
    /* ===== HERO PROFILE ===== */
    .profile-hero {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 4px 20px rgba(79, 70, 229, 0.15);
    }
    .profile-hero-bg {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #a855f7 100%);
        z-index: 0;
    }
    .profile-hero-bg::after {
        content: '';
        position: absolute;
        inset: 0;
        background-image:
            radial-gradient(circle at 20% 20%, rgba(255,255,255,0.15) 0%, transparent 40%),
            radial-gradient(circle at 80% 80%, rgba(255,255,255,0.1) 0%, transparent 40%);
    }
    .profile-hero-content {
        position: relative;
        z-index: 1;
        padding: 28px;
        display: flex;
        align-items: center;
        gap: 24px;
    }
    .profile-hero-avatar {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
        border: 3px solid rgba(255,255,255,0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 800;
        font-size: 36px;
        flex-shrink: 0;
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
    }
    .profile-hero-info {
        flex: 1;
        color: #fff;
    }
    .profile-hero-name {
        font-size: 24px;
        font-weight: 800;
        color: #fff;
        margin-bottom: 6px;
        letter-spacing: -0.3px;
    }
    .profile-hero-email {
        font-size: 14px;
        color: rgba(255,255,255,0.85);
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 12px;
    }
    .profile-hero-badges {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
        color: #fff;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid rgba(255,255,255,0.25);
    }
    .hero-badge.secondary {
        background: rgba(255,255,255,0.1);
    }

    /* ===== STAT MINI ===== */
    .profile-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .profile-stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        border: 1px solid #f3f4f6;
        transition: all 0.15s;
    }
    .profile-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        border-color: #e5e7eb;
    }
    .profile-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .profile-stat-icon svg { width: 22px; height: 22px; }
    .profile-stat-icon.blue { background: #dbeafe; color: #2563eb; }
    .profile-stat-icon.green { background: #d1fae5; color: #059669; }
    .profile-stat-icon.amber { background: #fef3c7; color: #d97706; }
    .profile-stat-value {
        font-size: 22px;
        font-weight: 800;
        color: #1f2937;
        line-height: 1;
    }
    .profile-stat-label {
        font-size: 12px;
        color: #6b7280;
        margin-top: 4px;
        font-weight: 500;
    }

    /* ===== CARD HEADER ICON ===== */
    .card-header-icon {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 16px;
        border-bottom: 1px solid #f3f4f6;
        margin-bottom: 20px;
    }
    .card-header-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .card-header-icon-box svg { width: 22px; height: 22px; }
    .card-header-icon-box.blue { background: #dbeafe; color: #2563eb; }
    .card-header-icon-box.amber { background: #fef3c7; color: #d97706; }
    .card-subtitle {
        font-size: 13px;
        color: #6b7280;
        margin-top: 2px;
    }

    /* ===== FORM DENGAN ICON ===== */
    .form-field-icon label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
    }
    .input-icon-wrapper {
        position: relative;
    }
    .field-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        pointer-events: none;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1;
    }
    .field-icon svg {
        width: 17px;
        height: 17px;
    }
    .input-icon-wrapper input {
        width: 100%;
        padding: 11px 14px 11px 42px;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        font-family: inherit;
        color: #1f2937;
        background: #fff;
        transition: all 0.2s;
    }
    .input-icon-wrapper input:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.08);
    }
    .input-icon-wrapper input::placeholder {
        color: #9ca3af;
    }

    /* ===== BUTTON DENGAN ICON ===== */
    .btn-primary, .btn-secondary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    @media (max-width: 640px) {
        .profile-hero-content {
            flex-direction: column;
            text-align: center;
        }
        .profile-hero-badges {
            justify-content: center;
        }
        .profile-hero-email {
            justify-content: center;
        }
    }
</style>

@endsection