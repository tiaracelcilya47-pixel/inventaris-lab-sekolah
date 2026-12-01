<nav class="top-navbar">
    <div class="nav-brand">
        <span class="brand-title">Inventaris Lab</span>
        <span class="role-badge">{{ strtoupper(auth()->user()->role) }}</span>
    </div>

    <div class="nav-links">
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard*') ? 'active' : '' }}">
            🏠 Dashboard
        </a>
        <a href="{{ route('items.index') }}" class="nav-item {{ request()->routeIs('items.*') ? 'active' : '' }}">
            📦 Daftar Barang
        </a>
        <a href="{{ route('borrowings.index') }}" class="nav-item {{ request()->routeIs('borrowings.*') ? 'active' : '' }}">
            🤝 Peminjaman
        </a>
    </div>

    <div class="nav-right">
        <span class="user-name">{{ auth()->user()->name }}</span>
        <button type="button" class="theme-toggle" onclick="toggleTheme()" title="Ganti Tema">
            <span id="themeIcon">🌙</span>
        </button>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn-logout">Keluar</button>
        </form>
    </div>
</nav>