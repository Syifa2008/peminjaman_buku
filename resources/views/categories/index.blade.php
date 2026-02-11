@extends('layouts.admin')

@section('content')
<div class="flex items-center gap-2 mb-6 border-b-2 border-emerald-100 pb-4">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-emerald-700">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.659A2.25 2.25 0 0 0 9.568 3Z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
    </svg>
    <h1 class="text-2xl font-black tracking-tight" style="color: #064E3B;">Data Kategori</h1>
</div>

<a href="{{ route('categories.create') }}"
   class="inline-flex items-center gap-2 mb-6 px-5 py-2.5 rounded-lg font-bold text-white shadow-sm transition-all hover:bg-emerald-950"
   style="background-color: #064E3B;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
    </svg>
    Tambah Kategori
</a>

<div class="overflow-hidden rounded-xl shadow-md border border-emerald-100 bg-white">
    <table class="min-w-full">
        <thead style="background-color: #ECFDF5; border-bottom: 2px solid #A7F3D0;">
            <tr>
                <th class="px-6 py-4 text-center text-xs font-black uppercase tracking-widest" style="color: #064E3B;">No</th>
                <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-widest" style="color: #064E3B;">Nama Kategori</th>
                <th class="px-6 py-4 text-left text-xs font-black uppercase tracking-widest" style="color: #064E3B;">Deskripsi</th>
                <th class="px-6 py-4 text-center text-xs font-black uppercase tracking-widest" style="color: #064E3B;">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-emerald-50">
            @forelse ($categories as $category)
            <tr class="hover:bg-emerald-50/50 transition-colors">
                <td class="px-6 py-4 text-center font-bold text-gray-500">{{ $loop->iteration }}</td>
                <td class="px-6 py-4 text-left font-extrabold text-gray-800">{{ $category->nama_kategori }}</td>
                <td class="px-6 py-4 text-left text-sm text-gray-600 font-medium">{{ $category->deskripsi ?? '-' }}</td>
                <td class="px-6 py-4 text-center space-x-1">
                    <a href="{{ route('categories.edit', $category->id) }}" 
                       class="inline-block px-3 py-1.5 rounded-md font-bold text-[10px] uppercase border border-emerald-200 transition-colors hover:bg-emerald-200" 
                       style="background-color: #D1FAE5; color: #065F46;">
                        Edit
                    </a>
                    <button onclick="openDeleteModal({{ $category->id }}, '{{ $category->nama_kategori }}')" 
                            class="px-3 py-1.5 rounded-md font-bold text-[10px] uppercase text-white transition-opacity hover:opacity-80" 
                            style="background-color: #dc2626;">
                        Hapus
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-10 text-center font-bold italic text-gray-400">
                    Tidak ada data kategori.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div id="deleteModal" class="hidden fixed inset-0 bg-emerald-950/40 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl p-6 max-w-sm border border-emerald-100">
        <div class="text-center">
            <h2 class="text-lg font-black mb-2" style="color: #064E3B;">Konfirmasi Hapus</h2>
            <p id="deleteMessage" class="text-sm text-gray-600 mb-6">Yakin ingin menghapus data ini?</p>
            
            <form id="deleteForm" method="POST" class="flex gap-2 w-full">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" 
                        class="flex-1 px-4 py-2 rounded-lg font-bold text-sm bg-gray-100 text-gray-600">
                    Batal
                </button>
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg font-bold text-sm text-white" 
                        style="background-color: #dc2626;">
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function openDeleteModal(id, nama) {
    document.getElementById('deleteMessage').textContent = `Hapus kategori "${nama}"?`;
    document.getElementById('deleteForm').action = `/categories/${id}`;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}
</script>
@endsection