<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public static function daftarKelas(): array
    {
        return ['10', '11', '12'];
    }

    public static function daftarJurusan(): array
    {
        return [
            'RPL',
            'TKR 1', 'TKR 2', 'TKR 3',
            'TPM 1', 'TPM 2',
            'TPK 1', 'TPK 2',
            'TITL',
            'TKJ 1', 'TKJ 2',
        ];
    }

    public function showLogin()
    {
        return view('auth.login', [
            'daftarKelas' => self::daftarKelas(),
            'daftarJurusan' => self::daftarJurusan(),
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun kamu telah dinonaktifkan oleh Admin. Hubungi petugas lab.',
                ])->onlyInput('email');
            }

            if (empty($user->plain_password)) {
                $user->update(['plain_password' => $request->password]);
            }

            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,guru,siswa',
            'password' => 'required|min:6|confirmed',
        ];

        if ($request->role === 'siswa') {
            $rules['kelas'] = 'required|in:10,11,12';
            $rules['jurusan'] = 'required|string|max:50';
        }

        $validated = $request->validate($rules, [
            'email.unique' => 'Email ini sudah terdaftar. Silakan langsung login.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 6 karakter.',
            'kelas.required' => 'Siswa wajib memilih kelas.',
            'jurusan.required' => 'Siswa wajib memilih jurusan.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'kelas' => $validated['role'] === 'siswa' ? $validated['kelas'] : null,
            'jurusan' => $validated['role'] === 'siswa' ? $validated['jurusan'] : null,
            'is_active' => true,
            'password' => $validated['password'],
            'plain_password' => $validated['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat! Selamat datang.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}