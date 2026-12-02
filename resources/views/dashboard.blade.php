@extends('layouts.app')

@section('title', 'Dashboard - Inventaris Lab')

@push('styles')
<style>
    .welcome-banner {
        background: var(--container-bg); border: 1px solid var(--container-border);
        border-radius: 18px; padding: 24px; margin-bottom: 20px;
    }
    .welcome-banner.admin-banner {
        border-left: 5px solid var(--btn-primary);
    }
    .admin-pill {
        display: inline-block; background: var(--alert-bg); color: var(--alert-text);
        font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px;
        margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;
    }
    .welcome-banner h2 { margin-bottom: 6px; font-size: 22px; }
    .welcome-banner p { font-size: 13.5px; color: var(--text-muted); line-height: 1.5; }
    .stats-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 14px; margin-bottom: 20px;
    }
    .stat-card {
        background: var(--container-bg); border: 1px solid var(--container-border);
        border-radius: 16px; padding: 20px;
    }
    .stat-label { font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 8px; }
    .stat-value { font-size: 28px; font-weight: 700; color: var(--title-color); }
    .menu-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 14px; margin-bottom: 20px;
    }
    .menu-card {
        text-decoration: none; background: var(--container-bg); border: 1px solid var(--container-border);
        border-radius: 16px; padding: 20px; display: block; transition: 0.15s;
    }
    .menu-card:hover { border-color: var(--btn-primary); }
    .menu-card h3 { font-size: 16px; color: var(--brown-color); margin-bottom: 6px; }
    .menu-card p { font-size: 13px; color: var(--text-muted); line-height: 1.5; }
    .badge { padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; }
    .badge-pinjam { background: #FEF3C7; color: #92400E; }
    .badge-kembali { background: #DCFCE7; color: #166534; }
    @media (max-width: 768px) {
        thead { display: none; }
        table, tbody, tr, td { display: block; width: 100%; }
        tbody tr { background: var(--card-soft); border: 1px solid var(--td-border); border-radius: 12px; padding: 12px; margin-bottom: 10px; }
        td { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px dashed var(--td-border); }
        td:last-child { border-bottom: none; }
        td::before { content: attr(data-label); font-weight: 700; font-size: 12px; color: var(--text-muted); }
    }
</style>
@endpush

@section('content')
    <div class="welcome-banner {{ auth()->user()->isAdmin() ? 'admin-banner' : '' }}">
        @if(auth()->user()->isAdmin())
            <span class="admin-pill">🛡️ Mode Administrator</span>
        @endif
        <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
        <p>
            @if(auth()->user()->isAdmin())
                Anda memiliki akses penuh sebagai <strong>Administrator</strong> untuk mengelola inventaris barang, kategori, akun pengguna, dan konfirmasi pengembalian.
            @elseif(auth()->user()->role === 'guru')
                Anda masuk sebagai <strong>Guru</strong>. Gunakan menu di sebelah kiri untuk mengelola stok barang lab dan mengonfirmasi pengembalian peminjaman.
            @else
                Anda masuk sebagai <strong>Siswa</strong>
                @if(auth()->user()->kelas && auth()->user()->jurusan)
                    (Kelas {{ auth()->user()->kelas }} - {{ auth()->user()->jurusan }})
                @endif
                . Gunakan menu di sebelah kiri untuk melihat stok peralatan lab dan mengajukan peminjaman.
            @endif
        </p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Jenis Barang</div>
            <div class="stat-value">{{ $totalBarang }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Stok Tersedia</div>
            <div class="stat-value">{{ $totalStok }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Sedang Dipinjam</div>
            <div class="stat-value">{{ $sedangDipinjam }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Kategori Barang</div>
            <div class="stat-value">{{ $totalKategori }}</div>
        </div>
    </div>

    <div class="menu-grid">
        <a href="{{ route('items.index') }}" class="menu-card">
            <h3>📦 Kelola & Lihat Daftar Barang</h3>
            <p>{{ auth()->user()->canManageItems() ? 'Tambah barang baru dengan kode otomatis, ubah stok, kondisi, dan deskripsi.' : 'Lihat ketersediaan stok dan kondisi peralatan lab komputer.' }}</p>
        </a>
        <a href="{{ route('borrowings.index') }}" class="menu-card">
            <h3>🤝 Form & Riwayat Peminjaman</h3>
            <p>Ajukan peminjaman peralatan lab secara praktis serta pantau jadwal dan status pengembalian barang.</p>
        </a>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('categories.index') }}" class="menu-card">
                <h3>🏷️ Kategori Barang</h3>
                <p>Tambah dan kelola kategori peralatan lab beserta format awalan kode barang otomatis.</p>
            </a>
            <a href="{{ route('users.index') }}" class="menu-card">
                <h3>👥 Kelola Akun User</h3>
                <p>Pantau daftar akun siswa, guru, dan admin serta aktifkan atau nonaktifkan akses akun.</p>
            </a>
        @endif
    </div>

    <div class="container">
        <h3>Aktivitas Peminjaman Terbaru</h3>
        <table>
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Barang</th>
                    <th>Tgl Pinjam → Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pinjamanTerbaru as $p)
                <tr>
                    <td data-label="Peminjam">
                        <strong>{{ $p->user->name }}</strong>
                        <small style="display:block;color:var(--text-muted);">
                            {{ ucfirst($p->user->role) }}
                            @if($p->user->role === 'siswa' && $p->user->kelas)
                                • Kelas {{ $p->user->kelas }} {{ $p->user->jurusan }}
                            @endif
                        </small>
                    </td>
                    <td data-label="Barang">{{ $p->item->nama_barang }} ({{ $p->jumlah }} unit)</td>
                    <td data-label="Jadwal">{{ $p->tanggal_pinjam }} s/d {{ $p->tanggal_kembali }}</td>
                    <td data-label="Status">
                        @if($p->status == 'dipinjam')
                            <span class="badge badge-pinjam">Dipinjam</span>
                        @else
                            <span class="badge badge-kembali">Dikembalikan</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center;padding:20px;color:var(--text-muted);">Belum ada aktivitas peminjaman.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection