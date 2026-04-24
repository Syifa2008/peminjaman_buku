@extends('layouts.siswa')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header Welcome Section -->
    <div class="mb-8 rounded-2xl p-8 shadow-xl bg-gradient-to-r from-emerald-500 to-emerald-600">
        <div class="text-white">
            <h1 class="text-4xl font-bold mb-2">Halo, {{ auth()->user()->name }}! 👋</h1>
            <p class="text-lg opacity-90">Dashboard Siswa - SmartLibrary Perpustakaan Digital</p>
        </div>
    </div>

    <!-- Stats Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <!-- Card: Peminjaman Aktif -->
        <div class="bg-white rounded-2xl shadow-xl p-6 text-gray-800 transform hover:scale-105 transition-all duration-300 border-2" style="border-color: #dfe6e9;">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm font-medium">Peminjaman Aktif</p>
                <span class="text-2xl">📖</span>
            </div>
            <p class="text-3xl font-bold">{{ \App\Models\Loan::where('user_id', auth()->id())->where('status', 'dipinjam')->count() }}</p>
            <p class="text-xs opacity-75 mt-2">Buku sedang dipinjam</p>
        </div>

        <!-- Card: Total Peminjaman -->
        <div class="bg-white rounded-2xl shadow-xl p-6 text-gray-800 transform hover:scale-105 transition-all duration-300 border-2" style="border-color: #dfe6e9;">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm font-medium">Total Peminjaman</p>
                <span class="text-2xl">📊</span>
            </div>
            <p class="text-3xl font-bold">{{ \App\Models\Loan::where('user_id', auth()->id())->count() }}</p>
            <p class="text-xs opacity-75 mt-2">Semua peminjaman</p>
        </div>

        <!-- Card: Buku Dikembalikan -->
        <div class="bg-white rounded-2xl shadow-xl p-6 text-gray-800 transform hover:scale-105 transition-all duration-300 border-2" style="border-color: #dfe6e9;">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm font-medium">Buku Dikembalikan</p>
                <span class="text-2xl">✅</span>
            </div>
            <p class="text-3xl font-bold">{{ \App\Models\Loan::where('user_id', auth()->id())->where('status', 'sudah dikembalikan')->count() }}</p>
            <p class="text-xs opacity-75 mt-2">Buku dikembalikan</p>
        </div>
    </div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Peminjaman Aktif -->
    @php
        $myLoans = \App\Models\Loan::where('user_id', auth()->id())
            ->where('status', 'dipinjam')->with('book')->orderBy('tanggal_pinjam', 'desc')->get();
    @endphp
    
    <div class="bg-white rounded-xl shadow-lg p-5 border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-800">? Peminjaman Aktif</h2>
            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-semibold">{{ $myLoans->count() }} buku</span>
        </div>
        @if($myLoans->count())
            <div class="overflow-x-auto rounded-lg">
                <table class="w-full border-collapse text-sm">
                    <thead class="bg-gradient-to-r from-blue-50 to-indigo-50">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b border-gray-200">Buku</th>
                            <th class="px-3 py-2 text-center font-semibold text-gray-700 border-b border-gray-200">Jumlah</th>
                            <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b border-gray-200">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($myLoans as $loan)
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="px-3 py-2">
                                <div class="font-medium text-gray-900 text-xs">{{ $loan->book->judul ?? '-' }}</div>
                            </td>
                            <td class="px-3 py-2 text-center">
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-semibold">{{ $loan->jumlah }}</span>
                            </td>
                            <td class="px-3 py-2">
                                <span class="px-2 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">Dipinjam</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-6">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-gray-100 rounded-full mb-3">
                    <span class="text-xl text-gray-400">?</span>
                </div>
                <p class="text-gray-500 font-medium text-sm">Tidak ada peminjaman aktif</p>
                <p class="text-xs text-gray-400 mt-1">Pinjam buku untuk melihat status peminjaman Anda</p>
            </div>
        @endif
    </div>

    <!-- Riwayat Peminjaman -->
    <div class="bg-white rounded-xl shadow-lg p-5 border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-800">? Riwayat Pengembalian</h2>
            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs font-semibold">5 terakhir</span>
        </div>
        @php
            $historyLoans = \App\Models\Loan::where('user_id', auth()->id())
                ->with('book')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        @endphp
        @if($historyLoans->count())
            <div class="overflow-x-auto rounded-lg">
                <table class="w-full border-collapse text-sm">
                    <thead class="bg-gradient-to-r from-purple-50 to-pink-50">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b border-gray-200">No</th>
                            <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b border-gray-200">Buku</th>
                            <th class="px-3 py-2 text-center font-semibold text-gray-700 border-b border-gray-200">Jumlah</th>
                            <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b border-gray-200">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($historyLoans as $index => $loan)
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                <td class="px-3 py-2">
                                    <span class="text-xs font-medium text-gray-900">{{ $index + 1 }}</span>
                                </td>
                                <td class="px-3 py-2">
                                    <div class="font-medium text-gray-900 text-xs">{{ $loan->book->judul ?? '-' }}</div>
                                </td>
                                <td class="px-3 py-2 text-center">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-semibold">{{ $loan->jumlah }}</span>
                                </td>
                                <td class="px-3 py-2">
                                    <span class="px-2 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">Selesai</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-6">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-gray-100 rounded-full mb-3">
                        <span class="text-xl text-gray-400">?</span>
                    </div>
                    <p class="text-gray-500 font-medium text-sm">Belum ada riwayat pengembalian</p>
                    <p class="text-xs text-gray-400 mt-1">Pinjam buku untuk melihat riwayat pengembalian Anda</p>
                </div>
            @endif
    </div>
</div>


@endsection