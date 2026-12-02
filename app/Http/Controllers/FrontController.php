<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $games = Product::with('category')->latest()->take(4)->get();
        return view('beranda', compact('games'));
    }

    public function katalog(Request $request)
    {
        $categories = Category::all();
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        $games = $query->latest()->get();
        return view('katalog', compact('games', 'categories'));
    }

    public function detail($id)
    {
        $game = Product::with('category')->findOrFail($id);
        return view('detail', compact('game'));
    }
}