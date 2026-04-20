@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6" style="color: #374151;">Data Pengembalian Alat</h1>

<div class="overflow-x-auto rounded shadow" style="background-color: #FFF7E6;">
<table class="w-full border">
    <thead style="background-color: #DCEBFA;">
        <tr>
            <th class="px-4 py-2" style="color: #374151;">No</th>
            <th class="px-4 py-2" style="color: #374151;">Nama Peminjam</th>
            <th class="px-4 py-2" style="color: #374151;">Alat</th>
            <th class="px-4 py-2" style="color: #374151;">Jumlah</th>
            <th class="px-4 py-2" style="color: #374151;">Tanggal Pinjam</th>
            <th class="px-4 py-2" style="color: #374151;">Status</th>
            <th class="px-4 py-2" style="color: #374151;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($loans as $loan)
        <tr class="border-b text-center">
            <td class="px-4 py-2">{{ $loop->iteration }}</td>
            <td class="px-4 py-2">{{ $loan->nama_peminjam }}</td>
            <td class="px-4 py-2">{{ $loan->tool->nama_alat }}</td>
            <td class="px-4 py-2">{{ $loan->jumlah }}</td>
            <td class="px-4 py-2">{{ $loan->tanggal_pinjam }}</td>
            <td class="px-4 py-2">
                @if($loan->status == 'approved')
                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded font-semibold">Sedang Dipinjam</span>
                @elseif($loan->status == 'returned')
                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded font-semibold">Sudah Dikembalikan</span>
                @else
                    <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded font-semibold">{{ ucfirst($loan->status) }}</span>
                @endif
            </td>
            <td class="px-4 py-2">
                @if($loan->status == 'approved')
                <button onclick="openReturnModal({{ $loan->id }}, '{{ $loan->nama_peminjam }}', '{{ $loan->tool->nama_alat }}')" 
                        class="px-2 py-1 rounded font-semibold" style="background-color: #3B82F6; color: #FFFFFF;">
                    Terima Kembali
                </button>
                @else
                <span class="text-gray-400">-</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="px-4 py-6 text-center italic" style="color: #374151;">
                Tidak ada peminjaman yang sedang berjalan
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

<!-- Return Modal -->
<div id="returnModal" style="display: none; position: fixed; inset: 0; background-color: rgba(0, 0, 0, 0.5); align-items: center; justify-content: center; z-index: 50;">
    <div style="border-radius: 0.5rem; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); padding: 1.5rem; max-width: 28rem; margin-left: 1rem; margin-right: 1rem; background-color: #DCEBFA; border: 4px solid #CDEDEA;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h2 style="font-size: 1.25rem; font-weight: bold; color: #374151;">Konfirmasi Penerimaan Kembali</h2>
            <button onclick="closeReturnModal()" style="color: #9CA3AF; cursor: pointer; font-size: 1.5rem;">×</button>
        </div>
        <p id="returnMessage" style="margin-bottom: 1.5rem; color: #374151;"></p>
        <div style="display: flex; gap: 0.75rem;">
            <form id="returnForm" method="POST" style="flex: 1;">
                @csrf
                <button type="submit" style="width: 100%; padding: 0.5rem; border-radius: 0.375rem; font-weight: 600; background-color: #3B82F6; color: #FFFFFF; cursor: pointer;">
                    Terima Kembali
                </button>
            </form>
            <button onclick="closeReturnModal()" style="flex: 1; padding: 0.5rem; border-radius: 0.375rem; font-weight: 600; background-color: #CDEDEA; color: #374151; cursor: pointer;">
                Batal
            </button>
        </div>
    </div>
</div>

<script>
function openReturnModal(id, peminjam, alat) {
    document.getElementById('returnMessage').textContent = `Terima kembali alat "${alat}" dari ${peminjam}?`;
    document.getElementById('returnForm').action = `/returns/${id}`;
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