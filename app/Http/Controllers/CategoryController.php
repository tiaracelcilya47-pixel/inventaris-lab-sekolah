<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    private function authorizeEditor()
    {
        if (!auth()->user()->canManageItems()) {
            abort(403, 'Hanya Admin dan Guru yang dapat mengelola kategori.');
        }
    }

    public function index()
    {
        $this->authorizeEditor();
        $categories = Category::withCount('items')->latest()->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorizeEditor();
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ], [
            'name.unique' => 'Nama kategori ini sudah ada.',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    public function destroy(Category $category)
    {
        $this->authorizeEditor();
        if ($category->items()->count() > 0) {
            return back()->withErrors(['category' => 'Kategori tidak bisa dihapus karena masih digunakan oleh data barang.']);
        }

        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}