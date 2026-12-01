<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RF Pernikahan Dini') - Sistem Klasifikasi Random Forest</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#10b981',
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                        },
                        accent: {
                            DEFAULT: '#f97316',
                            50: '#fff7ed',
                            100: '#ffedd5',
                            500: '#f97316',
                            600: '#ea580c',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(16, 185, 129, 0.28);
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(16, 185, 129, 0.5);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col md:flex-row">

    <!-- Mobile Backdrop -->
    <div id="sidebar-backdrop" onclick="toggleSidebar()" class="hidden fixed inset-0 bg-emerald-950/40 backdrop-blur-sm z-30 md:hidden"></div>

    <!-- Sidebar Hijau Segar Kekinian -->
    <aside id="app-sidebar" class="fixed md:sticky top-0 left-0 z-40 w-72 md:w-64 bg-gradient-to-b from-emerald-600 via-emerald-700 to-emerald-900 text-white flex flex-col justify-between shrink-0 h-screen transition-transform duration-300 -translate-x-full md:translate-x-0 shadow-xl shadow-emerald-950/15 overflow-y-auto">
        <!-- Decorative Glow Orbs -->
        <div class="pointer-events-none absolute -top-16 -right-16 w-48 h-48 rounded-full bg-emerald-400/20 blur-2xl"></div>
        <div class="pointer-events-none absolute bottom-24 -left-12 w-36 h-36 rounded-full bg-orange-400/15 blur-2xl"></div>

        <div class="relative z-10">
            <!-- Brand / Logo -->
            <div class="h-16 flex items-center justify-between px-5 border-b border-white/15">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="relative w-10 h-10 rounded-2xl bg-white text-emerald-700 flex items-center justify-center shadow-md shadow-emerald-950/20 group-hover:scale-105 transition-transform">
                        <!-- Heroicon: square-3-stack-3d -->
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.429 9.75L2.25 12l4.179 2.25m0-4.5l5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0l4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0l-5.571 3-5.571-3" />
                        </svg>
                        <span class="absolute -top-1 -right-1 w-3 h-3 rounded-full bg-orange-500 ring-2 ring-emerald-700"></span>
                    </div>
                    <div>
                        <span class="font-extrabold text-white tracking-tight text-sm block leading-tight">RF Classifier</span>
                        <span class="block text-[11px] text-emerald-100/80 font-medium">Pernikahan Dini</span>
                    </div>
                </a>

                <button type="button" onclick="toggleSidebar()" class="md:hidden p-1.5 rounded-xl bg-white/10 text-white hover:bg-white/20">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Navigation Links -->
            <div class="p-4 space-y-1.5">
                <p class="px-3 text-[10px] font-bold text-emerald-200/80 uppercase tracking-widest mb-2.5">Menu Utama</p>

                <!-- Dashboard -->
                @php $isDashboard = request()->routeIs('dashboard'); @endphp
                <a href="{{ route('dashboard') }}" 
                   class="group flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-sm transition-all duration-200 {{ $isDashboard ? 'bg-white text-emerald-900 font-bold shadow-lg shadow-emerald-950/15' : 'text-emerald-50/90 font-medium hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 transition-colors {{ $isDashboard ? 'text-orange-500' : 'text-emerald-200 group-hover:text-orange-300' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                        </svg>
                        <span>Dashboard</span>
                    </div>
                    @if($isDashboard)
                        <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                    @endif
                </a>

                <!-- Datasets -->
                @php $isDataset = request()->routeIs('dataset.*'); @endphp
                <a href="{{ route('dataset.index') }}" 
                   class="group flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-sm transition-all duration-200 {{ $isDataset ? 'bg-white text-emerald-900 font-bold shadow-lg shadow-emerald-950/15' : 'text-emerald-50/90 font-medium hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 transition-colors {{ $isDataset ? 'text-orange-500' : 'text-emerald-200 group-hover:text-orange-300' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                        <span>Dataset & Import</span>
                    </div>
                    @if($isDataset)
                        <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                    @endif
                </a>

                <!-- Preprocessing Data -->
                @php $isPreprocessing = request()->routeIs('preprocessing.*'); @endphp
                <a href="{{ route('preprocessing.index') }}" 
                   class="group flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-sm transition-all duration-200 {{ $isPreprocessing ? 'bg-white text-emerald-900 font-bold shadow-lg shadow-emerald-950/15' : 'text-emerald-50/90 font-medium hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 transition-colors {{ $isPreprocessing ? 'text-orange-500' : 'text-emerald-200 group-hover:text-orange-300' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.539.092.917.574.917 1.096v1.014c0 .416-.168.816-.468 1.111l-5.615 5.503a2.25 2.25 0 00-.659 1.59v5.275c0 .47-.258.905-.674 1.127l-2.25 1.2c-.752.402-1.658-.145-1.658-.999v-6.603a2.25 2.25 0 00-.659-1.59L3.468 6.9c-.3-.295-.468-.695-.468-1.11V4.774c0-.522.378-1.004.917-1.096A48.32 48.32 0 0112 3z" />
                        </svg>
                        <span>Preprocessing Data</span>
                    </div>
                    @if($isPreprocessing)
                        <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                    @endif
                </a>

                <!-- Model Random Forest -->
                @php $isModel = request()->routeIs('model.*'); @endphp
                <a href="{{ route('model.index') }}" 
                   class="group flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-sm transition-all duration-200 {{ $isModel ? 'bg-white text-emerald-900 font-bold shadow-lg shadow-emerald-950/15' : 'text-emerald-50/90 font-medium hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 transition-colors {{ $isModel ? 'text-orange-500' : 'text-emerald-200 group-hover:text-orange-300' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25zm.75-12h9v9h-9v-9z" />
                        </svg>
                        <span>Model & Training</span>
                    </div>
                    @if($isModel)
                        <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                    @endif
                </a>

                <!-- Evaluasi Model -->
                @php $isEval = request()->routeIs('evaluation.*'); @endphp
                <a href="{{ route('evaluation.index') }}" 
                   class="group flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-sm transition-all duration-200 {{ $isEval ? 'bg-white text-emerald-900 font-bold shadow-lg shadow-emerald-950/15' : 'text-emerald-50/90 font-medium hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 transition-colors {{ $isEval ? 'text-orange-500' : 'text-emerald-200 group-hover:text-orange-300' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5m.75-9l3-3 2.143 2.143L15.75 7.5" />
                        </svg>
                        <span>Evaluasi Model</span>
                    </div>
                    @if($isEval)
                        <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                    @endif
                </a>

                <!-- Klasifikasi -->
                @php $isPrediction = request()->routeIs('prediction.*'); @endphp
                <a href="{{ route('prediction.index') }}" 
                   class="group flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-sm transition-all duration-200 {{ $isPrediction ? 'bg-white text-emerald-900 font-bold shadow-lg shadow-emerald-950/15' : 'text-emerald-50/90 font-medium hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 transition-colors {{ $isPrediction ? 'text-orange-500' : 'text-emerald-200 group-hover:text-orange-300' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" />
                        </svg>
                        <span>Uji Klasifikasi</span>
                    </div>
                    @if($isPrediction)
                        <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                    @endif
                </a>
            </div>
        </div>

        <!-- Spesifikasi Random Forest Card -->
        <div class="relative z-10 p-4 m-4 rounded-2xl bg-emerald-950/35 backdrop-blur-md border border-white/15 text-xs text-emerald-100/90">
            <div class="flex items-center gap-2 font-bold text-white mb-1.5">
                <div class="w-6 h-6 rounded-lg bg-orange-500/20 border border-orange-400/30 flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-orange-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" />
                    </svg>
                </div>
                <span>Random Forest</span>
            </div>
            <p class="leading-relaxed text-[11px] text-emerald-100/80">
                Bootstrap sampling dengan seleksi subset fitur 
                <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-orange-500/20 border border-orange-400/30 font-bold text-orange-200">m = &radic;p = &radic;4 = 2</span>
            </p>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 min-w-0 bg-slate-50 min-h-screen flex flex-col">
        <!-- Topbar Header Glassy -->
        <header class="h-16 border-b border-slate-200/80 flex items-center justify-between px-5 sm:px-10 bg-white/85 backdrop-blur-md sticky top-0 z-20">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleSidebar()" class="md:hidden p-2 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <span class="hidden sm:inline-block w-1.5 h-6 rounded-full bg-gradient-to-b from-emerald-500 to-orange-500 shrink-0"></span>
                <h1 class="text-base sm:text-lg font-extrabold text-slate-800 tracking-tight truncate">@yield('page_title', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-orange-50 text-orange-700 border border-orange-200/70">
                    <svg class="w-3.5 h-3.5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                    </svg>
                    Ensemble ML
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Sistem Siap
                </span>
            </div>
        </header>

        <!-- Dynamic Body Content -->
        <div class="p-5 sm:p-8 lg:p-10 flex-1 max-w-7xl w-full mx-auto">
            <!-- Flash Notification -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 flex items-start gap-3 shadow-sm">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-emerald-900">Berhasil!</p>
                        <p class="text-xs text-emerald-700 mt-0.5">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200/80 flex items-start gap-3 shadow-sm">
                    <div class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-rose-900">Terjadi Kesalahan!</p>
                        <p class="text-xs text-rose-700 mt-0.5">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
    <script src="{{ asset('resources/js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
