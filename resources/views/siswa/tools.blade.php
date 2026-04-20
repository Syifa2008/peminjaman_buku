@extends('layouts.siswa')

@section('content')

<!-- Header - Hijau Tua seperti Petugas -->
<div class="mb-8 rounded-lg p-8 shadow-lg" style="background-color: #CDEDEA;">
    <h1 class="text-4xl font-bold drop-shadow-md" style="color: #374151;">
        📦 Daftar Alat
    </h1>
    <p class="mt-2 drop-shadow-sm" style="color: #374151;">
        Lihat daftar alat yang tersedia untuk dipinjam
    </p>
</div>

<!-- Tools List -->
<div class="rounded-lg shadow-lg overflow-hidden" style="background-color: #DCEBFA;">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead style="background-color: #CDEDEA;">
                <tr>
                    <th class="px-4 py-3 text-left" style="color: #374151;">Kode</th>
                    <th class="px-4 py-3 text-left" style="color: #374151;">Nama Alat</th>
                    <th class="px-4 py-3 text-left" style="color: #374151;">Merk</th>
                    <th class="px-4 py-3 text-left" style="color: #374151;">Lokasi</th>
                    <th class="px-4 py-3 text-left" style="color: #374151;">Kondisi</th>
                    <th class="px-4 py-3 text-left" style="color: #374151;">Jurusan</th>
                    <th class="px-4 py-3 text-center" style="color: #374151;">Stok</th>
                    <th class="px-4 py-3 text-center" style="color: #374151;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tools as $tool)
                <tr class="border-b transition hover:opacity-90" style="background-color: #FFF7E6; border-color: #E5E7EB;">
                    <td class="px-4 py-3" style="color: #374151;">
                        <span class="font-mono text-sm">{{ $tool->kode_alat }}</span>
                    </td>
                    <td class="px-4 py-3 font-semibold" style="color: #374151;">
                        {{ $tool->nama_alat }}
                    </td>
                    <td class="px-4 py-3" style="color: #6B7280;">
                        {{ $tool->merk }}
                    </td>
                    <td class="px-4 py-3" style="color: #6B7280;">
                        {{ $tool->lokasi }}
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $kondisiColor = match($tool->kondisi) {
                                'Baik' => '#D1FAE5',
                                'Rusak Ringan' => '#FEF3C7',
                                'Rusak Berat' => '#FEE2E2',
                                default => '#F3F4F6'
                            };
                            $kondisiTextColor = match($tool->kondisi) {
                                'Baik' => '#065F46',
                                'Rusak Ringan' => '#92400E',
                                'Rusak Berat' => '#DC2626',
                                default => '#374151'
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-full text-sm font-semibold inline-block" 
                              style="background-color: {{ $kondisiColor }}; color: {{ $kondisiTextColor }};">
                            {{ $tool->kondisi }}
                        </span>
                    </td>
                    <td class="px-4 py-3" style="color: #6B7280;">
                        {{ $tool->jurusan }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-3 py-1 rounded-full font-semibold text-sm inline-block" 
                              style="background-color: {{ $tool->stok > 0 ? '#CDEDEA' : '#FEE2E2' }}; color: #374151;">
                            {{ $tool->stok }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($tool->stok > 0)
                        <a href="{{ route('siswa.loans.create', ['tool_id' => $tool->id]) }}" 
                           class="inline-block px-4 py-1.5 rounded-lg text-sm font-semibold transition hover:shadow-md"
                           style="background-color: #CDEDEA; color: #374151;">
                            📝 Pinjam
                        </a>
                        @else
                        <span class="inline-block px-4 py-1.5 rounded-lg text-sm font-semibold" 
                              style="background-color: #FEE2E2; color: #9CA3AF; cursor: not-allowed;">
                            ⛔ Habis
                        </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-12" style="background-color: #FFF7E6;">
                        <div class="flex flex-col items-center justify-center">
                            <svg class="w-16 h-16 mb-4" style="color: #9CA3AF;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <p class="text-lg font-semibold" style="color: #374151;">Tidak ada alat tersedia</p>
                            <p class="text-sm mt-1" style="color: #6B7280;">Silakan cek kembali nanti</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection