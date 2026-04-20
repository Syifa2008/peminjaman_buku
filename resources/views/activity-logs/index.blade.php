@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-black tracking-tight" style="color: #064E3B;">Log Aktivitas</h1>
            <p class="text-sm font-medium text-emerald-600">Catatan riwayat aksi seluruh pengguna sistem</p>
        </div>
        <div class="bg-emerald-100 px-4 py-2 rounded-2xl">
            <span class="text-xs font-black text-emerald-700 uppercase tracking-widest">
                Total: {{ $logs->count() }} Log
            </span>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-emerald-50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr style="background-color: #ECFDF5;">
                        <th class="px-6 py-4 text-xs font-black uppercase tracking-widest" style="color: #064E3B;">No</th>
                        <th class="px-6 py-4 text-xs font-black uppercase tracking-widest" style="color: #064E3B;">User</th>
                        <th class="px-6 py-4 text-xs font-black uppercase tracking-widest" style="color: #064E3B;">Aksi</th>
                        <th class="px-6 py-4 text-xs font-black uppercase tracking-widest" style="color: #064E3B;">Keterangan</th>
                        <th class="px-6 py-4 text-xs font-black uppercase tracking-widest" style="color: #064E3B;">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-50">
                    @forelse($logs as $index => $log)
                    <tr class="hover:bg-emerald-50/30 transition-colors">
                        
                        <!-- No -->
                        <td class="px-6 py-4 text-sm font-bold text-gray-400">
                            {{ $index + 1 }}
                        </td>

                        <!-- USER (SUDAH TANPA HURUF DEPAN) -->
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <span class="text-sm font-bold text-gray-800">
                                    {{ $log->user->name ?? 'User Dihapus' }}
                                </span>
                            </div>
                        </td>

                        <!-- AKSI -->
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-black uppercase tracking-tighter" 
                                  style="background-color: #D1FAE5; color: #065F46;">
                                {{ $log->action }}
                            </span>
                        </td>

                        <!-- KETERANGAN -->
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-600 font-medium leading-relaxed max-w-xs truncate">
                                {{ $log->description ?? '-' }}
                            </p>
                        </td>

                        <!-- WAKTU -->
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-gray-700">
                                    {{ $log->created_at->format('d M Y') }}
                                </span>
                                <span class="text-[10px] font-black text-gray-400 uppercase">
                                    {{ $log->created_at->format('H:i') }} WIB
                                </span>
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-4xl mb-2">📜</span>
                                <p class="text-sm font-bold text-gray-400">
                                    Belum ada riwayat aktivitas yang tercatat
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection