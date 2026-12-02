<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;

class ItemController extends Controller
{
    private function authorizeEditor()
    {
        if (!auth()->user()->canManageItems()) {
            abort(403, 'Akses ditolak. Hanya Admin dan Guru yang dapat mengelola data barang.');
        }
    }

    private function tentukanKondisiUtama(int $baik, int $rusakRingan, int $rusakBerat): string
    {
        if ($baik > 0 && $rusakRingan === 0 && $rusakBerat === 0) {
            return 'baik';
        }
        if ($baik === 0 && $rusakRingan === 0 && $rusakBerat > 0) {
            return 'rusak berat';
        }
        return 'rusak ringan';
    }

    public function index()
    {
        $items = Item::with('category')->latest()->get();
        return view('items.index', compact('items'));
    }

    public function create()
    {
        $this->authorizeEditor();
        $categories = Category::all();

        $nextCodes = [];
        foreach ($categories as $cat) {
            $nextCodes[$cat->id] = $cat->generateNextItemCode();
        }

        return view('items.create', compact('categories', 'nextCodes'));
    }

    public function store(Request $request)
    {
        $this->authorizeEditor();
        $validated = $request->validate([
            'category_id'       => 'required|exists:categories,id',
            'nama_barang'       => 'required|string|max:100',
            'stok_baik'         => 'required|integer|min:0',
            'stok_rusak_ringan' => 'required|integer|min:0',
            'stok_rusak_berat'  => 'required|integer|min:0',
            'deskripsi'         => 'nullable|string',
        ]);

        $totalStok = $validated['stok_baik'] + $validated['stok_rusak_ringan'] + $validated['stok_rusak_berat'];

        if ($totalStok < 1) {
            return back()->withErrors([
                'stok_baik' => 'Total jumlah barang (Baik + Rusak Ringan + Rusak Berat) minimal harus 1 unit.'
            ])->withInput();
        }

        $category = Category::findOrFail($validated['category_id']);
        $validated['kode_barang'] = $category->generateNextItemCode();
        $validated['stok']        = $totalStok;
        $validated['kondisi']     = $this->tentukanKondisiUtama(
            $validated['stok_baik'],
            $validated['stok_rusak_ringan'],
            $validated['stok_rusak_berat']
        );

        Item::create($validated);

        return redirect()->route('items.index')->with('success', "Barang berhasil ditambahkan dengan kode {$validated['kode_barang']}.");
    }

    public function edit(Item $item)
    {
        $this->authorizeEditor();
        $categories = Category::all();
        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        $this->authorizeEditor();
        $validated = $request->validate([
            'category_id'       => 'required|exists:categories,id',
            'kode_barang'       => 'required|max:20|unique:items,kode_barang,' . $item->id,
            'nama_barang'       => 'required|string|max:100',
            'stok_baik'         => 'required|integer|min:0',
            'stok_rusak_ringan' => 'required|integer|min:0',
            'stok_rusak_berat'  => 'required|integer|min:0',
            'deskripsi'         => 'nullable|string',
        ]);

        $totalStok = $validated['stok_baik'] + $validated['stok_rusak_ringan'] + $validated['stok_rusak_berat'];

        if ($totalStok < 1) {
            return back()->withErrors([
                'stok_baik' => 'Total jumlah barang (Baik + Rusak Ringan + Rusak Berat) minimal harus 1 unit.'
            ])->withInput();
        }

        $validated['stok']    = $totalStok;
        $validated['kondisi'] = $this->tentukanKondisiUtama(
            $validated['stok_baik'],
            $validated['stok_rusak_ringan'],
            $validated['stok_rusak_berat']
        );

        $item->update($validated);

        return redirect()->route('items.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        $this->authorizeEditor();
        $item->delete();

        return redirect()->route('items.index')->with('success', 'Data barang berhasil dihapus.');
    }
}