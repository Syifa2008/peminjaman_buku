@extends('layouts.petugas')

@section('content')
<h1 class="text-3xl font-bold mb-6" style="color: #374151;">? Daftar Buku</h1>

<div class="overflow-x-auto rounded shadow" style="background-color: #FFF7E6;">
    <table class="w-full border">
        <thead style="background-color: #DCEBFA;">
            <tr>
                <th class="px-4 py-2" style="color: #374151;">No</th>
                <th class="px-4 py-2" style="color: #374151;">Judul Buku</th>
                <th class="px-4 py-2" style="color: #374151;">Penulis</th>
                <th class="px-4 py-2" style="color: #374151;">Kategori</th>
                <th class="px-4 py-2" style="color: #374151;">Total Buku</th>
                <th class="px-4 py-2" style="color: #374151;">Dipinjam</th>
                <th class="px-4 py-2" style="color: #374151;">Stok Tersedia</th>
                <th class="px-4 py-2" style="color: #374151;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $index => $book)

            @php
                $dipinjam = $book->peminjaman
                    ->where('status', 'approved')
                    ->sum('jumlah');

                $tersedia = $book->stok - $dipinjam;
            @endphp

            <tr class="border-b text-center" style="background-color: #FFF7E6;">
                <td class="px-4 py-2">{{ $index + 1 }}</td>

                <td class="px-4 py-2 font-medium text-gray-900">
                    {{ $book->judul ?? '-' }}
                </td>

                <td class="px-4 py-2 text-gray-700">
                    {{ $book->penulis ?? '-' }}
                </td>

                <td class="px-4 py-2">
                    <span class="px-2 py-1 rounded-lg text-sm font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ $book->category->nama_kategori ?? '-' }}
                    </span>
                </td>

                <!-- TOTAL BUKU -->
                <td class="px-4 py-2">
                    <span class="px-2 py-1 rounded font-semibold text-sm" style="background-color: #DCEBFA; color: #1D4ED8;">
                        {{ $book->stok }} unit
                    </span>
                </td>

                <!-- DIPINJAM -->
                <td class="px-4 py-2">
                    <span class="px-2 py-1 rounded font-semibold text-sm" style="background-color: #FEF3C7; color: #92400E;">
                        {{ $dipinjam }} unit
                    </span>
                </td>

                <!-- STOK TERSEDIA -->
                <td class="px-4 py-2">
                    @if($tersedia > 0)
                        <span class="px-2 py-1 rounded font-semibold text-sm" style="background-color: #DCFCE7; color: #166534;">
                            {{ $tersedia }} unit
                        </span>
                    @else
                        <span class="px-2 py-1 rounded font-semibold text-sm" style="background-color: #FEE2E2; color: #991B1B;">
                            0 unit
                        </span>
                    @endif
                </td>

                <!-- STATUS -->
                <td class="px-4 py-2">
                    @if($tersedia > 0)
                        <span class="px-2 py-1 rounded font-semibold text-sm" style="background-color: #CDEDEA; color: #374151;">
                            Tersedia
                        </span>
                    @else
                        <span class="px-2 py-1 rounded font-semibold text-sm" style="background-color: #FCA5A5; color: #7F1D1D;">
                            Tidak Tersedia
                        </span>
                    @endif
                </td>
            </tr>

            @empty
            <tr class="border-b">
                <td colspan="8" class="px-4 py-2 text-center" style="color: #6B7280;">
                    Tidak ada data buku
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Summary -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-8">

    <!-- TOTAL JENIS BUKU -->
    <div class="rounded-lg shadow-lg p-6" style="background-color: #DCEBFA;">
        <p class="text-sm font-semibold" style="color: #374151;">Total Jenis Buku</p>
        <p class="text-3xl font-bold mt-2" style="color: #3B82F6;">
            {{ $books->count() }}
        </p>
    </div>
    
    <!-- TOTAL BUKU -->
    <div class="rounded-lg shadow-lg p-6" style="background-color: #DCFCE7;">
        <p class="text-sm font-semibold" style="color: #374151;">Total Buku</p>
        <p class="text-3xl font-bold mt-2" style="color: #059669;">
            {{ $books->sum('stok') }} unit
        </p>
    </div>

    <!-- TOTAL DIPINJAM -->
    <div class="rounded-lg shadow-lg p-6" style="background-color: #FEF3C7;">
        <p class="text-sm font-semibold" style="color: #374151;">Total Dipinjam</p>
        <p class="text-3xl font-bold mt-2" style="color: #92400E;">
            {{ $books->sum(function($book){
                return $book->peminjaman->where('status','approved')->sum('jumlah');
            }) }}
        </p>
    </div>

    <!-- TOTAL TERSEDIA -->
    <div class="rounded-lg shadow-lg p-6" style="background-color: #CDEDEA;">
        <p class="text-sm font-semibold" style="color: #374151;">Total Tersedia</p>
        <p class="text-3xl font-bold mt-2" style="color: #0F766E;">
            {{ $books->sum(function($book){
                return $book->stok - $book->peminjaman->where('status','approved')->sum('jumlah');
            }) }} unit
        </p>
    </div>

</div>
@endsection
