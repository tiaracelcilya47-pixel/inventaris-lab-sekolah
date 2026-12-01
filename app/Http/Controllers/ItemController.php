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

    public function index()
    {
        $items = Item::with('category')->latest()->get();
        return view('items.index', compact('items'));
    }

    public function create()
    {
        $this->authorizeEditor();
        $categories = Category::all();

        // Siapkan preview kode otomatis per kategori untuk JS di form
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
            'category_id' => 'required|exists:categories,id',
            'nama_barang' => 'required|string|max:100',
            'stok'        => 'required|integer|min:0',
            'kondisi'     => 'required|in:baik,rusak ringan,rusak berat',
            'deskripsi'   => 'nullable|string',
        ]);

        $category = Category::findOrFail($validated['category_id']);
        $validated['kode_barang'] = $category->generateNextItemCode();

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
            'category_id' => 'required|exists:categories,id',
            'kode_barang' => 'required|max:20|unique:items,kode_barang,' . $item->id,
            'nama_barang' => 'required|string|max:100',
            'stok'        => 'required|integer|min:0',
            'kondisi'     => 'required|in:baik,rusak ringan,rusak berat',
            'deskripsi'   => 'nullable|string',
        ]);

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