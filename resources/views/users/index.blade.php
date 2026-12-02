@extends('layouts.app')

@section('title', 'Kelola User - Inventaris Lab')

@section('content')
    <div class="container">
        <h2>Kelola Akun Pengguna (Admin, Guru, Siswa)</h2>
        @if($errors->any())
            <div style="background:#FEE2E2;color:#991B1B;padding:10px 14px;border-radius:10px;margin-bottom:14px;font-size:13px;font-weight:600;">
                {{ $errors->first() }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Role</th>
                    <th>Info Siswa</th>
                    <th>Status Akun</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td><strong>{{ $u->name }}</strong></td>
                    <td>{{ $u->email }}</td>
                    <td>
                        @if($u->plain_password)
                            <div style="display:flex;align-items:center;gap:6px;">
                                <span id="pass-{{ $u->id }}" data-pass="{{ $u->plain_password }}" style="font-family:monospace;font-size:13px;background:var(--card-soft);padding:4px 8px;border-radius:6px;border:1px solid var(--container-border);">
                                    ••••••••
                                </span>
                                <button type="button" onclick="toggleUserPass({{ $u->id }}, this)"
                                    style="background:none;border:1px solid var(--container-border);border-radius:6px;padding:3px 7px;cursor:pointer;font-size:13px;" title="Lihat/Sembunyikan Password">
                                    👁️
                                </button>
                            </div>
                        @else
                            <span style="color:var(--text-muted);font-size:12px;font-style:italic;">Belum terekam</span>
                        @endif
                    </td>
                    <td>
                        <span style="padding:4px 10px;border-radius:20px;font-size:11.5px;font-weight:700;background:var(--alert-bg);color:var(--alert-text);">
                            {{ strtoupper($u->role) }}
                        </span>
                    </td>
                    <td>
                        @if($u->role === 'siswa')
                            Kelas {{ $u->kelas ?? '-' }} • <strong>{{ $u->jurusan ?? '-' }}</strong>
                        @else
                            <span style="color:var(--text-muted);">-</span>
                        @endif
                    </td>
                    <td>
                        @if($u->is_active)
                            <span style="background:#DCFCE7;color:#166534;padding:4px 10px;border-radius:20px;font-size:11.5px;font-weight:700;">Aktif</span>
                        @else
                            <span style="background:#FEE2E2;color:#991B1B;padding:4px 10px;border-radius:20px;font-size:11.5px;font-weight:700;">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        @if($u->id !== auth()->id())
                            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                <form action="{{ route('users.toggle_status', $u->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        style="background:{{ $u->is_active ? '#D97706' : '#166534' }};color:#fff;border:none;padding:6px 11px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;">
                                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <form action="{{ route('users.destroy', $u->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus akun {{ $u->name }}?')"
                                        style="background:#991B1B;color:#fff;border:none;padding:6px 11px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @else
                            <span style="color:var(--text-muted);font-size:12px;">Akun Anda</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
<script>
    function toggleUserPass(id, btn) {
        const span = document.getElementById('pass-' + id);
        if (span.textContent.trim() === '••••••••') {
            span.textContent = span.getAttribute('data-pass');
            btn.textContent = '🙈';
        } else {
            span.textContent = '••••••••';
            btn.textContent = '👁️';
        }
    }
</script>
@endpush