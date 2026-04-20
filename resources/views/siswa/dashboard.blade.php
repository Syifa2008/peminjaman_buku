@extends('layouts.siswa')

@section('content')

<div class="mb-8 rounded-lg p-8 shadow-lg" style="background-color: #CDEDEA;">
    <h1 class="text-4xl font-bold drop-shadow-md" style="color: #374151;">Halo, {{ auth()->user()->name }}! 👋</h1>
    <p class="mt-2 drop-shadow-sm" style="color: #374151;">Selamat datang di SmartBC</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="rounded-lg shadow-lg p-6" style="background-color: #FFF1E6;">
        <p class="text-sm font-semibold" style="color: #374151;">📦 Peminjaman Aktif</p>
        <p class="text-3xl font-bold mt-2" style="color: #374151;">
            {{ \App\Models\Loan::where('user_id', auth()->id())->whereNull('tanggal_kembali')->count() }}
        </p>
    </div>

    <div class="rounded-lg shadow-lg p-6" style="background-color: #FFF1E6;">
        <p class="text-sm font-semibold" style="color: #374151;">📊 Total Peminjaman</p>
        <p class="text-3xl font-bold mt-2" style="color: #374151;">
            {{ \App\Models\Loan::where('user_id', auth()->id())->count() }}
        </p>
    </div>

    <div class="rounded-lg shadow-lg p-6" style="background-color: #FFF1E6;">
        <p class="text-sm font-semibold" style="color: #374151;">✅ Sudah Dikembalikan</p>
        <p class="text-3xl font-bold mt-2" style="color: #374151;">
            {{ \App\Models\Loan::where('user_id', auth()->id())->whereNotNull('tanggal_kembali')->count() }}
        </p>
    </div>

    @php
        $totalDendaMenungguVerifikasi = \App\Models\DendaPayment::whereHas('loan', function ($query) {
            $query->where('user_id', auth()->id());
        })->where('status', 'menunggu_verifikasi')->sum('sisa_denda');

        $totalDendaMenungguPembayaran = \App\Models\Loan::where('user_id', auth()->id())
            ->where('denda_status', 'menunggu_pembayaran')->sum('denda');

        $totalDenda = $totalDendaMenungguVerifikasi + $totalDendaMenungguPembayaran;
    @endphp
    <div class="rounded-lg shadow-lg p-6" style="background-color: #FFF1E6;">
        <p class="text-sm font-semibold" style="color: #374151;">💰 Total Denda</p>
        <p class="text-3xl font-bold mt-2 {{ $totalDenda > 0 ? 'text-red-600' : '' }}" style="color: {{ $totalDenda > 0 ? '' : '#374151' }}">
            Rp {{ number_format($totalDenda, 0, ',', '.') }}
        </p>
    </div>
</div>

