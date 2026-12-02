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

        $items = Item::where('stok_baik', '>', 0)->get();

        return view('borrowings.index', compact('borrowings', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'keperluan' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $item = Item::findOrFail($request->item_id);

        if ($request->jumlah > $item->stok_baik) {
            return back()->withErrors([
                'jumlah' => "Stok kondisi baik untuk {$item->nama_barang} hanya tersedia {$item->stok_baik} unit (sisanya dalam kondisi rusak)."
            ])->withInput();
        }

        Borrowing::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'kelas' => $user->kelas,
            'jurusan' => $user->jurusan,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'dipinjam',
            'keperluan' => $request->keperluan,
        ]);

        $item->decrement('stok_baik', $request->jumlah);
        $item->decrement('stok', $request->jumlah);

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil dicatat!');
    }

    // Hanya Admin dan Guru yang dapat mengonfirmasi pengembalian barang
    public function returnItem(Borrowing $borrowing)
    {
        if (!Auth::user()->canManageItems()) {
            abort(403, 'Hanya Admin dan Guru yang dapat mengonfirmasi pengembalian.');
        }

        if ($borrowing->status === 'dipinjam') {
            $borrowing->update([
                'status' => 'dikembalikan',
                'tanggal_dikembalikan' => now()->toDateString(),
            ]);

            $borrowing->item->increment('stok_baik', $borrowing->jumlah);
            $borrowing->item->increment('stok', $borrowing->jumlah);
        }

        return redirect()->route('borrowings.index')->with('success', 'Pengembalian dikonfirmasi! Stok barang kondisi baik telah bertambah kembali.');
    }

    public function destroy(Borrowing $borrowing)
    {
        if (!Auth::user()->canManageItems()) {
            abort(403, 'Hanya Admin dan Guru yang dapat menghapus data peminjaman.');
        }

        if ($borrowing->status === 'dipinjam') {
            $borrowing->item->increment('stok_baik', $borrowing->jumlah);
            $borrowing->item->increment('stok', $borrowing->jumlah);
        }

        $borrowing->delete();

        return redirect()->route('borrowings.index')->with('success', 'Data peminjaman berhasil dihapus!');
    }
}