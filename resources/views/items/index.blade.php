@extends('layouts.app')

@section('title', 'Daftar Barang - Inventaris Lab Komputer')

@push('styles')
<style>
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .header h2 { font-size: 22px; font-weight: 700; color: var(--title-color); margin-bottom: 0; }

    .btn-add {
        background-color: var(--btn-primary);
        color: var(--btn-primary-text);
        text-decoration: none;
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13.5px;
        text-align: center;
        white-space: nowrap;
        transition: opacity 0.15s ease;
    }
    .btn-add:hover { opacity: 0.9; }

    tbody tr:hover td { background-color: var(--card-soft); }

    .item-title { font-weight: 700; color: var(--text-main); }
    .item-desc {
        display: block;
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 3px;
        line-height: 1.4;
        max-width: 280px;
    }

    .badge-group {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }
    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
    }
    .badge-baik { background-color: #DCFCE7; color: #166534; }
    .badge-rusak-ringan { background-color: #FEF3C7; color: #92400E; }
    .badge-rusak-berat { background-color: #FEE2E2; color: #991B1B; }

    .action-group { display: flex; gap: 8px; align-items: center; }

    .btn-edit {
        background-color: var(--alert-bg);
        color: var(--alert-text);
        text-decoration: none;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }
    .btn-delete {
        background-color: #991B1B;
        color: #FFFFFF;
        border: none;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .empty-state { text-align: center; padding: 36px; color: var(--text-muted); font-style: italic; }

    /* RESPONSIVE HP */
    @media (max-width: 768px) {
        .btn-add { width: 100%; }

        thead { display: none; }
        table, tbody, tr, td { display: block; width: 100%; }

        tbody tr {
            background-color: var(--card-soft);
            border: 1px solid var(--td-border);
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 12px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
        }

        td.col-no { display: none; }

        td.col-kode {
            order: 1; width: 40%; justify-content: flex-start;
            border-bottom: none; padding: 0 0 8px 0; font-size: 13px; color: var(--title-color);
        }
        td.col-kode::before { display: none; }

        td.col-kondisi {
            order: 2; width: 60%; justify-content: flex-end;
            border-bottom: none; padding: 0 0 8px 0;
        }
        td.col-kondisi::before { display: none; }
        .badge-group { justify-content: flex-end; }

        td.col-nama {
            order: 3; width: 100%; justify-content: flex-start; text-align: left;
            font-size: 15px; padding: 4px 0 10px 0;
            border-bottom: 1px solid var(--td-border);
        }
        td.col-nama::before { display: none; }
        .item-desc { max-width: 100%; font-weight: 400; }

        td.col-kategori, td.col-stok {
            order: 4; width: 100%; display: flex; justify-content: space-between;
            align-items: center; padding: 7px 0; border-bottom: 1px dashed var(--td-border); font-size: 13px;
        }
        td.col-stok { border-bottom: none; padding-bottom: 4px; }
        td.col-kategori::before, td.col-stok::before {
            content: attr(data-label); font-weight: 600; font-size: 12px; color: var(--text-muted);
        }

        td.col-aksi { order: 5; width: 100%; border-bottom: none; padding: 10px 0 0 0; }
        td.col-aksi::before { display: none; }
        .action-group { width: 100%; display: flex; gap: 8px; }
        .btn-edit { flex: 1; padding: 9px; text-align: center; }
        .action-group form { flex: 1; display: flex; }
        .btn-delete { width: 100%; padding: 9px; }

        td.empty-state { display: block; text-align: center; width: 100%; }
        td.empty-state::before { display: none; }
    }
</style>
@endpush

@section('content')
    <div class="container">
        <div class="header">
            <h2>Daftar Barang Lab Komputer</h2>
            @if(auth()->user()->canManageItems())
                <a href="{{ route('items.create') }}" class="btn-add">+ Tambah Barang</a>
            @endif
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama & Deskripsi Barang</th>
                    <th>Kategori</th>
                    <th>Total Stok</th>
                    <th>Rincian Kondisi</th>
                    @if(auth()->user()->canManageItems())
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td class="col-no" data-label="No">{{ $loop->iteration }}</td>
                    <td class="col-kode" data-label="Kode"><strong>{{ $item->kode_barang }}</strong></td>
                    <td class="col-nama" data-label="Nama Barang">
                        <span class="item-title">{{ $item->nama_barang }}</span>
                        @if($item->deskripsi)
                            <small class="item-desc">{{ $item->deskripsi }}</small>
                        @endif
                    </td>
                    <td class="col-kategori" data-label="Kategori">{{ $item->category->name ?? '-' }}</td>
                    <td class="col-stok" data-label="Total Stok"><strong>{{ $item->stok }} unit</strong></td>
                    <td class="col-kondisi" data-label="Rincian Kondisi">
                        <div class="badge-group">
                            @if($item->stok_baik > 0)
                                <span class="badge badge-baik">{{ $item->stok_baik }} Baik</span>
                            @endif
                            @if($item->stok_rusak_ringan > 0)
                                <span class="badge badge-rusak-ringan">{{ $item->stok_rusak_ringan }} Rusak Ringan</span>
                            @endif
                            @if($item->stok_rusak_berat > 0)
                                <span class="badge badge-rusak-berat">{{ $item->stok_rusak_berat }} Rusak Berat</span>
                            @endif
                            @if($item->stok == 0)
                                <span style="color:var(--text-muted);font-size:12px;">Stok Habis</span>
                            @endif
                        </div>
                    </td>
                    @if(auth()->user()->canManageItems())
                        <td class="col-aksi" data-label="Aksi">
                            <div class="action-group">
                                <a href="{{ route('items.edit', $item->id) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('items.destroy', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" onclick="return confirm('Yakin hapus barang ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-state">Belum ada data barang di laboratorium.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection