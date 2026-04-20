<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin-PraUKK</title>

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

    /* 5. Paksa Badge Stok (Kuning lama jadi Hijau) */
    .bg-yellow-100, [style*="background-color: #fef3c7"] {
        background-color: #D1FAE5 !important;
        color: #065F46 !important;
    }

    /* 6. Tengahkan isi tabel secara vertikal & horizontal otomatis */
    table td {
        vertical-align: middle !important;
        padding-top: 1rem !important;
        padding-bottom: 1rem !important;
    }
    </style>
</head>

<body style="background-color: #F0FDF4;">

<div class="flex min-h-screen">

    <div class="w-64 text-white flex flex-col shadow-2xl border-r border-emerald-900" style="background-color: #064E3B;">

        <div class="p-6 text-2xl font-black tracking-tighter border-b border-emerald-800 flex items-center gap-2" style="background-color: #022C22;">
            <div class="w-8 h-8 bg-emerald-500 rounded-lg flex items-center justify-center">
                <span class="text-white text-sm"></span>
            </div>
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
                    <p class="text-xs text-emerald-400 font-bold uppercase tracking-widest">Administrator</p>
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
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-500 opacity-80">Master Data</p>
            </div>

            <a href="{{ route('tools.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('tools*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
               </svg>
               Data Alat
            </a>

            <a href="{{ route('categories.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('categories*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.659A2.25 2.25 0 0 0 9.568 3Z" />
               </svg>
               Kategori
            </a>

            <div class="mt-6 mb-2 px-4">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-500 opacity-80">Transaksi</p>
            </div>

            <a href="{{ route('loans.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('loans*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
               </svg>
               Peminjaman
            </a>

            <a href="{{ route('returns.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('returns*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
               </svg>
               Pengembalian
            </a>

            <div class="mt-6 mb-2 px-4">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-500 opacity-80">Administrator</p>
            </div>

            <a href="{{ route('users.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('users*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0z" />
               </svg>
               Manajemen User
            </a>

            <a href="{{ route('activity-logs.index') }}"
   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
   style="{{ request()->is('activity-logs*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">

   <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
       <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 13l3 3 7-7" />
   </svg>

   Login Aktivitas
</a>

        </nav>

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

    <div class="flex-1 p-10 overflow-x-auto min-h-screen" style="background-color: #F0FDF4;">
        <div class="max-w-7xl mx-auto">
            @yield('content')
        </div>
    </div>

</div>

</body>
</html>