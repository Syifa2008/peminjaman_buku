@extends('layouts.admin')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-3xl font-bold" style="color: #374151;">📚 Transaksi Peminjaman</h1>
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
                <th class="px-4 py-3 text-left text-white font-semibold">Nama</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Buku</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Jumlah</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Tanggal Pinjam</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Tanggal Kembali</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($loans as $loan)
                @if($loan->status === 'dipinjam' || $loan->status === 'sudah dikembalikan')
            <tr class="border-b transition hover:opacity-90" style="background-color: #FFF7E6; border-color: #E5E7EB;">
                <td class="px-4 py-3 font-semibold" style="color: #374151;">{{ $loan->user->name ?? '-' }}</td>
                <td class="px-4 py-3" style="color: #374151;">{{ $loan->book->judul ?? '-' }}</td>
                <td class="px-4 py-3" style="color: #374151;">
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {{ $loan->jumlah }}
                    </span>
                </td>
                <td class="px-4 py-3" style="color: #374151;">{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}</td>
                <td class="px-4 py-3" style="color: #374151;">
                    @if($loan->tanggal_kembali_target)
                        {{ \Carbon\Carbon::parse($loan->tanggal_kembali_target)->format('d M Y') }}
                    @else
                        <span class="text-gray-400 italic">-</span>
                    @endif
                </td>
                <td class="px-4 py-3">
                    @if($loan->status === 'dipinjam')
                        <span class="px-2 py-1 rounded text-sm font-semibold bg-green-100 text-green-800">
                            Dipinjam
                        </span>
                    @else
                        <span class="px-2 py-1 rounded text-sm font-semibold bg-gray-100 text-gray-800">
                            Sudah Dikembalikan
                        </span>
                    @endif
                </td>
            </tr>
                @endif
            @endforeach
            @if(empty($loans->filter(function($loan) { return $loan->status === 'dipinjam' || $loan->status === 'sudah dikembalikan'; })))
            <tr>
                <td colspan="6" class="px-4 py-8 text-center" style="color: #6B7280;">
                    <div class="mb-4">
                        <svg class="w-16 h-16 mx-auto" style="color: #D1D5DB;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <p class="text-lg font-semibold mb-2">Tidak ada data peminjaman</p>
                    <p class="text-sm">Belum ada transaksi peminjaman buku</p>
                </td>
            </tr>
            @endif
        </tbody>
    </table>
</div>
@endsection