<div class="grid grid-cols-1 gap-8">
    
    <div class="rounded-lg shadow-lg p-6" style="background-color: #DCEBFA;">
        <h2 class="text-2xl font-bold mb-4" style="color: #374151;">📋 Peminjaman Aktif</h2>
        @php
            $myLoans = \App\Models\Loan::where('user_id', auth()->id())
                ->whereNull('tanggal_kembali')->with('tool')->orderBy('tanggal_pinjam', 'desc')->get();
        @endphp

        @if($myLoans->count())
            <div class="overflow-x-auto rounded-lg">
                <table class="w-full border-collapse">
                    <thead style="background-color: #CDEDEA;">
                        <tr>
                            <th class="px-4 py-3 text-left" style="color: #374151;">Alat</th>
                            <th class="px-4 py-3 text-left" style="color: #374151;">Jumlah</th>
                            <th class="px-4 py-3 text-left" style="color: #374151;">Tanggal Pinjam</th>
                            <th class="px-4 py-3 text-left" style="color: #374151;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($myLoans as $loan)
                        <tr class="border-b" style="background-color: #FFF7E6;">
                            <td class="px-4 py-3" style="color: #374151;">{{ $loan->tool->nama_alat ?? '-' }}</td>
                            <td class="px-4 py-3" style="color: #374151;">{{ $loan->jumlah }}</td>
                            <td class="px-4 py-3 text-sm" style="color: #6B7280;">{{ $loan->tanggal_pinjam }}</td>
                            <td class="px-4 py-3">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-yellow-200 text-yellow-800 tracking-wider">Dipinjam</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center py-6" style="color: #374151;">Tidak ada peminjaman aktif.</p>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <div class="rounded-lg shadow-lg p-6" style="background-color: #DCEBFA;">
            <h2 class="text-2xl font-bold mb-4" style="color: #374151;">📚 Riwayat</h2>
            @php
                $historyLoans = \App\Models\Loan::where('user_id', auth()->id())
                    ->whereNotNull('tanggal_kembali')->with('tool')->orderBy('tanggal_kembali', 'desc')->limit(5)->get();
            @endphp
            @if($historyLoans->count())
                <div class="overflow-x-auto rounded-lg text-sm">
                    <table class="w-full">
                        <thead style="background-color: #CDEDEA;">
                            <tr>
                                <th class="px-4 py-2 text-left">Alat</th>
                                <th class="px-4 py-2 text-left">Kembali</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($historyLoans as $loan)
                            <tr class="border-b" style="background-color: #FFF7E6;">
                                <td class="px-4 py-2">{{ $loan->tool->nama_alat }}</td>
                                <td class="px-4 py-2 text-gray-500">{{ $loan->tanggal_kembali }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center py-4 text-sm">Belum ada riwayat.</p>
            @endif
        </div>

        <div class="rounded-lg shadow-lg p-6" style="background-color: #DCEBFA;">
            <h2 class="text-2xl font-bold mb-4" style="color: #374151;">💰 Denda Aktif</h2>
            @if ($totalDenda > 0)
                <div class="space-y-4">
                    <div class="p-4 rounded-lg bg-red-50 border border-red-200">
                        <p class="text-sm text-red-700">Total yang harus dibayar:</p>
                        <p class="text-2xl font-bold text-red-600">Rp {{ number_format($totalDenda, 0, ',', '.') }}</p>
                    </div>
                    
                    <form method="POST" action="{{ route('siswa.denda-payments.pay-now') }}" id="payNowForm">
                        @csrf
                        <button type="button" id="openPayNowModalBtn" class="w-full px-4 py-3 rounded-lg font-bold shadow-md transition-all hover:brightness-95" style="background-color: #CDEDEA; color: #374151;">
                            Bayar Sekarang
                        </button>
                    </form>
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-gray-600 italic">Semua tagihan lunas ✨</p>
                </div>
            @endif
        </div>
    </div>
</div>

<div id="payNowModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div id="payNowBackdrop" class="absolute inset-0 bg-black bg-opacity-50"></div>
    <div id="payNowPanel" class="relative bg-white rounded-xl shadow-2xl max-w-md w-full overflow-hidden transform transition-all">
        <div class="px-6 py-4" style="background-color: #CDEDEA;">
            <h3 class="text-lg font-bold" style="color: #374151;">Konfirmasi Pembayaran</h3>
        </div>
        <div class="p-6">
            <p class="text-gray-600 mb-6">Ajukan verifikasi pembayaran denda kepada petugas? Pastikan Anda sudah melunasi denda secara tunai/transfer sebelum menekan tombol ini.</p>
            <div class="flex gap-3">
                <button type="button" id="confirmPayNowBtn" class="flex-1 font-bold py-2 rounded-lg" style="background-color: #CDEDEA; color: #374151;">Ya, Ajukan</button>
                <button type="button" id="cancelPayNowBtn" class="flex-1 bg-gray-100 hover:bg-gray-200 font-bold py-2 rounded-lg text-gray-700">Batal</button>
            </div>
        </div>
    </div>
</div>

<script>
    const openBtn = document.getElementById('openPayNowModalBtn');
    const modal = document.getElementById('payNowModal');
    const panel = document.getElementById('payNowPanel');
    const confirmBtn = document.getElementById('confirmPayNowBtn');
    const cancelBtn = document.getElementById('cancelPayNowBtn');

    function showModal() {
        modal.classList.remove('hidden');
        requestAnimationFrame(() => {
            panel.classList.add('scale-100', 'opacity-100');
        });
    }

    function hideModal() {
        modal.classList.add('hidden');
    }

    if(openBtn) openBtn.addEventListener('click', showModal);
    if(cancelBtn) cancelBtn.addEventListener('click', hideModal);
    if(confirmBtn) confirmBtn.addEventListener('click', () => document.getElementById('payNowForm').submit());
</script>

@endsection