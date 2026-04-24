@extends('layouts.admin')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-3xl font-bold" style="color: #374151;">👥 Manajemen User</h1>
    <a href="{{ route('users.create') }}" class="px-4 py-2 rounded font-semibold" style="background-color: #CDEDEA; color: #374151;">
        + Tambah User
    </a>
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
                <th class="px-4 py-3 text-left text-white font-semibold">Nama</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Email</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Role</th>
                <th class="px-4 py-3 text-left text-white font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $index => $user)
            <tr class="border-b transition hover:opacity-90" style="background-color: #FFF7E6; border-color: #E5E7EB;">
                <td class="px-4 py-3" style="color: #374151;">
                    <span class="font-mono text-sm font-semibold" style="color: #065f46;">{{ $index + 1 }}</span>
                </td>
                <td class="px-4 py-3 font-semibold" style="color: #374151;">{{ $user->name }}</td>
                <td class="px-4 py-3" style="color: #374151;">{{ $user->email }}</td>
                <td class="px-4 py-3">
                    @if($user->role === 'admin')
                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                            Admin
                        </span>
                    @elseif($user->role === 'siswa')
                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Siswa
                        </span>
                    @else
                        <span class="px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            Petugas
                        </span>
                    @endif
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-2">
                        <a href="{{ route('users.edit', $user->id) }}" 
                           class="inline-flex items-center px-3 py-2 rounded-lg text-xs font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit
                        </a>
                        <button onclick="openDeleteModal({{ $user->id }}, '{{ $user->name }}')" 
                                class="inline-flex items-center px-3 py-2 rounded-lg text-xs font-medium text-white bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Hapus
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Delete -->
<div id="deleteModal" style="display: none; position: fixed; inset: 0; background-color: rgba(0, 0, 0, 0.5); align-items: center; justify-content: center; z-index: 50;">
    <div class="rounded-lg shadow-xl p-6 max-w-md mx-4 bg-white">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-900">Konfirmasi Hapus</h2>
            <button onclick="closeDeleteModal()" class="text-gray-400 hover:text-gray-600 cursor-pointer text-2xl leading-none">×</button>
        </div>
        <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menghapus user <strong id="userName" class="text-gray-900"></strong>?</p>
        <div class="flex gap-3">
            <form id="deleteForm" method="POST" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full px-4 py-2 rounded-lg text-sm font-medium text-white bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105">
                    Hapus
                </button>
            </form>
            <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2 rounded-lg text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 transition-all duration-200">
                Batal
            </button>
        </div>
    </div>
</div>

<script>
    function openDeleteModal(id, name) {
        document.getElementById('userName').textContent = name;
        document.getElementById('deleteForm').action = `/users/${id}`;
        document.getElementById('deleteModal').style.display = 'flex';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }

    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>

@endsection