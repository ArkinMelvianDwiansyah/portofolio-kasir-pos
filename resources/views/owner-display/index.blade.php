<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NUSAINDAH - TV Display (Command Center)</title>
    
    @if(isset($globalStore) && $globalStore->logo_path)
        <link rel="icon" href="{{ asset('storage/' . $globalStore->logo_path) }}" type="image/png">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif
    <!-- Alpine.js is loaded via Vite -->
    <!-- Tailwind CSS (via Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 4px; background: transparent; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        @keyframes marquee {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        .animate-marquee {
            display: inline-block;
            white-space: nowrap;
            animation: marquee 50s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }

        /* Light Theme Overrides */
        body.theme-light { background-color: #f1f5f9 !important; color: #0f172a !important; }
        .theme-light .bg-slate-950 { background-color: #f1f5f9 !important; }
        .theme-light .bg-slate-900 { background-color: #ffffff !important; border-color: #e2e8f0 !important; }
        .theme-light .bg-slate-800 { background-color: #f8fafc !important; border-color: #cbd5e1 !important; }
        .theme-light .bg-emerald-900\/40 { background-color: #d1fae5 !important; border-color: #6ee7b7 !important; }
        .theme-light .bg-blue-900\/40 { background-color: #dbeafe !important; border-color: #93c5fd !important; }
        .theme-light .bg-amber-900\/40 { background-color: #fef3c7 !important; border-color: #fcd34d !important; }
        .theme-light .bg-red-900\/40 { background-color: #fee2e2 !important; border-color: #fca5a5 !important; }
        .theme-light .bg-slate-800\/80 { background-color: #f1f5f9 !important; border-color: #e2e8f0 !important; }
        .theme-light .bg-slate-900\/50 { background-color: rgba(255,255,255,0.8) !important; }
        
        .theme-light .bg-emerald-950\/40 { background-color: #ecfdf5 !important; border-color: #a7f3d0 !important; }
        .theme-light .bg-blue-950\/40 { background-color: #eff6ff !important; border-color: #bfdbfe !important; }
        .theme-light .bg-amber-950\/40 { background-color: #fffbeb !important; border-color: #fde68a !important; }
        .theme-light .bg-red-900\/20 { background-color: #fef2f2 !important; border-color: #fecaca !important; }
        .theme-light .bg-red-950\/20 { background-color: #fef2f2 !important; border-color: #fecaca !important; }
        
        /* Tinted Headers & Hovers */
        .theme-light .bg-red-950\/30 { background-color: #fef2f2 !important; }
        .theme-light .bg-amber-950\/30 { background-color: #fffbeb !important; }
        .theme-light .bg-emerald-950\/30 { background-color: #ecfdf5 !important; }
        .theme-light .hover\:bg-red-950\/30:hover { background-color: #fef2f2 !important; }
        .theme-light .hover\:bg-amber-950\/30:hover { background-color: #fffbeb !important; }
        .theme-light .hover\:bg-emerald-950\/30:hover { background-color: #ecfdf5 !important; }
        .theme-light .border-red-900\/30 { border-color: #fecaca !important; }
        .theme-light .border-amber-900\/30 { border-color: #fde68a !important; }
        .theme-light .border-emerald-900\/30 { border-color: #a7f3d0 !important; }
        .theme-light .border-slate-800\/50 { border-color: #f1f5f9 !important; }
        .theme-light .hover\:bg-slate-800\/30:hover { background-color: #f8fafc !important; }
        .theme-light .bg-red-950\/50 { background-color: #fee2e2 !important; }
        .theme-light .border-red-900\/50 { border-color: #fca5a5 !important; }
        .theme-light .bg-amber-950\/50 { background-color: #fef3c7 !important; }
        .theme-light .border-amber-900\/50 { border-color: #fcd34d !important; }
        .theme-light .bg-emerald-950\/50 { background-color: #d1fae5 !important; }
        .theme-light .border-emerald-900\/50 { border-color: #6ee7b7 !important; }
        
        .theme-light .border-slate-800 { border-color: #e2e8f0 !important; }
        .theme-light .border-slate-700 { border-color: #cbd5e1 !important; }
        .theme-light .text-white { color: #0f172a !important; }
        .theme-light .text-slate-200 { color: #1e293b !important; }
        .theme-light .text-slate-300 { color: #334155 !important; }
        .theme-light .text-slate-400 { color: #475569 !important; }
        .theme-light .text-slate-500 { color: #64748b !important; }
        
        .theme-light .bg-emerald-950 { background-color: #ecfdf5 !important; border-color: #a7f3d0 !important; }
        .theme-light .bg-emerald-950\/50 { background-color: #ecfdf5 !important; border-color: #a7f3d0 !important; }
        .theme-light .bg-red-950 { background-color: #fef2f2 !important; border-color: #fecaca !important; }
        .theme-light .bg-red-950\/40 { background-color: #fef2f2 !important; border-color: #fecaca !important; }
        .theme-light .bg-amber-950 { background-color: #fffbeb !important; border-color: #fde68a !important; }
        .theme-light .bg-blue-950 { background-color: #eff6ff !important; border-color: #bfdbfe !important; }
        
        .theme-light .text-red-400 { color: #ef4444 !important; }
        .theme-light .text-amber-400 { color: #f59e0b !important; }
        .theme-light .text-emerald-400 { color: #10b981 !important; }
        .theme-light .text-blue-400 { color: #3b82f6 !important; }
        .theme-light .border-red-900 { border-color: #fca5a5 !important; }
        .theme-light .shadow-lg { box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03) !important; }
        
        /* Midnight Theme */
        body.theme-midnight { background-color: #050505 !important; color: #f5f5f5 !important; }
        .theme-midnight .bg-slate-950 { background-color: #050505 !important; }
        .theme-midnight .bg-slate-900 { background-color: #121212 !important; border-color: #262626 !important; }
        .theme-midnight .bg-slate-800 { background-color: #1f1f1f !important; border-color: #333333 !important; }
        
        /* Cyberpunk Theme */
        body.theme-cyberpunk { background-color: #130a21 !important; color: #fdf2f8 !important; }
        .theme-cyberpunk .bg-slate-950 { background-color: #130a21 !important; }
        .theme-cyberpunk .bg-slate-900 { background-color: #1d0f33 !important; border-color: #3b1f66 !important; }
        .theme-cyberpunk .bg-slate-800 { background-color: #2d1650 !important; border-color: #5b309f !important; }
        
        /* Ocean Theme */
        body.theme-ocean { background-color: #020c1b !important; color: #e2e8f0 !important; }
        .theme-ocean .bg-slate-950 { background-color: #020c1b !important; }
        .theme-ocean .bg-slate-900 { background-color: #0a192f !important; border-color: #112240 !important; }
        .theme-ocean .bg-slate-800 { background-color: #112240 !important; border-color: #233554 !important; }
        /* Layout Cinematic Glassmorphism */
        body.layout-cinematic {
            background-size: cover !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
            background-attachment: fixed !important;
        }
        .layout-cinematic::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: -1;
            backdrop-filter: blur(8px);
        }
        .layout-cinematic .bg-slate-900,
        .layout-cinematic .bg-slate-950,
        .layout-cinematic .bg-slate-800 {
            background-color: rgba(15, 23, 42, 0.6) !important;
            backdrop-filter: blur(16px) !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
        }
        
        /* Layout Split Screen adjustments */
        .layout-split .main-grid {
            display: flex !important;
            flex-direction: row !important;
            height: 100%;
        }
        .layout-split .main-grid > div {
            flex: 1;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .layout-split .stat-cards-row {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            grid-template-rows: repeat(2, minmax(0, 1fr)) !important;
            height: 100%;
        }
        .layout-split .stock-cards-row {
            display: grid !important;
            grid-template-columns: repeat(1, minmax(0, 1fr)) !important;
            grid-template-rows: repeat(3, minmax(0, 1fr)) !important;
            height: 100%;
        }
        
    </style>
</head>
<body class="bg-slate-950 text-slate-200 h-screen overflow-hidden flex flex-col font-sans transition-colors duration-300 relative" 
      :class="[themeClass, layoutClass]"
      :style="layout === 'cinematic1' ? 'background-image: url(https://images.unsplash.com/photo-1506744626753-14002e21b297?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80)' : 
             (layout === 'cinematic2' ? 'background-image: url(https://images.unsplash.com/photo-1451187580459-43490279c0fa?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80)' : '')"
      x-data="{ 
    showHeader: localStorage.getItem('ownerShowHeader') !== 'false', 
    theme: localStorage.getItem('ownerDisplayTheme') || 'classic',
    layout: localStorage.getItem('ownerDisplayLayout') || 'default',
    showThemeMenu: false,
    showLayoutMenu: false,
    get themeClass() {
        if (this.layout.startsWith('cinematic')) return ''; // Cinematic overrides colors
        if (this.theme === 'light') return 'theme-light';
        if (this.theme === 'midnight') return 'theme-midnight';
        if (this.theme === 'cyberpunk') return 'theme-cyberpunk';
        if (this.theme === 'ocean') return 'theme-ocean';
        return '';
    },
    get layoutClass() {
        if (this.layout.startsWith('cinematic')) return 'layout-cinematic text-white';
        if (this.layout === 'split') return 'layout-split';
        return '';
    },
    activeModal: null 
}" x-init="window.tvData = $data; $watch('showHeader', val => localStorage.setItem('ownerShowHeader', val)); $watch('theme', val => localStorage.setItem('ownerDisplayTheme', val)); $watch('layout', val => localStorage.setItem('ownerDisplayLayout', val))">
    
    <!-- Header Controls (Top Bar) -->
    <div class="bg-slate-900 border-b border-slate-800 px-6 py-4 flex justify-between items-center shadow-lg z-10 relative shrink-0">
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-3">
                @if(isset($globalStore) && $globalStore->logo_path)
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-[0_0_15px_rgba(16,185,129,0.3)] overflow-hidden p-0.5 shrink-0">
                        <img src="{{ asset('storage/' . $globalStore->logo_path) }}" alt="Logo" class="max-w-full max-h-full" style="object-fit: contain;">
                    </div>
                @else
                    <div class="w-10 h-10 bg-emerald-600 rounded-xl flex items-center justify-center text-white font-black text-xl shadow-[0_0_15px_rgba(16,185,129,0.3)] shrink-0">
                        N
                    </div>
                @endif
                <div>
                    <h1 class="text-xl font-black text-white tracking-tight flex items-center gap-3">
                        {{ isset($globalStore) && $globalStore->name ? $globalStore->name : 'NUSAINDAH' }} <span class="text-emerald-500 font-normal">TV DISPLAY</span>
                        <div class="flex items-center gap-1.5 bg-emerald-950/50 px-2.5 py-1 rounded-full border border-emerald-900/50">
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                            </span>
                            <span class="text-[10px] font-bold text-emerald-500 tracking-widest">LIVE</span>
                        </div>
                    </h1>
                    <p class="text-slate-400 text-xs font-medium">Command Center - Stok & Pendapatan</p>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-5">
            <div class="text-right mr-2 border-r border-slate-800 pr-5">
                <p class="text-xl font-bold text-white tabular-nums tracking-tight" x-data="{ time: new Date().toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit', second:'2-digit'}) }" x-init="setInterval(() => time = new Date().toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit', second:'2-digit'}), 1000)" x-text="time"></p>
                <p class="text-slate-400 text-[11px] font-medium uppercase tracking-wider">{{ now()->translatedFormat('l, d M Y') }}</p>
            </div>
            
            <!-- Theme Toggle / Selector -->
            <div class="relative">
                <button @click="showThemeMenu = !showThemeMenu" @click.away="showThemeMenu = false" class="p-2.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-slate-300 transition-colors border border-slate-700 shadow-sm flex items-center gap-2" title="Ganti Tema">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M1 12h2M21 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/></svg>
                    <span class="text-[10px] font-bold uppercase hidden sm:inline-block">Tema</span>
                </button>

                <!-- Dropdown Menu -->
                <div x-show="showThemeMenu" style="display: none;" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                     x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                     class="absolute right-0 mt-2 w-48 bg-slate-800 rounded-xl shadow-xl border border-slate-700 z-50 overflow-hidden text-sm">
                    <div class="p-1">
                        <button @click="theme = 'classic'; showThemeMenu = false" class="w-full text-left px-3 py-2 rounded-lg hover:bg-slate-700 flex items-center gap-2 transition-colors" :class="theme === 'classic' ? 'bg-slate-700 text-emerald-400 font-medium' : 'text-slate-300'">
                            <span class="w-3 h-3 rounded-full bg-slate-900 border border-slate-600"></span>
                            Classic Dark
                        </button>
                        <button @click="theme = 'light'; showThemeMenu = false" class="w-full text-left px-3 py-2 rounded-lg hover:bg-slate-700 flex items-center gap-2 transition-colors" :class="theme === 'light' ? 'bg-slate-700 text-emerald-400 font-medium' : 'text-slate-300'">
                            <span class="w-3 h-3 rounded-full bg-white border border-slate-300"></span>
                            Classic Light
                        </button>
                        <button @click="theme = 'midnight'; showThemeMenu = false" class="w-full text-left px-3 py-2 rounded-lg hover:bg-slate-700 flex items-center gap-2 transition-colors" :class="theme === 'midnight' ? 'bg-slate-700 text-emerald-400 font-medium' : 'text-slate-300'">
                            <span class="w-3 h-3 rounded-full bg-black border border-slate-700"></span>
                            Midnight 
                        </button>
                        <button @click="theme = 'cyberpunk'; showThemeMenu = false" class="w-full text-left px-3 py-2 rounded-lg hover:bg-slate-700 flex items-center gap-2 transition-colors" :class="theme === 'cyberpunk' ? 'bg-slate-700 text-emerald-400 font-medium' : 'text-slate-300'">
                            <span class="w-3 h-3 rounded-full bg-[#130a21] border border-purple-500"></span>
                            Cyberpunk
                        </button>
                        <button @click="theme = 'ocean'; showThemeMenu = false" class="w-full text-left px-3 py-2 rounded-lg hover:bg-slate-700 flex items-center gap-2 transition-colors" :class="theme === 'ocean' ? 'bg-slate-700 text-emerald-400 font-medium' : 'text-slate-300'">
                            <span class="w-3 h-3 rounded-full bg-[#020c1b] border border-blue-500"></span>
                            Deep Ocean
                        </button>
                    </div>
                </div>
            </div>

            <!-- Layout / Wallpaper Selector -->
            <div class="relative">
                <button @click="showLayoutMenu = !showLayoutMenu" @click.away="showLayoutMenu = false" class="p-2.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-slate-300 transition-colors border border-slate-700 shadow-sm flex items-center gap-2" title="Ganti Layout">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
                    <span class="text-[10px] font-bold uppercase hidden sm:inline-block">Layout</span>
                </button>

                <div x-show="showLayoutMenu" style="display: none;" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                     x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                     class="absolute right-0 mt-2 w-56 bg-slate-800 rounded-xl shadow-xl border border-slate-700 z-50 overflow-hidden text-sm">
                    <div class="p-1">
                        <button @click="layout = 'default'; showLayoutMenu = false" class="w-full text-left px-3 py-2 rounded-lg hover:bg-slate-700 flex items-center gap-2 transition-colors" :class="layout === 'default' ? 'bg-slate-700 text-emerald-400 font-medium' : 'text-slate-300'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                            Classic Grid
                        </button>
                        <button @click="layout = 'split'; showLayoutMenu = false" class="w-full text-left px-3 py-2 rounded-lg hover:bg-slate-700 flex items-center gap-2 transition-colors" :class="layout === 'split' ? 'bg-slate-700 text-emerald-400 font-medium' : 'text-slate-300'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="8" height="18" rx="2"></rect><rect x="13" y="3" width="8" height="18" rx="2"></rect></svg>
                            Split Screen (Kiri/Kanan)
                        </button>
                        <div class="border-t border-slate-700 my-1"></div>
                        <div class="px-3 py-1.5 text-[10px] uppercase font-bold text-slate-500 tracking-wider">Wallpaper Mode</div>
                        <button @click="layout = 'cinematic1'; showLayoutMenu = false" class="w-full text-left px-3 py-2 rounded-lg hover:bg-slate-700 flex items-center gap-2 transition-colors" :class="layout === 'cinematic1' ? 'bg-slate-700 text-emerald-400 font-medium' : 'text-slate-300'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                            Alam (Mountains)
                        </button>
                        <button @click="layout = 'cinematic2'; showLayoutMenu = false" class="w-full text-left px-3 py-2 rounded-lg hover:bg-slate-700 flex items-center gap-2 transition-colors" :class="layout === 'cinematic2' ? 'bg-slate-700 text-emerald-400 font-medium' : 'text-slate-300'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                            Space (Holographic)
                        </button>
                    </div>
                </div>
            </div>

            <button @click="showHeader = !showHeader" class="p-2.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-slate-300 transition-colors border border-slate-700 shadow-sm" title="Toggle Header">
                <svg x-show="showHeader" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 15l-6-6-6 6"/></svg>
                <svg x-show="!showHeader" style="display: none;" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
            </button>
            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 rounded-lg text-white font-medium text-sm transition-colors shadow-sm flex items-center gap-2 border border-slate-700">
                Kembali
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-1 p-6 overflow-hidden flex flex-col gap-6 relative z-0 main-grid">
        
        <!-- Metrics Section -->
        <div x-show="showHeader" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 shrink-0 stat-cards-row">
            
            <!-- Hero Card: Pendapatan -->
            <div class="bg-slate-900 rounded-2xl border border-slate-800 p-6 shadow-lg flex flex-col relative overflow-hidden group hover:border-emerald-500/50 transition-colors">
                <div class="absolute -right-4 -top-4 w-28 h-28 bg-emerald-950/50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-out z-0"></div>
                <div class="relative z-10 flex flex-col h-full">
                    <div class="w-12 h-12 bg-emerald-900/40 text-emerald-400 rounded-xl flex items-center justify-center mb-4 border border-emerald-800/50 shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                    </div>
                    <h3 class="text-slate-400 font-medium mb-1">Total Pendapatan</h3>
                    <h3 class="text-3xl lg:text-4xl font-black text-white tracking-tight mb-0 truncate">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
                    @if(isset($todayShipping) && $todayShipping > 0)
                    <p class="text-[11px] text-blue-400 font-medium mb-2 mt-1">+ Rp {{ number_format($todayShipping, 0, ',', '.') }} (Ongkir)</p>
                    @else
                    <div class="mb-2"></div>
                    @endif
                    
                    <div class="mt-auto pt-4 border-t border-slate-800 flex items-center gap-2">
                        @if($revenueChange > 0)
                            <span class="bg-emerald-950 text-emerald-400 text-xs font-bold px-2 py-1 rounded flex items-center gap-1 border border-emerald-900">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
                                +{{ number_format($revenueChange, 1) }}%
                            </span>
                        @elseif($revenueChange < 0)
                            <span class="bg-red-950 text-red-400 text-xs font-bold px-2 py-1 rounded flex items-center gap-1 border border-red-900">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"></polyline><polyline points="17 18 23 18 23 12"></polyline></svg>
                                {{ number_format($revenueChange, 1) }}%
                            </span>
                        @else
                            <span class="bg-slate-800 text-slate-400 text-xs font-bold px-2 py-1 rounded flex items-center gap-1 border border-slate-700">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                0%
                            </span>
                        @endif
                        <span class="text-xs text-slate-500 font-medium truncate">vs kemarin</span>
                    </div>

                    <!-- Mini Bar Chart (7 Days) -->
                    <div class="mt-4">
                        <div class="flex items-end gap-1.5 h-10 w-full">
                            @foreach($trendData as $index => $trend)
                                @php 
                                    $h = ($trend['revenue'] / max($maxTrend, 1)) * 100; 
                                    $isMax = $trend['revenue'] == $maxTrend && $maxTrend > 1;
                                @endphp
                                <div class="flex-1 rounded-t-sm relative group cursor-pointer transition-colors 
                                    {{ $trend['revenue'] > 0 ? ($isMax ? 'bg-emerald-400 shadow-[0_0_12px_rgba(52,211,153,0.4)]' : 'bg-emerald-600/70') : 'bg-slate-800/80' }} 
                                    hover:bg-emerald-300" 
                                    style="height: {{ max($h, 10) }}%">
                                    <div class="absolute bottom-full mb-1.5 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-10 pointer-events-none border border-slate-700 shadow-lg">
                                        <span class="font-bold text-emerald-400">{{ $trend['day'] }}</span>: Rp {{ number_format($trend['revenue'], 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Transaksi -->
            <div class="bg-slate-900 rounded-2xl border border-slate-800 p-6 shadow-lg flex flex-col relative overflow-hidden group hover:border-blue-500/50 transition-colors">
                <div class="absolute -right-4 -top-4 w-28 h-28 bg-blue-950/40 rounded-full group-hover:scale-150 transition-transform duration-500 ease-out z-0"></div>
                <div class="relative z-10 flex flex-col h-full">
                    <div class="w-12 h-12 bg-blue-900/40 text-blue-400 rounded-xl flex items-center justify-center mb-4 border border-blue-800/50 shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                    </div>
                    <h3 class="text-slate-400 font-medium mb-1">Total Transaksi</h3>
                    <h3 class="text-4xl font-black text-white tracking-tight">{{ $totalTransactions }}</h3>
                    <div class="mt-auto pt-4 border-t border-slate-800">
                        <p class="text-xs text-slate-500 font-medium">Transaksi Selesai</p>
                    </div>
                </div>
            </div>

            <!-- Barang Terjual -->
            <div class="bg-slate-900 rounded-2xl border border-slate-800 p-6 shadow-lg flex flex-col relative overflow-hidden group hover:border-amber-500/50 transition-colors">
                <div class="absolute -right-4 -top-4 w-28 h-28 bg-amber-950/40 rounded-full group-hover:scale-150 transition-transform duration-500 ease-out z-0"></div>
                <div class="relative z-10 flex flex-col h-full">
                    <div class="w-12 h-12 bg-amber-900/40 text-amber-400 rounded-xl flex items-center justify-center mb-4 border border-amber-800/50 shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                    </div>
                    <h3 class="text-slate-400 font-medium mb-1">Barang Terjual</h3>
                    <h3 class="text-4xl font-black text-white tracking-tight">{{ $itemsSold ?? 0 }}</h3>
                    <div class="mt-auto pt-4 border-t border-slate-800">
                        <p class="text-xs text-slate-500 font-medium">Total Unit (Pieces/Kg)</p>
                    </div>
                </div>
            </div>

            <!-- Peringatan Stok -->
            <div class="{{ $lowStockCount > 0 ? 'bg-red-950/20 border-red-900' : 'bg-slate-900 border-slate-800' }} rounded-2xl border p-6 shadow-lg flex flex-col relative overflow-hidden group hover:border-red-500/50 transition-colors">
                <div class="absolute -right-4 -top-4 w-28 h-28 {{ $lowStockCount > 0 ? 'bg-red-900/20' : 'bg-slate-800/50' }} rounded-full group-hover:scale-150 transition-transform duration-500 ease-out z-0"></div>
                <div class="relative z-10 flex flex-col h-full">
                    <div class="w-12 h-12 rounded-xl {{ $lowStockCount > 0 ? 'bg-red-900/40 text-red-400 border-red-800/50 shadow-[0_0_15px_rgba(239,68,68,0.2)]' : 'bg-slate-800/80 text-slate-500 border-slate-700/50' }} border flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                    </div>
                    <h3 class="{{ $lowStockCount > 0 ? 'text-red-400' : 'text-slate-400' }} font-medium mb-1">Peringatan Tipis</h3>
                    <h3 class="text-4xl font-black {{ $lowStockCount > 0 ? 'text-red-500' : 'text-white' }} tracking-tight">{{ $lowStockCount ?? 0 }} <span class="text-lg font-medium opacity-50">Item</span></h3>
                    <div class="mt-auto pt-4 border-t {{ $lowStockCount > 0 ? 'border-red-900/50' : 'border-slate-800' }}">
                        <p class="text-xs {{ $lowStockCount > 0 ? 'text-red-400' : 'text-slate-500' }} font-medium">Harus Segera Restock</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3 Columns Stock Status Grid -->
        <div class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-6 overflow-hidden min-h-[300px] stock-cards-row">
            
            <!-- STOK HABIS -->
            <div class="flex flex-col bg-slate-900 rounded-xl overflow-hidden border border-slate-800 shadow-lg cursor-pointer hover:border-red-900 transition-colors group" @click="activeModal = 'HABIS'">
                <div class="bg-red-950/30 p-4 flex justify-between items-center shrink-0 border-b border-red-900/30 transition-colors">
                    <h2 class="font-bold text-sm text-red-400 uppercase tracking-widest flex items-center gap-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.8)] animate-pulse"></span>
                        Stok Habis
                    </h2>
                    <span class="bg-red-950 border border-red-900 text-red-400 text-xs font-bold px-2.5 py-1 rounded-md">{{ $products->where('stock_status', 'HABIS')->count() }}</span>
                </div>
                <div class="flex-1 overflow-auto p-2 no-scrollbar bg-slate-900">
                    <table class="w-full text-sm text-left">
                        <tbody class="divide-y divide-slate-800/50">
                            @foreach($products->where('stock_status', 'HABIS') as $product)
                            <tr class="hover:bg-red-950/30 transition-colors">
                                <td class="px-4 py-3 text-slate-300 font-semibold">{{ $product->name }}</td>
                                <td class="px-4 py-3 text-right">
                                    <span class="bg-red-950/50 text-red-400 text-[10px] font-bold px-2 py-1 rounded border border-red-900/50 uppercase tracking-wider block text-center whitespace-nowrap">Habis</span>
                                </td>
                            </tr>
                            @endforeach
                            @if($products->where('stock_status', 'HABIS')->count() == 0)
                            <tr><td colspan="2" class="px-4 py-12 text-center text-slate-600 text-sm">Tidak ada stok yang habis.</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- STOK MENIPIS -->
            <div class="flex flex-col bg-slate-900 rounded-xl overflow-hidden border border-slate-800 shadow-lg cursor-pointer hover:border-amber-900/50 transition-colors group" @click="activeModal = 'MENIPIS'">
                <div class="bg-amber-950/30 p-4 flex justify-between items-center shrink-0 border-b border-amber-900/30 transition-colors">
                    <h2 class="font-bold text-sm text-amber-400 uppercase tracking-widest flex items-center gap-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 shadow-[0_0_8px_rgba(245,158,11,0.6)]"></span>
                        Stok Menipis
                    </h2>
                    <span class="bg-amber-950 border border-amber-900 text-amber-500 text-xs font-bold px-2.5 py-1 rounded-md">{{ $products->where('stock_status', 'MENIPIS')->count() }}</span>
                </div>
                <div class="flex-1 overflow-auto p-2 no-scrollbar bg-slate-900">
                    <table class="w-full text-sm text-left">
                        <tbody class="divide-y divide-slate-800/50">
                            @foreach($products->where('stock_status', 'MENIPIS') as $product)
                            <tr class="hover:bg-amber-950/30 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="text-slate-300 font-semibold mb-1 truncate">{{ $product->name }}</div>
                                    <div class="flex items-center justify-between text-[10px] text-slate-500 uppercase tracking-wider mb-1.5">
                                        <span>Sisa: <strong class="text-amber-500">{{ $product->formatted_stock }}</strong></span>
                                        <span>Min: {{ $product->min_stock ?? 10 }}</span>
                                    </div>
                                    <div class="w-full bg-slate-800 rounded-full h-1.5 overflow-hidden">
                                        @php 
                                           $stockVal = $product->total_stock ?? 0;
                                           $minVal = $product->min_stock ?? 10;
                                           $pct = min(100, ($stockVal / max($minVal, 1)) * 100);
                                        @endphp
                                        <div class="bg-amber-500 h-1.5 rounded-full transition-all duration-1000" style="width: {{ $pct }}%"></div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            @if($products->where('stock_status', 'MENIPIS')->count() == 0)
                            <tr><td class="px-4 py-12 text-center text-slate-600 text-sm">Semua stok dalam batas aman.</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- STOK AMAN -->
            <div class="flex flex-col bg-slate-900 rounded-xl overflow-hidden border border-slate-800 shadow-lg cursor-pointer hover:border-emerald-900/50 transition-colors group" @click="activeModal = 'AMAN'">
                <div class="bg-emerald-950/30 p-4 flex justify-between items-center shrink-0 border-b border-emerald-900/30 transition-colors">
                    <h2 class="font-bold text-sm text-emerald-400 uppercase tracking-widest flex items-center gap-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></span>
                        Stok Aman
                    </h2>
                    <span class="bg-emerald-950 border border-emerald-900 text-emerald-400 text-xs font-bold px-2.5 py-1 rounded-md">{{ $products->where('stock_status', 'AMAN')->count() }}</span>
                </div>
                <div class="flex-1 overflow-auto p-2 no-scrollbar bg-slate-900">
                    <table class="w-full text-sm text-left">
                        <tbody class="divide-y divide-slate-800/50">
                            @php $amanProducts = $products->where('stock_status', 'AMAN'); @endphp
                            @foreach($amanProducts->take(100) as $product)
                            <tr class="hover:bg-emerald-950/30 transition-colors">
                                <td class="px-4 py-3 text-slate-400 font-medium">{{ $product->name }}</td>
                                <td class="px-4 py-3 text-right">
                                    <span class="text-emerald-500 font-bold text-xs">{{ $product->formatted_stock }}</span>
                                </td>
                            </tr>
                            @endforeach
                            @if($amanProducts->count() > 100)
                            <tr><td colspan="2" class="px-4 py-3 text-center text-slate-500 text-xs">Menampilkan 100 dari {{ $amanProducts->count() }} produk aman.</td></tr>
                            @endif
                            @if($amanProducts->count() == 0)
                            <tr><td colspan="2" class="px-4 py-12 text-center text-slate-600 text-sm">Tidak ada data stok.</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Ticker / Marquee at bottom -->
    <div class="bg-slate-900 border-t border-slate-800 text-slate-400 py-2.5 px-4 flex items-center gap-4 text-xs font-mono shrink-0 overflow-hidden relative shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] z-20">
        <div class="font-bold text-emerald-500 shrink-0 flex items-center gap-2 z-10 bg-slate-900 pr-4 shadow-[10px_0_10px_-5px_#0f172a]">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
            ACTIVITY LOG
        </div>
        <div class="flex-1 overflow-hidden relative whitespace-nowrap py-1">
            @if(count($recentTransactions) > 0)
            <div class="animate-marquee">
                @foreach($recentTransactions as $trx)
                    <span class="inline-flex items-center gap-2 mx-6 text-sm">
                        <span class="text-slate-500 font-bold">[{{ $trx->created_at->format('H:i') }}]</span>
                        <span class="text-slate-300">Kasir <span class="text-white font-semibold">{{ $trx->user->name ?? 'Unknown' }}</span></span>
                        <span>mencatat transaksi</span>
                        <span class="text-emerald-400 font-bold">Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</span>
                        <span class="text-slate-600">({{ $trx->items_count ?? $trx->items->count() }} item)</span>
                    </span>
                @endforeach
            </div>
            @else
            <span class="text-slate-600 italic">Belum ada aktivitas transaksi hari ini...</span>
            @endif
        </div>
    </div>

    <!-- Full Screen Views for Full List (Modals) -->
    <div x-show="activeModal" style="display: none;" class="fixed inset-0 z-50 flex flex-col bg-slate-950"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95">
        
        <!-- HABIS Full View -->
        <div x-show="activeModal === 'HABIS'" class="w-full h-full flex flex-col bg-slate-950"
             x-transition:enter="transition ease-out duration-300 delay-100"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">
            <div class="px-8 py-6 border-b border-red-900/30 flex justify-between items-center bg-red-950/30 shadow-sm shrink-0">
                <h3 class="font-black text-2xl text-red-500 flex items-center gap-4 tracking-tight">
                    <span class="w-4 h-4 rounded-full bg-red-500 shadow-[0_0_12px_rgba(239,68,68,0.8)]"></span>
                    STOK HABIS ({{ $products->where('stock_status', 'HABIS')->count() }})
                </h3>
                <button @click="activeModal = null" class="px-5 py-2.5 text-slate-300 bg-slate-800 hover:bg-slate-700 rounded-lg transition-colors border border-slate-700 flex items-center gap-2 text-sm font-semibold shadow-sm">
                    Kembali
                </button>
            </div>
            <div class="p-8 overflow-y-auto flex-1 bg-slate-950">
                <table class="w-full text-left bg-slate-900 rounded-xl shadow-lg overflow-hidden border border-slate-800">
                    <thead class="text-xs uppercase bg-slate-800 text-slate-400 sticky top-0 shadow-sm border-b border-slate-700">
                        <tr>
                            <th class="px-8 py-4 font-bold">Produk</th>
                            <th class="px-8 py-4 font-bold">Kategori</th>
                            <th class="px-8 py-4 font-bold text-center">Batas Min</th>
                            <th class="px-8 py-4 font-bold text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/50 text-sm">
                        @foreach($products->where('stock_status', 'HABIS') as $product)
                        <tr class="hover:bg-red-950/30 transition-colors">
                            <td class="px-8 py-4 text-white font-semibold">{{ $product->name }}</td>
                            <td class="px-8 py-4 text-slate-500">{{ $product->category->name ?? '-' }}</td>
                            <td class="px-8 py-4 text-center text-slate-500 font-mono">{{ $product->min_stock ?? 10 }}</td>
                            <td class="px-8 py-4 text-right"><span class="bg-red-950 text-red-400 text-xs font-bold px-3 py-1.5 rounded-md border border-red-900">HABIS</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MENIPIS Full View -->
        <div x-show="activeModal === 'MENIPIS'" class="w-full h-full flex flex-col bg-slate-950"
             x-transition:enter="transition ease-out duration-300 delay-100"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">
            <div class="px-8 py-6 border-b border-amber-900/30 flex justify-between items-center bg-amber-950/30 shadow-sm shrink-0">
                <h3 class="font-black text-2xl text-amber-500 flex items-center gap-4 tracking-tight">
                    <span class="w-4 h-4 rounded-full bg-amber-500 shadow-[0_0_12px_rgba(245,158,11,0.6)]"></span>
                    STOK MENIPIS ({{ $products->where('stock_status', 'MENIPIS')->count() }})
                </h3>
                <button @click="activeModal = null" class="px-5 py-2.5 text-slate-300 bg-slate-800 hover:bg-slate-700 rounded-lg transition-colors border border-slate-700 flex items-center gap-2 text-sm font-semibold shadow-sm">
                    Kembali
                </button>
            </div>
            <div class="p-8 overflow-y-auto flex-1 bg-slate-950">
                <table class="w-full text-left bg-slate-900 rounded-xl shadow-lg overflow-hidden border border-slate-800">
                    <thead class="text-xs uppercase bg-slate-800 text-slate-400 sticky top-0 shadow-sm border-b border-slate-700">
                        <tr>
                            <th class="px-8 py-4 font-bold">Produk</th>
                            <th class="px-8 py-4 font-bold">Kategori</th>
                            <th class="px-8 py-4 font-bold text-center">Batas Min</th>
                            <th class="px-8 py-4 font-bold text-right">Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/50 text-sm">
                        @foreach($products->where('stock_status', 'MENIPIS') as $product)
                        <tr class="hover:bg-amber-950/30 transition-colors">
                            <td class="px-8 py-4 text-white font-semibold">{{ $product->name }}</td>
                            <td class="px-8 py-4 text-slate-500">{{ $product->category->name ?? '-' }}</td>
                            <td class="px-8 py-4 text-center text-slate-500 font-mono">{{ $product->min_stock ?? 10 }}</td>
                            <td class="px-8 py-4 text-right"><span class="bg-amber-950 text-amber-400 text-xs font-bold px-3 py-1.5 rounded-md border border-amber-900">{{ $product->formatted_stock }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- AMAN Full View -->
        <div x-show="activeModal === 'AMAN'" class="w-full h-full flex flex-col bg-slate-950"
             x-transition:enter="transition ease-out duration-300 delay-100"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">
            <div class="px-8 py-6 border-b border-emerald-900/30 flex justify-between items-center bg-emerald-950/30 shadow-sm shrink-0">
                <h3 class="font-black text-2xl text-emerald-500 flex items-center gap-4 tracking-tight">
                    <span class="w-4 h-4 rounded-full bg-emerald-500 shadow-[0_0_12px_rgba(16,185,129,0.5)]"></span>
                    STOK AMAN ({{ $products->where('stock_status', 'AMAN')->count() }})
                </h3>
                <button @click="activeModal = null" class="px-5 py-2.5 text-slate-300 bg-slate-800 hover:bg-slate-700 rounded-lg transition-colors border border-slate-700 flex items-center gap-2 text-sm font-semibold shadow-sm">
                    Kembali
                </button>
            </div>
            <div class="p-8 overflow-y-auto flex-1 bg-slate-950">
                <table class="w-full text-left bg-slate-900 rounded-xl shadow-lg overflow-hidden border border-slate-800">
                    <thead class="text-xs uppercase bg-slate-800 text-slate-400 sticky top-0 shadow-sm border-b border-slate-700">
                        <tr>
                            <th class="px-8 py-4 font-bold">Produk</th>
                            <th class="px-8 py-4 font-bold">Kategori</th>
                            <th class="px-8 py-4 font-bold text-center">Batas Min</th>
                            <th class="px-8 py-4 font-bold text-right">Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/50 text-sm">
                        @foreach($products->where('stock_status', 'AMAN')->take(150) as $product)
                        <tr class="hover:bg-emerald-950/30 transition-colors">
                            <td class="px-8 py-4 text-white font-semibold">{{ $product->name }}</td>
                            <td class="px-8 py-4 text-slate-500">{{ $product->category->name ?? '-' }}</td>
                            <td class="px-8 py-4 text-center text-slate-500 font-mono">{{ $product->min_stock ?? 10 }}</td>
                            <td class="px-8 py-4 text-right"><span class="text-emerald-500 font-bold text-sm">{{ $product->formatted_stock }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Auto Scroll & Auto Refresh Script -->
    <script>
        // Auto Refresh
        setTimeout(() => {
            if (window.tvData && window.tvData.activeModal === null) {
                window.location.reload();
            } else {
                setInterval(() => {
                    if (window.tvData && window.tvData.activeModal === null) window.location.reload();
                }, 5000);
            }
        }, 30000); // 30 seconds

        // Auto Scroll for TV Display
        document.addEventListener('DOMContentLoaded', () => {
            const containers = document.querySelectorAll('.overflow-auto.p-2.no-scrollbar');
            containers.forEach(container => {
                let scrollAmount = 0;
                let scrollStep = 1; // pixels
                let delay = 50; // ms
                let isScrollingDown = true;
                
                setInterval(() => {
                    // Only scroll if there's an overflow and modal is not active
                    if (container.scrollHeight > container.clientHeight && (!window.tvData || window.tvData.activeModal === null)) {
                        if (isScrollingDown) {
                            container.scrollTop += scrollStep;
                            if (container.scrollTop + container.clientHeight >= container.scrollHeight) {
                                isScrollingDown = false; // reached bottom, go back up
                            }
                        } else {
                            container.scrollTop -= scrollStep;
                            if (container.scrollTop <= 0) {
                                isScrollingDown = true; // reached top, go back down
                            }
                        }
                    }
                }, delay);
            });
        });
    </script>
</body>
</html>