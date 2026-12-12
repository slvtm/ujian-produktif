<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Perpustakaan Digital</title>
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Figtree', sans-serif;
            background: linear-gradient(135deg, #eef2ff 0%, #f5f3ff 50%, #faf5ff 100%);
            min-height: 100vh;
            color: #1f2937;
        }
        input, button, select, textarea { font-family: inherit; }

        /* ⚠️ KUNCI: Batasi ukuran SEMUA SVG */
        svg {
            display: inline-block;
            vertical-align: middle;
            max-width: 100%;
        }

        /* ===== CONTAINER ===== */
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .login-card {
            width: 100%;
            max-width: 480px;
            background: #fff;
            padding: 36px 32px 32px;
            border-radius: 20px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06), 0 20px 40px -10px rgba(79,70,229,0.1);
        }

        /* ===== LOGO ===== */
        .login-logo {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 8px 20px rgba(79,70,229,0.3);
        }
        .login-logo svg {
            width: 28px !important;
            height: 28px !important;
            color: #fff;
        }

        /* ===== TABS ===== */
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
        .tab-btn:hover { color: #1f2937; }
        .tab-btn.active {
            background: #fff;
            color: #4f46e5;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        /* ===== HEADING ===== */
        .form-heading { text-align: center; margin-bottom: 24px; }
        .form-heading h2 {
            font-size: 22px; font-weight: 800;
            color: #1f2937; letter-spacing: -0.4px;
        }
        .form-heading p {
            font-size: 13.5px; color: #6b7280; margin-top: 5px;
        }

        /* ===== FORM ===== */
        .login-form { display: flex; flex-direction: column; gap: 16px; }
        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .form-field label {
            display: block;
            font-size: 13px; font-weight: 600;
            color: #374151; margin-bottom: 7px;
        }

        .input-wrapper { position: relative; }
        .input-icon {
            position: absolute; left: 13px; top: 50%;
            transform: translateY(-50%);
            pointer-events: none; z-index: 1;
            display: flex; align-items: center;
        }
        /* ⚠️ KUNCI: Batasi ukuran SVG icon input */
        .input-icon svg {
            width: 17px !important;
            height: 17px !important;
            max-width: 17px !important;
            max-height: 17px !important;
            color: #9ca3af;
            flex-shrink: 0;
        }

        .input-wrapper input {
            width: 100%; padding: 11px 14px 11px 40px;
            border: 1.5px solid #e5e7eb; border-radius: 10px;
            font-size: 14px; color: #1f2937;
            background: #fff; transition: all 0.2s;
        }
        .input-wrapper input::placeholder { color: #9ca3af; }
        .input-wrapper input:focus {
            outline: none; border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79,70,229,0.08);
        }
        .input-wrapper input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 30px #fff inset !important;
            -webkit-text-fill-color: #1f2937 !important;
        }

        /* ===== PASSWORD TOGGLE ===== */
        .toggle-password {
            position: absolute; right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            cursor: pointer; color: #9ca3af;
            padding: 4px; z-index: 1;
            display: flex; align-items: center;
        }
        .toggle-password svg {
            width: 17px !important;
            height: 17px !important;
        }

        /* ===== REMEMBER & FORGOT ===== */
        .form-row-between {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
        }
        .checkbox-label {
            display: inline-flex; align-items: center;
            gap: 7px; cursor: pointer; color: #4b5563;
        }
        .checkbox-label input[type="checkbox"] {
            width: 15px; height: 15px;
            accent-color: #4f46e5;
        }
        .forgot-link {
            color: #4f46e5; font-weight: 600;
            text-decoration: none; font-size: 13px;
        }
        .forgot-link:hover { text-decoration: underline; }

        /* ===== BUTTON ===== */
        .btn-login {
            width: 100%; padding: 12px 20px;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: #fff; border: none; border-radius: 10px;
            font-size: 14px; font-weight: 700;
            cursor: pointer; transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(79,70,229,0.3);
            margin-top: 6px;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(79,70,229,0.4);
        }

        /* ===== ALERT ===== */
        .alert-success {
            background: #d1fae5; color: #065f46;
            padding: 10px 14px; border-radius: 8px;
            font-size: 13px; margin-bottom: 16px;
        }
        .alert-error {
            background: #fee2e2; color: #991b1b;
            padding: 10px 14px; border-radius: 8px;
            font-size: 13px; margin-bottom: 16px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 480px) {
            .form-row-2 { grid-template-columns: 1fr; }
            .login-card { padding: 28px 20px; }
        }
    </style>
</head>
<body>
    {{ $slot }}
</body>
</html>