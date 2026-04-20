@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header Welcome Section -->
    <div class="mb-8 rounded-3xl p-8 shadow-sm" style="background-color: #E6F4EA; border: 1px solid #A7F3D0;">
        <h1 class="text-4xl font-black tracking-tight" style="color: #064E3B;">Halo, {{ auth()->user()->name }}! 👋</h1>
        <p class="mt-2 text-lg font-medium" style="color: #059669;">Overviewwwww</p>
    </div>

    <!-- Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Card: Total Alat -->
        <div class="rounded-2xl shadow-sm p-6 transform hover:scale-105 transition duration-300" style="background: white; border-bottom: 4px solid #059669;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-black uppercase tracking-widest" style="color: #059669;">Total Alat</p>
                    <p class="text-3xl font-black mt-2" style="color: #064E3B;">{{ \App\Models\Tool::count() }}</p>
                </div>
                <div class="text-4xl bg-emerald-50 p-3 rounded-xl">📦</div>
            </div>
        </div>

        <!-- Card: Total Peminjaman -->
        <div class="rounded-2xl shadow-sm p-6 transform hover:scale-105 transition duration-300" style="background: white; border-bottom: 4px solid #10B981;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-black uppercase tracking-widest" style="color: #047857;">Total Peminjaman</p>
                    <p class="text-3xl font-black mt-2" style="color: #064E3B;">{{ \App\Models\Loan::count() }}</p>
                </div>
                <div class="text-4xl bg-emerald-50 p-3 rounded-xl">📊</div>
            </div>
        </div>

        <!-- Card: Alat Dipinjam -->
        <div class="rounded-2xl shadow-sm p-6 transform hover:scale-105 transition duration-300" style="background: white; border-bottom: 4px solid #F59E0B;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-black uppercase tracking-widest" style="color: #B45309;">Alat Dipinjam</p>
                    <p class="text-3xl font-black mt-2" style="color: #064E3B;">
                        {{ \App\Models\Loan::whereNull('tanggal_kembali')->count() }}
                    </p>
                </div>
                <div class="text-4xl bg-amber-50 p-3 rounded-xl">👁️</div>
            </div>
        </div>

        <!-- Card: Total Pengguna -->
        <div class="rounded-2xl shadow-sm p-6 transform hover:scale-105 transition duration-300" style="background: white; border-bottom: 4px solid #064E3B;">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-black uppercase tracking-widest" style="color: #064E3B;">Total Pengguna</p>
                    <p class="text-3xl font-black mt-2" style="color: #064E3B;">{{ \App\Models\User::count() }}</p>
                </div>
                <div class="text-4xl bg-emerald-50 p-3 rounded-xl">👥</div>
            </div>
        </div>
    </div>

    <!-- Bottom Two Columns -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Loans Section -->
        <div class="rounded-3xl shadow-sm p-6 bg-white border border-emerald-50">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-black" style="color: #064E3B;">Peminjaman Terbaru</h2>
                <span class="px-3 py-1 text-xs font-black rounded-full" style="background-color: #ECFDF5; color: #059669;">
                    {{ \App\Models\Loan::count() }} TOTAL
                </span>
            </div>
            
            <div class="space-y-4">
                @php
                    $loans = \App\Models\Loan::with(['user', 'tool'])->latest()->take(5)->get();
                @endphp
                
                @forelse($loans as $loan)
                <div class="flex items-center p-4 rounded-2xl border border-emerald-50 hover:bg-emerald-50/30 transition-colors">
                    <div class="flex-shrink-0 mr-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-emerald-100 text-emerald-600">
                            📋
                        </div>
                    </div>
                    <div class="flex-grow">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-bold text-gray-800">{{ $loan->user->name ?? 'User' }}</p>
                                <p class="text-sm font-medium text-emerald-600">{{ $loan->tool->nama_alat ?? 'Alat' }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] font-black px-2 py-1 rounded-full uppercase tracking-tighter" 
                                     style="background-color: {{ $loan->tanggal_kembali ? '#D1FAE5' : '#FEF3C7' }}; 
                                            color: {{ $loan->tanggal_kembali ? '#065F46' : '#92400E' }};">
                                    {{ $loan->tanggal_kembali ? 'Kembali' : 'Dipinjam' }}
                                </span>
                                <p class="text-[10px] font-bold mt-1 text-gray-400 uppercase">
                                    {{ \Carbon\Carbon::parse($loan->created_at)->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <p class="text-sm font-bold text-gray-400">Belum ada aktivitas peminjaman</p>
                </div>
                @endforelse
                
                @if($loans->count() > 0)
                <div class="pt-4 mt-2">
                    <a href="{{ route('loans.index') }}" class="w-full py-3 rounded-xl text-sm font-black flex items-center justify-center transition-all hover:bg-emerald-50" style="color: #059669; border: 2px dashed #D1FAE5;">
                        LIHAT SEMUA PEMINJAMAN
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Tool Stock Section -->
        <div class="rounded-3xl shadow-sm p-6 bg-white border border-emerald-50">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-black" style="color: #064E3B;">Stok Alat</h2>
                <span class="px-3 py-1 text-xs font-black rounded-full" style="background-color: #ECFDF5; color: #059669;">
                    TERSEDIA
                </span>
            </div>
            
            <div class="space-y-4">
                @php
                    $tools = \App\Models\Tool::where('stok', '>', 0)->orderBy('stok', 'desc')->take(5)->get();
                @endphp
                
                @forelse($tools as $tool)
                <div class="flex items-center p-4 rounded-2xl border border-emerald-50 hover:bg-emerald-50/30 transition-colors">
                    <div class="flex-shrink-0 mr-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-emerald-100 text-emerald-600">
                            🔧
                        </div>
                    </div>
                    <div class="flex-grow">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-bold text-gray-800">{{ $tool->nama_alat }}</p>
                                <p class="text-[10px] font-black text-emerald-500 uppercase tracking-widest">{{ $tool->merk ?? 'Tanpa Merk' }}</p>
                            </div>
                            <div class="text-right">
                                <div class="px-3 py-1 rounded-lg bg-emerald-50 border border-emerald-100">
                                    <span class="text-sm font-black text-emerald-700">{{ $tool->stok }}</span>
                                    <span class="text-[10px] font-bold text-emerald-400 uppercase ml-1">Unit</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <p class="text-sm font-bold text-gray-400">Tidak ada alat tersedia</p>
                </div>
                @endforelse
                
                @if($tools->count() > 0)
                <div class="pt-4 mt-2">
                    <a href="{{ route('tools.index') }}" class="w-full py-3 rounded-xl text-sm font-black flex items-center justify-center transition-all hover:bg-emerald-50" style="color: #059669; border: 2px dashed #D1FAE5;">
                        LIHAT SEMUA ALAT
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection