@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-1">Tambah / Ubah Produk</h1>
<p class="text-xs text-[#6E5458] mb-6">Lengkapi data game lalu simpan</p>

<div class="bg-white p-8 rounded-3xl shadow-sm">
    <form action="{{ isset($produk) ? route('produk.update', $produk->id) : route('produk.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($produk)) @method('PUT') @endif

        <div class="grid md:grid-cols-2 gap-6 mb-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold mb-1">Nama Produk</label>
                    <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk ?? '') }}" placeholder="Contoh: DusatOut" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Pembuat</label>
                    <input type="text" name="pembuat" value="{{ old('pembuat', $produk->pembuat ?? '') }}" placeholder="Nama developer" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Kategori</label>
                    <select name="category_id" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm">
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $produk->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Link itch.io</label>
                    <input type="url" name="link_itch" value="{{ old('link_itch', $produk->link_itch ?? '') }}" placeholder="https://..." class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Link GitHub</label>
                    <input type="url" name="link_github" value="{{ old('link_github', $produk->link_github ?? '') }}" placeholder="https://..." class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm">
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="5" placeholder="Tulis deskripsi produk..." required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Gambar Produk</label>
                    <label class="border-2 border-dashed border-[#F4C2B8] bg-[#FFF9F6] rounded-2xl h-48 flex flex-col items-center justify-center cursor-pointer text-[#B84A62]">
                        <span class="text-2xl font-bold">+</span>
                        <span class="text-xs">Klik untuk upload gambar</span>
                        <input type="file" name="gambar" class="hidden" {{ isset($produk) ? '' : 'required' }}>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-[#B84A62] text-white px-8 py-2.5 rounded-full text-sm font-medium">Simpan</button>
            <a href="{{ route('produk.index') }}" class="border border-gray-300 px-8 py-2.5 rounded-full text-sm font-medium">Batal</a>
        </div>
    </form>
</div>
@endsection