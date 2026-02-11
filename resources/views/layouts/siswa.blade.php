<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa - SmartBC</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        /* 1. Paksa Background Halaman & Tabel agar seragam dengan Admin */
        body, [style*="background-color: #FFF7E6"] {
            background-color: #F0FDF4 !important; 
        }

        /* 2. Style Header Tabel Siswa */
        thead {
            background-color: #ECFDF5 !important;
            border-bottom: 2px solid #A7F3D0 !important;
        }

        /* 3. Warna Teks Judul */
        h1, h2, th {
            color: #064E3B !important;
        }

        /* 4. Custom Scrollbar Sidebar */
        nav::-webkit-scrollbar {
            width: 4px;
        }
        nav::-webkit-scrollbar-thumb {
            background: #059669;
            border-radius: 10px;
        }
    </style>
</head>

<body style="background-color: #F0FDF4;">

<div class="flex min-h-screen">

    <div class="w-64 text-white flex flex-col shadow-2xl border-r border-emerald-900" style="background-color: #064E3B;">

        <div class="p-6 text-2xl font-black tracking-tighter border-b border-emerald-800 flex items-center gap-2" style="background-color: #022C22;">
            <div class="w-8 h-8 bg-emerald-500 rounded-lg flex items-center justify-center text-white text-sm shadow-inner">S</div>
            SmartBC
        </div>

        <div class="p-5 border-b border-emerald-800" style="background-color: #053E2F;">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-emerald-700 flex items-center justify-center border border-emerald-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-emerald-200">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] text-emerald-400 font-black uppercase tracking-widest leading-none mb-1">Peminjam</p>
                    <p class="text-sm font-black truncate">{{ auth()->user()->name }}</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('dashboard') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
               </svg>
               Dashboard
            </a>

            <div class="mt-6 mb-2 px-4">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-500 opacity-80">Menu Utama</p>
            </div>

            <a href="{{ route('siswa.tools') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('tools*') || request()->is('siswa/tools*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
               </svg>
               Daftar Alat
            </a>

            <a href="{{ route('siswa.loans.create') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('siswa/loans/create*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
               </svg>
               Ajukan Pinjaman
            </a>

            <a href="{{ route('siswa.loans.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('siswa/loans*') && !request()->is('siswa/loans/create*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
               </svg>
               Kembalikan Alat
            </a>

            <a href="{{ route('siswa.riwayat-peminjaman') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('siswa/riwayat-peminjaman*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25" />
               </svg>
               Riwayat Pinjam
            </a>

            <a href="{{ route('siswa.denda-payments.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('siswa/denda-payments*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75m0 0a1.5 1.5 0 0 1-1.5 1.5h-.75m2.25-2.25a1.5 1.5 0 0 0-1.5-1.5h-.75m.75 3a1.5 1.5 0 0 1 1.5 1.5v.75m-1.5-2.25h.75m-3 3h.75m0 0a1.5 1.5 0 0 0 1.5 1.5v.75m0 0a1.5 1.5 0 0 1-1.5 1.5h-.75m2.25-2.25a1.5 1.5 0 0 0 1.5 1.5h.75m-3-3V1.5m0 0a1.5 1.5 0 0 1 1.5-1.5H18a1.5 1.5 0 0 1 1.5 1.5v.75m-1.5-2.25a1.5 1.5 0 0 0-1.5-1.5h-.75m.75 3h.75m0 0a1.5 1.5 0 0 1 1.5 1.5v15a1.5 1.5 0 0 1-1.5 1.5h-7.5a1.5 1.5 0 0 1-1.5-1.5V15" />
               </svg>
               Bayar Denda
            </a>

        </nav>

        <div class="p-4 border-t border-emerald-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full flex items-center justify-center gap-2 py-3 rounded-xl font-black text-sm transition-all hover:bg-red-600 shadow-lg active:scale-95" 
                        style="background-color: #059669; color: #FFFFFF;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>

    </div>

    <div class="flex-1 p-10 overflow-x-auto min-h-screen" style="background-color: #F0FDF4;">
        <div class="max-w-7xl mx-auto">
            @yield('content')
        </div>
    </div>

</div>

</body>
</html>