@extends('layouts.siswa')

@section('content')
<!-- Elegant Header -->
<div class="mb-8 rounded-2xl shadow-xl p-8" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold text-gray-800 mb-2">📚 Riwayat Pengembalian</h1>
            <p class="text-gray-600 text-lg">Lihat semua pengembalian buku Anda yang sudah selesai</p>
        </div>
        <div class="bg-emerald-50 rounded-xl p-4 border border-emerald-200">
            <div class="text-center">
                <div class="text-2xl font-bold text-emerald-600">{{ $historyLoans->count() }}</div>
                <div class="text-sm text-gray-600">Total Riwayat</div>
            </div>
        </div>
    </div>
</div>

<!-- Elegant History Table -->
<div class="rounded-2xl shadow-xl overflow-hidden" style="background-color: #FFFFFF; border: 1px solid #E2E8F0;">
    @if ($historyLoans->count() > 0)
        <div class="bg-gradient-to-r from-emerald-50 to-teal-50 px-6 py-4 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                <span class="bg-emerald-100 text-emerald-600 rounded-lg p-2 mr-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </span>
                Daftar Riwayat Pengembalian
            </h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Judul Buku</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Jumlah</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tgl Pinjam</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tgl Kembali</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Status</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Kondisi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($historyLoans as $loan)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-900">{{ $loan->book->judul ?? '-' }}</div>
                            <div class="text-sm text-gray-500">{{ $loan->book->penulis ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-3 py-1 rounded-lg text-sm font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                {{ $loan->jumlah }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-700">{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-gray-700">
                            @if($loan->tanggal_kembali)
                                {{ \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d M Y') }}
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($loan->status === 'selesai')
                                <span class="px-3 py-1 rounded-lg text-sm font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Selesai
                                </span>
                            @elseif($loan->status === 'rusak')
                                <span class="px-3 py-1 rounded-lg text-sm font-medium bg-red-50 text-red-700 border border-red-200">
                                    Rusak
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-lg text-sm font-medium bg-gray-50 text-gray-700 border border-gray-200">
                                    {{ ucfirst($loan->status) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($loan->kondisi_buku === 'baik')
                                <span class="px-3 py-1 rounded-lg text-sm font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Baik
                                </span>
                            @elseif($loan->kondisi_buku === 'rusak')
                                <span class="px-3 py-1 rounded-lg text-sm font-medium bg-red-50 text-red-700 border border-red-200">
                                    Rusak
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-lg text-sm font-medium bg-gray-50 text-gray-700 border border-gray-200">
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Riwayat Pengembalian</h3>
            <p class="text-gray-500">Riwayat pengembalian Anda akan muncul di sini setelah buku dikembalikan dan dikonfirmasi admin</p>
        </div>
    @endif
</div>

<!-- Elegant Back Button -->
<div class="mt-8">
    <a href="{{ route('siswa.dashboard') }}" 
       class="inline-flex items-center px-6 py-3 rounded-lg text-sm font-medium transition-all duration-300 hover:shadow-lg hover:scale-105"
       style="background-color: #F8FAFC; color: #374151; border: 1px solid #E2E8F0;">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Kembali ke Dashboard
    </a>
</div>

@endsection
