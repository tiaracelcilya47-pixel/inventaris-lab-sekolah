<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk & Daftar - Inventaris Lab Komputer</title>
    <script>
        if (localStorage.getItem('lab_theme') === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-main: #EDF3EF;
            --card-bg: #FFFFFF;
            --border-color: #D2E1DA;
            --text-main: #103537;
            --text-muted: #4D6E6B;
            --accent: #347C78;
            --accent-hover: #174C4F;
            --accent-text: #FFFFFF;
            --secondary: #174C4F;
            --input-bg: #F7FAF8;
            --tab-bg: #E2ECE6;
        }
        [data-theme="dark"] {
            --bg-main: #0D1B1C;
            --card-bg: #132527;
            --border-color: #203B3D;
            --text-main: #EDF3EF;
            --text-muted: #98B5AE;
            --accent: #347C78;
            --accent-hover: #286360;
            --accent-text: #FFFFFF;
            --secondary: #A7C5B9;
            --input-bg: #102022;
            --tab-bg: #102022;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
        body {
            min-height: 100vh; background-color: var(--bg-main); color: var(--text-main);
            display: flex; align-items: center; justify-content: center; padding: 20px 16px;
        }
        .login-box {
            width: 100%; max-width: 440px; background-color: var(--card-bg);
            border: 1px solid var(--border-color); border-radius: 18px; padding: 28px;
            box-shadow: 0 8px 24px rgba(23, 76, 79, 0.08);
        }
        .top-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
        h2 { font-size: 22px; color: var(--secondary); font-weight: 700; }
        .theme-btn {
            background: var(--input-bg); border: 1px solid var(--border-color); color: var(--text-main);
            padding: 7px 11px; border-radius: 9px; cursor: pointer; font-size: 14px;
        }
        .tabs {
            display: flex; background: var(--tab-bg); padding: 4px;
            border-radius: 11px; margin-bottom: 18px; gap: 4px;
        }
        .tab-btn {
            flex: 1; padding: 9px; border: none; border-radius: 8px;
            background: transparent; color: var(--text-muted);
            font-weight: 700; font-size: 13.5px; cursor: pointer;
        }
        .tab-btn.active {
            background: var(--accent); color: var(--accent-text);
        }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 12.5px; font-weight: 600; color: var(--secondary); margin-bottom: 5px; }
        input, select {
            width: 100%; padding: 11px 13px; border-radius: 10px;
            border: 1.5px solid var(--border-color); background: var(--input-bg);
            color: var(--text-main); font-size: 14.5px; outline: none;
        }
        input:focus, select:focus { border-color: var(--accent); }
        .password-wrapper { position: relative; display: flex; align-items: center; }
        .password-wrapper input { padding-right: 44px; }
        .toggle-pass {
            position: absolute; right: 10px; background: none; border: none;
            color: var(--text-muted); cursor: pointer; font-size: 16px; padding: 4px 6px;
            display: flex; align-items: center; justify-content: center;
        }
        .toggle-pass:hover { color: var(--secondary); }
        .btn-submit {
            width: 100%; padding: 12.5px; border: none; border-radius: 10px;
            background: var(--accent); color: var(--accent-text);
            font-weight: 700; font-size: 14.5px; cursor: pointer; margin-top: 6px;
        }
        .btn-submit:hover { background: var(--accent-hover); }
        .error-box {
            background: #FEE2E2; color: #991B1B; padding: 10px 12px;
            border-radius: 9px; font-size: 12.5px; font-weight: 600; margin-bottom: 14px;
        }
        .demo-info {
            margin-top: 18px; padding: 12px; border-radius: 10px;
            background: var(--input-bg); border: 1px dashed var(--border-color);
            font-size: 12px; color: var(--text-muted);
        }
        .demo-buttons { display: flex; gap: 6px; margin-top: 8px; flex-wrap: wrap; }
        .demo-chip {
            flex: 1; padding: 6px 8px; border-radius: 7px; border: 1px solid var(--border-color);
            background: var(--card-bg); color: var(--text-main); font-size: 11.5px;
            font-weight: 600; cursor: pointer; text-align: center;
        }
        .demo-chip:hover { border-color: var(--accent); color: var(--secondary); }
        .hidden { display: none; }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="top-row">
            <h2>Inventaris Lab</h2>
            <button type="button" class="theme-btn" onclick="toggleTheme()" id="themeIcon">🌙</button>
        </div>

        <div class="tabs">
            <button type="button" class="tab-btn {{ old('form_type') !== 'register' ? 'active' : '' }}" id="tabLogin" onclick="switchTab('login')">
                Masuk Akun
            </button>
            <button type="button" class="tab-btn {{ old('form_type') === 'register' ? 'active' : '' }}" id="tabRegister" onclick="switchTab('register')">
                Daftar Akun Baru
            </button>
        </div>

        @if($errors->any())
            <div class="error-box">{{ $errors->first() }}</div>
        @endif

        <div id="formLogin" class="{{ old('form_type') === 'register' ? 'hidden' : '' }}">
            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <input type="hidden" name="form_type" value="login">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="loginEmail" value="{{ old('email') }}" placeholder="Masukkan email kamu" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="loginPassword" placeholder="••••••••" required>
                        <button type="button" class="toggle-pass" onclick="togglePassword('loginPassword', this)">👁️</button>
                    </div>
                </div>
                <button type="submit" class="btn-submit">Masuk Sekarang</button>
            </form>

            <div class="demo-info">
                <strong>Klik untuk isi otomatis Akun Demo:</strong>
                <div class="demo-buttons">
                    <button type="button" class="demo-chip" onclick="fillDemo('admin@lab.test')">Admin</button>
                    <button type="button" class="demo-chip" onclick="fillDemo('guru@lab.test')">Guru</button>
                    <button type="button" class="demo-chip" onclick="fillDemo('siswa@lab.test')">Siswa</button>
                </div>
            </div>
        </div>

        <div id="formRegister" class="{{ old('form_type') === 'register' ? '' : 'hidden' }}">
            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <input type="hidden" name="form_type" value="register">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Ahmad Fauzi" required>
                </div>
                <div class="form-group">
                    <label>Email Asli</label>
                    <input type="email" name="email" value="{{ old('form_type') === 'register' ? old('email') : '' }}" placeholder="nama@gmail.com / email sekolah" required>
                </div>
                <div class="form-group">
                    <label>Daftar Sebagai (Role)</label>
                    <select name="role" id="roleSelect" onchange="toggleSiswaFields()" required>
                        <option value="siswa" {{ old('role', 'siswa') === 'siswa' ? 'selected' : '' }}>Siswa (Meminjam barang)</option>
                        <option value="guru" {{ old('role') === 'guru' ? 'selected' : '' }}>Guru (Kelola barang & peminjaman)</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin (Akses penuh)</option>
                    </select>
                </div>

                <div id="siswaFields">
                    <div class="form-group">
                        <label>Kelas</label>
                        <select name="kelas" id="kelasSelect">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($daftarKelas as $kls)
                                <option value="{{ $kls }}" {{ old('kelas') == $kls ? 'selected' : '' }}>Kelas {{ $kls }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jurusan</label>
                        <select name="jurusan" id="jurusanSelect">
                            <option value="">-- Pilih Jurusan --</option>
                            @foreach($daftarJurusan as $jur)
                                <option value="{{ $jur }}" {{ old('jurusan') == $jur ? 'selected' : '' }}>{{ $jur }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Password (Minimal 6 karakter)</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="regPassword" placeholder="Buat password" required>
                        <button type="button" class="toggle-pass" onclick="togglePassword('regPassword', this)">👁️</button>
                    </div>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password_confirmation" id="regPasswordConfirm" placeholder="Ulangi password" required>
                        <button type="button" class="toggle-pass" onclick="togglePassword('regPasswordConfirm', this)">👁️</button>
                    </div>
                </div>
                <button type="submit" class="btn-submit">Daftar & Masuk</button>
            </form>
        </div>
    </div>

    <script>
        function toggleSiswaFields() {
            const role = document.getElementById('roleSelect').value;
            const siswaFields = document.getElementById('siswaFields');
            const kelasSelect = document.getElementById('kelasSelect');
            const jurusanSelect = document.getElementById('jurusanSelect');

            if (role === 'siswa') {
                siswaFields.classList.remove('hidden');
                kelasSelect.setAttribute('required', 'required');
                jurusanSelect.setAttribute('required', 'required');
            } else {
                siswaFields.classList.add('hidden');
                kelasSelect.removeAttribute('required');
                jurusanSelect.removeAttribute('required');
            }
        }
        toggleSiswaFields();

        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = '🙈';
            } else {
                input.type = 'password';
                btn.textContent = '👁️';
            }
        }

        function switchTab(tab) {
            const loginDiv = document.getElementById('formLogin');
            const regDiv = document.getElementById('formRegister');
            const tabLogin = document.getElementById('tabLogin');
            const tabReg = document.getElementById('tabRegister');

            if (tab === 'register') {
                loginDiv.classList.add('hidden');
                regDiv.classList.remove('hidden');
                tabLogin.classList.remove('active');
                tabReg.classList.add('active');
            } else {
                regDiv.classList.add('hidden');
                loginDiv.classList.remove('hidden');
                tabReg.classList.remove('active');
                tabLogin.classList.add('active');
            }
        }

        function fillDemo(email) {
            document.getElementById('loginEmail').value = email;
            document.getElementById('loginPassword').value = 'password';
        }

        function syncThemeUI() {
            const theme = localStorage.getItem('lab_theme') || 'light';
            const icon = document.getElementById('themeIcon');
            if (theme === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
                icon.textContent = '☀️';
            } else {
                document.documentElement.removeAttribute('data-theme');
                icon.textContent = '🌙';
            }
        }
        function toggleTheme() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            localStorage.setItem('lab_theme', isDark ? 'light' : 'dark');
            syncThemeUI();
        }
        syncThemeUI();
    </script>
</body>
</html>