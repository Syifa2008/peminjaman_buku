@extends('layouts.admin')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-3xl font-bold" style="color: #374151;">📚 Data Buku</h1>
    <a href="{{ route('books.create') }}" class="px-4 py-2 rounded font-semibold" style="background-color: #CDEDEA; color: #374151;">
        + Tambah Buku
    </a>
</div>

<!-- Search Bar -->
<div class="mb-6">
    <form action="{{ route('books.index') }}" method="GET" class="flex gap-2">
        <div class="flex-1 relative">
            <svg class="absolute left-3 top-3 w-5 h-5" style="color: #6B7280;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}"
                   placeholder="Cari judul, penulis, atau penerbit buku..."
                   class="w-full pl-10 pr-4 py-3 rounded-lg border focus:outline-none focus:ring-2 transition"
                   style="border-color: #E5E7EB; background-color: white; color: #374151; focus:ring-color: #065f46;">
        </div>
        <button type="submit" 
                class="px-6 py-3 rounded-lg font-semibold transition hover:shadow-md"
                style="background-color: #065f46; color: white;">
            🔍 Cari Buku
        </button>
    </form>
</div>

@if(session('success'))
    <div class="mb-4 p-4 rounded-lg" style="background-color: #D1FAE5; color: #065f46; border: 1px solid #A7F3D0;">
        {{ session('success') }}
    </div>
@endif

<div class="rounded-lg shadow-lg overflow-hidden" style="background-color: white;">
    <table class="w-full">
        <thead style="background-color: #065f46;">
            <tr>
                <th class="px-4 py-3 text-left text-white font-semibold">Kode Buku</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Judul Buku</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Penulis</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Penerbit</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Kategori</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Tahun</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Stok</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
            <tr class="border-b transition hover:opacity-90" style="background-color: #FFF7E6; border-color: #E5E7EB;">
                <td class="px-4 py-3">
                    <span class="font-mono text-sm font-medium text-gray-900">{{ $book->kode_buku }}</span>
                </td>
                <td class="px-4 py-3 font-medium text-gray-900">{{ $book->judul }}</td>
                <td class="px-4 py-3 text-gray-700">{{ $book->penulis }}</td>
                <td class="px-4 py-3 text-gray-700">{{ $book->penerbit }}</td>
                <td class="px-4 py-3">
                    <span class="px-3 py-1 rounded-lg text-sm font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ $book->category->nama_kategori ?? 'Tidak ada kategori' }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <span class="px-3 py-1 rounded-lg text-sm font-medium bg-blue-50 text-blue-700 border border-blue-200">
                        {{ $book->tahun_terbit }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <span class="px-3 py-1 rounded-lg text-sm font-medium {{ $book->stok > 0 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-red-50 text-red-700 border-red-200' }}">
                        {{ $book->stok }} buku
                    </span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-2">
                        <a href="{{ route('books.edit', $book->id) }}" 
                           class="inline-flex items-center px-3 py-2 rounded-lg text-xs font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit
                        </a>
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="inline-flex items-center px-3 py-2 rounded-lg text-xs font-medium text-white bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-4 py-8 text-center" style="color: #6B7280;">
                    <div class="mb-4">
                        <svg class="w-16 h-16 mx-auto" style="color: #D1D5DB;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <p class="text-lg font-semibold mb-2">Belum ada data buku</p>
                    <p class="text-sm">Silakan tambahkan buku terlebih dahulu</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
