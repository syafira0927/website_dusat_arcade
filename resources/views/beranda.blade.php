@extends('layouts.app')

@section('content')
<!-- Hero Banner -->
<div class="bg-[#FDE8E2] rounded-3xl p-10 md:p-14 flex flex-col md:flex-row items-center justify-between gap-8 mb-14">
    <div class="max-w-lg">
        @guest
            <span class="inline-block bg-white text-[#B84A62] text-xs font-semibold px-4 py-1.5 rounded-full mb-4">
                Katalog game buatan kelompok kami
            </span>
        @endguest
        <h1 class="text-4xl md:text-5xl font-extrabold leading-tight mb-4">
            {{ auth()->check() ? 'Temukan game karya anak bangsa' : 'Mainkan & temukan game karya anak bangsa' }}
        </h1>
        <p class="text-sm text-[#6E5458] mb-7">
            Dusat Arcade mengumpulkan game kami dalam satu katalog yang mudah dijelajahi.
        </p>
        <div class="flex gap-3">
            <a href="{{ route('katalog') }}" class="bg-[#B84A62] text-white px-6 py-3 rounded-full text-sm font-medium">Lihat Katalog</a>
            @guest
                <a href="{{ route('register') }}" class="bg-white text-[#3B2327] px-6 py-3 rounded-full text-sm font-medium">Daftar Gratis</a>
            @endguest
        </div>
    </div>
    <div class="w-full md:w-96 h-60 bg-[#52323E] rounded-2xl flex items-center justify-center text-pink-200 font-bold">
        <!-- Ilustrasi Hero -->
        <div class="w-24 h-36 bg-[#241319] flex items-center justify-center gap-3">
            <span class="w-2 h-2 bg-[#F9A896] rounded-full"></span>
            <span class="w-2 h-2 bg-[#F9A896] rounded-full"></span>
        </div>
    </div>
</div>

@guest
<!-- Section Kenapa Dusat Arcade -->
<h2 class="text-2xl font-bold text-center mb-8">Kenapa Dusat Arcade?</h2>
<div class="grid md:grid-cols-3 gap-6 mb-14">
    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <span class="w-8 h-8 rounded-full bg-[#FDE8E2] text-[#B84A62] font-bold flex items-center justify-center mb-4">1</span>
        <h3 class="font-bold mb-1">Cari dengan mudah</h3>
        <p class="text-xs text-[#6E5458]">Temukan game lewat pencarian dan filter kategori.</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <span class="w-8 h-8 rounded-full bg-[#FDE8E2] text-[#B84A62] font-bold flex items-center justify-center mb-4">2</span>
        <h3 class="font-bold mb-1">Lihat detail game</h3>
        <p class="text-xs text-[#6E5458]">Baca deskripsi dan lihat screenshot sebelum mencoba.</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <span class="w-8 h-8 rounded-full bg-[#FDE8E2] text-[#B84A62] font-bold flex items-center justify-center mb-4">3</span>
        <h3 class="font-bold mb-1">Langsung ke sumber</h3>
        <p class="text-xs text-[#6E5458]">Buka halaman game di itch.io atau GitHub.</p>
    </div>
</div>
@endguest

<!-- Game Pilihan / Terbaru -->
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">{{ auth()->check() ? 'Game Terbaru' : 'Game Pilihan' }}</h2>
    <a href="{{ route('katalog') }}" class="text-xs font-semibold text-[#B84A62]">Lihat semua »</a>
</div>
<div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6 mb-14">
    @foreach($games as $game)
        <a href="{{ route('detail', $game->id) }}" class="bg-white p-3 rounded-2xl shadow-sm hover:shadow-md transition">
            <img src="{{ asset('storage/' . $game->gambar) }}" class="w-full h-40 object-cover rounded-xl mb-3">
            <h3 class="font-bold text-sm mb-1">{{ $game->nama_produk }}</h3>
            <span class="inline-block bg-[#FDE8E2] text-[#B84A62] text-[10px] font-semibold px-3 py-0.5 rounded-full">
                {{ $game->category->nama_kategori }}
            </span>
        </a>
    @endforeach
</div>

@guest
<!-- CTA Bawah -->
<div class="bg-[#FADEE4] rounded-3xl p-10 text-center">
    <h2 class="text-2xl font-bold mb-2">Siap jelajahi game baru?</h2>
    <p class="text-xs text-[#6E5458] mb-5">Buat akun lalu mulai cari game favoritmu.</p>
    <a href="{{ route('register') }}" class="inline-block bg-[#B84A62] text-white px-7 py-2.5 rounded-full text-sm font-medium">Daftar Sekarang</a>
</div>
@endguest
@endsection