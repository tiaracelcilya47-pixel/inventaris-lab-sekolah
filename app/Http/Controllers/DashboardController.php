<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Item::count();
        $totalStok = Item::sum('stok');
        $totalKategori = Category::count();
        $sedangDipinjam = Borrowing::where('status', 'dipinjam')->sum('jumlah');

        $pinjamanTerbaru = Auth::user()->canManageItems()
            ? Borrowing::with(['user', 'item'])->latest()->take(5)->get()
            : Borrowing::with(['user', 'item'])->where('user_id', Auth::id())->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalBarang',
            'totalStok',
            'totalKategori',
            'sedangDipinjam',
            'pinjamanTerbaru'
        ));
    }
}