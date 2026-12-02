@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold">Laporan Data Game</h1>
        <p class="text-xs text-[#6E5458]">Rekapitulasi seluruh produk dan kategori DusatArcade</p>
    </div>
    <button onclick="window.print()" class="bg-[#B84A62] text-white px-6 py-2.5 rounded-full text-sm font-medium print:hidden">
        Cetak Laporan
    </button>
</div>

<div class="grid grid-cols-2 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <p class="text-xs text-[#6E5458]">Total Game</p>
        <p class="text-3xl font-bold text-[#B84A62]">{{ $products->count() }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <p class="text-xs text-[#6E5458]">Total Kategori</p>
        <p class="text-3xl font-bold text-[#B84A62]">{{ $categories->count() }}</p>
    </div>
</div>

<div class="bg-white rounded-3xl shadow-sm overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-[#FDE8E2] text-xs font-bold">
            <tr>
                <th class="p-4">No</th>
                <th class="p-4">Nama Game</th>
                <th class="p-4">Kategori</th>
                <th class="p-4">Pembuat</th>
                <th class="p-4">Tanggal Rilis</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($products as $i => $item)
                <tr>
                    <td class="p-4">{{ $i + 1 }}</td>
                    <td class="p-4 font-bold">{{ $item->nama_produk }}</td>
                    <td class="p-4">{{ $item->category->nama_kategori }}</td>
                    <td class="p-4">{{ $item->pembuat }}</td>
                    <td class="p-4">{{ $item->created_at->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection