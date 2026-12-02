<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');
        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }
        $products = $query->latest()->get();
        return view('admin.produk.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.produk.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'pembuat' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'link_itch' => 'nullable|url',
            'link_github' => 'nullable|url',
            'deskripsi' => 'required|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data['gambar'] = $request->file('gambar')->store('games', 'public');
        Product::create($data);

        return redirect()->route('produk.index')->with('success', 'Game berhasil ditambahkan!');
    }

    public function edit(Product $produk)
    {
        $categories = Category::all();
        return view('admin.produk.form', compact('produk', 'categories'));
    }

    public function update(Request $request, Product $produk)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'pembuat' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'link_itch' => 'nullable|url',
            'link_github' => 'nullable|url',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($produk->gambar);
            $data['gambar'] = $request->file('gambar')->store('games', 'public');
        }

        $produk->update($data);
        return redirect()->route('produk.index')->with('success', 'Game berhasil diperbarui!');
    }

    public function destroy(Product $produk)
    {
        Storage::disk('public')->delete($produk->gambar);
        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Game berhasil dihapus!');
    }

    public function laporan()
    {
        $products = Product::with('category')->get();
        $categories = Category::withCount('products')->get();
        return view('admin.laporan', compact('products', 'categories'));
    }
}