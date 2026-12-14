<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'NUSAINDAH Admin') }} - Dashboard</title>
    
    @if(isset($globalStore) && $globalStore->logo_path)
        <link rel="icon" href="{{ asset('storage/' . $globalStore->logo_path) }}" type="image/png">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif
    <!-- Alpine.js is loaded via Vite -->
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- CSS & JS (via Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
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
    </style>
</head>
<body class="bg-slate-50 text-slate-900 h-screen w-screen flex overflow-hidden" x-data="{ sidebarOpen: false }">
    
    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 lg:hidden" style="display:none;"></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-300 flex flex-col shrink-0 transition-transform duration-300 ease-in-out lg:static lg:translate-x-0">
        <!-- Logo Area -->
        <div class="h-16 flex items-center justify-between px-4 lg:px-6 bg-slate-950/50 border-b border-slate-800 shrink-0">
            <div class="flex items-center gap-3 overflow-hidden">
                @if(isset($globalStore) && $globalStore->logo_path)
                    <div class="w-8 h-8 rounded overflow-hidden shrink-0 flex items-center justify-center bg-white p-0.5">
                        <img src="{{ asset('storage/' . $globalStore->logo_path) }}" alt="Logo" class="max-w-full max-h-full" style="object-fit: contain;">
                    </div>
                @else
                    <div class="w-8 h-8 rounded bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center font-bold text-white shrink-0">
                        A
                    </div>
                @endif
                <h1 class="font-bold text-lg text-white tracking-tight truncate">{{ isset($globalStore) && $globalStore->name ? $globalStore->name : 'NUSAINDAH' }} <span class="font-normal text-slate-400">POS</span></h1>
            </div>
            
            <!-- Close button for mobile -->
            <button @click="sidebarOpen = false" class="p-1.5 text-slate-400 hover:text-white bg-slate-800/50 hover:bg-slate-700 rounded-lg lg:hidden shrink-0 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1.5">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-emerald-500/20 to-transparent text-emerald-400 font-semibold border-l-2 border-emerald-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
                Dashboard
            </a>
            
            @hasrole('Owner|Admin Toko')
            <a href="{{ route('owner.display') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-300 {{ request()->routeIs('owner.display') ? 'bg-gradient-to-r from-emerald-500/20 to-transparent text-emerald-400 font-semibold border-l-2 border-emerald-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="15" rx="2" ry="2"></rect><polyline points="17 2 12 7 7 2"></polyline></svg>
                TV Monitor
            </a>
            @endhasrole
            
            @hasrole('Owner|Admin Toko')
            <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-300 {{ request()->routeIs('products.index') ? 'bg-gradient-to-r from-emerald-500/20 to-transparent text-emerald-400 font-semibold border-l-2 border-emerald-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                Katalog Produk
            </a>
            
            <a href="{{ route('stock.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-300 {{ request()->routeIs('stock.index') ? 'bg-gradient-to-r from-emerald-500/20 to-transparent text-emerald-400 font-semibold border-l-2 border-emerald-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                Manajemen Stok
            </a>

            <a href="{{ route('stock-opname.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-300 {{ request()->routeIs('stock-opname.*') ? 'bg-gradient-to-r from-emerald-500/20 to-transparent text-emerald-400 font-semibold border-l-2 border-emerald-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"></path><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                Stock Opname
            </a>
            @endhasrole

            <li>
                <a href="{{ route('transactions.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-300 {{ request()->routeIs('transactions.index') ? 'bg-gradient-to-r from-emerald-500/20 to-transparent text-emerald-400 font-semibold border-l-2 border-emerald-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                    Transaksi Kasir
                </a>
            </li>

            @hasrole('Owner|Admin Toko')
            <li>
                <a href="{{ route('reports.sales') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-300 {{ request()->routeIs('reports.*') ? 'bg-gradient-to-r from-emerald-500/20 to-transparent text-emerald-400 font-semibold border-l-2 border-emerald-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                    Laporan
                </a>
            </li>

            <li>
                <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-300 {{ request()->routeIs('settings.*') ? 'bg-gradient-to-r from-emerald-500/20 to-transparent text-emerald-400 font-semibold border-l-2 border-emerald-400' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                    Pengaturan
                </a>
            </li>
            @endhasrole
        </nav>

        <!-- Master Data Section -->
        @hasrole('Owner|Admin Toko')
        <div class="px-4 mt-6">
            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Master Data</p>
            <nav class="space-y-1">
                <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors hover:bg-slate-800 hover:text-white {{ request()->routeIs('categories.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>
                    Kategori
                </a>
                <a href="{{ route('units.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors hover:bg-slate-800 hover:text-white {{ request()->routeIs('units.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                    Satuan (Unit)
                </a>
                <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors hover:bg-slate-800 hover:text-white {{ request()->routeIs('customers.*') ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    Pelanggan
                </a>
            </nav>
        </div>
        @endhasrole

        <!-- User Profile (Bottom) -->
        <div class="p-4 border-t border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-slate-700 overflow-hidden shrink-0">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=0D8B4E&color=fff" alt="Avatar">
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name ?? 'Administrator' }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email ?? 'admin@nusaindah.com' }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="p-2 text-slate-400 hover:text-red-400 transition-colors rounded-lg hover:bg-slate-800" title="Keluar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main ContentWrapper -->
    <div class="flex-1 flex flex-col overflow-hidden">
        
        <!-- Top Navbar -->
        <header class="h-14 lg:h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 lg:px-6 shrink-0">
            <div class="flex items-center gap-3">
                <!-- Hamburger Button (Mobile) -->
                <button @click="sidebarOpen = true" class="p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                </button>
                <h2 class="text-base lg:text-lg font-semibold text-slate-800">@yield('title', 'Dashboard')</h2>
            </div>
            
            <div class="flex items-center gap-2 lg:gap-4">
                <!-- Tombol POS -->
                <a href="{{ route('pos.index') }}" class="px-3 lg:px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg text-sm font-medium transition-colors shadow-sm shadow-emerald-500/20 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                    <span class="hidden sm:inline">Buka Kasir (POS)</span>
                    <span class="sm:hidden">POS</span>
                </a>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-4 lg:p-6 bg-slate-50 transition-opacity duration-500" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 50)" :class="loaded ? 'opacity-100' : 'opacity-0'">
            @yield('content')
        </main>
        
    </div>

    <!-- Script Realtime AJAX Table -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('tableAjax', (initialSearch = '', initialStatus = '') => ({
                searchQuery: initialSearch,
                statusFilter: initialStatus,
                perPage: new URLSearchParams(window.location.search).get('per_page') || '10',
                isTableLoading: false,
                init() {
                    this.$watch('searchQuery', (value, oldValue) => {
                        if (value === oldValue) return;
                        this.updateUrlAndFetch();
                    });
                    this.$watch('statusFilter', (value, oldValue) => {
                        if (value === oldValue) return;
                        this.updateUrlAndFetch();
                    });
                    this.$watch('perPage', (value, oldValue) => {
                        if (value === oldValue) return;
                        this.updateUrlAndFetch();
                    });
                },
                updateUrlAndFetch() {
                    let url = new URL(window.location.href);
                    if (this.searchQuery) {
                        url.searchParams.set('search', this.searchQuery);
                    } else {
                        url.searchParams.delete('search');
                    }
                    if (this.statusFilter) {
                        url.searchParams.set('status', this.statusFilter);
                    } else {
                        url.searchParams.delete('status');
                    }
                    if (this.perPage && this.perPage !== '10') {
                        url.searchParams.set('per_page', this.perPage);
                    } else if (this.perPage === '10') {
                        url.searchParams.delete('per_page');
                    }
                    url.searchParams.delete('page'); // Reset pagination
                    this.fetchData(url.toString());
                    window.history.pushState({}, '', url);
                },
                fetchData(url) {
                    this.isTableLoading = true;
                    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(res => res.text())
                        .then(html => {
                            const doc = new DOMParser().parseFromString(html, 'text/html');
                            const newContent = doc.querySelector('#table-container');
                            const currentContainer = document.getElementById('table-container');
                            if (newContent && currentContainer) {
                                currentContainer.innerHTML = newContent.innerHTML;
                                // Re-initialize Alpine in the new DOM to ensure edit buttons work
                                if (window.Alpine) {
                                    window.Alpine.initTree(currentContainer);
                                }
                            }
                            this.isTableLoading = false;
                        })
                        .catch(() => {
                            this.isTableLoading = false;
                        });
                },
                handlePaginationClick(event) {
                    const link = event.target.closest('nav[role=navigation] a');
                    if (link) {
                        event.preventDefault();
                        this.fetchData(link.href);
                        window.history.pushState({}, '', link.href);
                    }
                }
            }));
        });

        // SweetAlert2 Global Configurations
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

        // Konfigurasi Backdrop Blur Default untuk Modal
        const swalModalDefaults = {
            scrollbarPadding: false,
            heightAuto: false,
            backdrop: 'rgba(15, 23, 42, 0.4) backdrop-blur-sm',
            customClass: {
                popup: 'sa-popup-rounded shadow-2xl border border-slate-100',
                confirmButton: 'sa-btn-rounded shadow-sm',
                cancelButton: 'sa-btn-rounded'
            }
        };

        // Tampilkan Notifikasi Flash dari Laravel (Success / Error / Validation)
        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: '{{ session("success") }}'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                ...swalModalDefaults,
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session("error") }}',
                confirmButtonColor: '#10b981'
            });
        @endif

        @if($errors->any())
            Swal.fire({
                ...swalModalDefaults,
                icon: 'error',
                title: 'Validasi Gagal!',
                html: '<ul class="text-left text-sm text-slate-600 list-disc pl-4">' +
                      @foreach($errors->all() as $error)
                      '<li>{!! addslashes($error) !!}</li>' +
                      @endforeach
                      '</ul>',
                confirmButtonColor: '#10b981'
            });
        @endif

        // Fungsi Global untuk Konfirmasi Delete (SweetAlert)
        function confirmDelete(formElement, entityName = 'Data ini') {
            Swal.fire({
                ...swalModalDefaults,
                title: 'Apakah Anda Yakin?',
                text: entityName + " akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    formElement.submit();
                }
            });
        }
    </script>
</body>
</html>
