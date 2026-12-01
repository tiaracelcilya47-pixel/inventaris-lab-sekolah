<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $borrowings = $user->canManageItems()
            ? Borrowing::with(['user', 'item'])->latest()->get()
            : Borrowing::with(['user', 'item'])->where('user_id', $user->id)->latest()->get();

        $items = Item::where('stok', '>', 0)->where('kondisi', '!=', 'rusak berat')->get();

        $daftarKelas = ['10', '11', '12'];
        $daftarJurusan = [
            'RPL',
            'TKR 1', 'TKR 2', 'TKR 3',
            'TPM 1', 'TPM 2',
            'TPK 1', 'TPK 2',
            'TITL',
            'TKJ 1', 'TKJ 2',
        ];

        return view('borrowings.index', compact('borrowings', 'items', 'daftarKelas', 'daftarJurusan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'kelas' => 'required|in:10,11,12',
            'jurusan' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'keperluan' => 'nullable|string|max:255',
        ]);

        $item = Item::findOrFail($request->item_id);

        if ($request->jumlah > $item->stok) {
            return back()->withErrors([
                'jumlah' => "Stok tidak mencukupi (tersedia {$item->stok} unit)."
            ])->withInput();
        }

        Borrowing::create([
            'user_id' => Auth::id(),
            'item_id' => $item->id,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'dipinjam',
            'keperluan' => $request->keperluan,
        ]);

        $item->decrement('stok', $request->jumlah);

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil dicatat!');
    }

    // 1. Siswa mengajukan pengembalian barang
    public function requestReturn(Borrowing $borrowing)
    {
        if ($borrowing->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengajukan pengembalian untuk peminjaman ini.');
        }

        if ($borrowing->status === 'dipinjam') {
            $borrowing->update([
                'status' => 'menunggu_konfirmasi',
            ]);
        }

        return redirect()->route('borrowings.index')->with('success', 'Pengajuan pengembalian terkirim! Silakan serahkan barang ke Guru/Admin untuk dikonfirmasi.');
    }

    // 2. Guru & Admin mengonfirmasi barang sudah diterima kembali
    public function returnItem(Borrowing $borrowing)
    {
        if (!Auth::user()->canManageItems()) {
            abort(403, 'Hanya Admin dan Guru yang dapat mengonfirmasi pengembalian.');
        }

        if (in_array($borrowing->status, ['dipinjam', 'menunggu_konfirmasi'])) {
            $borrowing->update([
                'status' => 'dikembalikan',
                'tanggal_dikembalikan' => now()->toDateString(),
            ]);

            $borrowing->item->increment('stok', $borrowing->jumlah);
        }

        return redirect()->route('borrowings.index')->with('success', 'Pengembalian dikonfirmasi! Stok barang telah bertambah kembali.');
    }

    // 3. Hapus data riwayat peminjaman (Khusus Admin & Guru)
    public function destroy(Borrowing $borrowing)
    {
        if (!Auth::user()->canManageItems()) {
            abort(403, 'Hanya Admin dan Guru yang dapat menghapus data peminjaman.');
        }

        if (in_array($borrowing->status, ['dipinjam', 'menunggu_konfirmasi'])) {
            $borrowing->item->increment('stok', $borrowing->jumlah);
        }

        $borrowing->delete();

        return redirect()->route('borrowings.index')->with('success', 'Data peminjaman berhasil dihapus!');
    }
}