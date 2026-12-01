@extends('layouts.app')

@section('title', 'Kategori Barang - Inventaris Lab')

@section('content')
    <div class="container" style="max-width: 720px;">
        <h2>Tambah Kategori Barang</h2>
        @if($errors->any())
            <div style="background:#FEE2E2;color:#991B1B;padding:10px 14px;border-radius:10px;margin-bottom:14px;font-size:13px;font-weight:600;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('categories.store') }}" method="POST" style="display:flex;gap:10px;flex-wrap:wrap;">
            @csrf
            <input type="text" name="name" placeholder="Contoh: Perangkat Jaringan" required
                style="flex:1;min-width:220px;padding:11px 14px;border-radius:10px;border:1.5px solid var(--container-border);background:var(--input-bg);color:var(--text-main);">
            <button type="submit"
                style="background:var(--btn-primary);color:var(--btn-primary-text);border:none;padding:11px 20px;border-radius:10px;font-weight:700;cursor:pointer;">
                + Tambah Kategori
            </button>
        </form>
    </div>

    <div class="container" style="max-width: 720px;">
        <h2>Daftar Kategori & Awalan Kode</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th>Format Kode</th>
                    <th>Jumlah Barang</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td><strong>{{ $cat->name }}</strong></td>
                    <td><span style="background:var(--alert-bg);color:var(--alert-text);padding:4px 10px;border-radius:8px;font-weight:700;font-size:12px;">{{ $cat->prefix }}-001</span></td>
                    <td>{{ $cat->items_count }} jenis</td>
                    <td>
                        <form action="{{ route('categories.destroy', $cat->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus kategori ini?')"
                                style="background:#991B1B;color:#fff;border:none;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center;color:var(--text-muted);padding:20px;">Belum ada kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection