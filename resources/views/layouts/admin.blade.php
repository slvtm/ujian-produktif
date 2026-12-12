<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Perpustakaan Digital</title>
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Figtree', sans-serif;
            background: #f3f4f6;
            color: #1f2937;
            min-height: 100vh;
            display: flex;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            background: #1f2937;
            color: #e5e7eb;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            overflow-y: auto;
            z-index: 40;
            transition: transform 0.3s ease;
        }
        .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid #374151;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sidebar-logo {
            width: 40px;
            height: 40px;
            background: #4f46e5;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .sidebar-logo svg { width: 22px; height: 22px; color: #fff; }
        .sidebar-brand { font-size: 15px; font-weight: 700; color: #fff; line-height: 1.2; }
        .sidebar-brand small { font-size: 11px; color: #9ca3af; font-weight: 400; display: block; }

        .sidebar-nav { padding: 16px 12px; flex: 1; }
        .nav-section {
            font-size: 11px;
            text-transform: uppercase;
            color: #6b7280;
            font-weight: 600;
            letter-spacing: 0.5px;
            padding: 12px 12px 6px;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 8px;
            color: #d1d5db;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 2px;
            transition: all 0.15s;
        }
        .nav-item:hover { background: #374151; color: #fff; }
        .nav-item.active { background: #4f46e5; color: #fff; }
        .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid #374151;
        }

        /* ===== OVERLAY (gelap di belakang sidebar saat dibuka di HP) ===== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 39;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .sidebar-overlay.show {
            display: block;
            opacity: 1;
        }

        /* ===== MAIN CONTENT ===== */
        .main-wrapper {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            width: 100%;
            transition: margin-left 0.3s ease;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            background: #fff;
            padding: 12px 28px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            position: relative;
            z-index: 50;
        }
        .topbar h1 { font-size: 20px; font-weight: 700; color: #1f2937; }
        .topbar .breadcrumb { font-size: 13px; color: #6b7280; margin-top: 2px; }

        /* ===== MENU TOGGLE (Hamburger) ===== */
        .menu-toggle {
            display: none;
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #374151;
            flex-shrink: 0;
        }
        .menu-toggle svg { width: 22px; height: 22px; }
        .menu-toggle:hover { background: #f3f4f6; }

        /* ===== TOPBAR RIGHT (Notif + User) ===== */
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        /* ===== NOTIFICATION ===== */
        .notif-dropdown { position: relative; }
        .notif-trigger {
            position: relative;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s;
            color: #6b7280;
        }
        .notif-trigger:hover {
            background: #f3f4f6;
            border-color: #d1d5db;
            color: #374151;
        }
        .notif-trigger svg { width: 20px; height: 20px; }

        .notif-badge {
            position: absolute;
            top: -2px;
            right: -2px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            background: #dc2626;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
        }

        .notif-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 360px;
            max-height: 420px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px);
            transition: all 0.2s;
            z-index: 100;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .notif-dropdown.open .notif-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .notif-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            border-bottom: 1px solid #f3f4f6;
            flex-shrink: 0;
        }
        .notif-header h4 { font-size: 15px; font-weight: 700; color: #1f2937; }
        .notif-mark-read {
            font-size: 12px;
            color: #2563eb;
            background: none;
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-family: inherit;
            padding: 4px 8px;
            border-radius: 6px;
            transition: background 0.15s;
        }
        .notif-mark-read:hover { background: #eff6ff; }

        .notif-list { overflow-y: auto; flex: 1; }

        .notif-item {
            display: flex;
            gap: 12px;
            padding: 12px 16px;
            border-bottom: 1px solid #f9fafb;
            text-decoration: none;
            color: inherit;
            transition: background 0.15s;
            cursor: pointer;
        }
        .notif-item:hover { background: #f9fafb; }
        .notif-item.unread { background: #eff6ff; }
        .notif-item.unread:hover { background: #dbeafe; }

        .notif-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .notif-icon.borrow { background: #fef3c7; color: #d97706; }
        .notif-icon.return { background: #d1fae5; color: #059669; }
        .notif-icon svg { width: 18px; height: 18px; }

        .notif-content { flex: 1; min-width: 0; }
        .notif-title { font-size: 13px; font-weight: 600; color: #1f2937; margin-bottom: 2px; }
        .notif-message { font-size: 12px; color: #6b7280; line-height: 1.4; }
        .notif-time { font-size: 11px; color: #9ca3af; margin-top: 4px; }

        .notif-empty {
            padding: 40px 20px;
            text-align: center;
            color: #9ca3af;
            font-size: 13px;
        }
        .notif-empty svg {
            width: 48px;
            height: 48px;
            color: #d1d5db;
            margin-bottom: 8px;
        }

        /* ===== USER DROPDOWN ===== */
        .user-dropdown { position: relative; }
        .user-trigger {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 12px 6px 6px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e5e7eb;
            cursor: pointer;
            transition: all 0.15s;
            user-select: none;
        }
        .user-trigger:hover { background: #f9fafb; border-color: #d1d5db; }
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }
        .user-name { font-size: 13px; font-weight: 600; color: #1f2937; line-height: 1.2; }

        .dropdown-arrow {
            width: 16px;
            height: 16px;
            color: #9ca3af;
            transition: transform 0.2s;
            margin-left: 4px;
        }
        .user-dropdown.open .dropdown-arrow { transform: rotate(180deg); }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 240px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            padding: 6px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px);
            transition: all 0.2s;
            z-index: 100;
            overflow: hidden;
        }
        .user-dropdown.open .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-bottom: 1px solid #f3f4f6;
            margin-bottom: 6px;
        }
        .dropdown-header-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 15px;
            flex-shrink: 0;
        }
        .dropdown-header-name { font-size: 14px; font-weight: 600; color: #1f2937; line-height: 1.2; }
        .dropdown-header-role { font-size: 12px; color: #6b7280; margin-top: 2px; }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 8px;
            color: #374151;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            font-family: inherit;
            transition: all 0.15s;
            margin-bottom: 2px;
        }
        .dropdown-item:hover { background: #f3f4f6; color: #111827; }
        .dropdown-item.danger { color: #dc2626; }
        .dropdown-item.danger:hover { background: #fee2e2; color: #b91c1c; }
        .dropdown-item svg { width: 18px; height: 18px; flex-shrink: 0; color: #6b7280; }
        .dropdown-item.danger svg { color: #dc2626; }
        .dropdown-item:hover svg { color: #374151; }
        .dropdown-item.danger:hover svg { color: #b91c1c; }

        .content { padding: 28px; flex: 1; }

        /* ===== STAT CARDS ===== */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }
        .stat-card {
            padding: 22px;
            border-radius: 14px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }
        .stat-card.blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .stat-card.green { background: linear-gradient(135deg, #10b981, #059669); }
        .stat-card.amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .stat-card.purple { background: linear-gradient(135deg, #a855f7, #7c3aed); }

        .stat-label { font-size: 13px; opacity: 0.9; margin-bottom: 6px; }
        .stat-value { font-size: 30px; font-weight: 700; line-height: 1; }
        .stat-icon { width: 44px; height: 44px; opacity: 0.7; }

        /* ===== CARD ===== */
        .card {
            background: #fff;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            margin-bottom: 24px;
        }
        .card-title { font-size: 16px; font-weight: 700; color: #1f2937; margin-bottom: 16px; }

        /* ===== QUICK ACTIONS ===== */
        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
        }
        .action-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            text-decoration: none;
            color: inherit;
            transition: all 0.15s;
        }
        .action-item:hover {
            border-color: #4f46e5;
            background: #eef2ff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.1);
        }
        .action-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .action-icon.blue { background: #dbeafe; color: #2563eb; }
        .action-icon.indigo { background: #e0e7ff; color: #4f46e5; }
        .action-icon.green { background: #d1fae5; color: #059669; }
        .action-icon svg { width: 22px; height: 22px; }
        .action-title { font-size: 14px; font-weight: 600; color: #1f2937; }
        .action-desc { font-size: 12px; color: #6b7280; margin-top: 2px; }

        /* ===== WELCOME ===== */
        .welcome-box {
            background: #fff;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            border-left: 4px solid #4f46e5;
        }
        .welcome-box h3 { font-size: 16px; font-weight: 700; color: #1f2937; margin-bottom: 6px; }
        .welcome-box p { font-size: 14px; color: #4b5563; line-height: 1.6; }
        .welcome-box .badge {
            display: inline-block;
            background: #e0e7ff;
            color: #4f46e5;
            padding: 2px 10px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
        }

        /* ===== TABLE ===== */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        .table thead {
            background: #f9fafb;
            border-bottom: 2px solid #e5e7eb;
        }
        .table th {
            text-align: left;
            padding: 12px 14px;
            font-weight: 600;
            color: #374151;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }
        .table td {
            padding: 12px 14px;
            border-bottom: 1px solid #f3f4f6;
            color: #4b5563;
        }
        .table tbody tr:hover { background: #f9fafb; }

        /* ===== BADGES ===== */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-green { background: #d1fae5; color: #065f46; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-amber { background: #fef3c7; color: #92400e; }

        /* ===== BUTTONS ===== */
        .btn-primary {
            display: inline-block;
            padding: 9px 18px;
            background: #4f46e5;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            font-family: inherit;
            transition: all 0.15s;
        }
        .btn-primary:hover { background: #4338ca; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(79,70,229,0.3); }

        .btn-secondary {
            display: inline-block;
            padding: 9px 18px;
            background: #e5e7eb;
            color: #374151;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            font-family: inherit;
            transition: all 0.15s;
        }
        .btn-secondary:hover { background: #d1d5db; }

        .btn-edit {
            display: inline-block;
            padding: 5px 12px;
            background: #dbeafe;
            color: #1e40af;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            margin-right: 4px;
        }
        .btn-edit:hover { background: #bfdbfe; }

        .btn-delete {
            padding: 5px 12px;
            background: #fee2e2;
            color: #991b1b;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-delete:hover { background: #fecaca; }

        /* ===== ALERTS ===== */
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 16px;
            border-left: 4px solid #10b981;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 16px;
            border-left: 4px solid #ef4444;
        }

        /* ===== FORM ===== */
        .form-row { margin-bottom: 16px; }
        .form-row label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }
        .form-row input,
        .form-row textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: #1f2937;
            transition: all 0.15s;
        }
        .form-row input:focus,
        .form-row textarea:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
        }
        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }
        .form-row-2 label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }
        .form-row-2 input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
        }
        .form-row-2 input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
        }

        /* ===== PAGINATION ===== */
        .pagination { display: flex; gap: 4px; list-style: none; padding: 0; flex-wrap: wrap; }
        .pagination li a,
        .pagination li span {
            display: inline-block;
            padding: 6px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            color: #4b5563;
            text-decoration: none;
            font-size: 13px;
        }
        .pagination li a:hover { background: #f3f4f6; }
        .pagination li.active span { background: #4f46e5; color: #fff; border-color: #4f46e5; }

        /* ============================================
           TABLET & HP (≤ 1024px)
           ============================================ */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }

            .main-wrapper { margin-left: 0; }

            .menu-toggle { display: flex; }

            .topbar { padding: 12px 16px; }
            .topbar h1 { font-size: 16px; }
            .topbar .breadcrumb { font-size: 11px; }

            .content { padding: 16px; }

            .stat-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .stat-card { padding: 16px; }
            .stat-value { font-size: 22px; }
            .stat-icon { width: 34px; height: 34px; }

            .action-grid { grid-template-columns: 1fr; }

            .card { padding: 16px; }
            .card-title { font-size: 15px; }

            .table { font-size: 13px; }
            .table th, .table td { padding: 8px 10px; }

            .form-row-2 { grid-template-columns: 1fr; gap: 12px; }

            .notif-menu {
                width: calc(100vw - 32px);
                max-width: 360px;
                right: -8px;
            }
        }

        /* ============================================
           HP (≤ 768px)
           ============================================ */
        @media (max-width: 768px) {
            .user-name { display: none; }
            .user-trigger { padding: 4px; }
            .dropdown-arrow { display: none; }
        }

        /* ============================================
           HP KECIL (≤ 480px)
           ============================================ */
        @media (max-width: 480px) {
            .stat-grid { grid-template-columns: 1fr; }
            .topbar h1 { font-size: 15px; }
            .topbar .breadcrumb { display: none; }
            .content { padding: 12px; }
            .notif-menu { right: -60px; }
            .action-item { padding: 12px; }
            .action-icon { width: 38px; height: 38px; }
            .action-title { font-size: 13px; }
            .action-desc { font-size: 11px; }
        }
    </style>
</head>
<body>

    <!-- OVERLAY -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div class="sidebar-brand">
                Perpustakaan
                <small>Digital</small>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section">Menu Utama</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            <div class="nav-section">Data Master</div>
            <a href="{{ route('admin.buku.index') }}" class="nav-item {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Kelola Buku
            </a>
            <a href="{{ route('admin.anggota.index') }}" class="nav-item {{ request()->routeIs('admin.anggota.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-5.13a4 4 0 11-8 0 4 4 0 018 0zm6 0a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Kelola Anggota
            </a>

            <div class="nav-section">Transaksi</div>
            <a href="{{ route('admin.transaksi.index') }}" class="nav-item {{ request()->routeIs('admin.transaksi.*') && !request()->routeIs('admin.transaksi.laporan*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Lihat Transaksi
            </a>
            <a href="{{ route('admin.transaksi.laporan') }}" class="nav-item {{ request()->routeIs('admin.transaksi.laporan*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6m3 6V7m3 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                Laporan Hari Ini
            </a>
        </nav>

        <div class="sidebar-footer"></div>
    </aside>

    <!-- ===== MAIN ===== -->
    <div class="main-wrapper">
        <header class="topbar">
            <!-- Tombol Hamburger (muncul di HP/tablet) -->
            <button class="menu-toggle" onclick="toggleSidebar()" aria-label="Menu">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <!-- Kiri: Judul Halaman -->
            <div style="flex: 1; min-width: 0;">
                <h1>@yield('title', 'Dashboard')</h1>
                <div class="breadcrumb">Admin / @yield('title', 'Dashboard')</div>
            </div>

            <!-- Kanan: Notifikasi + Dropdown User -->
            <div class="topbar-right">

                <!-- ===== NOTIFIKASI ===== -->
                <div class="notif-dropdown" id="notifDropdown">
                    <div class="notif-trigger" onclick="toggleNotif(event)">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if(isset($notifCount) && $notifCount > 0)
                            <span class="notif-badge">{{ $notifCount > 99 ? '99+' : $notifCount }}</span>
                        @endif
                    </div>

                    <div class="notif-menu">
                        <div class="notif-header">
                            <h4>Notifikasi</h4>
                            @if(isset($notifCount) && $notifCount > 0)
                                <form method="POST" action="{{ route('admin.notif.readAll') }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="notif-mark-read">Tandai dibaca</button>
                                </form>
                            @endif
                        </div>

                        <div class="notif-list">
                            @if(isset($notifs) && $notifs->count() > 0)
                                @foreach($notifs as $notif)
                                    <a href="{{ $notif->link ?? '#' }}" class="notif-item {{ $notif->is_read ? '' : 'unread' }}">
                                        <div class="notif-icon {{ $notif->tipe === 'pinjam' ? 'borrow' : 'return' }}">
                                            @if($notif->tipe === 'pinjam')
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                                </svg>
                                            @else
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="notif-content">
                                            <div class="notif-title">{{ $notif->judul }}</div>
                                            <div class="notif-message">{{ $notif->pesan }}</div>
                                            <div class="notif-time">{{ $notif->created_at->diffForHumans() }}</div>
                                        </div>
                                    </a>
                                @endforeach
                            @else
                                <div class="notif-empty">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                    </svg>
                                    <div>Belum ada notifikasi</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- ===== USER DROPDOWN ===== -->
                <div class="user-dropdown" id="userDropdown">
                    <div class="user-trigger" onclick="toggleUser(event)">
                        <div class="user-avatar">{{ strtoupper(substr(Auth::user()->nama ?? 'A', 0, 1)) }}</div>
                        <div class="user-name">{{ Auth::user()->nama ?? 'admin' }}</div>
                        <svg class="dropdown-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>

                    <div class="dropdown-menu">
                        <div class="dropdown-header">
                            <div class="dropdown-header-avatar">{{ strtoupper(substr(Auth::user()->nama ?? 'A', 0, 1)) }}</div>
                            <div>
                                <div class="dropdown-header-name">{{ Auth::user()->nama ?? 'admin' }}</div>
                                <div class="dropdown-header-role">Administrator</div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item danger">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="content">
            @yield('content')
        </main>
    </div>

    <!-- ===== SCRIPT ===== -->
    <script>
        // Toggle Sidebar (untuk HP/tablet)
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }

        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('show');
        }

        // Tutup sidebar saat klik menu di HP
        document.querySelectorAll('.sidebar .nav-item').forEach(item => {
            item.addEventListener('click', function() {
                if (window.innerWidth <= 1024) {
                    closeSidebar();
                }
            });
        });

        // Toggle Notif Dropdown
        function toggleNotif(e) {
            e.stopPropagation();
            const notif = document.getElementById('notifDropdown');
            const user = document.getElementById('userDropdown');
            user.classList.remove('open');
            notif.classList.toggle('open');
        }

        // Toggle User Dropdown
        function toggleUser(e) {
            e.stopPropagation();
            const user = document.getElementById('userDropdown');
            const notif = document.getElementById('notifDropdown');
            notif.classList.remove('open');
            user.classList.toggle('open');
        }

        // Tutup semua dropdown kalau klik di luar
        document.addEventListener('click', function(e) {
            const notif = document.getElementById('notifDropdown');
            const user = document.getElementById('userDropdown');
            if (!notif.contains(e.target)) notif.classList.remove('open');
            if (!user.contains(e.target)) user.classList.remove('open');
        });

        // Tutup dengan ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.getElementById('notifDropdown').classList.remove('open');
                document.getElementById('userDropdown').classList.remove('open');
                closeSidebar();
            }
        });

        // Auto-close sidebar kalau resize ke desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) {
                closeSidebar();
            }
        });
    </script>

</body>
</html>