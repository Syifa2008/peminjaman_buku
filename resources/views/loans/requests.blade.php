@extends('layouts.admin')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-3xl font-bold" style="color: #374151;">✅ Setujui Permintaan</h1>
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
                <th class="px-4 py-3 text-left text-white font-semibold">No</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Nama Peminjam</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Buku</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Jumlah</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Tanggal Pinjam</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Status</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($loanRequests as $index => $loan)
            <tr class="border-b transition hover:opacity-90" style="background-color: #FFF7E6; border-color: #E5E7EB;">
                <td class="px-4 py-3" style="color: #374151;">
                    <span class="font-mono text-sm font-semibold" style="color: #065f46;">{{ $index + 1 }}</span>
                </td>
                <td class="px-4 py-3">
                    <div class="font-semibold" style="color: #374151;">{{ $loan->user->name ?? '-' }}</div>
                    <div class="text-sm" style="color: #6B7280;">{{ $loan->user->email ?? '-' }}</div>
                </td>
                <td class="px-4 py-3">
                    <div class="font-semibold" style="color: #374151;">{{ $loan->book->judul ?? '-' }}</div>
                    <div class="text-sm" style="color: #6B7280;">{{ $loan->book->penulis ?? '-' }}</div>
                </td>
                <td class="px-4 py-3" style="color: #374151;">
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {{ $loan->jumlah }}
                    </span>
                </td>
                <td class="px-4 py-3" style="color: #374151;">{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded text-sm font-semibold bg-yellow-100 text-yellow-800">
                        Menunggu Persetujuan
                    </span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-2">
                        <button onclick="openApproveModal({{ $loan->id }}, '{{ addslashes($loan->book->judul ?? 'Buku tidak ditemukan') }}', '{{ addslashes($loan->user->name) }}')" 
                                class="inline-flex items-center px-3 py-2 rounded-lg text-xs font-medium text-white bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Setujui
                        </button>
                        <button onclick="rejectRequest({{ $loan->id }})" 
                                class="inline-flex items-center px-3 py-2 rounded-lg text-xs font-medium text-white bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Tolak
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
            @if($loanRequests->isEmpty())
            <tr>
                <td colspan="7" class="px-4 py-8 text-center" style="color: #6B7280;">
                    <div class="mb-4">
                        <svg class="w-16 h-16 mx-auto" style="color: #D1D5DB;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <p class="text-lg font-semibold mb-2">Tidak ada permintaan peminjaman</p>
                    <p class="text-sm">Belum ada permintaan peminjaman yang perlu disetujui</p>
                </td>
            </tr>
            @endif
        </tbody>
    </table>
</div>

<!-- Approve Modal -->
<div id="approveModal" style="display: none; position: fixed; inset: 0; background-color: rgba(0, 0, 0, 0.5); align-items: center; justify-content: center; z-index: 50;">
    <div class="rounded-lg shadow-xl p-6 max-w-md mx-4 bg-white">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-900">✅ Setujui Peminjaman</h2>
            <button onclick="closeApproveModal()" class="text-gray-400 hover:text-gray-600 cursor-pointer text-2xl leading-none">×</button>
        </div>
        <p class="text-gray-600 mb-6">Setujui peminjaman buku <strong id="approveBookTitle" class="text-gray-900"></strong> oleh <strong id="approveUserName" class="text-gray-900"></strong>?</p>
        <form id="approveForm" method="POST">
            @csrf
            @method('PATCH')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Durasi Peminjaman (hari)</label>
                <input type="number" name="durasi_hari" min="1" max="90" value="7" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1">Maksimal 90 hari (1-90 hari)</p>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg text-sm font-medium text-white bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105">
                    ✅ Setujui
                </button>
                <button type="button" onclick="closeApproveModal()" class="flex-1 px-4 py-2 rounded-lg text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 transition-all duration-200">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Approve Modal
    function openApproveModal(id, bookTitle, userName) {
        console.log('Opening approve modal for loan ID:', id);
        console.log('Book:', bookTitle, 'User:', userName);
        
        document.getElementById('approveBookTitle').textContent = bookTitle;
        document.getElementById('approveUserName').textContent = userName;
        
        const approveUrl = `{{ route('loans.approve-request', ':id') }}`.replace(':id', id);
        document.getElementById('approveForm').action = approveUrl;
        console.log('Approve URL:', approveUrl);
        
        document.getElementById('approveModal').style.display = 'flex';
    }

    function closeApproveModal() {
        console.log('Closing approve modal');
        document.getElementById('approveModal').style.display = 'none';
    }

    // Reject Request
    function rejectRequest(id) {
        console.log('Rejecting loan ID:', id);
        if (confirm('Apakah Anda yakin ingin menolak peminjaman ini?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            const rejectUrl = `{{ route('loans.reject-request', ':id') }}`.replace(':id', id);
            form.action = rejectUrl;
            form.innerHTML = '<input type="hidden" name="_token" value="{{ csrf_token() }}">';
            console.log('Reject URL:', rejectUrl);
            document.body.appendChild(form);
            form.submit();
        }
    }

    // Handle form submission with proper form submission
    document.addEventListener('DOMContentLoaded', function() {
        // Handle approve form submission
        const approveForm = document.getElementById('approveForm');
        if (approveForm) {
            approveForm.addEventListener('submit', function(e) {
                console.log('Approve form submitting to:', this.action);
                console.log('Form data:', new FormData(this));
                
                // Let the form submit normally
                // No need to prevent default
            });
        }
    });

    // Close modal when clicking outside
    document.getElementById('approveModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeApproveModal();
        }
    });
</script>
@endsection
