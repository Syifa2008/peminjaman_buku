@extends('layouts.admin')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-3xl font-bold" style="color: #374151;">? Edit Buku</h1>
    <a href="{{ route('books.index') }}" class="px-4 py-2 rounded font-semibold" style="background-color: #CDEDEA; color: #374151;">
        ? Kembali
    </a>
</div>

@if($errors->any())
    <div class="mb-4 p-4 bg-red-50 border border-red-400 rounded">
        <ul class="text-red-700">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="p-8 rounded-lg shadow-lg max-w-2xl" style="background-color: #DCEBFA;">
    <form action="{{ route('books.update', $book->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold mb-2" style="color: #374151;">Kode Buku</label>
            <input type="text" name="kode_buku" value="{{ old('kode_buku', $book->kode_buku) }}" required
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2" style="color: #374151;">Judul Buku</label>
            <input type="text" name="judul" value="{{ old('judul', $book->judul) }}" required
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-2" style="color: #374151;">Penulis</label>
                <input type="text" name="penulis" value="{{ old('penulis', $book->penulis) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2" style="color: #374151;">Penerbit</label>
                <input type="text" name="penerbit" value="{{ old('penerbit', $book->penerbit) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-2" style="color: #374151;">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit) }}" required
                       min="1900" max="{{ date('Y') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2" style="color: #374151;">Stok</label>
                <input type="number" name="stok" value="{{ old('stok', $book->stok) }}" required
                       min="0"
                       class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2" style="color: #374151;">Kategori</label>
            <select name="category_id"
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-3 pt-4">
            <button type="submit" class="flex-1 py-2 rounded font-semibold transition" style="background-color: #CDEDEA; color: #374151;">
                ? Update Buku
            </button>
            <a href="{{ route('books.index') }}" class="flex-1 py-2 rounded font-semibold transition text-center" style="background-color: #CDEDEA; color: #374151;">
                ? Batal
            </a>
        </div>
    </form>
</div>

@endsection
