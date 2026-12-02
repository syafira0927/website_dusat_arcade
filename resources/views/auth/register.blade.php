@extends('layouts.app')

@section('content')
<div class="grid md:grid-cols-2 gap-10 items-center max-w-4xl mx-auto py-8">
    <div class="bg-[#FDE8E2] rounded-3xl p-12 text-center">
        <h2 class="text-2xl font-bold mb-2">Yuk gabung!</h2>
        <p class="text-xs text-[#6E5458]">Buat akun untuk mulai menjelajahi game.</p>
    </div>

    <div class="bg-white p-10 rounded-3xl shadow-sm">
        <h1 class="text-2xl font-bold mb-6">Registrasi</h1>
        @if($errors->any())
            <div class="bg-red-100 text-red-700 text-xs p-3 rounded-xl mb-4">{{ $errors->first() }}</div>
        @endif
        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold mb-1">Nama</label>
                <input type="text" name="name" placeholder="Nama lengkap" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Email</label>
                <input type="email" name="email" placeholder="nama@email.com" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Password</label>
                <input type="password" name="password" placeholder="Minimal 8 karakter" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
            </div>
            <button type="submit" class="w-full bg-[#B84A62] text-white py-3 rounded-full text-sm font-medium">Daftar</button>
        </form>
        <p class="text-center text-xs text-[#B84A62] mt-5">
            <a href="{{ route('login') }}">Sudah punya akun? Login</a>
        </p>
    </div>
</div>
@endsection