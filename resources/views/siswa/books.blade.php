@extends('layouts.siswa')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold mb-4" style="color: #374151;">📚 Daftar Buku</h1>
    
    <!-- Search Form -->
    <div class="mb-4">
        <form method="GET" action="{{ route('siswa.books') }}" class="flex gap-4 items-end">
            <div class="flex-1">
                <div class="relative">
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
            </div>
            <button type="submit" 
                    class="px-6 py-3 rounded-lg font-semibold transition hover:shadow-md"
                    style="background-color: #065f46; color: white;">
                🔍 Cari Buku
            </button>
        </form>
    </div>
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
                    @if($book->stok > 0)
                        <form action="{{ route('siswa.loans.store') }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                            <button type="submit" 
                                    class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium text-white bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105"
                                    onclick="return confirm('Apakah Anda yakin ingin meminjam buku ini?')">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                Pinjam
                            </button>
                        </form>
                    @else
                        <span class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium text-gray-600 bg-gray-100">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            Habis
                        </span>
                    @endif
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
                    <p class="text-lg font-semibold mb-2">Tidak ada buku yang tersedia</p>
                    <p class="text-sm">Silakan coba kata kunci pencarian lain</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
