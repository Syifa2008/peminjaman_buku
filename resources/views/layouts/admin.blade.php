<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - SmartLibrary</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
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
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">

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
                    <p class="text-xs text-emerald-200 font-semibold uppercase tracking-wider">Administrator</p>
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

            <div class="mt-6 mb-3 px-4">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-300 flex items-center gap-2">
                    <span class="w-1 h-1 bg-emerald-400 rounded-full"></span>
                    Master Data
                    <span class="w-1 h-1 bg-emerald-400 rounded-full"></span>
                </p>
            </div>

            <a href="{{ route('books.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-semibold group {{ request()->is('books*') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100 hover:text-white hover:bg-emerald-700' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 group-hover:scale-110 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
               </svg>
               <span class="group-hover:translate-x-1 transition-transform">Data Buku</span>
            </a>

            <a href="{{ route('categories.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-semibold group {{ request()->is('categories*') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100 hover:text-white hover:bg-emerald-700' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 group-hover:scale-110 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.659A2.25 2.25 0 0 0 9.568 3Z" />
               </svg>
               <span class="group-hover:translate-x-1 transition-transform">Kategori</span>
            </a>

            <div class="mt-6 mb-3 px-4">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-300 flex items-center gap-2">
                    <span class="w-1 h-1 bg-emerald-400 rounded-full"></span>
                    Transaksi
                    <span class="w-1 h-1 bg-emerald-400 rounded-full"></span>
                </p>
            </div>

            <a href="{{ route('loans.requests') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-semibold group {{ request()->is('loan-requests*') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100 hover:text-white hover:bg-emerald-700' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 group-hover:scale-110 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z" />
               </svg>
               <span class="group-hover:translate-x-1 transition-transform">Setujui Permintaan</span>
            </a>

            <a href="{{ route('loans.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-semibold group {{ request()->is('loans*') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100 hover:text-white hover:bg-emerald-700' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 group-hover:scale-110 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
               </svg>
               <span class="group-hover:translate-x-1 transition-transform">Peminjaman</span>
            </a>

            <a href="{{ route('returns.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-semibold group {{ request()->is('returns*') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100 hover:text-white hover:bg-emerald-700' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 group-hover:scale-110 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
               </svg>
               <span class="group-hover:translate-x-1 transition-transform">Pengembalian</span>
            </a>

            <div class="mt-6 mb-3 px-4">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-300 flex items-center gap-2">
                    <span class="w-1 h-1 bg-emerald-400 rounded-full"></span>
                    Administrator
                    <span class="w-1 h-1 bg-emerald-400 rounded-full"></span>
                </p>
            </div>

            <a href="{{ route('users.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-semibold group {{ request()->is('users*') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100 hover:text-white hover:bg-emerald-700' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 group-hover:scale-110 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0z" />
               </svg>
               <span class="group-hover:translate-x-1 transition-transform">Manajemen User</span>
            </a>

            <a href="{{ route('activity-logs.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-semibold group {{ request()->is('activity-logs*') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100 hover:text-white hover:bg-emerald-700' }}">
               <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 group-hover:scale-110 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 13l3 3 7-7" />
               </svg>
               <span class="group-hover:translate-x-1 transition-transform">Log Aktivitas</span>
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