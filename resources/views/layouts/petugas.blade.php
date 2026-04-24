<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Petugas - UKK Alat</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    
    <style>
        body, [style*="background-color: #FFF7E6"] {
            background-color: #F0FDF4 !important; /* Hijau Pucat Sejuk */
        }

        thead, [style*="background-color: #DCEBFA"] {
            background-color: #ECFDF5 !important;
            border-bottom: 2px solid #A7F3D0 !important;
        }

        h1, th, [style*="color: #374151"] {
            color: #064E3B !important;
        }

        a[href*="create"], button[type="submit"], [style*="background-color: #CDEDEA"] {
            background-color: #059669 !important;
            color: white !important;
            border: none !important;
        }

        .bg-yellow-100, [style*="background-color: #fef3c7"] {
            background-color: #D1FAE5 !important;
            color: #065F46 !important;
        }

        table td {
            vertical-align: middle !important;
            padding-top: 1rem !important;
            padding-bottom: 1rem !important;
        }
    </style>
</head>

<body style="background-color: #F0FDF4;">

<div class="flex min-h-screen">

    <!-- SIDEBAR PETUGAS (STYLE SEPERTI ADMIN) -->
    <div class="w-64 text-white flex flex-col shadow-2xl border-r border-emerald-900" style="background-color: #064E3B;">

        <!-- LOGO SEPERTI ADMIN -->
        <div class="p-6 text-2xl font-black tracking-tighter border-b border-emerald-800 flex items-center gap-2" style="background-color: #022C22;">
            <div class="w-8 h-8 bg-emerald-500 rounded-lg flex items-center justify-center">
                <span class="text-white text-sm"></span>
            </div>
            SmartLibrary
        </div>

        <!-- USER INFO SEPERTI ADMIN -->
        <div class="p-5 border-b border-emerald-800" style="background-color: #053E2F;">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-emerald-700 flex items-center justify-center border border-emerald-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-emerald-200">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-emerald-400 font-bold uppercase tracking-widest">Login sebagai:</p>
        
                    <p class="text-xs text-emerald-300 font-semibold">{{ auth()->user()->role }}</p>
                </div>
            </div>
        </div>

        <!-- MENU (STYLE SEPERTI ADMIN) -->
        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">

            <!-- DASHBOARD -->
            <div class="mt-2 mb-2 px-4">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-500 opacity-80">Utama</p>
            </div>

            <a href="{{ route('petugas.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('petugas/dashboard') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                Dashboard
            </a>

            <!-- TRANSAKSI -->
            <div class="mt-6 mb-2 px-4">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-500 opacity-80">Transaksi</p>
            </div>

            <a href="{{ route('petugas.tools') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('petugas/tools*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                </svg>
                Daftar Alat
            </a>

            <a href="{{ route('petugas.approve-loans') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('petugas/approve-loans*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                Setujui Peminjaman
            </a>

            <a href="{{ route('petugas.validate-returns') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('petugas/validate-returns*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                </svg>
                Validasi Pengembalian
            </a>

            <!-- LAPORAN -->
            <div class="mt-6 mb-2 px-4">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-500 opacity-80">Laporan</p>
            </div>

            <a href="{{ route('petugas.reports') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('petugas/reports*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                </svg>
                Laporan
            </a>

            <a href="{{ route('petugas.laporan-peminjaman') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('petugas/laporan-peminjaman*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                </svg>
                Laporan Peminjaman
            </a>

            <a href="{{ route('petugas.verify-denda-payments') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('petugas/verify-denda-payments*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15" />
                </svg>
                Verifikasi Denda
            </a>
        </nav>

        <!-- LOGOUT (STYLE SEPERTI ADMIN) -->
        <div class="p-4 border-t border-emerald-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full flex items-center justify-center gap-2 py-3 rounded-xl font-black text-sm transition-all hover:bg-red-600 shadow-lg" 
                        style="background-color: #059669; color: #FFFFFF;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                    </svg>
                    LogOut
                </button>
            </form>
        </div>
    </div>

    <!-- KONTEN (LAYOUT TETAP SEPERTI ASLINYA, HANYA WARNA DIUBAH) -->
    <div class="flex-1 p-8 text-gray-900 overflow-x-auto" style="background-color: #F0FDF4;">
        @yield('content')
    </div>

</div>

</body>
</html>