@extends('layouts.siswa')

@section('content')

<!-- Simple Header -->
<div class="mb-8 rounded-lg shadow-lg" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
    <div class="p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">➕ Ajukan Pinjaman Buku</h1>
        <p class="text-gray-600">Isi form di bawah untuk meminjam buku yang Anda butuhkan</p>
    </div>
</div>

@if(session('error'))
    <div class="mb-4 p-4 rounded-lg border" style="background-color: #FEF2F2; border-color: #FCA5A5; color: #DC2626;">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-4 p-4 rounded-lg border" style="background-color: #FEF2F2; border-color: #FCA5A5;">
        <ul style="color: #DC2626;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="rounded-lg shadow-lg p-8 max-w-2xl" style="background-color: #F8FAFC; border: 1px solid #E2E8F0;">
    <form method="POST" action="{{ route('siswa.loans.store') }}" class="space-y-6">
        @csrf

        <div>
            <label class="block text-sm font-semibold mb-2" style="color: #475569;">Nama </label>
            <input type="text" 
                   value="{{ auth()->user()->name }}" 
                   disabled
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none"
                   style="background-color: #F1F5F9; color: #64748B;">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2" style="color: #475569;">Pilih Buku</label>
            <select name="book_id" required
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                    style="background-color: #FFFFFF; color: #475569;">
                <option value="">-- Pilih Buku --</option>
                @foreach($books as $book)
                    <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                        {{ $book->judul }} (Tersedia: {{ $book->stok_tersedia }})
                    </option>
                @endforeach
            </select>
            @error('book_id')
                <p style="color: #DC2626; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2" style="color: #475569;">Jumlah</label>
            <input type="number" 
                   name="jumlah" 
                   min="1" 
                   value="{{ old('jumlah', 1) }}" 
                   required
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                   style="background-color: #FFFFFF; color: #475569;">
            @error('jumlah')
                <p style="color: #DC2626; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2" style="color: #475569;">Tanggal Pinjam</label>
            <input type="date" 
                   name="tanggal_pinjam" 
                   value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" 
                   required
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                   style="background-color: #FFFFFF; color: #475569;">
            @error('tanggal_pinjam')
                <p style="color: #DC2626; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2" style="color: #475569;">Catatan (Opsional)</label>
            <textarea name="catatan" 
                      rows="4"
                      class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                      style="background-color: #FFFFFF; color: #475569;"
                      placeholder="Tulis catatan atau tujuan peminjaman...">{{ old('catatan') }}</textarea>
        </div>

        <div class="flex gap-3 pt-4">
            <button type="submit" 
                    class="flex-1 py-2 rounded font-semibold transition"
                    style="background-color: #3B82F6; color: #FFFFFF; border: 1px solid #2563EB;">
                ✓ Ajukan Pinjaman
            </button>
            <a href="{{ route('siswa.loans.index') }}" 
               class="flex-1 py-2 rounded font-semibold transition text-center"
               style="background-color: #E2E8F0; color: #475569; border: 1px solid #CBD5E1;">
                ✕ Batal
            </a>
        </div>
    </form>
</div>

@endsection
