@extends('layouts.siswa')

@section('content')

<!-- Elegant Header -->
<div class="mb-8 rounded-2xl shadow-xl p-8" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold text-gray-800 mb-2">📋 Peminjaman Saya</h1>
            <p class="text-gray-600 text-lg">Kelola peminjaman dan pengembalian buku Anda</p>
        </div>
        <div class="bg-blue-50 rounded-xl p-4 border border-blue-200">
            <div class="text-center">
                <div class="text-2xl font-bold text-blue-600">{{ \App\Models\Loan::where('user_id', auth()->id())->whereIn('status', ['dipinjam', 'pending', 'ditolak', 'menunggu_pengembalian'])->count() }}</div>
                <div class="text-sm text-gray-600">Aktif</div>
            </div>
        </div>
    </div>
</div>

<!-- Simple Action Button -->
<div class="mb-8">
    <a href="{{ route('siswa.loans.create') }}" 
       class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200"
       style="background-color: #3B82F6; color: white;">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Ajukan Pinjaman Baru
    </a>
</div>

<!-- Elegant Peminjaman Aktif -->
<div class="rounded-2xl shadow-xl overflow-hidden mb-8" style="background-color: #FFFFFF; border: 1px solid #E2E8F0;">
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 flex items-center">
            <span class="bg-blue-100 text-blue-600 rounded-lg p-2 mr-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </span>
            Peminjaman Aktif
        </h2>
    </div>

    @php
        $myLoans = \App\Models\Loan::where('user_id', auth()->id())
            ->whereIn('status', ['dipinjam', 'pending', 'ditolak', 'menunggu_pengembalian'])
            ->with('book', 'user')
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();
    @endphp

    @if($myLoans->count())
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Nama</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Judul Buku</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Jumlah</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tgl Pinjam</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tgl Kembali</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Status</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($myLoans as $loan)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4 text-gray-700">
                            <div class="font-medium">{{ $loan->user->name ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-900">{{ $loan->book->judul ?? '-' }}</div>
                            <div class="text-sm text-gray-500">{{ $loan->book->penulis ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-700 text-center">
                            {{ $loan->jumlah }}
                        </td>
                        <td class="px-6 py-4 text-gray-700">{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-gray-700">
                            @if($loan->tanggal_kembali)
                                {{ \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d M Y') }}
                            @elseif($loan->tanggal_kembali_target)
                                {{ \Carbon\Carbon::parse($loan->tanggal_kembali_target)->format('d M Y') }}
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($loan->status === 'dipinjam')
                                <span class="px-3 py-1 rounded-lg text-sm font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Dipinjam
                                </span>
                            @elseif($loan->status === 'menunggu_pengembalian')
                                <span class="px-3 py-1 rounded-lg text-sm font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                    Menunggu Pengembalian
                                </span>
                            @elseif($loan->status === 'pending')
                                <span class="px-3 py-1 rounded-lg text-sm font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                    Menunggu Persetujuan
                                </span>
                            @elseif($loan->status === 'ditolak')
                                <span class="px-3 py-1 rounded-lg text-sm font-medium bg-red-50 text-red-700 border border-red-200">
                                    Ditolak
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-lg text-sm font-medium bg-gray-50 text-gray-700 border border-gray-200">
                                    {{ ucfirst($loan->status) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($loan->status === 'dipinjam')
                                <button onclick="openReturnModal({{ $loan->id }}, '{{ addslashes($loan->book->judul ?? '') }}')" 
                                        class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300 hover:shadow-lg hover:scale-105"
                                        style="background-color: #3B82F6; color: white; border: 1px solid #2563EB;">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    Kembalikan
                                </button>
                            @else
                                <span class="px-3 py-1 rounded-lg text-sm font-medium bg-gray-100 text-gray-500">
                                    -
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-12">
            <div class="bg-gray-100 rounded-full w-20 h-20 mx-auto mb-4 flex items-center justify-center">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">Tidak Ada Peminjaman Aktif</h3>
            <p class="text-gray-500 mb-6">Anda belum memiliki peminjaman buku yang sedang berjalan</p>
            <a href="{{ route('siswa.loans.create') }}" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200" style="background-color: #3B82F6; color: white;">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Ajukan Pinjaman Baru
            </a>
        </div>
    @endif
</div>

<!-- Elegant Riwayat Pengembalian -->
<div class="rounded-2xl shadow-xl overflow-hidden" style="background-color: #FFFFFF; border: 1px solid #E2E8F0;">
    <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-6 py-4 border-b border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 flex items-center">
            <span class="bg-purple-100 text-purple-600 rounded-lg p-2 mr-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </span>
            Riwayat Pengembalian
        </h2>
    </div>

    @php
        $historyLoans = \App\Models\Loan::where('user_id', auth()->id())
            ->whereNotNull('tanggal_kembali')
            ->with('book')
            ->orderBy('tanggal_kembali', 'desc')
            ->get();
    @endphp

    @if($historyLoans->count())
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Buku</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Jumlah</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tanggal Pinjam</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tanggal Kembali</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($historyLoans as $loan)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-900">{{ $loan->book->judul ?? '-' }}</div>
                            <div class="text-sm text-gray-500">{{ $loan->book->penulis ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-700">{{ $loan->jumlah }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-12">
            <div class="bg-gray-100 rounded-full w-20 h-20 mx-auto mb-4 flex items-center justify-center">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Riwayat Pengembalian</h3>
            <p class="text-gray-500">Riwayat pengembalian Anda akan muncul di sini setelah mengembalikan buku</p>
        </div>
    @endif
</div>

<!-- Simple & Clean Modal Konfirmasi Pengembalian -->
<div id="returnModal" style="display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.3); align-items: center; justify-content: center; z-index: 50;">
    <div class="bg-white rounded-xl shadow-lg max-w-sm w-full mx-4 overflow-hidden">
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-gray-100">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Konfirmasi Pengembalian</h3>
                <button onclick="closeReturnModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Modal Body -->
        <div class="px-6 py-4">
            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-100 rounded-full p-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-800 text-sm font-medium">
                            Yakin ingin mengembalikan buku <strong id="returnBookTitle" class="text-blue-600"></strong>?
                        </p>
                        <p class="text-gray-500 text-xs mt-1">Buku akan menunggu konfirmasi admin</p>
                    </div>
                </div>
            </div>
            
            <form id="returnForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="flex space-x-3">
                    <button type="button" onclick="closeReturnModal()" 
                            class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 text-sm font-medium">
                        Batal
                    </button>
                    <button type="submit" 
                            class="flex-1 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors duration-200 text-sm font-medium">
                        Kembalikan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openReturnModal(id, bookTitle) {
        console.log('Opening return modal for loan ID:', id);
        console.log('Book title:', bookTitle);
        
        // Set book title
        document.getElementById('returnBookTitle').textContent = bookTitle;
        
        // Set form action
        const returnUrl = `/siswa/loans/${id}/kembalikan`;
        document.getElementById('returnForm').action = returnUrl;
        console.log('Return URL:', returnUrl);
        
        // Show modal
        document.getElementById('returnModal').style.display = 'flex';
    }

    function closeReturnModal() {
        document.getElementById('returnModal').style.display = 'none';
    }

    // Close modal when clicking outside
    document.getElementById('returnModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeReturnModal();
        }
    });

    // Debug: Check if elements exist
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded');
        
        const modal = document.getElementById('returnModal');
        const returnBookTitle = document.getElementById('returnBookTitle');
        const returnForm = document.getElementById('returnForm');
        
        console.log('Modal element:', modal);
        console.log('Return book title element:', returnBookTitle);
        console.log('Return form element:', returnForm);
        
        if (!modal) console.error('Modal element not found');
        if (!returnBookTitle) console.error('Return book title element not found');
        if (!returnForm) console.error('Return form element not found');
    });
</script>

@endsection
