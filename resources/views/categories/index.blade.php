@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6" style="color: #374151;">Data Kategori</h1>

<a href="{{ route('categories.create') }}" class="inline-block mb-4 px-4 py-2 rounded font-semibold" style="background-color: #CDEDEA; color: #374151;">
    + Tambah Kategori
</a>

<div class="overflow-x-auto rounded shadow" style="background-color: #FFF7E6;">
    <table class="w-full border">
        <thead style="background-color: #DCEBFA;">
            <tr>
                <th class="px-4 py-2" style="color: #374151;">No</th>
                <th class="px-4 py-2" style="color: #374151;">Nama Kategori</th>
                <th class="px-4 py-2" style="color: #374151;">Deskripsi</th>
                <th class="px-4 py-2" style="color: #374151;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
            <tr class="border-b text-center">
                <td class="px-4 py-2">{{ $loop->iteration }}</td>
                <td class="px-4 py-2">{{ $category->nama_kategori }}</td>
                <td class="px-4 py-2">{{ $category->deskripsi ?? '-' }}</td>
                <td class="px-4 py-2">
                    <a href="{{ route('categories.edit', $category->id) }}" 
                       class="px-2 py-1 rounded font-semibold" 
                       style="background-color: #FBBF24; color: #78350F; display: inline-block;">
                        Edit
                    </a>
                    <button onclick="openDeleteModal({{ $category->id }}, '{{ $category->nama_kategori }}')" 
                            class="px-2 py-1 rounded font-semibold" 
                            style="background-color: #EF4444; color: #FFFFFF; margin-left: 0.25rem;">
                        Hapus
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-4 py-6 text-center italic" style="color: #374151;">
                    Tidak ada data kategori.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Delete -->
<div id="deleteModal" style="display: none; position: fixed; inset: 0; background-color: rgba(0, 0, 0, 0.5); align-items: center; justify-content: center; z-index: 50;">
    <div style="border-radius: 0.5rem; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); padding: 1.5rem; max-width: 28rem; margin-left: 1rem; margin-right: 1rem; background-color: #DCEBFA; border: 4px solid #CDEDEA;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h2 style="font-size: 1.25rem; font-weight: bold; color: #374151;">Konfirmasi Hapus</h2>
            <button onclick="closeDeleteModal()" style="color: #9CA3AF; cursor: pointer; font-size: 1.5rem;">×</button>
        </div>
        <p style="margin-bottom: 1.5rem; color: #374151;">Hapus kategori <strong id="categoryName"></strong>?</p>
        <div style="display: flex; gap: 0.75rem;">
            <form id="deleteForm" method="POST" style="flex: 1;">
                @csrf
                @method('DELETE')
                <button type="submit" style="width: 100%; padding: 0.5rem; border-radius: 0.375rem; font-weight: 600; background-color: #EF4444; color: #FFFFFF; cursor: pointer;">
                    Hapus
                </button>
            </form>
            <button onclick="closeDeleteModal()" style="flex: 1; padding: 0.5rem; border-radius: 0.375rem; font-weight: 600; background-color: #CDEDEA; color: #374151; cursor: pointer;">
                Batal
            </button>
        </div>
    </div>
</div>

<script>
    function openDeleteModal(id, name) {
        document.getElementById('categoryName').textContent = name;
        document.getElementById('deleteForm').action = `/categories/${id}`;
        document.getElementById('deleteModal').style.display = 'flex';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }

    // Close modal when clicking outside
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>
@endsection