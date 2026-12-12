<x-guest-layout>
    <div class="auth-wrapper">
        {{-- LEFT: Branding --}}
        <div class="auth-brand">
            <div class="brand-shape brand-shape-1"></div>
            <div class="brand-shape brand-shape-2"></div>

            <div class="brand-content">
                <div class="brand-logo">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h1 class="brand-title">
                    Lupa<br><span>Password?</span>
                </h1>
                <p class="brand-desc">
                    Tidak masalah! Masukkan email Anda, kami akan mengirimkan tautan untuk mengatur ulang password.
                </p>
            </div>
        </div>

        {{-- RIGHT: Form --}}
        <div class="auth-form-wrapper">
            <div class="auth-form-inner">
                <div class="mobile-logo">
                    <div class="mobile-logo-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                </div>

                <div class="form-heading">
                    <h2>🔐 Reset Password</h2>
                    <p>Kami akan mengirim tautan reset ke email Anda</p>
                </div>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="alert-success">
                        ✅ {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="auth-form">
                    @csrf

                    <div class="form-field">
                        <label for="email">Alamat Email</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                </svg>
                            </span>
                            <input id="email" type="email" name="email"
                                   value="{{ old('email') }}" required autofocus
                                   placeholder="nama@email.com">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <button type="submit" class="btn-auth">
                        <span>Kirim Link Reset</span>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </button>

                    <a href="{{ route('login') }}" class="back-link">
                        ← Kembali ke Login
                    </a>
                </form>

                <div class="form-footer">
                    <p>© {{ date('Y') }} Perpustakaan Digital</p>
                </div>
            </div>
        </div>
    </div>

    <style>
        .auth-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            min-height: 100vh;
            background: #f3f4f6;
        }
        .auth-brand {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #6d28d9 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 40px;
            color: #fff;
        }
        .brand-shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.4;
            pointer-events: none;
        }
        .brand-shape-1 {
            width: 320px; height: 320px;
            background: #a78bfa;
            top: -80px; left: -80px;
            animation: float1 8s ease-in-out infinite;
        }
        .brand-shape-2 {
            width: 260px; height: 260px;
            background: #60a5fa;
            bottom: -60px; right: -60px;
            animation: float2 10s ease-in-out infinite;
        }
        @keyframes float1 {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, 30px); }
        }
        @keyframes float2 {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(-20px, -30px); }
        }
        .brand-content {
            position: relative;
            z-index: 2;
            max-width: 460px;
        }
        .brand-logo {
            width: 64px; height: 64px;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 32px;
        }
        .brand-logo svg { width: 34px; height: 34px; color: #fff; }
        .brand-title {
            font-size: 44px;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -1.5px;
            margin-bottom: 20px;
        }
        .brand-title span {
            background: linear-gradient(90deg, #fbbf24, #f0abfc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .brand-desc {
            font-size: 15px;
            line-height: 1.6;
            opacity: 0.85;
        }

        .auth-form-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            background: #f9fafb;
        }
        .auth-form-inner { width: 100%; max-width: 420px; }
        .mobile-logo {
            display: none;
            text-align: center;
            margin-bottom: 24px;
        }
        .mobile-logo-icon {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(79,70,229,0.3);
        }
        .mobile-logo-icon svg { width: 28px; height: 28px; color: #fff; }

        .form-heading { margin-bottom: 28px; }
        .form-heading h2 {
            font-size: 26px;
            font-weight: 800;
            color: #1f2937;
            letter-spacing: -0.5px;
        }
        .form-heading p {
            font-size: 14px;
            color: #6b7280;
            margin-top: 6px;
        }
        .auth-form { display: flex; flex-direction: column; gap: 18px; }
        .form-field label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #374151;
            margin-bottom: 8px;
        }
        .input-wrapper { position: relative; }
        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            color: #9ca3af;
        }
        .input-icon svg { width: 18px; height: 18px; }
        .input-wrapper input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            color: #1f2937;
            background: #fff;
            transition: all 0.2s;
        }
        .input-wrapper input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79,70,229,0.1);
        }
        .btn-auth {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 20px;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(79,70,229,0.35);
        }
        .btn-auth:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(79,70,229,0.45);
            background: linear-gradient(135deg, #4338ca, #4f46e5);
        }
        .btn-auth svg { width: 18px; height: 18px; }

        .back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            color: #6b7280;
            text-decoration: none;
            font-weight: 600;
            padding: 8px;
            transition: color 0.2s;
        }
        .back-link:hover { color: #4f46e5; }

        .form-footer {
            text-align: center;
            margin-top: 28px;
        }
        .form-footer p { font-size: 12px; color: #9ca3af; }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            border-left: 4px solid #10b981;
            margin-bottom: 16px;
        }

        @media (max-width: 900px) {
            .auth-wrapper { grid-template-columns: 1fr; }
            .auth-brand { display: none; }
            .mobile-logo { display: block; }
            .auth-form-wrapper { min-height: 100vh; }
        }
    </style>
</x-guest-layout>