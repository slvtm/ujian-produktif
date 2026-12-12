<x-guest-layout>
    <div class="login-container">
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

            <div class="form-heading">
                <p>Isi data diri Anda untuk membuat akun</p>
            </div>

            @if (session('info'))
                <div style="background: #eef2ff; color: #3730a3; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; text-align: center;">
                    {{ session('info') }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="login-form">
                @csrf

                {{-- Grid 2 Kolom --}}
                <div class="form-grid">

                    {{-- NISN (10 digit angka) --}}
                    <div class="form-field">
                        <label for="nisn">NISN</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.418.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                                </svg>
                            </span>
                            <input id="nisn" type="text" name="nisn"
                                   value="{{ old('nisn') }}" required
                                   inputmode="numeric" pattern="[0-9]{10}"
                                   minlength="10" maxlength="10"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"
                                   placeholder="10 digit NISN (contoh: 0012345678)">
                        </div>
                        <x-input-error :messages="$errors->get('nisn')" class="mt-2" />
                    </div>

                    {{-- Nama --}}
                    <div class="form-field">
                        <label for="nama">Nama Lengkap</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </span>
                            <input id="nama" type="text" name="nama"
                                   value="{{ old('nama') }}" required
                                   placeholder="Nama lengkap Anda">
                        </div>
                        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                    </div>

                    {{-- Username --}}
                    <div class="form-field">
                        <label for="username">Username</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </span>
                            <input id="username" type="text" name="username"
                                   value="{{ old('username') }}" required
                                   placeholder="username untuk login"
                                   readonly
                                   onfocus="this.removeAttribute('readonly');">
                        </div>
                        <x-input-error :messages="$errors->get('username')" class="mt-2" />
                    </div>

                    {{-- Telepon (10 - 13 digit angka) --}}
                    <div class="form-field">
                        <label for="telepon">Telepon</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </span>
                            <input id="telepon" type="text" name="telepon"
                                   value="{{ old('telepon') }}" required
                                   inputmode="numeric" pattern="[0-9]{10,13}"
                                   minlength="10" maxlength="13"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 13);"
                                   placeholder="08xxxxxxxxxx (10-13 digit)">
                        </div>
                        <x-input-error :messages="$errors->get('telepon')" class="mt-2" />
                    </div>

                    {{-- Email (full width) --}}
                    <div class="form-field full-width">
                        <label for="email">Email</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <input id="email" type="email" name="email"
                                   value="{{ old('email') }}" required
                                   placeholder="nama@email.com">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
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
                                   required placeholder="Minimal 8 karakter">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div class="form-field">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </span>
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                   required placeholder="Ulangi password">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    Daftar Sekarang
                </button>
            </form>
        </div>
    </div>

    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: linear-gradient(135deg, #eef2ff 0%, #f5f3ff 50%, #faf5ff 100%);
        }

        .login-card {
            width: 100%;
            max-width: 720px;
            background: #fff;
            padding: 36px 32px 32px;
            border-radius: 20px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06), 0 20px 40px -10px rgba(79, 70, 229, 0.1);
        }

        .login-logo {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
        }
        .login-logo svg { width: 28px; height: 28px; color: #fff; }

        .tab-switcher {
            display: flex;
            background: #f3f4f6;
            border-radius: 12px;
            padding: 4px;
            margin-bottom: 24px;
        }
        .tab-btn {
            flex: 1; text-align: center;
            padding: 10px 12px;
            border-radius: 9px;
            font-size: 13px; font-weight: 700;
            color: #6b7280;
            text-decoration: none;
            transition: all 0.2s;
        }
        .tab-btn.active {
            background: #fff;
            color: #4f46e5;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .form-heading { text-align: center; margin-bottom: 24px; }
        .form-heading p {
            font-size: 13.5px; color: #6b7280; margin-top: 5px;
        }

        .login-form { display: flex; flex-direction: column; gap: 16px; }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-field.full-width {
            grid-column: 1 / -1;
        }

        .form-field label {
            display: block;
            font-size: 13px; font-weight: 600;
            color: #374151; margin-bottom: 7px;
        }

        .field-hint {
            display: block;
            margin-top: 5px;
            font-size: 11.5px;
            color: #6b7280;
        }

        .input-wrapper { position: relative; }
        .input-icon {
            position: absolute; left: 13px; top: 50%;
            transform: translateY(-50%);
            pointer-events: none; color: #9ca3af; z-index: 1;
        }
        .input-icon svg { width: 17px; height: 17px; }

        .input-wrapper input {
            width: 100%; padding: 11px 14px 11px 40px;
            border: 1.5px solid #e5e7eb; border-radius: 10px;
            font-size: 14px; font-family: inherit; color: #1f2937;
            background: #fff; transition: all 0.2s;
        }
        .input-wrapper input:focus {
            outline: none; border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.08);
        }

        .btn-login {
            width: 100%; padding: 12px 20px;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: #fff; border: none; border-radius: 10px;
            font-size: 14px; font-weight: 700; font-family: inherit;
            cursor: pointer; transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
            margin-top: 6px;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.4);
        }

        @media (max-width: 640px) {
            .login-card {
                max-width: 420px;
                padding: 28px 20px;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .form-field.full-width {
                grid-column: auto;
            }
        }
    </style>
</x-guest-layout>