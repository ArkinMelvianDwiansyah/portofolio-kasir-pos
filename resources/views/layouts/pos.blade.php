<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS - {{ config('app.name', 'NUSAINDAH') }}</title>
    
    @if(isset($globalStore) && $globalStore->logo_path)
        <link rel="icon" href="{{ asset('storage/' . $globalStore->logo_path) }}" type="image/png">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif
    <!-- Prevent zoom on mobile devices for native app feel -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Alpine.js is loaded via Vite -->
    
    <!-- CSS & JS (via Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Force override SweetAlert2 defaults that break layout */
        html.swal2-shown, body.swal2-shown {
            height: 100vh !important;
            overflow: hidden !important;
            padding-right: 0 !important;
        }
        
        /* Ensure custom classes work even if Tailwind purges them */
        .sa-popup-rounded { border-radius: 1rem !important; }
        .sa-btn-rounded { border-radius: 0.5rem !important; padding: 0.5rem 1rem !important; font-weight: 500 !important; }
        
        /* Light Theme Overrides */
        body.theme-light { background-color: #f1f5f9 !important; color: #0f172a !important; }
        .theme-light .bg-slate-950 { background-color: #f1f5f9 !important; }
        .theme-light .bg-slate-900 { background-color: #f1f5f9 !important; border-color: #e2e8f0 !important; }
        .theme-light .bg-slate-800 { background-color: #ffffff !important; border-color: #e2e8f0 !important; shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05) !important; }
        .theme-light .bg-slate-700 { background-color: #f8fafc !important; border-color: #e2e8f0 !important; }
        .theme-light .bg-slate-600 { background-color: #e2e8f0 !important; border-color: #cbd5e1 !important; }
        .theme-light .bg-slate-800\/50 { background-color: rgba(255, 255, 255, 0.95) !important; border-color: #e2e8f0 !important; }
        .theme-light .bg-slate-900\/50 { background-color: #f1f5f9 !important; border-color: #e2e8f0 !important; }
        .theme-light .bg-slate-800\/80 { background-color: rgba(255, 255, 255, 0.95) !important; border-color: #e2e8f0 !important; }
        .theme-light .bg-slate-900\/80 { background-color: rgba(241, 245, 249, 0.95) !important; border-color: #e2e8f0 !important; }
        .theme-light .bg-slate-700\/50 { background-color: rgba(248, 250, 252, 0.9) !important; }

        .theme-light .border-slate-800 { border-color: #e2e8f0 !important; }
        .theme-light .border-slate-700 { border-color: #e2e8f0 !important; }
        .theme-light .border-slate-600 { border-color: #cbd5e1 !important; }
        .theme-light .border-slate-500 { border-color: #cbd5e1 !important; }
        
        .theme-light .text-white:not(.always-white) { color: #0f172a !important; }
        .theme-light .text-slate-50 { color: #0f172a !important; }
        .theme-light .text-slate-100 { color: #0f172a !important; }
        .theme-light .text-slate-200 { color: #1e293b !important; }
        .theme-light .text-slate-300 { color: #334155 !important; }
        .theme-light .text-slate-400 { color: #475569 !important; }
        .theme-light .text-slate-500 { color: #64748b !important; }
        .theme-light .text-slate-600 { color: #94a3b8 !important; }
        
        /* High Contrast Text Adjustments for Light Mode */
        .theme-light .text-emerald-400 { color: #059669 !important; }
        .theme-light .text-sky-400 { color: #0284c7 !important; }
        .theme-light .text-red-400 { color: #dc2626 !important; }
        
        /* Custom Empty Card Background */
        .card-empty { background-color: #0f172a !important; border-color: #1e293b !important; }
        .theme-light .card-empty { background-color: #e2e8f0 !important; border-color: #cbd5e1 !important; }

        .theme-light .hover\:bg-slate-700:hover { background-color: #e2e8f0 !important; }
        .theme-light .hover\:bg-slate-600:hover { background-color: #cbd5e1 !important; }
        
        /* Fix Emerald Hover & Text in Light Theme */
        .theme-light .hover\:bg-emerald-600:hover { background-color: #059669 !important; }
        .theme-light .group:hover .group-hover\:bg-emerald-500 { background-color: #10b981 !important; color: #ffffff !important; }
        .theme-light .group\/btn:hover .group-hover\/btn\:text-white { color: #ffffff !important; }
        .theme-light .group:hover .group-hover\:text-white { color: #ffffff !important; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.min.js"></script>
</head>
<body class="bg-slate-900 text-slate-100 overflow-hidden h-screen w-screen flex flex-col selection:bg-emerald-500 selection:text-white transition-colors duration-300"
      :class="isLight ? 'theme-light' : ''"
      x-data="{ isLight: localStorage.getItem('posTheme') === 'light' }" 
      x-init="$watch('isLight', val => localStorage.setItem('posTheme', val ? 'light' : 'dark'))">
    
    <!-- Top Navigation Bar / Header -->
    <header class="h-16 bg-slate-800/80 backdrop-blur-md border-b border-slate-700 flex items-center justify-between px-4 sm:px-6 shrink-0 z-10 shadow-sm">
        <div class="flex items-center gap-3 sm:gap-4">
            @if(isset($globalStore) && $globalStore->logo_path)
                <div class="w-8 h-8 rounded shrink-0 flex items-center justify-center bg-white p-0.5 shadow-lg shadow-emerald-500/30 overflow-hidden">
                    <img src="{{ asset('storage/' . $globalStore->logo_path) }}" alt="Logo" class="max-w-full max-h-full" style="object-fit: contain;">
                </div>
            @else
                <div class="w-8 h-8 rounded bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center font-bold text-white shadow-lg shadow-emerald-500/30 shrink-0">
                    A
                </div>
            @endif
            <h1 class="font-bold text-base sm:text-lg tracking-tight truncate">{{ isset($globalStore) && $globalStore->name ? $globalStore->name : 'NUSAINDAH' }} <span class="font-normal text-slate-400">POS</span></h1>
        </div>
        
        <div class="flex items-center gap-2 sm:gap-4">
            <div class="hidden sm:block text-sm text-slate-400">
                <span class="block text-right">{{ auth()->user()->name ?? 'Kasir Tamu' }}</span>
                <span class="block text-xs text-slate-500">{{ now()->format('d M Y - H:i') }}</span>
            </div>
            <div class="hidden sm:block w-10 h-10 rounded-full bg-slate-700 border border-slate-600 overflow-hidden">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'K') }}&background=0D8B4E&color=fff" alt="User Avatar" class="w-full h-full object-cover">
            </div>
            
            <div class="hidden sm:block h-6 w-px bg-slate-700 mx-2"></div>

            <x-theme-switcher variant="dark" />

            <!-- Theme Toggle -->
            <button @click="isLight = !isLight" class="p-2 text-slate-400 hover:text-white bg-slate-800 hover:bg-slate-700 rounded-lg transition-colors border border-slate-700" title="Ganti Tema">
                <svg x-show="!isLight" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M1 12h2M21 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/></svg>
                <svg x-show="isLight" style="display: none;" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
            </button>
            
            <a href="{{ route('dashboard') }}" class="p-2 text-slate-400 hover:text-white bg-slate-800 hover:bg-slate-700 rounded-lg transition-colors border border-slate-700" title="Keluar dari POS">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
            </a>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1 overflow-hidden flex relative">
        @yield('content')
    </main>

    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: '{{ session("success") }}'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session("error") }}',
                confirmButtonColor: '#10b981'
            });
        @endif
    </script>
</body>
</html>

