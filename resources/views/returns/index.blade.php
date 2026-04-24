@extends('layouts.admin')

@section('content')
<!-- Elegant Header -->
<div class="mb-8 rounded-2xl shadow-xl p-8" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold text-gray-800 mb-2">📦 Pengembalian Buku</h1>
            <p class="text-gray-600 text-lg">Kelola pengembalian buku yang dipinjam oleh siswa</p>
        </div>
        <div class="bg-amber-50 rounded-xl p-4 border border-amber-200">
            <div class="text-center">
                <div class="text-2xl font-bold text-amber-600">{{ $loans->count() }}</div>
                <div class="text-sm text-gray-600">Menunggu Konfirmasi</div>
            </div>
        </div>
    </div>
</div>

<!-- Success Message -->
@if(session('success'))
<div class="mb-6 p-4 rounded-lg border-l-4 bg-green-50 border-green-500">
    <div class="flex">
        <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
        </div>
        <div class="ml-3">
            <p class="text-sm font-medium text-green-800">
                {{ session('success') }}
            </p>
        </div>
    </div>
</div>
@endif

<!-- Error Message -->
@if(session('error'))
<div class="mb-6 p-4 rounded-lg border-l-4 bg-red-50 border-red-500">
    <div class="flex">
        <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
            </svg>
        </div>
        <div class="ml-3">
            <p class="text-sm font-medium text-red-800">
                {{ session('error') }}
            </p>
        </div>
    </div>
</div>
@endif

<!-- Elegant Returns Table -->
<div class="rounded-2xl shadow-xl overflow-hidden" style="background-color: #FFFFFF; border: 1px solid #E2E8F0;">
    <div class="bg-gradient-to-r from-amber-50 to-orange-50 px-6 py-4 border-b border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 flex items-center">
            <span class="bg-amber-100 text-amber-600 rounded-lg p-2 mr-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </span>
            Daftar Pengembalian
        </h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">No</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Nama Peminjam</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Buku</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Jumlah</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tanggal Pinjam</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tanggal Kembali</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Status</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($loans as $loan)
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                    <td class="px-6 py-4">
                        <span class="font-semibold text-gray-900">{{ $loop->iteration }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-semibold text-gray-900">{{ $loan->user->name ?? '-' }}</div>
                        <div class="text-sm text-gray-500">{{ $loan->user->email ?? '-' }}</div>
                    </td>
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
                        @if($loan->status === 'menunggu_pengembalian')
                            <span class="px-3 py-1 rounded-lg text-sm font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                Menunggu Pengembalian
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-lg text-sm font-medium bg-gray-50 text-gray-700 border border-gray-200">
                                {{ ucfirst($loan->status) }}
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($loan->status === 'menunggu_pengembalian')
                            <button onclick="confirmReturn({{ $loan->id }}, '{{ addslashes($loan->user->name ?? 'Peminjam') }}', '{{ addslashes($loan->book->judul ?? 'Buku') }}')" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300 hover:shadow-lg hover:scale-105" style="background-color: #3B82F6; color: white;">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Konfirmasi
                            </button>
                        @else
                            <span class="px-3 py-1 rounded-lg text-sm font-medium bg-gray-100 text-gray-500">
                                -
                            </span>
                        @endif
                    </td>
                </tr>
        @empty
        <tr>
            <td colspan="8" class="px-6 py-12 text-center">
                <div class="bg-gray-100 rounded-full w-20 h-20 mx-auto mb-4 flex items-center justify-center">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">Tidak Ada Pengembalian</h3>
                <p class="text-gray-500">Tidak ada peminjaman yang menunggu konfirmasi pengembalian</p>
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
</div>
<!-- Elegant Konfirmasi Pengembalian Modal -->
<div id="confirmReturnModal" style="display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(4px); align-items: center; justify-content: center; z-index: 50;">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden transform transition-all">
        <!-- Modal Header -->
        <div class="bg-emerald-50 px-6 py-4 border-b border-emerald-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="bg-emerald-100 rounded-lg p-2">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Konfirmasi Pengembalian</h3>
                </div>
                <button onclick="closeConfirmReturnModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Modal Body -->
        <div class="px-6 py-6">
            <div class="bg-emerald-50 rounded-lg p-4 mb-6 border border-emerald-200">
                <div class="flex items-start space-x-3">
                    <div class="bg-emerald-100 rounded-full p-2 mt-1">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-800 font-medium mb-1">Konfirmasi Pengembalian</p>
                        <p class="text-gray-600 text-sm">
                            Konfirmasi pengembalian buku <strong id="confirmBookTitle" class="text-emerald-600"></strong> dari <strong id="confirmUserName" class="text-emerald-600"></strong>?
                        </p>
                        <p class="text-gray-500 text-xs mt-2">Pilih kondisi buku untuk melanjutkan konfirmasi.</p>
                    </div>
                </div>
            </div>
            
            <form id="confirmReturnForm" method="POST">
                @csrf
                <input type="hidden" id="loanId" name="loan_id">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kondisi Buku</label>
                    <select id="kondisiBuku" name="kondisi_buku" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="baik">Baik</option>
                        <option value="rusak">Rusak</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (opsional)</label>
                    <textarea id="catatan" name="catatan" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                </div>
                
                <div class="flex space-x-3">
                    <button type="button" onclick="closeConfirmReturnModal()" 
                            class="flex-1 bg-gray-100 text-gray-700 px-4 py-3 rounded-lg font-semibold hover:bg-gray-200 transition-colors duration-200">
                        <span class="flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Batal
                        </span>
                    </button>
                    <button type="submit" 
                            class="flex-1 bg-emerald-500 text-white px-4 py-3 rounded-lg font-semibold hover:bg-emerald-600 transition-colors duration-200 shadow-md hover:shadow-lg">
                        <span class="flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Konfirmasi
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from { 
        opacity: 0;
        transform: translateY(20px) scale(0.95);
    }
    to { 
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

#confirmReturnModal button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 8px -1px rgba(0, 0, 0, 0.15);
}

#confirmReturnModal button[type="submit"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 12px -1px rgba(16, 185, 129, 0.4);
}
</style>

