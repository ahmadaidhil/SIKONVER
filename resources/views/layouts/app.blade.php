<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIKONVER') - Sistem Informasi Konversi SKS</title>
    <meta name="description" content="SIKONVER - Sistem Informasi Konversi SKS MBKM berbasis AI untuk mencocokkan kompetensi magang dengan CPMK mata kuliah.">

    {{-- Bootstrap 5.3 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --sk-primary: #4a0e0e;
            --sk-primary-dark: #2d0808;
            --sk-primary-light: #6b1515;
            --sk-accent: #8b2020;
            --sk-accent-warm: #c0392b;
            --sk-bg: #f5f3f0;
            --sk-card: #ffffff;
            --sk-text: #2c2c2c;
            --sk-text-muted: #6c757d;
            --sk-sidebar-w: 240px;
            --sk-topbar-h: 70px;
            --sk-border: #e8e5e1;
            --sk-success: #27ae60;
            --sk-warning: #f39c12;
            --sk-danger: #e74c3c;
            --sk-info: #8e44ad;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--sk-bg);
            color: var(--sk-text);
            overflow-x: hidden;
        }

        /* ── Scrollbar ──────────────────────────────────── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #c4b5a5; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #a89888; }

        /* ── Sidebar ────────────────────────────────────── */
        .sk-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sk-sidebar-w);
            height: 100vh;
            background: linear-gradient(180deg, var(--sk-primary-dark) 0%, var(--sk-primary) 40%, var(--sk-primary-light) 100%);
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s cubic-bezier(.4,0,.2,1);
        }

        .sk-sidebar-brand {
            padding: 24px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sk-sidebar-brand .brand-icon {
            width: 48px;
            height: 48px;
            background: rgba(255,255,255,0.12);
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            font-size: 1.4rem;
            color: #fff;
        }

        .sk-sidebar-brand h5 {
            color: #fff;
            font-weight: 800;
            font-size: 1.15rem;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }

        .sk-sidebar-brand small {
            color: rgba(255,255,255,0.55);
            font-size: 0.7rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .sk-sidebar-nav {
            flex: 1;
            padding: 16px 0;
            overflow-y: auto;
        }

        .sk-nav-item {
            display: flex;
            align-items: center;
            padding: 12px 20px 12px 24px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.2s ease;
            position: relative;
            margin: 2px 12px;
            border-radius: 10px;
        }

        .sk-nav-item:hover {
            color: #fff;
            background: rgba(255,255,255,0.08);
        }

        .sk-nav-item.active {
            color: #fff;
            background: rgba(255,255,255,0.12);
        }

        .sk-nav-item.active::before {
            content: '';
            position: absolute;
            left: -12px;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 28px;
            background: #fff;
            border-radius: 0 4px 4px 0;
        }

        .sk-nav-item i {
            font-size: 1.15rem;
            margin-right: 12px;
            width: 22px;
            text-align: center;
        }

        .sk-sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .sk-sidebar-footer a {
            display: flex;
            align-items: center;
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        .sk-sidebar-footer a:hover { color: #fff; }
        .sk-sidebar-footer a i { margin-right: 10px; font-size: 1.1rem; }

        /* ── Top Navbar ─────────────────────────────────── */
        .sk-topbar {
            position: fixed;
            top: 0;
            left: var(--sk-sidebar-w);
            right: 0;
            height: var(--sk-topbar-h);
            background: var(--sk-card);
            border-bottom: 1px solid var(--sk-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            z-index: 1030;
        }

        .sk-search {
            position: relative;
            width: 360px;
        }

        .sk-search input {
            width: 100%;
            border: 1px solid var(--sk-border);
            border-radius: 12px;
            padding: 10px 16px 10px 42px;
            font-size: 0.88rem;
            background: var(--sk-bg);
            transition: all 0.2s;
            font-family: 'Inter', sans-serif;
        }

        .sk-search input:focus {
            outline: none;
            border-color: var(--sk-accent);
            box-shadow: 0 0 0 3px rgba(74, 14, 14, 0.08);
        }

        .sk-search i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--sk-text-muted);
            font-size: 1rem;
        }

        .sk-topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .sk-notification {
            position: relative;
            color: var(--sk-text);
            font-size: 1.3rem;
            cursor: pointer;
            transition: color 0.2s;
        }

        .sk-notification:hover { color: var(--sk-accent); }

        .sk-notification .badge-dot {
            position: absolute;
            top: -2px;
            right: -2px;
            width: 9px;
            height: 9px;
            background: var(--sk-danger);
            border-radius: 50%;
            border: 2px solid var(--sk-card);
        }

        .sk-user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sk-user-info .user-text {
            text-align: right;
        }

        .sk-user-info .user-name {
            font-weight: 600;
            font-size: 0.88rem;
            color: var(--sk-text);
        }

        .sk-user-info .user-role {
            font-size: 0.75rem;
            color: var(--sk-text-muted);
        }

        .sk-user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--sk-primary), var(--sk-accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 0.85rem;
            overflow: hidden;
        }

        .sk-user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ── Main Content ───────────────────────────────── */
        .sk-main {
            margin-left: var(--sk-sidebar-w);
            margin-top: var(--sk-topbar-h);
            padding: 28px;
            min-height: calc(100vh - var(--sk-topbar-h));
        }

        /* ── Hero Banner ────────────────────────────────── */
        .sk-hero {
            background: linear-gradient(135deg, var(--sk-primary-dark) 0%, var(--sk-primary) 50%, var(--sk-accent) 100%);
            border-radius: 16px;
            padding: 32px 36px;
            color: #fff;
            position: relative;
            overflow: hidden;
            margin-bottom: 24px;
        }

        .sk-hero::after {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
        }

        .sk-hero::before {
            content: '';
            position: absolute;
            bottom: -60px;
            right: 40px;
            width: 160px;
            height: 160px;
            background: rgba(255,255,255,0.03);
            border-radius: 50%;
        }

        .sk-hero .hero-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: rgba(255,255,255,0.65);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .sk-hero h2 {
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .sk-hero p {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.75);
            max-width: 520px;
            line-height: 1.5;
        }

        /* ── Stat Cards ─────────────────────────────────── */
        .sk-stat-card {
            background: var(--sk-card);
            border-radius: 14px;
            padding: 22px 24px;
            border: 1px solid var(--sk-border);
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all 0.25s ease;
        }

        .sk-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        }

        .sk-stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .sk-stat-icon.primary { background: rgba(74, 14, 14, 0.08); color: var(--sk-primary); }
        .sk-stat-icon.success { background: rgba(39, 174, 96, 0.08); color: var(--sk-success); }
        .sk-stat-icon.warning { background: rgba(243, 156, 18, 0.08); color: var(--sk-warning); }
        .sk-stat-icon.danger { background: rgba(231, 76, 60, 0.08); color: var(--sk-danger); }
        .sk-stat-icon.info { background: rgba(142, 68, 173, 0.08); color: var(--sk-info); }

        .sk-stat-label {
            font-size: 0.78rem;
            color: var(--sk-text-muted);
            font-weight: 500;
            margin-bottom: 2px;
        }

        .sk-stat-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--sk-text);
            line-height: 1.1;
        }

        /* ── Cards ──────────────────────────────────────── */
        .sk-card {
            background: var(--sk-card);
            border-radius: 14px;
            border: 1px solid var(--sk-border);
            padding: 24px;
        }

        .sk-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .sk-card-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--sk-text);
        }

        /* ── Tables ─────────────────────────────────────── */
        .sk-table {
            width: 100%;
            font-size: 0.85rem;
        }

        .sk-table thead th {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--sk-text-muted);
            font-weight: 600;
            padding: 12px 16px;
            border-bottom: 1px solid var(--sk-border);
            background: transparent;
        }

        .sk-table tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid rgba(0,0,0,0.04);
            vertical-align: middle;
        }

        .sk-table tbody tr:hover {
            background: rgba(74, 14, 14, 0.015);
        }

        /* ── Status Badges ──────────────────────────────── */
        .sk-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .sk-badge-approved { background: rgba(39, 174, 96, 0.1); color: #1e8449; }
        .sk-badge-pending { background: rgba(243, 156, 18, 0.1); color: #d68910; }
        .sk-badge-rejected { background: rgba(231, 76, 60, 0.1); color: #c0392b; }
        .sk-badge-ai { background: rgba(142, 68, 173, 0.1); color: #7d3c98; }
        .sk-badge-draft { background: rgba(108, 117, 125, 0.1); color: #5a6268; }

        /* ── Buttons ────────────────────────────────────── */
        .btn-sk-primary {
            background: linear-gradient(135deg, var(--sk-primary), var(--sk-accent));
            border: none;
            color: #fff;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 10px 24px;
            border-radius: 10px;
            transition: all 0.25s ease;
        }

        .btn-sk-primary:hover {
            background: linear-gradient(135deg, var(--sk-primary-dark), var(--sk-primary));
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(74, 14, 14, 0.25);
        }

        .btn-sk-outline {
            background: transparent;
            border: 1.5px solid var(--sk-accent);
            color: var(--sk-accent);
            font-weight: 600;
            font-size: 0.85rem;
            padding: 10px 24px;
            border-radius: 10px;
            transition: all 0.25s ease;
        }

        .btn-sk-outline:hover {
            background: var(--sk-accent);
            color: #fff;
        }

        .btn-sk-success {
            background: var(--sk-success);
            border: none;
            color: #fff;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 10px 24px;
            border-radius: 10px;
            transition: all 0.25s ease;
        }

        .btn-sk-success:hover {
            background: #219a52;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(39, 174, 96, 0.25);
        }

        .btn-sk-danger-outline {
            background: transparent;
            border: 1.5px solid var(--sk-danger);
            color: var(--sk-danger);
            font-weight: 600;
            font-size: 0.85rem;
            padding: 10px 24px;
            border-radius: 10px;
            transition: all 0.25s ease;
        }

        .btn-sk-danger-outline:hover {
            background: var(--sk-danger);
            color: #fff;
        }

        /* ── User Avatar Circle ─────────────────────────── */
        .sk-avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.75rem;
            color: #fff;
            flex-shrink: 0;
        }

        /* ── Form Styling ───────────────────────────────── */
        .sk-form-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--sk-text);
            margin-bottom: 6px;
        }

        .sk-form-control {
            border: 1px solid var(--sk-border);
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 0.88rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
        }

        .sk-form-control:focus {
            border-color: var(--sk-accent);
            box-shadow: 0 0 0 3px rgba(74, 14, 14, 0.08);
        }

        /* ── Tab Styling ────────────────────────────────── */
        .sk-tabs .nav-link {
            color: var(--sk-text-muted);
            font-weight: 600;
            font-size: 0.85rem;
            border: none;
            padding: 10px 20px;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
        }

        .sk-tabs .nav-link:hover {
            color: var(--sk-accent);
            border-bottom-color: rgba(139, 32, 32, 0.3);
        }

        .sk-tabs .nav-link.active {
            color: var(--sk-accent);
            border-bottom-color: var(--sk-accent);
            background: transparent;
        }

        /* ── Animations ─────────────────────────────────── */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-in {
            animation: fadeInUp 0.4s ease-out forwards;
        }

        .animate-in:nth-child(1) { animation-delay: 0s; }
        .animate-in:nth-child(2) { animation-delay: 0.08s; }
        .animate-in:nth-child(3) { animation-delay: 0.16s; }
        .animate-in:nth-child(4) { animation-delay: 0.24s; }

        /* ── Mobile Toggle ──────────────────────────────── */
        .sk-mobile-toggle {
            display: none;
            position: fixed;
            top: 18px;
            left: 16px;
            z-index: 1050;
            background: var(--sk-primary);
            border: none;
            color: #fff;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            font-size: 1.2rem;
            cursor: pointer;
        }

        .sk-sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
            z-index: 1035;
        }

        /* ── Responsive ─────────────────────────────────── */
        @media (max-width: 991.98px) {
            .sk-sidebar {
                transform: translateX(-100%);
            }

            .sk-sidebar.show {
                transform: translateX(0);
            }

            .sk-sidebar-overlay.show {
                display: block;
            }

            .sk-mobile-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .sk-topbar {
                left: 0;
                padding-left: 64px;
            }

            .sk-main {
                margin-left: 0;
            }

            .sk-search {
                width: 200px;
            }
        }

        @media (max-width: 575.98px) {
            .sk-main {
                padding: 16px;
            }

            .sk-hero {
                padding: 24px 20px;
            }

            .sk-hero h2 {
                font-size: 1.35rem;
            }

            .sk-search {
                display: none;
            }

            .sk-user-info .user-text {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    {{-- Mobile Sidebar Toggle --}}
    <button class="sk-mobile-toggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">
        <i class="bi bi-list"></i>
    </button>

    {{-- Sidebar Overlay --}}
    <div class="sk-sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    {{-- Sidebar --}}
    @include('components.sidebar')

    {{-- Top Navbar --}}
    <nav class="sk-topbar">
        <div class="sk-search">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Search..." id="globalSearch">
        </div>

        <div class="sk-topbar-right">
            <div class="sk-notification">
                <i class="bi bi-bell"></i>
                <span class="badge-dot"></span>
            </div>

            <div class="sk-user-info">
                <div class="user-text">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">
                        @if(Auth::user()->isMahasiswa())
                            {{ Auth::user()->nim }} • Mahasiswa
                        @elseif(Auth::user()->isKaprodi())
                            Kepala Program Studi
                        @else
                            System Administrator
                        @endif
                    </div>
                </div>
                <div class="sk-user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="sk-main">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show animate-in" role="alert" style="border-radius: 12px; border: none; background: rgba(39, 174, 96, 0.1); color: #1e8449;">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show animate-in" role="alert" style="border-radius: 12px; border: none; background: rgba(231, 76, 60, 0.1); color: #c0392b;">
                <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Bootstrap 5.3 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleSidebar() {
            document.querySelector('.sk-sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
    </script>

    @stack('scripts')
</body>
</html>
