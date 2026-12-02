<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DusatArcade</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FFF9F6] text-[#3B2327] font-sans min-h-screen flex flex-col">
    <!-- Navbar -->
    <nav class="bg-white px-8 py-4 flex justify-between items-center shadow-sm print:hidden">
        <a href="{{ route('beranda') }}" class="text-xl font-bold">
            Dusat<span class="text-[#B84A62]">Arcade</span>
        </a>
        
        <div class="flex gap-6 items-center text-sm font-medium">
            @if(auth()->check() && auth()->user()->role === 'admin')
                <a href="{{ route('produk.index') }}" class="hover:text-[#B84A62] {{ request()->routeIs('produk.*') ? 'text-[#B84A62] font-bold' : '' }}">Produk</a>
                <a href="{{ route('kategori.index') }}" class="hover:text-[#B84A62] {{ request()->routeIs('kategori.*') ? 'text-[#B84A62] font-bold' : '' }}">Kategori</a>
                <a href="{{ route('admin.laporan') }}" class="hover:text-[#B84A62] {{ request()->routeIs('admin.laporan') ? 'text-[#B84A62] font-bold' : '' }}">Laporan</a>
            @else
                <a href="{{ route('beranda') }}" class="px-4 py-1.5 rounded-full {{ request()->routeIs('beranda') ? 'bg-[#FDE8E2] text-[#B84A62]' : 'hover:text-[#B84A62]' }}">Beranda</a>
                <a href="{{ route('katalog') }}" class="px-4 py-1.5 rounded-full {{ request()->routeIs('katalog') ? 'bg-[#FDE8E2] text-[#B84A62]' : 'hover:text-[#B84A62]' }}">Katalog</a>
            @endif
        </div>

        <div class="flex items-center gap-3">
            @auth
                @if(auth()->user()->role === 'admin')
                    <span class="bg-[#F9C6B4] text-xs font-bold px-3 py-1 rounded-full">ADMIN</span>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="border border-gray-300 px-5 py-1.5 rounded-full text-sm hover:bg-gray-100">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="bg-[#B84A62] text-white px-6 py-1.5 rounded-full text-sm">Login</a>
            @endauth
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="max-w-6xl w-full mx-auto py-10 px-6 flex-1">
        @if(session('success'))
            <div class="bg-green-100 text-green-800 text-xs font-medium px-4 py-3 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="text-center text-xs text-[#6E5458] py-6 print:hidden">
        &copy; {{ date('Y') }} Dusat Arcade
    </footer>
</body>
</html>z