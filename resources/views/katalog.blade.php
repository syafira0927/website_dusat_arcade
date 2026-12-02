@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-1">Katalog Produk</h1>
<p class="text-xs text-[#6E5458] mb-6">Semua game buatan kelompok kami</p>

<!-- Form Pencarian -->
<form action="{{ route('katalog') }}" method="GET" class="flex gap-3 mb-5">
    @if(request('kategori'))
        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
    @endif
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama game..."
           class="flex-1 bg-white border border-gray-200 rounded-full px-6 py-3 text-sm focus:outline-none">
    <button type="submit" class="bg-[#B84A62] text-white px-8 py-3 rounded-full text-sm font-medium">Cari</button>
</form>

<!-- Filter Pill Kategori -->
<div class="flex flex-wrap gap-2 mb-8">
    <a href="{{ route('katalog', ['search' => request('search')]) }}"
       class="px-4 py-1.5 rounded-full text-xs font-medium {{ !request('kategori') ? 'bg-[#FDE8E2] text-[#B84A62]' : 'bg-white border border-gray-200' }}">
        Semua
    </a>
    @foreach($categories as $cat)
        <a href="{{ route('katalog', ['kategori' => $cat->id, 'search' => request('search')]) }}"
           class="px-4 py-1.5 rounded-full text-xs font-medium {{ request('kategori') == $cat->id ? 'bg-[#FDE8E2] text-[#B84A62]' : 'bg-white border border-gray-200' }}">
            {{ $cat->nama_kategori }}
        </a>
    @endforeach
</div>

<!-- Grid Produk -->
<div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6">
    @forelse($games as $game)
        <a href="{{ route('detail', $game->id) }}" class="bg-white p-3 rounded-2xl shadow-sm hover:shadow-md transition">
            <img src="{{ asset('storage/' . $game->gambar) }}" class="w-full h-40 object-cover rounded-xl mb-3">
            <h3 class="font-bold text-sm mb-1">{{ $game->nama_produk }}</h3>
            <span class="inline-block bg-[#FDE8E2] text-[#B84A62] text-[10px] font-semibold px-3 py-0.5 rounded-full">
                {{ $game->category->nama_kategori }}
            </span>
        </a>
    @empty
        <p class="col-span-4 text-center text-sm text-gray-500 py-10">Game tidak ditemukan.</p>
    @endforelse
</div>
@endsection