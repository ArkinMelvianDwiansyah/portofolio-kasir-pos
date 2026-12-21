<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ config('app.name', 'NUSAINDAH POS') }}</title>
    
    @php $storeData = \App\Models\Store::first(); @endphp
    @if($storeData && $storeData->logo_path)
        <link rel="icon" href="{{ asset('storage/' . $storeData->logo_path) }}" type="image/png">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif
    
    <!-- Tailwind & Alpine (via Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Kustom scrollbar untuk area form agar rapi */
        .form-scrollbar::-webkit-scrollbar { width: 4px; }
        .form-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .form-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .form-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
        /* Hilangkan autofill background biru dari browser */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active{
            -webkit-box-shadow: 0 0 0 30px white inset !important;
        }
    </style>
</head>
<body class="bg-slate-50 h-screen flex items-center justify-center p-4 lg:p-6 selection:bg-emerald-500 selection:text-white relative overflow-hidden">
    
    <!-- Latar Belakang Premium: Pola Titik & Cahaya Halus -->
    <div class="absolute inset-0 z-0 opacity-40 pointer-events-none" style="background-image: radial-gradient(#cbd5e1 1.5px, transparent 1.5px); background-size: 32px 32px;"></div>
    <div class="absolute top-[-20%] left-[-10%] w-[50%] h-[50%] rounded-full bg-emerald-300/20 blur-[100px] z-0 pointer-events-none"></div>
    <div class="absolute bottom-[-20%] right-[-10%] w-[50%] h-[50%] rounded-full bg-teal-300/20 blur-[100px] z-0 pointer-events-none"></div>

    @php
        $store = \App\Models\Store::first();
        $storeName = $store->name ?? 'NUSAINDAH POS';
        
        // Cek gambar banner yang diupload user, atau gunakan gambar retail premium
        $bannerImage = $store && isset($store->login_banner) && $store->login_banner 
            ? asset('storage/' . $store->login_banner) 
            : 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&q=80&w=1920'; 
    @endphp

    <!-- Main Container Card (Glassmorphism) -->
    <div class="bg-white/80 backdrop-blur-xl rounded-[28px] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.1),0_0_0_1px_rgba(255,255,255,0.4)_inset] w-full max-w-md lg:max-w-[960px] flex overflow-hidden h-auto max-h-[calc(100vh-2rem)] lg:max-h-[calc(100vh-3rem)] border border-white/50 relative z-10">
        
        <!-- KIRI: Area Form -->
        <div class="w-full lg:w-[45%] flex flex-col relative form-scrollbar overflow-y-auto bg-transparent z-10">
            
            <div class="flex flex-col px-6 py-7 md:px-10 lg:px-10 lg:py-8 h-full w-full">
                
                <!-- Header / Brand (Menempel di atas) -->
                <div class="flex items-center mb-5">
                    @if($store && $store->logo_path)
                        <img src="{{ asset('storage/' . $store->logo_path) }}" alt="Logo Toko" class="h-12 w-auto object-contain">
                    @else
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-500 flex items-center justify-center font-bold text-white text-lg shadow-sm">
                                {{ substr($storeName, 0, 1) }}
                            </div>
                            <span class="text-xl font-bold text-slate-900 tracking-tight">{{ $storeName }}</span>
                        </div>
                    @endif
                </div>

                <!-- Form Area (Tengah secara vertikal) -->
                <div class="my-auto py-2">
                    <div class="mb-5">
                        <h1 class="text-[26px] font-extrabold text-slate-900 tracking-tight mb-1.5 leading-tight">
                            Selamat Datang
                        </h1>
                        <p class="text-slate-500 text-sm font-medium">Silakan masuk ke akun kasir Anda.</p>
                    </div>

                @if($errors->any())
                <div class="bg-red-50/50 border border-red-100 text-red-600 px-4 py-3 rounded-xl text-sm mb-6 flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 mt-0.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    <span class="mt-0.5 font-medium">Email atau kata sandi salah. Silakan coba lagi.</span>
                </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
                            </div>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                                class="peer block w-full pl-11 pr-4 py-3.5 border border-slate-200/80 bg-white/50 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:bg-white transition-all text-sm font-medium rounded-xl shadow-[0_2px_4px_rgba(0,0,0,0.02)]" 
                                placeholder="Alamat Email">
                        </div>
                    </div>

                    <div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            </div>
                            <input type="password" name="password" id="password" required 
                                class="peer block w-full pl-11 pr-12 py-3.5 border border-slate-200/80 bg-white/50 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:bg-white transition-all text-sm font-medium rounded-xl shadow-[0_2px_4px_rgba(0,0,0,0.02)]" 
                                placeholder="Kata Sandi">
                            <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-emerald-600 transition-colors focus:outline-none">
                                <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <div class="flex items-center">
                            <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-emerald-500 focus:ring-emerald-500 cursor-pointer">
                            <label for="remember" class="ml-2 block text-sm font-medium text-slate-600 cursor-pointer">Ingat saya</label>
                        </div>
                        <button type="button" onclick="forgotPassword()" class="text-sm font-medium text-slate-500 hover:text-emerald-600 transition-colors focus:outline-none">Lupa Sandi?</button>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl text-sm font-bold text-white bg-emerald-500 hover:bg-emerald-600 hover:-translate-y-0.5 hover:shadow-[0_10px_20px_-10px_rgba(16,185,129,0.5)] focus:outline-none focus:ring-4 focus:ring-emerald-500/20 transition-all duration-300">
                            Masuk Sekarang
                        </button>
                    </div>
                </form>

                <!-- Akun Demo Cepat -->
                <div class="mt-5 p-3.5 rounded-2xl bg-slate-50/90 border border-slate-200/80">
                    <div class="flex items-center justify-between gap-2 mb-2.5">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Akun Demo</span>
                        <span class="text-[11px] font-medium text-slate-500">Sandi: <code class="font-mono font-semibold text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200/70">password123</code></span>
                    </div>
                    <div class="space-y-1.5">
                        <button type="button" onclick="fillDemoLogin('owner@nusaindah.com', 'password123')" class="w-full flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-xl bg-white hover:bg-emerald-50 border border-slate-200/70 hover:border-emerald-300 text-left transition-colors group">
                            <span class="text-xs font-bold text-slate-800 group-hover:text-emerald-700 shrink-0">Owner</span>
                            <span class="text-xs font-mono text-slate-500 group-hover:text-emerald-700 truncate">owner@nusaindah.com</span>
                        </button>
                        <button type="button" onclick="fillDemoLogin('admin@nusaindah.com', 'password123')" class="w-full flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-xl bg-white hover:bg-emerald-50 border border-slate-200/70 hover:border-emerald-300 text-left transition-colors group">
                            <span class="text-xs font-bold text-slate-800 group-hover:text-emerald-700 shrink-0">Admin</span>
                            <span class="text-xs font-mono text-slate-500 group-hover:text-emerald-700 truncate">admin@nusaindah.com</span>
                        </button>
                        <button type="button" onclick="fillDemoLogin('kasir@nusaindah.com', 'password123')" class="w-full flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-xl bg-white hover:bg-emerald-50 border border-slate-200/70 hover:border-emerald-300 text-left transition-colors group">
                            <span class="text-xs font-bold text-slate-800 group-hover:text-emerald-700 shrink-0">Kasir</span>
                            <span class="text-xs font-mono text-slate-500 group-hover:text-emerald-700 truncate">kasir@nusaindah.com</span>
                        </button>
                    </div>
                </div>
                </div> <!-- End Form Area -->

                <!-- Footer (Menempel di bawah) -->
                <div class="mt-auto pt-4 text-xs font-medium text-slate-400">
                    &copy; {{ date('Y') }} {{ config('app.name', 'POS Grosir') }} &middot; v2.1.0
                </div>
            </div>
        </div>

        <!-- KANAN: Area Visual (Inner Card) -->
        <div class="hidden lg:block lg:w-[55%] relative overflow-hidden rounded-[24px] m-2.5">
            
            <!-- Gambar Asli Full Cover -->
            <img src="{{ $bannerImage }}" alt="Banner" class="absolute inset-0 w-full h-full object-cover transition-transform duration-[20s] hover:scale-110">
            
            <!-- Shadow Overlay tipis agar menyatu -->
            <div class="absolute inset-0 bg-gradient-to-tr from-slate-900/40 to-transparent pointer-events-none"></div>
            
            <!-- Tulisan kecil di pojok -->
            <div class="absolute bottom-6 left-6 right-6 text-white/90 font-medium text-sm drop-shadow-md">
                Sistem Manajemen Kasir & Inventaris Terpadu
            </div>
        </div>

    </div>

    <!-- Scripts -->
    <script>
        function fillDemoLogin(email, password) {
            const emailInput = document.getElementById('email');
            const pwdInput = document.getElementById('password');
            if (emailInput) emailInput.value = email;
            if (pwdInput) pwdInput.value = password;
            if (emailInput) emailInput.focus();
        }

        function togglePassword() {
            const pwd = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.innerHTML = '<path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path><line x1="2" x2="22" y1="2" y2="22"></line>';
            } else {
                pwd.type = 'password';
                icon.innerHTML = '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle>';
            }
        }

        function forgotPassword() {
            Swal.fire({
                icon: 'info',
                title: 'Lupa Kata Sandi?',
                text: 'Hubungi Owner toko untuk mengatur ulang kata sandi Anda.',
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#10b981',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl font-medium'
                }
            });
        }
    </script>
</body>
</html>
