<x-guest-layout>
    <div class="login-container">
        {{-- Tombol Kembali ke Landing Page --}}
        <a href="{{ url('/') }}" class="btn-back">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali</span>
        </a>

        <div class="login-card">
            {{-- Logo --}}
            <div class="login-logo">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>

            {{-- Tab Switcher --}}
            <div class="tab-switcher">
                <a href="{{ route('login') }}"
                   class="tab-btn {{ request()->routeIs('login') ? 'active' : '' }}">
                    Sudah Punya Akun
                </a>
                <a href="{{ route('register') }}"
                   class="tab-btn {{ request()->routeIs('register') ? 'active' : '' }}">
                    Belum Punya Akun
                </a>
            </div>

            {{-- Heading --}}
            <div class="form-heading">
                <h2>Selamat Datang 👋</h2>
                <p>Masuk untuk melanjutkan</p>
            </div>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="alert-success">{{ session('status') }}</div>
            @endif

            {{-- Form Login --}}
            <form method="POST" action="{{ route('login') }}" class="login-form">
                @csrf

                {{-- Username --}}
                <div class="form-field">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </span>
                        <input id="username" type="text" name="username"
                               value="{{ old('username') }}" required autofocus
                               placeholder="username kamu"
                               readonly 
                               onfocus="this.removeAttribute('readonly');">
                    </div>
                    <x-input-error :messages="$errors->get('username')" class="mt-2" />
                </div>

                {{-- Password --}}
                <div class="form-field">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input id="password" type="password" name="password"
                               required autocomplete="current-password"
                               placeholder="••••••••"
                               readonly 
                               onfocus="this.removeAttribute('readonly');">
                        <button type="button" onclick="togglePassword()" class="toggle-password">
                            <svg id="eye-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                {{-- Remember --}}
                <div class="form-row-between">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-login">
                    Masuk
                </button>
            </form>
        </div>
    </div>

    <style>
        .login-container {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: linear-gradient(135deg, #eef2ff 0%, #f5f3ff 50%, #faf5ff 100%);
        }

        /* Tombol Kembali */
        .btn-back {
            position: absolute;
            top: 24px;
            left: 24px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(229, 231, 235, 0.8);
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 600;
            color: #4b5563;
            text-decoration: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            transition: all 0.2s ease;
            z-index: 10;
        }
        .btn-back svg {
            width: 16px;
            height: 16px;
            transition: transform 0.2s ease;
        }
        .btn-back:hover {
            background: #fff;
            color: #4f46e5;
            border-color: #c7d2fe;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.12);
        }
        .btn-back:hover svg {
            transform: translateX(-3px);
        }

        @media (max-width: 640px) {
            .btn-back {
                top: 16px;
                left: 16px;
                padding: 8px 14px;
                font-size: 13px;
            }
            .login-container {
                padding-top: 68px;
            }
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            padding: 36px 32px 32px;
            border-radius: 20px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06), 0 20px 40px -10px rgba(79, 70, 229, 0.1);
        }
        .login-logo {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
        }
        .login-logo svg { width: 28px; height: 28px; color: #fff; }

        /* Tab Switcher */
        .tab-switcher {
            display: flex;
            background: #f3f4f6;
            border-radius: 12px;
            padding: 4px;
            margin-bottom: 24px;
        }
        .tab-btn {
            flex: 1;
            text-align: center;
            padding: 10px 12px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            color: #6b7280;
            text-decoration: none;
            transition: all 0.2s;
        }
        .tab-btn:hover { color: #1f2937; }
        .tab-btn.active {
            background: #fff;
            color: #4f46e5;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .form-heading { text-align: center; margin-bottom: 24px; }
        .form-heading h2 {
            font-size: 22px;
            font-weight: 800;
            color: #1f2937;
            letter-spacing: -0.4px;
        }
        .form-heading p {
            font-size: 13.5px;
            color: #6b7280;
            margin-top: 5px;
        }
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .form-field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }
        .input-wrapper { position: relative; }
        .input-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            color: #9ca3af;
            z-index: 1;
        }
        .input-icon svg { width: 17px; height: 17px; }
        .input-wrapper input {
            width: 100%;
            padding: 11px 14px 11px 40px;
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
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.08);
        }
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #9ca3af;
            padding: 4px;
            z-index: 1;
        }
        .toggle-password svg { width: 17px; height: 17px; }

        .form-row-between {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
        }
        .checkbox-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            color: #4b5563;
        }
        .checkbox-label input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #4f46e5;
        }

        .btn-login {
            width: 100%;
            padding: 12px 20px;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
            margin-top: 6px;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.4);
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }
    </style>

    <script>
        function togglePassword() {
            const p = document.getElementById('password');
            const i = document.getElementById('eye-icon');
            if (p.type === 'password') {
                p.type = 'text';
                i.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>`;
            } else {
                p.type = 'password';
                i.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>`;
            }
        }
    </script>
</x-guest-layout>