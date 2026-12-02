@extends('layouts.app')

@section('title', 'Tambah Barang - Inventaris Lab')

@push('styles')
<style>
    .form-card {
        max-width: 620px;
        background-color: var(--container-bg);
        padding: 28px;
        border-radius: 18px;
        border: 1px solid var(--container-border);
    }
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        gap: 10px;
    }
    .header h2 {
        font-size: 22px;
        font-weight: 700;
        color: var(--title-color);
        margin-bottom: 0;
    }
    .btn-back {
        background-color: var(--alert-bg);
        color: var(--alert-text);
        border: 1px solid var(--container-border);
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        padding: 8px 14px;
        border-radius: 10px;
        white-space: nowrap;
    }
    .form-group { margin-bottom: 16px; }
    label {
        display: block;
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 6px;
        color: var(--title-color);
    }
    input, select, textarea {
        width: 100%;
        padding: 12px 14px;
        background-color: var(--input-bg);
        color: var(--text-main);
        border: 1.5px solid var(--container-border);
        border-radius: 10px;
        font-size: 15px;
        outline: none;
    }
    input:focus, select:focus, textarea:focus { border-color: var(--btn-primary); }
    textarea { resize: vertical; min-height: 85px; }
    .stock-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }
    .stock-box {
        background-color: var(--card-soft);
        border: 1px solid var(--container-border);
        padding: 12px;
        border-radius: 12px;
    }
    .stock-box label { font-size: 12px; margin-bottom: 6px; }
    .total-info {
        margin-top: 8px;
        font-size: 13px;
        font-weight: 700;
        color: var(--title-color);
    }
    .error {
        color: #DC2626;
        font-size: 12px;
        margin-top: 5px;
        display: block;
        font-weight: 600;
    }
    .btn-submit {
        width: 100%;
        background-color: var(--btn-primary);
        color: var(--btn-primary-text);
        border: none;
        padding: 13px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        margin-top: 10px;
    }
    .btn-submit:hover { opacity: 0.92; }
    @media (max-width: 768px) {
        .form-card { padding: 20px 16px; border-radius: 16px; }
        .header h2 { font-size: 18px; }
        .btn-back { padding: 8px 11px; font-size: 12.5px; }
        .stock-grid { grid-template-columns: 1fr; }
        input, select, textarea { font-size: 16px; padding: 11px 13px; }
    }
</style>
@endpush

@section('content')
    <div class="form-card">
        <div class="header">
            <h2>Tambah Barang</h2>
            <a href="{{ route('items.index') }}" class="btn-back">← Kembali</a>
        </div>

        <form action="{{ route('items.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Kategori</label>
                <select name="category_id" id="categorySelect" onchange="updateAutoCode()" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Kode Barang (Otomatis)</label>
                <input type="text" id="kodeBarangPreview" value="Pilih kategori terlebih dahulu..." readonly style="opacity: 0.8; cursor: not-allowed; font-weight: 700;">
            </div>

            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" placeholder="Contoh: Router Mikrotik RB941" value="{{ old('nama_barang') }}" required>
                @error('nama_barang') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Rincian Jumlah Stok Berdasarkan Kondisi</label>
                <div class="stock-grid">
                    <div class="stock-box">
                        <label style="color:#166534;">🟢 Baik (Siap Pinjam)</label>
                        <input type="number" name="stok_baik" id="stokBaik" value="{{ old('stok_baik', 1) }}" min="0" oninput="hitungTotalStok()" required>
                    </div>
                    <div class="stock-box">
                        <label style="color:#92400E;">🟡 Rusak Ringan</label>
                        <input type="number" name="stok_rusak_ringan" id="stokRingan" value="{{ old('stok_rusak_ringan', 0) }}" min="0" oninput="hitungTotalStok()" required>
                    </div>
                    <div class="stock-box">
                        <label style="color:#991B1B;">🔴 Rusak Berat</label>
                        <input type="number" name="stok_rusak_berat" id="stokBerat" value="{{ old('stok_rusak_berat', 0) }}" min="0" oninput="hitungTotalStok()" required>
                    </div>
                </div>
                <div class="total-info">Total Keseluruhan Stok: <span id="totalStokText">1</span> unit</div>
                @error('stok_baik') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi (Opsional)</label>
                <textarea name="deskripsi" placeholder="Catatan tambahan spesifikasi barang...">{{ old('deskripsi') }}</textarea>
            </div>

            <button type="submit" class="btn-submit">Simpan Barang</button>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const nextCodes = @json($nextCodes);
    function updateAutoCode() {
        const catId = document.getElementById('categorySelect').value;
        const preview = document.getElementById('kodeBarangPreview');
        preview.value = nextCodes[catId] ? nextCodes[catId] : 'Pilih kategori terlebih dahulu...';
    }
    updateAutoCode();

    function hitungTotalStok() {
        const baik = parseInt(document.getElementById('stokBaik').value) || 0;
        const ringan = parseInt(document.getElementById('stokRingan').value) || 0;
        const berat = parseInt(document.getElementById('stokBerat').value) || 0;
        document.getElementById('totalStokText').textContent = baik + ringan + berat;
    }
    hitungTotalStok();
</script>
@endpush