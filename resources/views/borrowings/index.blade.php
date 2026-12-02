@extends('layouts.app')

@section('title', 'Peminjaman Barang - Inventaris Lab')

@push('styles')
<style>
    .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px; }
    label { display: block; font-size: 12.5px; font-weight: 600; color: var(--title-color); margin-bottom: 5px; }
    input, select {
        width: 100%; padding: 11px 12px; border-radius: 10px;
        border: 1.5px solid var(--container-border); background: var(--input-bg);
        color: var(--text-main); font-size: 14px; outline: none;
    }
    input:focus, select:focus { border-color: var(--btn-primary); }
    .btn-submit {
        background: var(--btn-primary); color: var(--btn-primary-text);
        border: none; padding: 12px 22px; border-radius: 10px;
        font-weight: 700; font-size: 14px; cursor: pointer; margin-top: 16px;
    }
    .error { color: #DC2626; font-size: 12px; font-weight: 600; margin-top: 4px; display: block; }

    .badge { padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; display: inline-block; }
    .badge-pinjam { background: #FEF3C7; color: #92400E; }
    .badge-kembali { background: #DCFCE7; color: #166534; }

    .action-wrap { display: flex; gap: 6px; flex-wrap: wrap; align-items: center; }
    .btn-return {
        background: #166534; color: #FFFFFF; border: none;
        padding: 6px 12px; border-radius: 8px; font-size: 12.5px; font-weight: 600; cursor: pointer;
    }
    .btn-delete {
        background: #991B1B; color: #FFFFFF; border: none;
        padding: 6px 11px; border-radius: 8px; font-size: 12.5px; font-weight: 600; cursor: pointer;
    }

    @media (max-width: 768px) {
        input, select { font-size: 16px; }
        thead { display: none; }
        table, tbody, tr, td { display: block; width: 100%; }
        tbody tr {
            background: var(--card-soft); border: 1px solid var(--td-border);
            border-radius: 12px; padding: 12px; margin-bottom: 12px;
        }
        td { display: flex; justify-content: space-between; align-items: center; padding: 7px 0; border-bottom: 1px dashed var(--td-border); text-align: right; }
        td:last-child { border-bottom: none; padding-top: 10px; }
        td::before { content: attr(data-label); font-weight: 700; font-size: 12px; color: var(--text-muted); text-align: left; }
    }
</style>
@endpush

@section('content')
    <div class="container">
        <h2>Form Peminjaman Barang Lab</h2>
        <form action="{{ route('borrowings.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div>
                    <label>Pilih Barang (Stok Kondisi Baik)</label>
                    <select name="item_id" id="itemSelect" onchange="updateMaxPinjam()" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}" data-max="{{ $item->stok_baik }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->kode_barang }} - {{ $item->nama_barang }} (Siap Pinjam: {{ $item->stok_baik }} unit)
                            </option>
                        @endforeach
                    </select>
                    @error('item_id') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label>Jumlah Pinjam</label>
                    <input type="number" name="jumlah" id="jumlahPinjam" value="{{ old('jumlah', 1) }}" min="1" required>
                    @error('jumlah') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label>Tanggal Peminjaman</label>
                    <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                    @error('tanggal_pinjam') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', date('Y-m-d')) }}" required>
                    @error('tanggal_kembali') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div style="grid-column: 1 / -1;">
                    <label>Keperluan (Opsional)</label>
                    <input type="text" name="keperluan" value="{{ old('keperluan') }}" placeholder="Contoh: Praktikum Jaringan Dasar / Uji Kompetensi">
                </div>
            </div>
            <button type="submit" class="btn-submit">+ Ajukan Peminjaman</button>
        </form>
    </div>

    <div class="container">
        <h2>Daftar Peminjaman Aktif & Riwayat</h2>
        <table>
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Barang</th>
                    <th>Keperluan</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    @if(auth()->user()->canManageItems())
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($borrowings as $b)
                <tr>
                    <td data-label="Peminjam">
                        <strong>{{ $b->user->name }}</strong>
                        <small style="display:block;color:var(--text-muted);">
                            {{ ucfirst($b->user->role) }}
                            @if($b->user->role === 'siswa' && $b->user->kelas)
                                • Kelas {{ $b->user->kelas }} {{ $b->user->jurusan }}
                            @endif
                        </small>
                    </td>
                    <td data-label="Barang">{{ $b->item->nama_barang }} ({{ $b->jumlah }} unit)</td>
                    <td data-label="Keperluan">{{ $b->keperluan ?: '-' }}</td>
                    <td data-label="Tgl Pinjam">{{ $b->tanggal_pinjam }}</td>
                    <td data-label="Tgl Kembali">{{ $b->tanggal_kembali }}</td>
                    <td data-label="Status">
                        @if($b->status == 'dipinjam')
                            <span class="badge badge-pinjam">Dipinjam</span>
                        @else
                            <span class="badge badge-kembali">Dikembalikan ({{ $b->tanggal_dikembalikan }})</span>
                        @endif
                    </td>
                    @if(auth()->user()->canManageItems())
                        <td data-label="Aksi">
                            <div class="action-wrap">
                                @if($b->status == 'dipinjam')
                                    <form action="{{ route('borrowings.return', $b->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-return" onclick="return confirm('Konfirmasi fisik barang sudah diterima kembali?')">
                                            ✓ Konfirmasi Kembali
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('borrowings.destroy', $b->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" onclick="return confirm('Yakin ingin menghapus data peminjaman ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ auth()->user()->canManageItems() ? 7 : 6 }}" style="text-align:center;padding:24px;color:var(--text-muted);">Belum ada data peminjaman.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
<script>
    function updateMaxPinjam() {
        const select = document.getElementById('itemSelect');
        const input = document.getElementById('jumlahPinjam');
        const selectedOption = select.options[select.selectedIndex];
        const maxStok = selectedOption ? selectedOption.getAttribute('data-max') : null;

        if (maxStok) {
            input.max = maxStok;
            if (parseInt(input.value) > parseInt(maxStok)) {
                input.value = maxStok;
            }
        } else {
            input.removeAttribute('max');
        }
    }
    updateMaxPinjam();
</script>
@endpush