<script>
// Konfirmasi Pengembalian Modal
function confirmReturn(id, userName, bookTitle) {
    console.log('Opening confirm modal for loan ID:', id);
    console.log('User:', userName);
    console.log('Book:', bookTitle);
    
    // Set data
    document.getElementById('confirmBookTitle').textContent = bookTitle;
    document.getElementById('confirmUserName').textContent = userName;
    
    // Reset dropdown
    document.getElementById('kondisiBuku').value = '';
    
    // Set form action and loan ID
    document.getElementById('loanId').value = id;
    const confirmUrl = `/returns/${id}`;
    document.getElementById('confirmReturnForm').action = confirmUrl;
    console.log('Confirm URL:', confirmUrl);
    
    // Show modal
    document.getElementById('confirmReturnModal').style.display = 'flex';
}

function closeConfirmReturnModal() {
    console.log('Closing confirm modal');
    document.getElementById('confirmReturnModal').style.display = 'none';
}

// Handle form submission
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('confirmReturnForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const kondisiBuku = document.getElementById('kondisiBuku').value;
            
            if (!kondisiBuku) {
                e.preventDefault();
                alert('Silakan pilih kondisi buku terlebih dahulu!');
                return;
            }
            
            // Add hidden input for kondisi buku
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'kondisi_buku';
            hiddenInput.value = kondisiBuku;
            form.appendChild(hiddenInput);
            
            console.log('Submitting with kondisi_buku:', kondisiBuku);
        });
    }
});

// Close modal when clicking outside
document.getElementById('confirmReturnModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeConfirmReturnModal();
    }
});
</script>

@if(session('success'))
    <div class="mt-4 p-3 bg-green-100 border border-green-300 text-green-800 rounded font-semibold">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mt-4 p-3 bg-red-100 border border-red-300 text-red-800 rounded font-semibold">
        {{ session('error') }}
    </div>
@endif
@endsection