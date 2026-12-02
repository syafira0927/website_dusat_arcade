@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-1">Kelola Kategori</h1>
<p class="text-xs text-[#6E5458] mb-6">Tambah, ubah, atau hapus kategori game</p>

<form action="{{ route('kategori.store') }}" method="POST" class="flex gap-3 mb-8">
    @csrf
    <input type="text" name="nama_kategori" placeholder="Nama kategori baru" required class="flex-1 bg-white border border-gray-200 rounded-full px-6 py-3 text-sm">
    <button type="submit" class="bg-[#B84A62] text-white px-7 py-3 rounded-full text-sm font-medium">+ Tambah Kategori</button>
</form>

<div class="bg-white rounded-3xl shadow-sm overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-[#FDE8E2] text-xs font-bold">
            <tr>
                <th class="p-4">No</th>
                <th class="p-4">Nama Kategori</th>
                <th class="p-4">Jumlah Produk</th>
                <th class="p-4">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($categories as $i => $cat)
                <tr>
                    <td class="p-4">{{ $i + 1 }}</td>
                    <td class="p-4">
                        <form action="{{ route('kategori.update', $cat->id) }}" method="POST" id="edit-{{ $cat->id }}" class="flex gap-2">
                            @csrf @method('PUT')
                            <input type="text" name="nama_kategori" value="{{ $cat->nama_kategori }}" class="border border-gray-200 rounded-lg px-3 py-1 text-sm">
                        </form>
                    </td>
                    <td class="p-4">{{ $cat->products_count }}</td>
                    <td class="p-4 flex gap-2">
                        <button form="edit-{{ $cat->id }}" type="submit" class="bg-[#FDE8E2] text-[#B84A62] px-4 py-1 rounded-full text-xs font-semibold">Ubah</button>
                        <form action="{{ route('kategori.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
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