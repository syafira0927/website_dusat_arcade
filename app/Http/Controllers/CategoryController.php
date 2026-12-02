<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();
        return view('admin.kategori', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama_kategori' => 'required|string|max:100|unique:categories']);
        Category::create(['nama_kategori' => $request->nama_kategori]);
        return back()->with('success', 'Kategori ditambahkan!');
    }

    public function update(Request $request, Category $kategori)
    {
        $request->validate(['nama_kategori' => 'required|string|max:100|unique:categories,nama_kategori,' . $kategori->id]);
        $kategori->update(['nama_kategori' => $request->nama_kategori]);
        return back()->with('success', 'Kategori diubah!');
    }

    public function destroy(Category $kategori)
    {
        $kategori->delete();
        return back()->with('success', 'Kategori dihapus!');
    }
}