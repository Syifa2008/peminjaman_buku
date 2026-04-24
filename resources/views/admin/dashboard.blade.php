@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header Welcome Section -->
    <div class="mb-8 rounded-2xl p-8 shadow-xl bg-gradient-to-r from-emerald-500 to-emerald-600">
        <div class="text-white">
            <h1 class="text-4xl font-bold mb-2">Halo, {{ auth()->user()->name }}! 👋</h1>
            <p class="text-lg opacity-90">Dashboard Admin - SmartLibrary Perpustakaan Digital</p>
        </div>
    </div>

    <!-- Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Card: Total Buku -->
        <div class="bg-white rounded-2xl shadow-xl p-6 text-gray-800 transform hover:scale-105 transition-all duration-300 border-2" style="border-color: #dfe6e9;">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm font-medium">Total Buku</p>
                <span class="text-2xl">📚</span>
            </div>
            <p class="text-3xl font-bold">{{ \App\Models\Book::count() }}</p>
            <p class="text-xs opacity-75 mt-2">Koleksi buku</p>
        </div>

        <!-- Card: Total Peminjaman -->
        <div class="bg-white rounded-2xl shadow-xl p-6 text-gray-800 transform hover:scale-105 transition-all duration-300 border-2" style="border-color: #dfe6e9;">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm font-medium">Total Peminjaman</p>
                <span class="text-2xl">📊</span>
            </div>
            <p class="text-3xl font-bold">{{ \App\Models\Loan::count() }}</p>
            <p class="text-xs opacity-75 mt-2">Semua transaksi</p>
        </div>

        <!-- Card: Buku Dipinjam -->
        <div class="bg-white rounded-2xl shadow-xl p-6 text-gray-800 transform hover:scale-105 transition-all duration-300 border-2" style="border-color: #dfe6e9;">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm font-medium">Sedang Dipinjam</p>
                <span class="text-2xl">📖</span>
            </div>
            <p class="text-3xl font-bold">{{ \App\Models\Loan::whereNull('tanggal_kembali')->count() }}</p>
            <p class="text-xs opacity-75 mt-2">Buku aktif</p>
        </div>

        <!-- Card: Total Pengguna -->
        <div class="bg-white rounded-2xl shadow-xl p-6 text-gray-800 transform hover:scale-105 transition-all duration-300 border-2" style="border-color: #dfe6e9;">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm font-medium">Total Pengguna</p>
                <span class="text-2xl">👥</span>
            </div>
            <p class="text-3xl font-bold">{{ \App\Models\User::count() }}</p>
            <p class="text-xs opacity-75 mt-2">Pengguna terdaftar</p>
        </div>
    </div>

    <!-- Bottom Two Columns -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Loans Section -->
        <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-800">📋 Peminjaman Terbaru</h2>
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">{{ \App\Models\Loan::count() }} total</span>
            </div>
            
            <div class="space-y-4">
                @php
                    $loans = \App\Models\Loan::with(['user', 'book'])->latest()->take(5)->get();
                @endphp
                
                @forelse($loans as $loan)
                <div class="flex items-center p-4 rounded-xl border border-gray-100 hover:bg-gray-50 transition-colors">
                    <div class="flex-shrink-0 mr-4">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-gradient-to-br from-blue-500 to-indigo-600 text-white">
                            📋
                        </div>
                    </div>
                    <div class="flex-grow">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-bold text-gray-900">{{ $loan->user->name ?? 'User' }}</p>
                                <p class="text-sm font-medium text-gray-600">{{ $loan->book->judul ?? 'Buku' }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-2 py-1 rounded-full text-xs font-bold {{ $loan->tanggal_kembali ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $loan->tanggal_kembali ? 'Kembali' : 'Dipinjam' }}
                                </span>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ \Carbon\Carbon::parse($loan->created_at)->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                        <span class="text-2xl text-gray-400">📋</span>
                    </div>
                    <p class="text-gray-500 font-medium">Belum ada aktivitas peminjaman</p>
                    <p class="text-sm text-gray-400 mt-1">Peminjaman akan muncul di sini</p>
                </div>
                @endforelse
                
                @if($loans->count() > 0)
                <div class="pt-4 mt-2">
                    <a href="{{ route('loans.index') }}" class="w-full py-3 rounded-xl text-sm font-bold flex items-center justify-center transition-all bg-gradient-to-r from-blue-500 to-indigo-600 text-white hover:from-blue-600 hover:to-indigo-700 transform hover:scale-105">
                        Lihat Semua Peminjaman
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Book Stock Section -->
        <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-800">📚 Stok Buku</h2>
                <div class="flex items-center gap-2">
                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                        TERSEDIA
                    </span>
                    <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">
                        {{ \App\Models\Book::where('stok', '>', 0)->count() }} buku
                    </span>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-purple-50 to-pink-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b border-gray-200">ID</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b border-gray-200">Judul</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b border-gray-200">Penulis</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b border-gray-200">Penerbit</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b border-gray-200">Tahun</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b border-gray-200">Kategori</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-700 border-b border-gray-200">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $books = \App\Models\Book::where('stok', '>', 0)->orderBy('stok', 'desc')->take(10)->get();
                        @endphp
                        
                        @forelse($books as $index => $book)
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $book->id }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-900">{{ $book->judul }}</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $book->penulis ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $book->penerbit ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $book->tahun ?? $book->tahun_terbit ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $book->category->nama_kategori ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                @if($book->stok > 5)
                                    <span class="px-3 py-1 rounded-lg text-sm font-bold bg-green-100 text-green-800 border border-green-200">
                                        {{ $book->stok }}
                                    </span>
                                @elseif($book->stok > 2)
                                    <span class="px-3 py-1 rounded-lg text-sm font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                        {{ $book->stok }}
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-lg text-sm font-bold bg-red-100 text-red-800 border border-red-200">
                                        {{ $book->stok }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8">
                                <div class="text-center">
                                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                                        <span class="text-2xl text-gray-400">📚</span>
                                    </div>
                                    <p class="text-gray-500 font-medium">Tidak ada buku tersedia</p>
                                    <p class="text-sm text-gray-400 mt-1">Tambah buku untuk melihat stok</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                    <div class="mt-4">
                        <a href="{{ route('books.index') }}" class="w-full py-3 rounded-xl text-sm font-bold flex items-center justify-center transition-all bg-gradient-to-r from-purple-500 to-pink-600 text-white hover:from-purple-600 hover:to-pink-700 transform hover:scale-105">
                            Lihat Semua Buku
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection