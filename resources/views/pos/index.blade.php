@extends('layouts.pos')

@section('content')
<div class="flex-1 flex w-full h-full" x-data="posSystem()">
    
    <!-- Bagian Kiri: Area Produk (70% on Desktop, 100% on Mobile) -->
    <div class="w-full lg:w-8/12 flex flex-col bg-slate-900 lg:border-r lg:border-slate-700 h-full">
        
        <!-- Header Produk & Search -->
        <div class="p-4 bg-slate-800/50 backdrop-blur-sm border-b border-slate-700 flex flex-col gap-4">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3">
                <div>
                    <h2 class="text-xl font-bold text-slate-100">Kasir Utama</h2>
                    <p class="text-sm text-slate-400">Pilih produk untuk ditambahkan ke keranjang</p>
                </div>
                
                <div class="flex items-center gap-2 sm:gap-3">
                    <button @click="refreshProducts()" 
                            class="p-2 sm:p-2.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-slate-300 hover:text-white transition-colors border border-slate-700 shadow-sm flex items-center justify-center shrink-0" 
                            title="Refresh Data Produk & Stok">
                        <svg :class="isRefreshing ? 'animate-spin text-emerald-500' : ''" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><path d="M3 3v5h5"></path><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"></path><path d="M16 16h5v5"></path></svg>
                    </button>
                    <div class="relative w-full sm:w-72">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" /></svg>
                        </div>
                        <input x-model="searchQuery" @keydown.enter.prevent="handleBarcodeEnter()" type="text" class="block w-full pl-10 pr-3 py-2 border border-slate-600 rounded-lg bg-slate-700 text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 sm:text-sm" placeholder="Cari nama produk, SKU, atau scan barcode...">
                    </div>
                </div>
            </div>
            
            <!-- Filter Kategori (Horizontal Scroll) -->
            <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-hide">
                <button @click="selectedCategory = 'all'" 
                        :class="selectedCategory === 'all' ? 'bg-emerald-500 text-white always-white border-emerald-500' : 'bg-slate-800 text-slate-300 border-slate-700 hover:bg-slate-700'"
                        class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full border text-sm font-medium whitespace-nowrap transition-colors shrink-0">
                    <svg class="w-4 h-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                    <span>Semua</span>
                </button>
                @foreach($categories as $category)
                <button @click="selectedCategory = '{{ $category->id }}'" 
                        :class="selectedCategory === '{{ $category->id }}' ? 'bg-emerald-500 text-white always-white border-emerald-500' : 'bg-slate-800 text-slate-300 border-slate-700 hover:bg-slate-700'"
                        class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full border text-sm font-medium whitespace-nowrap transition-colors shrink-0">
                    <x-category-icon :icon="$category->icon" class="w-4 h-4 shrink-0" />
                    <span>{{ $category->name }}</span>
                </button>
                @endforeach
            </div>
        </div>

        <!-- Grid Produk -->
        <div class="flex-1 p-3 sm:p-4 overflow-y-auto bg-slate-900/50">
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-3 sm:gap-4">
                
                <template x-for="product in paginatedProducts" :key="product.id">
                    <div :class="product.stock == 0 ? 'card-empty shadow-none' : 'bg-slate-800 border-slate-700 hover:border-emerald-500 hover:shadow-[0_0_15px_rgba(16,185,129,0.2)]'" class="rounded-xl border overflow-hidden transition-all group flex flex-col h-full relative">
                        
                        <!-- Lencana Stok -->
                        <div class="absolute top-2 right-2 px-2 py-1 rounded border text-xs font-bold z-10" 
                             :class="product.stock == 0 ? 'bg-red-500 text-white always-white border-red-500 shadow-md shadow-red-500/20' : (product.stock <= product.min_stock ? 'bg-yellow-500 text-slate-900 border-transparent shadow-md shadow-yellow-500/20' : 'bg-emerald-500 text-white always-white border-emerald-500 shadow-md shadow-emerald-500/20')"
                             x-text="product.stock == 0 ? 'Stok Habis' : product.stock_formatted"></div>

                        <!-- Gambar Produk -->
                        <div class="h-32 w-full bg-slate-700 relative overflow-hidden transition-all" 
                             :class="product.stock > 0 ? 'cursor-pointer' : 'cursor-not-allowed grayscale opacity-50'"
                             @click="product.stock > 0 && !product.is_multi_unit ? addToCart(product, 'base') : null">
                            <template x-if="product.photo_url">
                                <img :src="product.photo_url" :alt="product.name" loading="lazy" width="240" height="128"
                                     class="w-full h-full object-cover transition-transform duration-500"
                                     :class="product.stock > 0 ? 'group-hover:scale-110' : ''">
                            </template>
                            <template x-if="!product.photo_url">
                                <div class="absolute inset-0 flex items-center justify-center text-slate-500 font-medium transition-transform duration-500"
                                     :class="product.stock > 0 ? 'group-hover:scale-110' : ''">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                            </template>
                        </div>
                        
                        <!-- Info Produk -->
                        <div class="p-3 flex-1 flex flex-col">
                            <h3 class="text-sm font-semibold text-white leading-tight line-clamp-2 mb-2" 
                                :class="product.stock > 0 ? 'cursor-pointer' : ''"
                                @click="product.stock > 0 && !product.is_multi_unit ? addToCart(product, 'base') : null" 
                                x-text="product.name"></h3>
                            
                            <!-- Mode Multi Unit (Grosir/Ecer) -->
                            <template x-if="product.is_multi_unit">
                                <div class="mt-auto flex flex-col gap-1.5">
                                    <button @click="addToCart(product, 'alt')" 
                                            :disabled="product.stock == 0"
                                            :class="product.stock == 0 ? 'opacity-50 cursor-not-allowed bg-slate-700' : 'bg-slate-700 hover:bg-emerald-600 group/btn'"
                                            class="w-full text-white text-xs font-semibold py-1.5 rounded transition-colors flex justify-between px-2 items-center">
                                        <span x-text="'+ 1 ' + product.alt_unit_name" class="text-slate-300" :class="product.stock > 0 ? 'group-hover/btn:text-white' : ''"></span>
                                        <span class="text-emerald-400" :class="product.stock > 0 ? 'group-hover/btn:text-white' : ''" x-text="formatRupiah(product.alt_sell_price)"></span>
                                    </button>
                                    <button @click="addToCart(product, 'base')" 
                                            :disabled="product.stock == 0"
                                            :class="product.stock == 0 ? 'opacity-50 cursor-not-allowed bg-slate-700' : 'bg-slate-700 hover:bg-emerald-600 group/btn'"
                                            class="w-full text-white text-xs font-semibold py-1.5 rounded transition-colors flex justify-between px-2 items-center">
                                        <span x-text="'+ 1 ' + product.base_unit_name" class="text-slate-300" :class="product.stock > 0 ? 'group-hover/btn:text-white' : ''"></span>
                                        <span class="text-emerald-400" :class="product.stock > 0 ? 'group-hover/btn:text-white' : ''" x-text="formatRupiah(product.price)"></span>
                                    </button>
                                </div>
                            </template>

                            <!-- Mode Standard (Single Unit) -->
                            <template x-if="!product.is_multi_unit">
                                <div class="mt-auto flex justify-between items-end" 
                                     :class="product.stock > 0 ? 'cursor-pointer' : ''"
                                     @click="product.stock > 0 ? addToCart(product, 'base') : null">
                                    <span class="text-emerald-400 font-bold" x-text="formatRupiah(product.price)"></span>
                                    <div class="w-6 h-6 rounded text-white flex items-center justify-center transition-colors"
                                         :class="product.stock == 0 ? 'bg-slate-700 opacity-50' : 'bg-slate-700 group-hover:bg-emerald-500'">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                    </div>
                                </div>
                            </template>

                        </div>
                    </div>
                </template>

                <!-- Pesan jika tidak ada produk -->
                <div x-show="filteredProducts.length === 0" class="col-span-full py-12 flex flex-col items-center justify-center text-slate-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-3 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <p class="text-lg">Produk tidak ditemukan</p>
                </div>
                
                <!-- Pagination Controls -->
                <div x-show="filteredProducts.length > 0" class="col-span-full mt-4 flex flex-col sm:flex-row justify-between items-center gap-4 bg-slate-800 p-3 rounded-xl border border-slate-700">
                    <div class="flex items-center gap-2 text-sm text-slate-300">
                        <span>Tampil:</span>
                        <select x-model="perPage" @change="currentPage = 1" class="bg-slate-700 border border-slate-600 rounded-lg text-white px-2 py-1 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="30">30</option>
                            <option value="40">40</option>
                            <option value="50">50</option>
                            <option value="all">Semua</option>
                        </select>
                        <span>dari <span x-text="filteredProducts.length"></span> produk</span>
                    </div>
                    
                    <div class="flex items-center gap-2" x-show="perPage !== 'all' && totalPages > 1">
                        <button @click="if(currentPage > 1) currentPage--" :disabled="currentPage === 1" :class="currentPage === 1 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-slate-600'" class="p-1.5 bg-slate-700 rounded-lg text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        </button>
                        <span class="text-sm font-medium text-slate-300 mx-2">
                            Hal <span x-text="currentPage" class="text-white"></span> / <span x-text="totalPages" class="text-white"></span>
                        </span>
                        <button @click="if(currentPage < totalPages) currentPage++" :disabled="currentPage === totalPages" :class="currentPage === totalPages ? 'opacity-50 cursor-not-allowed' : 'hover:bg-slate-600'" class="p-1.5 bg-slate-700 rounded-lg text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                    </div>
                </div>

            </div>
        </div>

        <!-- Floating Cart Button (Mobile Only) -->
        <button @click="mobileCartOpen = true" class="lg:hidden absolute bottom-6 right-6 z-30 bg-emerald-500 hover:bg-emerald-600 text-white rounded-full p-4 shadow-[0_10px_25px_-5px_rgba(16,185,129,0.5)] flex items-center justify-center transition-transform hover:scale-105">
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                <span x-show="cart.length > 0" x-text="cart.length" class="absolute -top-2 -right-3 bg-red-500 text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center shadow-sm"></span>
            </div>
        </button>

        <!-- Mobile Overlay -->
        <div x-show="mobileCartOpen" @click="mobileCartOpen = false" class="fixed inset-0 bg-black/50 z-40 lg:hidden" style="display: none;" x-transition.opacity></div>
    </div>

        <!-- Bagian Kanan: Keranjang & Pembayaran (30% Desktop, Sliding Drawer on Mobile) -->
    <div :class="mobileCartOpen ? 'translate-x-0' : 'translate-x-full lg:translate-x-0'" class="absolute inset-y-0 right-0 lg:relative w-full sm:w-[400px] lg:w-4/12 flex flex-col bg-slate-800 z-50 lg:z-20 shadow-[-10px_0_30px_-15px_rgba(0,0,0,0.5)] overflow-hidden transition-transform duration-300 ease-in-out h-full">
        
        <!-- PANE 1: KERANJANG -->
        <div x-show="activePane === 'cart'" 
             x-transition:enter="transition ease-out duration-300 transform" 
             x-transition:enter-start="-translate-x-full" 
             x-transition:enter-end="translate-x-0" 
             x-transition:leave="transition ease-in duration-300 transform absolute" 
             x-transition:leave-start="translate-x-0" 
             x-transition:leave-end="-translate-x-full" 
             :class="!isLight ? 'bg-slate-800' : 'bg-white'"
             class="flex flex-col h-full w-full">
            
            <!-- Header Keranjang -->
            <div :class="!isLight ? 'border-slate-700 bg-slate-800/80' : 'border-slate-200 bg-white/80'" class="p-4 border-b backdrop-blur flex justify-between items-center z-20">
                <div class="flex items-center gap-2">
                    <button @click="mobileCartOpen = false" class="lg:hidden p-1 mr-1 text-slate-400 hover:text-white rounded bg-slate-700/50 hover:bg-slate-700">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                    <h2 :class="!isLight ? 'text-white' : 'text-slate-800'" class="text-lg font-bold flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-emerald-500"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                        Pesanan
                    </h2>
                </div>
                <button @click="clearCart()" x-show="cart.length > 0" class="text-xs text-red-400 hover:text-red-300 bg-red-400/10 hover:bg-red-400/20 px-2 py-1 rounded transition-colors">
                    Kosongkan
                </button>
            </div>

            <!-- Daftar Item Keranjang -->
            <div class="flex-1 overflow-y-auto p-4 space-y-3">
                <template x-for="(item, index) in cart" :key="item.cartId">
                    <div class="bg-slate-700/50 rounded-lg p-3 border border-slate-600 flex flex-col gap-2 relative group">
                        <button @click="removeFromCart(index)" class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-slate-600 hover:bg-red-500 text-white always-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all shadow-lg border border-slate-500 hover:border-red-400 z-10">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </button>
                        
                        <div class="flex justify-between items-start">
                            <h4 class="text-sm font-medium text-slate-100 pr-4" x-text="item.name"></h4>
                            <span class="text-sm font-bold text-emerald-400" x-text="formatRupiah(item.price * item.quantity)"></span>
                        </div>
                        
                        <div class="flex justify-between items-center mt-1">
                            <span class="text-xs text-slate-400" x-text="formatRupiah(item.price) + ' / ' + (item.sale_unit === 'alt' ? item.alt_unit_name : item.base_unit_name)"></span>
                            
                            <!-- Kontrol Kuantitas -->
                            <div class="flex items-center bg-slate-900 rounded-md border border-slate-600">
                                <button @click="updateQuantity(index, -1)" class="w-7 h-7 flex items-center justify-center text-slate-300 hover:text-white hover:bg-slate-600 rounded-l-md transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                </button>
                                <input type="number" x-model.number="item.quantity" @change="validateQuantity(index)" class="w-12 h-7 bg-slate-800 border border-slate-600 rounded text-center text-sm text-slate-100 font-semibold focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 p-0 shadow-inner" min="0.01" step="any" title="Ketik kuantitas" autocomplete="off">
                                <button @click="updateQuantity(index, 1)" class="w-7 h-7 flex items-center justify-center text-slate-300 hover:text-white hover:bg-slate-600 rounded-r-md transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- State Kosong -->
                <div x-show="cart.length === 0" class="h-full flex flex-col items-center justify-center text-slate-500 opacity-70">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                    <p class="text-sm font-medium">Keranjang masih kosong</p>
                    <p class="text-xs mt-1">Pilih produk di sebelah kiri</p>
                </div>
            </div>

            <!-- Ringkasan & Tombol Bayar -->
            <div class="p-5 border-t border-slate-700 bg-slate-900 shadow-[0_-10px_20px_rgba(0,0,0,0.2)]">
                <div class="mb-4">
                    <label class="block text-xs font-medium text-slate-400 mb-1">Pelanggan (Opsional)</label>
                    <select x-model="customerId" class="block w-full px-3 py-2 border border-slate-700 bg-slate-800 text-slate-100 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                        <option value="">-- Pelanggan Umum --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone ?? 'Tidak ada No HP' }})</option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Discount & Shipping Toggles -->
                <div class="flex gap-3 mb-4 border-b border-slate-800 pb-4">
                    <button @click="showDiscount = !showDiscount; if(!showDiscount) { discountInput = ''; discountInputFormatted = ''; }" 
                            class="flex-1 py-2 px-3 rounded-lg border text-sm font-semibold flex justify-center items-center gap-2 transition-all" 
                            :class="showDiscount || discountInput > 0 ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-500' : 'bg-slate-800 border-slate-700 text-slate-400 hover:bg-slate-700 hover:text-slate-300'">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                        <span x-text="showDiscount ? 'Batal Diskon' : 'Tambah Diskon'"></span>
                    </button>
                    <button @click="showShipping = !showShipping; if(!showShipping) { shippingInput = ''; shippingInputFormatted = ''; }" 
                            class="flex-1 py-2 px-3 rounded-lg border text-sm font-semibold flex justify-center items-center gap-2 transition-all" 
                            :class="showShipping || shippingInput > 0 ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-500' : 'bg-slate-800 border-slate-700 text-slate-400 hover:bg-slate-700 hover:text-slate-300'">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                        <span x-text="showShipping ? 'Batal Ongkir' : 'Tambah Ongkir'"></span>
                    </button>
                </div>
                
                <!-- Discount Input -->
                <div x-show="showDiscount" x-collapse class="mb-3">
                    <div class="flex items-center bg-slate-800 border border-slate-600 rounded-lg overflow-hidden focus-within:border-emerald-500 focus-within:ring-1 focus-within:ring-emerald-500 transition-all shadow-sm">
                        <button @click="discountType = 'nominal'; discountInput = ''; discountInputFormatted = ''" class="px-3 py-2 text-xs font-bold transition-colors" :class="discountType === 'nominal' ? 'bg-emerald-500 text-white always-white' : 'text-slate-400 hover:text-slate-300'">Rp</button>
                        <button @click="discountType = 'percent'; discountInput = ''; discountInputFormatted = ''" class="px-3 py-2 text-xs font-bold transition-colors border-r border-slate-700" :class="discountType === 'percent' ? 'bg-emerald-500 text-white always-white' : 'text-slate-400 hover:text-slate-300'">%</button>
                        <input type="text" x-model="discountInputFormatted" @input="formatDiscountInput" class="w-full bg-transparent border-none text-slate-100 text-sm focus:ring-0 placeholder-slate-500 text-right pr-3" :placeholder="discountType === 'nominal' ? '0' : '0...100'" autocomplete="off">
                    </div>
                </div>
                
                <!-- Shipping Input -->
                <div x-show="showShipping" x-collapse class="mb-3">
                    <div class="flex items-center bg-slate-800 border border-slate-600 rounded-lg overflow-hidden focus-within:border-emerald-500 focus-within:ring-1 focus-within:ring-emerald-500 transition-all shadow-sm">
                        <div class="px-3 py-2 text-xs font-bold text-slate-400 border-r border-slate-700">Rp</div>
                        <input type="text" x-model="shippingInputFormatted" @input="formatShippingInput" class="w-full bg-transparent border-none text-slate-100 text-sm focus:ring-0 placeholder-slate-500 text-right pr-3" placeholder="Biaya Ongkir" autocomplete="off">
                    </div>
                </div>

                <div class="space-y-2 mb-5">
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-400">Subtotal</span>
                        <span class="text-white font-medium" x-text="formatRupiah(subtotal)"></span>
                    </div>
                    <div x-show="calculatedDiscount > 0" class="flex justify-between text-sm text-red-400">
                        <span>Diskon <span x-show="discountType === 'percent'" x-text="'(' + discountInput + '%)'"></span></span>
                        <span x-text="'- ' + formatRupiah(calculatedDiscount)"></span>
                    </div>
                    <div x-show="taxAmount > 0" class="flex justify-between text-sm text-amber-400">
                        <span x-text="taxName + ' (' + taxRate + '%)'"></span>
                        <span x-text="'+ ' + formatRupiah(taxAmount)"></span>
                    </div>
                    <div x-show="shippingInput > 0" class="flex justify-between text-sm text-sky-400">
                        <span>Ongkos Kirim</span>
                        <span x-text="'+ ' + formatRupiah(shippingInput)"></span>
                    </div>
                    <div class="border-t border-slate-700 pt-3 flex justify-between">
                        <span class="text-base font-bold text-slate-300">Total Tagihan</span>
                        <span class="text-2xl font-black text-emerald-400 tracking-tight" x-text="formatRupiah(total)"></span>
                    </div>
                </div>

                <button @click="processPayment()" 
                        :disabled="cart.length === 0"
                        :class="cart.length === 0 ? 'bg-slate-700 text-slate-500 cursor-not-allowed' : 'bg-emerald-500 hover:bg-emerald-400 text-white always-white shadow-lg shadow-emerald-500/30 transform hover:-translate-y-0.5'"
                        class="w-full py-4 rounded-xl font-bold text-lg flex items-center justify-center gap-2 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                    BAYAR SEKARANG
                </button>
            </div>
        </div>

        <!-- PANE 2: PEMBAYARAN -->
        <div x-show="activePane === 'payment'" style="display: none;"
             x-transition:enter="transition ease-out duration-300 transform" 
             x-transition:enter-start="translate-x-full" 
             x-transition:enter-end="translate-x-0" 
             x-transition:leave="transition ease-in duration-300 transform absolute" 
             x-transition:leave-start="translate-x-0" 
             x-transition:leave-end="translate-x-full" 
             :class="!isLight ? 'bg-slate-800' : 'bg-white'"
             class="flex flex-col h-full w-full z-30">
            
            <!-- Header Pembayaran -->
            <div :class="!isLight ? 'border-slate-700 bg-slate-800/80' : 'border-slate-200 bg-white/80'" class="p-4 border-b backdrop-blur flex items-center gap-3 z-40">
                <button @click="activePane = 'cart'" :class="!isLight ? 'bg-slate-700 hover:bg-slate-600 text-white always-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700'" class="w-8 h-8 rounded-full flex items-center justify-center transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                </button>
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-emerald-500"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                    Selesaikan Pembayaran
                </h2>
            </div>

            <!-- Body Pembayaran -->
            <div class="flex-1 overflow-y-auto p-5 space-y-6">
                
                <!-- Ringkasan Total Tagihan -->
                <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-xl p-4 text-center">
                    <p class="text-emerald-400 font-medium mb-1">Total Tagihan</p>
                    <p class="text-4xl font-black text-white tracking-tight" x-text="formatRupiah(total)"></p>
                </div>

                <!-- Pilihan Metode Pembayaran -->
                <div class="space-y-3">
                    <p class="text-sm font-medium text-slate-300">Pilih Metode Pembayaran</p>
                    <div class="grid grid-cols-3 gap-3">
                        <button @click="paymentMethod = 'cash'" :class="paymentMethod === 'cash' ? 'bg-emerald-500 text-white always-white border-emerald-500 shadow-lg shadow-emerald-500/20' : 'bg-slate-800 text-slate-300 border-slate-700 hover:bg-slate-700'" class="p-3 rounded-xl border flex flex-col items-center gap-2 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg>
                            <span class="text-sm font-semibold">Tunai</span>
                        </button>
                        
                        <button @click="{{ $store->bankAccounts->count() > 0 ? 'paymentMethod = \'transfer\'' : '' }}" :class="paymentMethod === 'transfer' ? 'bg-emerald-500 text-white always-white border-emerald-500 shadow-lg shadow-emerald-500/20' : 'bg-slate-800 text-slate-300 border-slate-700 hover:bg-slate-700'" class="p-3 rounded-xl border flex flex-col items-center gap-2 transition-all {{ $store->bankAccounts->count() > 0 ? '' : 'opacity-50 cursor-not-allowed' }}" {{ $store->bankAccounts->count() > 0 ? '' : 'title="Rekening Bank belum diatur di Pengaturan"' }}>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="M7 15h0M2 9.5h20"></path></svg>
                            <span class="text-sm font-semibold">Transfer</span>
                        </button>

                        <button @click="{{ $store->qris_image_path ? 'paymentMethod = \'qris\'' : '' }}" :class="paymentMethod === 'qris' ? 'bg-emerald-500 text-white always-white border-emerald-500 shadow-lg shadow-emerald-500/20' : 'bg-slate-800 text-slate-300 border-slate-700 hover:bg-slate-700'" class="p-3 rounded-xl border flex flex-col items-center gap-2 transition-all {{ $store->qris_image_path ? '' : 'opacity-50 cursor-not-allowed' }}" {{ $store->qris_image_path ? '' : 'title="QRIS belum diatur di Pengaturan"' }}>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><rect x="7" y="7" width="3" height="3"></rect><rect x="14" y="7" width="3" height="3"></rect><rect x="7" y="14" width="3" height="3"></rect><rect x="14" y="14" width="3" height="3"></rect></svg>
                            <span class="text-sm font-semibold">QRIS</span>
                        </button>
                    </div>
                </div>

                <!-- Input Jumlah Uang (Hanya jika Cash) -->
                <div x-show="paymentMethod === 'cash'" x-collapse>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-300">Uang Diterima (Rp)</label>
                        <input type="text" x-model="cashReceivedFormatted" @input="formatCashInput" class="w-full bg-slate-800 border border-slate-600 rounded-xl px-4 py-3 text-slate-100 font-bold text-lg focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500" placeholder="0" autocomplete="off">
                        
                        <!-- Quick Cash Buttons -->
                        <div class="flex gap-2 mt-2">
                            <button @click="cashReceived = total; cashReceivedFormatted = formatRupiahNumber(total)" class="flex-1 py-2 px-2 bg-slate-700 hover:bg-slate-600 rounded-lg border border-slate-600 text-xs font-semibold text-slate-300 transition-colors">Uang Pas</button>
                            <button @click="let val = Math.ceil(total / 50000) * 50000; cashReceived = val; cashReceivedFormatted = formatRupiahNumber(val)" class="flex-1 py-2 px-2 bg-slate-700 hover:bg-slate-600 rounded-lg border border-slate-600 text-xs font-semibold text-slate-300 transition-colors">Bulat 50k</button>
                            <button @click="let val = Math.ceil(total / 100000) * 100000; cashReceived = val; cashReceivedFormatted = formatRupiahNumber(val)" class="flex-1 py-2 px-2 bg-slate-700 hover:bg-slate-600 rounded-lg border border-slate-600 text-xs font-semibold text-slate-300 transition-colors">Bulat 100k</button>
                        </div>
                    </div>

                    <!-- Hitung Kembalian -->
                    <div class="mt-4 p-4 rounded-xl flex justify-between items-center" :class="changeAmount >= 0 ? 'bg-slate-800 border-l-4 border-emerald-500' : 'bg-red-500/10 border-l-4 border-red-500'">
                        <span class="text-sm font-medium text-slate-300" x-text="changeAmount >= 0 ? 'Kembalian:' : 'Uang Kurang:'"></span>
                        <span class="font-black text-xl" :class="changeAmount >= 0 ? 'text-emerald-400' : 'text-red-400'" x-text="formatRupiah(Math.abs(changeAmount))"></span>
                    </div>
                </div>

                <!-- Info QRIS -->
                <div x-show="paymentMethod === 'qris'" x-collapse style="display: none;">
                    <div class="bg-white rounded-xl p-4 text-center">
                        <p class="text-sm font-bold text-slate-700 mb-3">Scan QRIS Berikut</p>
                        @if($store->qris_image_path)
                            <img src="{{ asset('storage/' . $store->qris_image_path) }}" class="w-full max-w-[200px] h-auto mx-auto object-contain rounded-lg border border-slate-200">
                        @else
                            <div class="py-10 text-sm text-slate-400">QRIS belum diatur</div>
                        @endif
                        <p class="text-[11px] font-medium text-emerald-600 bg-emerald-50 py-2 rounded-lg mt-3">Sistem tidak memverifikasi mutasi bank secara otomatis. Kasir wajib mengecek mutasi sebelum klik Konfirmasi.</p>
                    </div>
                </div>

                <!-- Info Transfer -->
                <div x-show="paymentMethod === 'transfer'" x-collapse style="display: none;">
                    <div class="space-y-2">
                        <p class="text-sm font-medium text-slate-300">Transfer ke Rekening:</p>
                        <div class="space-y-2 max-h-48 overflow-y-auto pr-2 custom-scrollbar">
                            @foreach($store->bankAccounts->sortByDesc('is_primary') as $account)
                                <div @click="selectedBankAccountId = {{ $account->id }}" 
                                     class="border rounded-xl p-3 flex items-start gap-3 cursor-pointer transition-colors"
                                     :class="selectedBankAccountId == {{ $account->id }} ? 'border-emerald-500 bg-emerald-500/10' : 'border-slate-600 bg-slate-800 hover:bg-slate-700'">
                                    <div class="w-8 h-8 rounded bg-slate-700 flex items-center justify-center font-bold text-slate-300 shrink-0 text-xs">
                                        {{ substr($account->bank_name, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-200 text-sm flex items-center gap-2">
                                            {{ $account->bank_name }}
                                            @if($account->is_primary)
                                                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-500/20 text-emerald-400 uppercase">Utama</span>
                                            @endif
                                        </div>
                                        <div class="text-emerald-400 font-mono font-bold text-sm tracking-wide mt-1">{{ $account->account_number }}</div>
                                        <div class="text-slate-400 text-xs mt-0.5">a.n {{ $account->account_name }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <p class="text-[11px] font-medium text-amber-400 bg-amber-500/10 border border-amber-500/20 p-2 rounded-lg mt-3">Kasir wajib memverifikasi mutasi dana masuk secara manual sebelum menekan tombol Konfirmasi Transaksi.</p>
                    </div>
                </div>

            </div>

            <!-- Footer Pembayaran (Tombol Konfirmasi) -->
            <div class="p-5 border-t border-slate-700 bg-slate-900 shadow-[0_-10px_20px_rgba(0,0,0,0.2)]">
                <button @click="confirmPayment()" 
                        :disabled="isSubmitting || (paymentMethod === 'cash' && changeAmount < 0)"
                        :class="(isSubmitting || (paymentMethod === 'cash' && changeAmount < 0)) ? 'bg-slate-600 text-slate-400 cursor-not-allowed' : 'bg-emerald-500 hover:bg-emerald-400 text-white always-white shadow-lg shadow-emerald-500/30'"
                        class="w-full py-4 rounded-xl font-bold text-lg flex justify-center items-center gap-2 transition-all">
                    <svg x-show="!isSubmitting" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    <svg x-show="isSubmitting" class="w-5 h-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" style="display: none;"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                    <span x-text="isSubmitting ? 'MEMPROSES...' : 'KONFIRMASI TRANSAKSI'"></span>
                </button>
            </div>
            
        </div>
        
    </div>

<!-- Alpine.js State Logic -->
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('posSystem', () => ({
            // Data produk dari backend (dikirim via Blade)
            allProducts: @json($posProducts),
            
            defaultPrintMethod: @json($store->receipt_print_method ?? 'browser'),
            autoPrint: {{ $store->receipt_auto_print ? 'true' : 'false' }},
            qzPrinterName: @json($store->receipt_qz_printer_name ?? ''),
            taxEnabled: {{ !empty($taxConfig['tax_enabled']) ? 'true' : 'false' }},
            taxName: @json($taxConfig['tax_name'] ?? 'PPN'),
            taxRate: {{ (float) ($taxConfig['tax_rate'] ?? 0) }},
            maxDiscountPercent: {{ (float) ($taxConfig['max_discount_percent'] ?? 100) }},
            isOwner: {{ !empty($isOwner) ? 'true' : 'false' }},
            
            searchQuery: '',
            selectedCategory: 'all',
            cart: [],
            mobileCartOpen: false,
            
            activePane: 'cart',
            paymentMethod: 'cash',
            cashReceived: 0,
            customerId: '',
            selectedBankAccountId: {{ $store->bankAccounts->where('is_primary', true)->first()?->id ?? 'null' }},
            
            showDiscount: false,
            discountType: 'nominal',
            discountInput: '',
            discountInputFormatted: '',
            showShipping: false,
            shippingInput: '',
            shippingInputFormatted: '',
            cashReceivedFormatted: '',
            isRefreshing: false,
            isSubmitting: false,
            pendingIdempotencyKey: null,
            refreshInterval: null,
            
            perPage: '20',
            currentPage: 1,
            
            async refreshProducts(isAuto = false) {
                if (this.isRefreshing) return;
                this.isRefreshing = true;
                
                try {
                    const endpoint = isAuto ? '{{ route("api.pos.stock-sync") }}' : '{{ route("api.pos.products") }}';
                    const response = await fetch(endpoint, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    
                    if (response.ok) {
                        const data = await response.json();
                        
                        if (isAuto) {
                            // Cuma update stok di daftar produk (Delta Update)
                            this.allProducts.forEach(product => {
                                const updated = data.find(p => p.id === product.id);
                                if (updated) {
                                    product.stock = updated.stock;
                                    product.stock_formatted = updated.stock_formatted;
                                }
                            });
                        } else {
                            // Update keseluruhan produk
                            this.allProducts = data;
                        }
                        
                        // Perbarui stock (dan harga bila full refresh) di dalam keranjang
                        this.cart.forEach(cartItem => {
                            const updatedProduct = data.find(p => p.id === cartItem.id);
                            if (updatedProduct) {
                                cartItem.stock = updatedProduct.stock;
                                if (!isAuto) {
                                    cartItem.price = cartItem.sale_unit === 'alt'
                                        ? updatedProduct.alt_sell_price
                                        : updatedProduct.price;
                                }
                            }
                        });
                        
                        if (!isAuto) {
                            // Berikan sedikit jeda agar animasi putar (loading) sempat terlihat oleh mata kasir
                            await new Promise(r => setTimeout(r, 600));
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Stok Diperbarui',
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 2000
                            });
                        }
                    }
                } catch (error) {
                    console.error("Gagal refresh data", error);
                    if (!isAuto) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Koneksi ke server bermasalah',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
                    }
                } finally {
                    this.isRefreshing = false;
                }
            },
            
            init() {
                // Expose to window for SweetAlert onclick
                window.posInstance = this;
                
                // Mulai polling pertama kali
                this.startPolling();

                this.$watch('searchQuery', () => { this.currentPage = 1; });
                this.$watch('selectedCategory', () => { this.currentPage = 1; });
                this.$watch('cart', () => { this.pendingIdempotencyKey = null; }, { deep: true });
                this.$watch('discountInput', () => { this.pendingIdempotencyKey = null; });
                this.$watch('discountType', () => { this.pendingIdempotencyKey = null; });
                this.$watch('shippingInput', () => { this.pendingIdempotencyKey = null; });
                this.$watch('paymentMethod', () => { this.pendingIdempotencyKey = null; });
                this.$watch('customerId', () => { this.pendingIdempotencyKey = null; });
                this.$watch('selectedBankAccountId', () => { this.pendingIdempotencyKey = null; });

                // Hentikan polling jika tab disembunyikan (misal user pindah tab), 
                // dan mulai lagi saat tab aktif untuk menghemat resource.
                document.addEventListener('visibilitychange', () => {
                    if (document.hidden) {
                        this.stopPolling();
                    } else {
                        // Langsung refresh sekali saat tab aktif kembali, lalu lanjut polling
                        this.refreshProducts(true);
                        this.startPolling();
                    }
                });
            },

            startPolling() {
                if (!this.refreshInterval) {
                    this.refreshInterval = setInterval(() => {
                        this.refreshProducts(true);
                    }, 15000); // 15 detik
                }
            },

            stopPolling() {
                if (this.refreshInterval) {
                    clearInterval(this.refreshInterval);
                    this.refreshInterval = null;
                }
            },
            
            // Computed property untuk filtering
            get filteredProducts() {
                const q = this.searchQuery.trim().toLowerCase();
                return this.allProducts.filter(p => {
                    const matchCategory = this.selectedCategory === 'all' || p.category_id == this.selectedCategory;
                    if (!matchCategory) return false;
                    if (!q) return true;
                    return (p.name && p.name.toLowerCase().includes(q))
                        || (p.sku && p.sku.toLowerCase().includes(q))
                        || (p.barcode && p.barcode.toLowerCase().includes(q));
                });
            },

            handleBarcodeEnter() {
                const q = this.searchQuery.trim().toLowerCase();
                if (!q) return;
                const exact = this.allProducts.find(p =>
                    (p.barcode && p.barcode.toLowerCase() === q) ||
                    (p.sku && p.sku.toLowerCase() === q)
                );
                if (exact && exact.stock > 0) {
                    this.addToCart(exact, 'base');
                    this.searchQuery = '';
                }
            },

            getProductReservedBaseQty(productId, excludeIndex = -1) {
                return this.cart.reduce((sum, item, idx) => {
                    if (idx === excludeIndex || item.id !== productId) return sum;
                    return sum + (Number(item.base_qty_multiplier || 1) * Number(item.quantity || 0));
                }, 0);
            },
            
            get paginatedProducts() {
                if (this.perPage === 'all') return this.filteredProducts;
                const size = parseInt(this.perPage, 10) || 20;
                const safePage = Math.min(Math.max(1, this.currentPage), Math.max(1, this.totalPages));
                const start = (safePage - 1) * size;
                return this.filteredProducts.slice(start, start + size);
            },
            
            get totalPages() {
                if (this.perPage === 'all') return 1;
                const size = parseInt(this.perPage, 10) || 20;
                return Math.max(1, Math.ceil(this.filteredProducts.length / size));
            },
            
            // Logika Keranjang
            addToCart(product, sale_unit = 'base') {
                const requiredStock = Number(sale_unit === 'alt' ? product.conversion_rate : 1);
                const reservedBaseQty = this.getProductReservedBaseQty(product.id);
                
                if ((reservedBaseQty + requiredStock) > Number(product.stock)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Stok dasar tidak mencukupi untuk satuan ini!',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    return;
                }
                
                const cartId = product.id + '-' + sale_unit;
                const index = this.cart.findIndex(item => item.cartId === cartId);
                
                if (index > -1) {
                    this.cart[index].quantity = Number((Number(this.cart[index].quantity) + 1).toFixed(3));
                } else {
                    const price = sale_unit === 'alt' ? product.alt_sell_price : product.price;
                    const itemName = sale_unit === 'alt' ? product.name + ' (' + product.alt_unit_name + ')' : product.name;
                    
                    this.cart.push({
                        ...product,
                        cartId: cartId,
                        name: itemName,
                        price: price,
                        sale_unit: sale_unit,
                        base_qty_multiplier: sale_unit === 'alt' ? product.conversion_rate : 1,
                        quantity: 1
                    });
                }
            },
            
            removeFromCart(index) {
                this.cart.splice(index, 1);
            },
            
            updateQuantity(index, change) {
                const item = this.cart[index];
                const newQty = Number((Number(item.quantity) + change).toFixed(3));
                const otherReserved = this.getProductReservedBaseQty(item.id, index);
                const totalRequiredStock = otherReserved + (item.base_qty_multiplier * newQty);
                
                if (newQty > 0 && totalRequiredStock <= item.stock) {
                    item.quantity = newQty;
                } else if (newQty <= 0) {
                    this.removeFromCart(index);
                } else if (totalRequiredStock > item.stock) {
                     Swal.fire({
                         icon: 'warning',
                         title: 'Peringatan',
                         text: 'Tidak dapat melebihi stok dasar yang ada!',
                         toast: true,
                         position: 'top-end',
                         showConfirmButton: false,
                         timer: 3000
                     });
                }
            },
            
            validateQuantity(index) {
                let item = this.cart[index];
                if (!item.quantity || Number(item.quantity) <= 0) {
                    item.quantity = 0.01;
                }
                
                const otherReserved = this.getProductReservedBaseQty(item.id, index);
                const availableForRow = Math.max(0, Number(item.stock) - otherReserved);
                const totalRequiredStock = item.base_qty_multiplier * Number(item.quantity);
                if (totalRequiredStock > availableForRow) {
                    const maxQty = Math.floor((availableForRow / item.base_qty_multiplier) * 1000) / 1000;
                    if (maxQty <= 0) {
                        this.removeFromCart(index);
                    } else {
                        item.quantity = maxQty;
                    }
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Kuantitas disesuaikan. Tidak dapat melebihi stok dasar!',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            },
            
            clearCart() {
                Swal.fire({
                    title: 'Kosongkan keranjang?',
                    text: 'Semua item di keranjang akan dihapus!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#94a3b8',
                    confirmButtonText: 'Ya, Kosongkan!',
                    cancelButtonText: 'Batal',
                    scrollbarPadding: false,
                    heightAuto: false,
                    customClass: {
                        popup: 'sa-popup-rounded shadow-xl',
                        confirmButton: 'sa-btn-rounded',
                        cancelButton: 'sa-btn-rounded'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.cart = [];
                    }
                });
            },
            
            // Total & Pajak
            get subtotal() {
                return this.cart.reduce((total, item) => total + (item.price * item.quantity), 0);
            },
            
            get calculatedDiscount() {
                let discount = 0;
                let input = parseFloat(this.discountInput) || 0;
                
                if (this.discountType === 'percent') {
                    discount = (input / 100) * this.subtotal;
                    discount = Math.round(discount);
                } else {
                    discount = input;
                }
                
                // Validasi: Diskon tidak boleh melebihi subtotal atau batas maksimal kasir
                if (discount > this.subtotal) {
                    discount = this.subtotal;
                }
                if (!this.isOwner && this.maxDiscountPercent < 100 && this.subtotal > 0) {
                    const maxAllowed = Math.round((this.maxDiscountPercent / 100) * this.subtotal);
                    if (discount > maxAllowed) {
                        discount = maxAllowed;
                    }
                }
                
                return discount;
            },

            get taxAmount() {
                if (!this.taxEnabled || this.taxRate <= 0) return 0;
                const taxable = Math.max(0, this.subtotal - this.calculatedDiscount);
                return Math.round(taxable * (this.taxRate / 100));
            },
            
            get total() {
                let shipping = parseFloat(this.shippingInput) || 0;
                return Math.max(0, this.subtotal - this.calculatedDiscount) + this.taxAmount + shipping; 
            },
            
            get changeAmount() {
                return this.cashReceived - this.total;
            },
            
            // Helpers
            formatRupiahNumber(amount) {
                if (isNaN(amount) || amount === null) return '';
                return new Intl.NumberFormat('id-ID').format(amount);
            },
            
            formatRupiah(amount) {
                if (isNaN(amount) || amount === null) return 'Rp 0';
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(amount);
            },
            
            // Format Inputs Logic
            formatDiscountInput(e) {
                let val = e.target.value.replace(/\D/g, '');
                if (val !== '') {
                    val = parseInt(val);
                    if (this.discountType === 'percent' && val > 100) val = 100;
                    this.discountInput = val;
                    this.discountInputFormatted = this.discountType === 'percent' ? val.toString() : this.formatRupiahNumber(val);
                } else {
                    this.discountInput = 0;
                    this.discountInputFormatted = '';
                }
            },
            
            formatShippingInput(e) {
                let val = e.target.value.replace(/\D/g, '');
                if (val !== '') {
                    val = parseInt(val);
                    this.shippingInput = val;
                    this.shippingInputFormatted = this.formatRupiahNumber(val);
                } else {
                    this.shippingInput = 0;
                    this.shippingInputFormatted = '';
                }
            },
            
            formatCashInput(e) {
                let val = e.target.value.replace(/\D/g, '');
                if (val !== '') {
                    val = parseInt(val);
                    this.cashReceived = val;
                    this.cashReceivedFormatted = this.formatRupiahNumber(val);
                } else {
                    this.cashReceived = 0;
                    this.cashReceivedFormatted = '';
                }
            },
            
            // Aksi Bayar
            processPayment() {
                if(this.cart.length === 0) return;
                
                // Reset form state and open payment pane
                this.paymentMethod = 'cash';
                this.cashReceived = this.total; // Default cash == total
                this.cashReceivedFormatted = this.formatRupiahNumber(this.total);
                this.activePane = 'payment';
            },
            
            async confirmPayment() {
                if (this.isSubmitting || this.cart.length === 0) return;

                if (this.paymentMethod === 'cash' && this.changeAmount < 0) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Pembayaran Gagal',
                        text: 'Uang tunai yang diterima tidak cukup!',
                        confirmButtonColor: '#10b981',
                        scrollbarPadding: false,
                        heightAuto: false,
                        customClass: { popup: 'sa-popup-rounded shadow-xl', confirmButton: 'sa-btn-rounded' }
                    });
                    return;
                }

                if (!this.pendingIdempotencyKey) {
                    this.pendingIdempotencyKey = (window.crypto && crypto.randomUUID)
                        ? 'POS-' + crypto.randomUUID()
                        : 'POS-' + Date.now() + '-' + Math.random().toString(36).slice(2, 10);
                }

                this.isSubmitting = true;
                
                // Harga jual & HPP dikunci di server berdasarkan master produk
                const transactionData = {
                    idempotency_key: this.pendingIdempotencyKey,
                    payment_method: this.paymentMethod,
                    amount_paid: this.paymentMethod === 'cash' ? this.cashReceived : this.total,
                    customer_id: this.customerId ? this.customerId : null,
                    store_bank_account_id: this.paymentMethod === 'transfer' ? this.selectedBankAccountId : null,
                    discount: this.calculatedDiscount,
                    shipping_cost: parseFloat(this.shippingInput) || 0,
                    items: this.cart.map(item => ({
                        product_id: item.id,
                        qty: item.quantity,
                        sale_unit: item.sale_unit
                    }))
                };

                try {
                    const response = await fetch('{{ route("checkout") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(transactionData)
                    });

                    const result = await response.json();

                    if (response.ok && result.success) {
                        this.pendingIdempotencyKey = null;
                        const serverTotal = Number(result.data.grand_total ?? this.total);
                        const serverChange = this.cashReceived - serverTotal;
                        
                        if (this.autoPrint) {
                            this.printReceipt(result.data.id);
                        }

                        await Swal.fire({
                            icon: 'success',
                            title: 'Transaksi Berhasil!',
                            showConfirmButton: false,
                            allowOutsideClick: false,
                            html: `
                                <div class="text-left space-y-3 mt-4 p-4 bg-slate-50 rounded-xl border border-slate-100">
                                    <div class="flex justify-between items-center pb-2 border-b border-slate-200">
                                        <span class="text-sm font-medium text-slate-500">No. Transaksi</span>
                                        <span class="text-sm font-bold text-slate-700">${result.data.receipt_number}</span>
                                    </div>
                                    <div class="flex justify-between items-center pb-2 border-b border-slate-200">
                                        <span class="text-sm font-medium text-slate-500">Total Tagihan</span>
                                        <span class="text-sm font-bold text-slate-700">${this.formatRupiah(serverTotal)}</span>
                                    </div>
                                    ${Number(result.data.tax_amount ?? 0) > 0 ? `
                                    <div class="flex justify-between items-center pb-2 border-b border-slate-200">
                                        <span class="text-sm font-medium text-slate-500">${this.taxName} (${this.taxRate}%)</span>
                                        <span class="text-sm font-bold text-slate-700">${this.formatRupiah(Number(result.data.tax_amount))}</span>
                                    </div>
                                    ` : ''}
                                    <div class="flex justify-between items-center pb-2 border-b border-slate-200">
                                        <span class="text-sm font-medium text-slate-500">Metode Bayar</span>
                                        <span class="text-sm font-bold text-slate-700 uppercase">${this.paymentMethod}</span>
                                    </div>
                                    ${this.paymentMethod === 'cash' ? `
                                    <div class="flex justify-between items-center pb-2 border-b border-slate-200">
                                        <span class="text-sm font-medium text-slate-500">Uang Diterima</span>
                                        <span class="text-sm font-bold text-slate-700">${this.formatRupiah(this.cashReceived)}</span>
                                    </div>
                                    ` : ''}
                                    <div class="flex justify-between items-center pt-1">
                                        <span class="text-base font-bold text-slate-700">${this.paymentMethod === 'cash' ? 'Kembalian' : 'Status'}</span>
                                        <span class="text-xl font-black text-emerald-500">${this.paymentMethod === 'cash' ? this.formatRupiah(serverChange) : 'LUNAS'}</span>
                                    </div>
                                </div>
                                
                                <div class="mt-6 flex flex-col gap-3">
                                    <button onclick="window.posInstance.printReceipt('${result.data.id}')" class="w-full bg-emerald-500 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-emerald-500/30 flex items-center justify-center gap-2 hover:bg-emerald-400 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                                        Cetak Struk (${this.defaultPrintMethod === 'qz' ? 'QZ Tray' : (this.defaultPrintMethod === 'rawbt' ? 'RawBT' : 'Browser')})
                                    </button>
                                    
                                    <div class="grid grid-cols-2 gap-3">
                                        <button onclick="Swal.close()" class="w-full bg-slate-100 text-slate-700 font-bold py-2.5 px-4 rounded-xl border border-slate-200 hover:bg-slate-200 transition-colors">
                                            Selesai (Tutup)
                                        </button>
                                        <div class="relative" x-data="{ open: false }">
                                            <button onclick="
                                                const menu = document.getElementById('print-options-menu');
                                                menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
                                            " class="w-full bg-slate-100 text-slate-700 font-bold py-2.5 px-4 rounded-xl border border-slate-200 hover:bg-slate-200 transition-colors flex items-center justify-center gap-1">
                                                Opsi Cetak Lain 
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                            </button>
                                            
                                            <div id="print-options-menu" style="display:none;" class="absolute bottom-full left-0 w-full mb-2 bg-white border border-slate-200 rounded-lg shadow-xl overflow-hidden z-50">
                                                <button onclick="window.posInstance.printReceipt('${result.data.id}', 'browser'); document.getElementById('print-options-menu').style.display='none';" class="w-full text-left px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 border-b border-slate-100 font-medium">Pop-up Browser</button>
                                                <button onclick="window.posInstance.printReceipt('${result.data.id}', 'qz'); document.getElementById('print-options-menu').style.display='none';" class="w-full text-left px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 border-b border-slate-100 font-medium">QZ Tray (PC)</button>
                                                <button onclick="window.posInstance.printReceipt('${result.data.id}', 'rawbt'); document.getElementById('print-options-menu').style.display='none';" class="w-full text-left px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 font-medium">RawBT (Android)</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `,
                            scrollbarPadding: false,
                            heightAuto: false,
                            customClass: { popup: 'sa-popup-rounded shadow-xl' }
                        });
                        
                        // Reset keranjang setelah sukses (menunggu kasir menekan tombol Selesai)
                        this.cart = [];
                        this.activePane = 'cart';
                        this.searchQuery = '';
                        this.customerId = '';
                        this.discountInput = '';
                        this.discountInputFormatted = '';
                        this.shippingInput = '';
                        this.shippingInputFormatted = '';
                        this.showDiscount = false;
                        this.showShipping = false;
                        this.refreshProducts(true);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Transaksi Gagal',
                            text: result.message || 'Terjadi kesalahan pada server.',
                            confirmButtonColor: '#ef4444',
                            scrollbarPadding: false,
                            heightAuto: false,
                            customClass: { popup: 'sa-popup-rounded shadow-xl', confirmButton: 'sa-btn-rounded' }
                        });
                    }
                } catch (error) {
                    console.error('Error Checkout:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Kesalahan Sistem',
                        text: 'Terjadi kesalahan jaringan atau server gagal merespons.',
                        confirmButtonColor: '#ef4444',
                        scrollbarPadding: false,
                        heightAuto: false,
                        customClass: { popup: 'sa-popup-rounded shadow-xl', confirmButton: 'sa-btn-rounded' }
                    });
                } finally {
                    this.isSubmitting = false;
                }
            },
            
            async printReceipt(transactionId, method = this.defaultPrintMethod) {
                if (method === 'browser') {
                    window.open(`/transactions/${transactionId}/receipt`, '_blank', 'width=400,height=600');
                    return;
                }
                
                try {
                    // Tampilkan loading toast
                    Swal.fire({
                        title: 'Menyiapkan struk...',
                        text: 'Silakan tunggu sebentar',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        didOpen: () => { Swal.showLoading() }
                    });

                    const response = await fetch(`/transactions/${transactionId}/raw-receipt`);
                    const data = await response.json();
                    
                    if (!data.success) {
                        throw new Error(data.message || 'Gagal mengambil data struk dari server');
                    }
                    
                    if (method === 'rawbt') {
                        // RawBT via Intent Scheme
                        let encoded = encodeURIComponent(data.raw_text);
                        Swal.close(); // Tutup loading
                        window.location.href = "intent:" + encoded + "#Intent;scheme=rawbt;package=ru.a402d.rawbtprinter;end;";
                    } else if (method === 'qz') {
                        // QZ Tray integration
                        if (!window.qz) {
                            throw new Error("QZ Tray library tidak dimuat.");
                        }
                        
                        if (!qz.websocket.isActive()) {
                            await qz.websocket.connect({ retries: 2, delay: 1 });
                        }
                        
                        let printer = data.printer_name || this.qzPrinterName;
                        if (!printer) {
                            printer = await qz.printers.getDefault();
                        }
                        
                        let config = qz.configs.create(printer);
                        let printData = [
                            { type: 'raw', format: 'plain', data: data.raw_text + '\n\n' }
                        ];
                        
                        await qz.print(config, printData);
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Tercetak',
                            text: 'Struk berhasil dikirim ke printer (QZ Tray)',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
                    }
                } catch (error) {
                    console.error("Print Error:", error);
                    let errMessage = error.message || 'Terjadi kesalahan saat mencetak.';
                    
                    if (errMessage.includes("Could not connect to QZ Tray") || errMessage.includes("qz.websocket.connect")) {
                        errMessage = "Tidak dapat terhubung ke QZ Tray. Pastikan QZ Tray berjalan di komputer Anda.";
                    }
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Cetak',
                        text: errMessage,
                        confirmButtonColor: '#ef4444',
                        customClass: { popup: 'sa-popup-rounded shadow-xl', confirmButton: 'sa-btn-rounded' }
                    });
                }
            }
        }))
    })
</script>
@endsection

