<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa - SmartLibrary</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        }
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        /* Glassmorphism */
        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        /* Custom Scrollbar Sidebar */
        nav::-webkit-scrollbar {
            width: 6px;
        }
        nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-emerald-50 via-teal-50 to-green-50 min-h-screen">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <div class="w-72 text-white flex flex-col shadow-2xl" style="background-color: #064e3b;">

        <!-- Logo -->
        <div class="p-6 border-b border-emerald-800">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center shadow-lg transform rotate-3 hover:rotate-6 transition-transform" style="background-color: #a8dadc;">
                    <span class="text-2xl">📚</span>
                </div>
                <div>
                    <h1 class="text-2xl font-bold" style="color: #a8dadc;">SmartLibrary</h1>
                    <p class="text-xs text-white/70 font-medium">Perpustakaan Digital</p>
                </div>
            </div>
        </div>

        <!-- User Profile -->
        <div class="p-6 border-b border-gray-300">
            <div class="flex items-center gap-4">
                <div class="relative">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center border-2 border-white/30" style="background-color: #a8dadc;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                    <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></div>
                </div>
                <div>
                    <p class="text-xs text-emerald-200 font-semibold uppercase tracking-wider">Siswa</p>
                    <p class="text-sm font-bold text-white">{{ auth()->user()->name }}</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-semibold group {{ request()->is('dashboard') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100 hover:text-white hover:bg-emerald-700' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 group-hover:scale-110 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
               </svg>
               <span class="group-hover:translate-x-1 transition-transform">Dashboard</span>
            </a>

            <div class="mt-6 mb-2 px-4">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-500 opacity-80">Menu Utama</p>
            </div>

            <a href="{{ route('siswa.books') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-semibold group {{ request()->is('siswa/books*') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100 hover:text-white hover:bg-emerald-700' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 group-hover:scale-110 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
               </svg>
               <span class="group-hover:translate-x-1 transition-transform">Data Buku</span>
            </a>

            <a href="{{ route('siswa.loans.create') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-semibold group {{ request()->is('siswa/loans/create*') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100 hover:text-white hover:bg-emerald-700' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 group-hover:scale-110 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
               </svg>
               <span class="group-hover:translate-x-1 transition-transform">Ajukan Peminjaman</span>
            </a>

            <a href="{{ route('siswa.loans.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('siswa/loans*') && !request()->is('siswa/loans/create*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
               </svg>
               Peminjaman Saya
            </a>

            <a href="{{ route('siswa.riwayat-peminjaman') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold border-l-4"
               style="{{ request()->is('siswa/riwayat-peminjaman*') ? 'background-color: #059669; color: #FFFFFF; border-color: #34D399;' : 'color: #A7F3D0; border-color: transparent;' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25" />
               </svg>
               Riwayat Pengembalian
            </a>

            
        </nav>

        <!-- Logout Button -->
        <div class="p-4 border-t border-emerald-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full flex items-center justify-center gap-3 py-3 rounded-xl font-bold text-sm transition-all bg-red-600 text-white hover:bg-red-700 shadow-lg transform hover:scale-105 group">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 group-hover:rotate-12 transition-transform">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                    </svg>
                    <span class="group-hover:translate-x-1 transition-transform">Keluar</span>
                </button>
            </form>
        </div>

    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-x-auto min-h-screen" style="background-color: #ffe4cd;">
        <div class="p-8">
            <div class="max-w-7xl mx-auto fade-in">
                @yield('content')
            </div>
        </div>
    </div>

</div>

</body>
</html>