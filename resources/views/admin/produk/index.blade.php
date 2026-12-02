@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold">Kelola Produk</h1>
        <p class="text-xs text-[#6E5458]">Tambah, ubah, atau hapus data game</p>
    </div>
    <a href="{{ route('produk.create') }}" class="bg-[#B84A62] text-white px-6 py-2.5 rounded-full text-sm font-medium">+ Tambah Produk</a>
</div>

<form action="{{ route('produk.index') }}" method="GET" class="flex gap-3 mb-6">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama game..." class="flex-1 bg-white border border-gray-200 rounded-full px-6 py-2.5 text-sm">
    <button type="submit" class="bg-[#B84A62] text-white px-6 py-2.5 rounded-full text-sm">Cari</button>
</form>

<div class="bg-white rounded-3xl shadow-sm overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-[#FDE8E2] text-xs font-bold">
            <tr>
                <th class="p-4">No</th>
                <th class="p-4">Gambar</th>
                <th class="p-4">Nama Produk</th>
                <th class="p-4">Kategori</th>
                <th class="p-4">Pembuat</th>
                <th class="p-4">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($products as $i => $item)
                <tr>
                    <td class="p-4">{{ $i + 1 }}</td>
                    <td class="p-4"><img src="{{ asset('storage/' . $item->gambar) }}" class="w-16 h-10 object-cover rounded-lg"></td>
                    <td class="p-4 font-bold">{{ $item->nama_produk }}</td>
                    <td class="p-4">{{ $item->category->nama_kategori }}</td>
                    <td class="p-4">{{ $item->pembuat }}</td>
                    <td class="p-4 flex gap-2">
                        <a href="{{ route('produk.edit', $item->id) }}" class="bg-[#FDE8E2] text-[#B84A62] px-4 py-1 rounded-full text-xs font-semibold">Ubah</a>
                        <form action="{{ route('produk.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus game ini?')">
                            @csrf @method('DELETE')
                            <button class="border border-[#B84A62] text-[#B84A62] px-4 py-1 rounded-full text-xs font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection