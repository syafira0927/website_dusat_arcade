@extends('layouts.app')

@section('content')
<a href="{{ route('katalog') }}" class="inline-block text-xs font-semibold text-[#B84A62] mb-6">&lt; Kembali ke Katalog</a>

<div class="grid md:grid-cols-3 gap-8 items-start">
    <div class="md:col-span-2">
        <img src="{{ asset('storage/' . $game->gambar) }}" class="w-full h-96 object-cover rounded-3xl shadow-sm">
    </div>

    <div class="bg-white p-8 rounded-3xl shadow-sm">
        <h1 class="text-3xl font-bold mb-2">{{ $game->nama_produk }}</h1>
        <span class="inline-block bg-[#FDE8E2] text-[#B84A62] text-xs font-semibold px-4 py-1 rounded-full mb-4">
            {{ $game->category->nama_kategori }}
        </span>
        <p class="text-xs text-[#6E5458] mb-5">Pembuat: {{ $game->pembuat }}</p>

        <h3 class="font-bold text-sm mb-1">Deskripsi</h3>
        <p class="text-xs text-[#6E5458] leading-relaxed mb-6">{{ $game->deskripsi }}</p>

        @if(auth()->check() && auth()->user()->role === 'pengunjung')
            @if($game->link_itch)
                <a href="{{ $game->link_itch }}" target="_blank" class="block w-full text-center bg-[#B84A62] text-white py-3 rounded-full text-sm font-medium mb-3">
                    Buka di itch.io
                </a>
            @endif
            @if($game->link_github)
                <a href="{{ $game->link_github }}" target="_blank" class="block w-full text-center border border-gray-300 py-3 rounded-full text-sm font-medium">
                    Buka di GitHub
                </a>
            @endif
        @elseif(!auth()->check())
            <a href="{{ route('login') }}" class="block w-full text-center bg-[#B84A62] text-white py-3 rounded-full text-sm font-medium">
                Login untuk Membuka Link Game
            </a>
        @endif
    </div>
</div>
@endsection