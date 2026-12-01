<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private function authorizeEditor()
    {
        if (!auth()->user()->canManageItems()) {
            abort(403, 'Akses ditolak.');
        }
    }

    public function index()
    {
        $this->authorizeEditor();
        $users = User::orderByRaw("FIELD(role, 'admin', 'guru', 'siswa')")->latest()->get();
        return view('users.index', compact('users'));
    }

    public function toggleStatus(User $user)
    {
        $this->authorizeEditor();

        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        $user->update([
            'is_active' => !$user->is_active,
        ]);

        $statusText = $user->is_active ? 'diaktifkan kembali' : 'dinonaktifkan';
        return redirect()->route('users.index')->with('success', "Akun {$user->name} berhasil {$statusText}.");
    }

    public function destroy(User $user)
    {
        $this->authorizeEditor();

        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun yang sedang digunakan.']);
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'Akun pengguna berhasil dihapus.');
    }
}