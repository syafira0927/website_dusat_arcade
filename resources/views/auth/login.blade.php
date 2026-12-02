@extends('layouts.app')

@section('content')
<div class="grid md:grid-cols-2 gap-10 items-center max-w-4xl mx-auto py-8">
    <div class="bg-[#FDE8E2] rounded-3xl p-12 text-center">
        <div class="w-40 h-40 mx-auto bg-[#F4A98B] rounded-full flex items-center justify-center mb-6">
            <div class="w-16 h-24 bg-[#6A3548] rounded-full flex items-center justify-center">
                <span class="w-4 h-4 bg-[#FDE8E2] rounded-full"></span>
            </div>
        </div>
        <h2 class="text-2xl font-bold mb-2">Selamat datang lagi!</h2>
        <p class="text-xs text-[#6E5458]">Masuk untuk membuka link game favoritmu.</p>
    </div>

    <div class="bg-white p-10 rounded-3xl shadow-sm">
        <h1 class="text-2xl font-bold mb-6">Login</h1>
        @if($errors->any())
            <div class="bg-red-100 text-red-700 text-xs p-3 rounded-xl mb-4">{{ $errors->first() }}</div>
        @endif
        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold mb-1">Email</label>
                <input type="email" name="email" placeholder="nama@email.com" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Password</label>
                <input type="password" name="password" placeholder="********" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
            </div>
            <button type="submit" class="w-full bg-[#B84A62] text-white py-3 rounded-full text-sm font-medium">Login</button>
        </form>
        <p class="text-center text-xs text-[#B84A62] mt-5">
            <a href="{{ route('register') }}">Belum punya akun? Registrasi</a>
        </p>
    </div>
</div>
@endsection