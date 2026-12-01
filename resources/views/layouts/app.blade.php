<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventaris Lab Komputer')</title>
    <script>
        if (localStorage.getItem('lab_theme') === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-main: #EDF3EF;
            --sidebar-bg: #174C4F;
            --sidebar-text: #FFFFFF;
            --sidebar-muted: #A7C5B9;
            --sidebar-hover: #215D60;
            --sidebar-active: #347C78;
            --container-bg: #FFFFFF;
            --container-border: #D2E1DA;
            --text-main: #103537;
            --text-muted: #4D6E6B;
            --title-color: #174C4F;
            --brown-color: #347C78;
            --th-bg: #174C4F;
            --th-text: #FFFFFF;
            --td-border: #E0ECE6;
            --card-soft: #F7FAF8;
            --btn-primary: #347C78;
            --btn-primary-text: #FFFFFF;
            --input-bg: #F7FAF8;
            --alert-bg: #DCECE6;
            --alert-text: #174C4F;
        }
        [data-theme="dark"] {
            --bg-main: #0D1B1C;
            --sidebar-bg: #081213;
            --sidebar-text: #EDF3EF;
            --sidebar-muted: #7FA39A;
            --sidebar-hover: #13282A;
            --sidebar-active: #347C78;
            --container-bg: #132527;
            --container-border: #203B3D;
            --text-main: #EDF3EF;
            --text-muted: #98B5AE;
            --title-color: #A7C5B9;
            --brown-color: #7DB8AE;
            --th-bg: #1B3638;
            --th-text: #A7C5B9;
            --td-border: #1E383A;
            --card-soft: #102022;
            --btn-primary: #347C78;
            --btn-primary-text: #FFFFFF;
            --input-bg: #102022;
            --alert-bg: #183638;
            --alert-text: #A7C5B9;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--bg-main); color: var(--text-main); min-height: 100vh; display: flex; }

        .sidebar {
            width: 260px; background: var(--sidebar-bg); color: var(--sidebar-text);
            position: fixed; top: 0; left: 0; bottom: 0;
            display: flex; flex-direction: column; justify-content: space-between;
            padding: 24px 16px; z-index: 1000; transition: transform 0.25s ease;
            border-right: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-header {
            padding: 0 10px 20px; border-bottom: 1px solid rgba(167,197,185,0.2); margin-bottom: 18px;
        }
        .brand-title { font-size: 19px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.3px; }
        .brand-sub { font-size: 11.5px; color: var(--sidebar-muted); margin-top: 3px; }

        .menu-label {
            font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px;
            color: var(--sidebar-muted); padding: 0 12px; margin-bottom: 8px;
        }
        .sidebar-nav { display: flex; flex-direction: column; gap: 6px; }
        .nav-link {
            display: flex; align-items: center; gap: 11px; text-decoration: none;
            color: var(--sidebar-text); font-size: 14px; font-weight: 600;
            padding: 11px 14px; border-radius: 11px; transition: 0.15s;
        }
        .nav-link:hover { background: var(--sidebar-hover); }
        .nav-link.active {
            background: var(--sidebar-active);
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .sidebar-footer {
            border-top: 1px solid rgba(167,197,185,0.2); padding-top: 16px;
        }
        .user-card {
            background: rgba(255,255,255,0.07); padding: 12px; border-radius: 12px; margin-bottom: 10px;
        }
        .user-card-name { font-size: 13.5px; font-weight: 700; color: #FFFFFF; }
        .user-card-role {
            display: inline-block; margin-top: 5px; font-size: 10.5px; font-weight: 700;
            padding: 2px 9px; border-radius: 20px; background: #A7C5B9; color: #174C4F;
        }
        .footer-actions { display: flex; gap: 8px; }
        .btn-side {
            flex: 1; padding: 9px 10px; border-radius: 9px; border: 1px solid rgba(167,197,185,0.25);
            background: rgba(255,255,255,0.08); color: #FFFFFF; font-size: 12.5px; font-weight: 600; cursor: pointer;
        }
        .btn-side:hover { background: rgba(255,255,255,0.16); }

        .main-area {
            margin-left: 260px; flex: 1; padding: 28px 32px; max-width: calc(100% - 260px);
        }
        .mobile-topbar {
            display: none; background: var(--container-bg); border: 1px solid var(--container-border);
            border-radius: 14px; padding: 12px 16px; margin-bottom: 18px;
            justify-content: space-between; align-items: center;
        }
        .menu-toggle-btn {
            background: var(--btn-primary); color: var(--btn-primary-text);
            border: none; padding: 8px 13px; border-radius: 9px; font-weight: 700; font-size: 13px; cursor: pointer;
        }
        .overlay {
            display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.45); z-index: 999;
        }
        .overlay.show { display: block; }

        .container {
            background: var(--container-bg); border: 1px solid var(--container-border);
            border-radius: 18px; padding: 24px; margin-bottom: 20px;
        }
        h2 { font-size: 20px; color: var(--title-color); margin-bottom: 16px; }
        h3 { font-size: 17px; color: var(--title-color); margin-bottom: 14px; }
        .alert-success {
            background: var(--alert-bg); color: var(--alert-text);
            padding: 12px 16px; border-radius: 10px; margin-bottom: 18px;
            font-weight: 600; font-size: 13.5px; border-left: 4px solid var(--btn-primary);
        }
        table { width: 100%; border-collapse: collapse; }
        th { background: var(--th-bg); color: var(--th-text); text-align: left; padding: 12px 14px; font-size: 12px; }
        th:first-child { border-radius: 10px 0 0 10px; }
        th:last-child { border-radius: 0 10px 10px 0; }
        td { padding: 13px 14px; border-bottom: 1px solid var(--td-border); font-size: 13.5px; }

        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-area { margin-left: 0; max-width: 100%; padding: 16px 12px; }
            .mobile-topbar { display: flex; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <aside class="sidebar" id="sidebar">
        <div>
            <div class="sidebar-header">
                <div class="brand-title">Inventaris Lab</div>
                <div class="brand-sub">Sistem Peminjaman Sekolah</div>
            </div>

            <div class="menu-label">Menu Utama</div>
            <nav class="sidebar-nav">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}">
                    <span>🏠</span> Dashboard
                </a>
                <a href="{{ route('items.index') }}" class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
                    <span>📦</span> Daftar Barang
                </a>
                @if(auth()->user()->canManageItems())
                    <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <span>🏷️</span> Kategori Barang
                    </a>
                @endif
                <a href="{{ route('borrowings.index') }}" class="nav-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}">
                    <span>🤝</span> Peminjaman
                </a>
                @if(auth()->user()->canManageItems())
                    <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <span>👥</span> Kelola User
                    </a>
                @endif
            </nav>
        </div>

        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-card-name">{{ auth()->user()->name }}</div>
                <span class="user-card-role">{{ strtoupper(auth()->user()->role) }}</span>
            </div>
            <div class="footer-actions">
                <button type="button" class="btn-side" onclick="toggleTheme()" id="themeBtn">🌙 Gelap</button>
                <form action="{{ route('logout') }}" method="POST" style="flex:1;">
                    @csrf
                    <button type="submit" class="btn-side" style="width:100%;">Keluar</button>
                </form>
            </div>
        </div>
    </aside>

    <main class="main-area">
        <div class="mobile-topbar">
            <strong style="color:var(--title-color);">Inventaris Lab</strong>
            <button type="button" class="menu-toggle-btn" onclick="toggleSidebar()">☰ Menu</button>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }

        function syncThemeUI() {
            const theme = localStorage.getItem('lab_theme') || 'light';
            const btn = document.getElementById('themeBtn');
            if (theme === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
                if (btn) btn.textContent = '☀️ Terang';
            } else {
                document.documentElement.removeAttribute('data-theme');
                if (btn) btn.textContent = '🌙 Gelap';
            }
        }
        function toggleTheme() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            localStorage.setItem('lab_theme', isDark ? 'light' : 'dark');
            syncThemeUI();
        }
        syncThemeUI();
        window.addEventListener('pageshow', syncThemeUI);
        window.addEventListener('storage', syncThemeUI);
    </script>
    @stack('scripts')
</body>
</html>