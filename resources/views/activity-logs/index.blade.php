@extends('layouts.admin')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-3xl font-bold" style="color: #374151;">📋 Log Aktivitas</h1>
    <div class="px-4 py-2 rounded-lg" style="background-color: #D1FAE5; color: #065f46;">
        <span class="text-sm font-semibold">Total: {{ $logs->count() }} Log</span>
    </div>
</div>

<div class="rounded-lg shadow-lg overflow-hidden" style="background-color: white;">
    <table class="w-full">
        <thead style="background-color: #065f46;">
            <tr>
                <th class="px-4 py-3 text-left text-white font-semibold">No</th>
                <th class="px-4 py-3 text-left text-white font-semibold">User</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Aksi</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Keterangan</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $index => $log)
            <tr class="border-b transition hover:opacity-90" style="background-color: #FFF7E6; border-color: #E5E7EB;">
                <td class="px-4 py-3" style="color: #374151;">
                    <span class="font-mono text-sm font-semibold" style="color: #065f46;">{{ $index + 1 }}</span>
                </td>
                <td class="px-4 py-3 font-semibold" style="color: #374151;">{{ $log->user->name ?? 'User Dihapus' }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {{ $log->action }}
                    </span>
                </td>
                <td class="px-4 py-3" style="color: #374151;">{{ $log->description ?? '-' }}</td>
                <td class="px-4 py-3" style="color: #374151;">
                    <div class="text-sm">
                        <div>{{ $log->created_at->format('d M Y') }}</div>
                        <div class="text-xs text-gray-500">{{ $log->created_at->format('H:i') }} WIB</div>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-8 text-center" style="color: #6B7280;">
                    <div class="mb-4">
                        <svg class="w-16 h-16 mx-auto" style="color: #D1D5DB;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <p class="text-lg font-semibold mb-2">Tidak ada log aktivitas</p>
                    <p class="text-sm">Belum ada aktivitas yang tercatat dalam sistem</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection