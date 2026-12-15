@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<div x-data="tableAjax('{{ addslashes(request('search')) }}', '{{ addslashes(request('status')) }}')">
<div class="space-y-6" x-data="{ 
    isModalOpen: {{ $errors->any() ? 'true' : 'false' }},
    modalMode: '{{ old('_method') == 'PUT' ? 'edit' : 'add' }}',
    editId: '{{ old('id') ?? '' }}',
    formName: '{{ addslashes(old('name', '')) }}',
    formSku: '{{ addslashes(old('sku', '')) }}',
    formBuyPrice: '{{ addslashes(old('buy_price', '')) }}',
    formBuyPriceFormatted: '{{ old('buy_price') ? number_format(old('buy_price'), 0, '', '') : '' }}',
    formPrice: '{{ addslashes(old('sell_price', '')) }}',
    formPriceFormatted: '{{ old('sell_price') ? number_format(old('sell_price'), 0, '', '') : '' }}',
    formCategoryId: '{{ addslashes(old('category_id', '')) }}',
    formUnitId: '{{ addslashes(old('unit_id', '')) }}',
    formIsMultiUnit: {{ old('is_multi_unit') ? 'true' : 'false' }},
    formAltUnitId: '{{ addslashes(old('alt_unit_id', '')) }}',
    formConversionRate: '{{ addslashes(old('conversion_rate', '')) }}',
    formAltBuyPrice: '{{ addslashes(old('alt_buy_price', '')) }}',
    formAltBuyPriceFormatted: '{{ old('alt_buy_price') ? number_format(old('alt_buy_price'), 0, '', '') : '' }}',
    formAltSellPrice: '{{ addslashes(old('alt_sell_price', '')) }}',
    formAltSellPriceFormatted: '{{ old('alt_sell_price') ? number_format(old('alt_sell_price'), 0, '', '') : '' }}',
    formPhotoPreview: '',
    formRemovePhoto: false,
    photoBlobUrl: null,
    isSubmitting: false,
    openAddModal() {
        this.modalMode = 'add';
        this.editId = null;
        this.formName = '';
        this.formSku = '';
        this.formBuyPrice = '';
        this.formBuyPriceFormatted = '';
        this.formPrice = '';
        this.formPriceFormatted = '';
        this.formCategoryId = '';
        this.formUnitId = '';
        this.formIsMultiUnit = false;
        this.formAltUnitId = '';
        this.formConversionRate = '';
        this.formAltBuyPrice = '';
        this.formAltBuyPriceFormatted = '';
        this.formAltSellPrice = '';
        this.formAltSellPriceFormatted = '';
        this.clearPhotoState(false);
        this.isModalOpen = true;
        this.isSubmitting = false;
    },
    openEditModal(product) {
        this.modalMode = 'edit';
        this.editId = product.id;
        this.formName = product.name;
        this.formSku = product.sku;
        this.formBuyPrice = product.buy_price;
        this.formBuyPriceFormatted = product.buy_price ? new Intl.NumberFormat('id-ID').format(product.buy_price) : '';
        this.formPrice = product.sell_price;
        this.formPriceFormatted = product.sell_price ? new Intl.NumberFormat('id-ID').format(product.sell_price) : '';
        this.formCategoryId = product.category_id;
        this.formUnitId = product.unit_id;
        this.formIsMultiUnit = product.is_multi_unit == 1;
        this.formAltUnitId = product.alt_unit_id || '';
        this.formConversionRate = product.conversion_rate || '';
        this.formAltBuyPrice = product.alt_buy_price || '';
        this.formAltBuyPriceFormatted = product.alt_buy_price ? new Intl.NumberFormat('id-ID').format(product.alt_buy_price) : '';
        this.formAltSellPrice = product.alt_sell_price || '';
        this.formAltSellPriceFormatted = product.alt_sell_price ? new Intl.NumberFormat('id-ID').format(product.alt_sell_price) : '';
        this.clearPhotoState(false);
        this.formPhotoPreview = product.photo_url || '';
        this.isModalOpen = true;
        this.isSubmitting = false;
    },
    handlePhotoChange(event) {
        const file = event.target.files[0];
        if (!file) return;
        if (this.photoBlobUrl) {
            URL.revokeObjectURL(this.photoBlobUrl);
        }
        this.photoBlobUrl = URL.createObjectURL(file);
        this.formPhotoPreview = this.photoBlobUrl;
        this.formRemovePhoto = false;
    },
    clearPhotoState(markRemoved = true) {
        if (this.photoBlobUrl) {
            URL.revokeObjectURL(this.photoBlobUrl);
            this.photoBlobUrl = null;
        }
        this.formPhotoPreview = '';
        this.formRemovePhoto = markRemoved;
        if (this.$refs.photoInput) {
            this.$refs.photoInput.value = '';
        }
    },
    formatRupiahInput(val) {
        val = val.toString().replace(/\D/g, '');
        if (val !== '') {
            return { raw: parseInt(val), formatted: new Intl.NumberFormat('id-ID').format(parseInt(val)) };
        }
        return { raw: '', formatted: '' };
    }
}">
    
    <!-- Flash Messages (Dihapus karena pindah ke app.blade.php) -->
    
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Manajemen Katalog Produk</h1>
            <p class="text-slate-500 mt-1">Kelola data barang, harga, dan SKU toko Anda.</p>
        </div>
        
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('products.labels') }}" class="px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg text-sm font-medium text-slate-700 shadow-sm transition-colors flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h2m4 0h2m4 0h2M3 12h18M5 17h14"></path></svg>
                Cetak Label
            </a>
            <a href="{{ route('settings.imports.index') }}" class="px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg text-sm font-medium text-slate-700 shadow-sm transition-colors flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                Import
            </a>
            <button @click="openAddModal()" class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 rounded-lg text-sm font-medium text-white shadow-sm shadow-emerald-500/20 transition-colors flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Tambah Produk
            </button>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80">
        <form @submit.prevent class="w-full flex flex-col md:flex-row md:items-center gap-3">
            <div class="relative w-full flex-1">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" /></svg>
                </div>
                <input type="text" x-model.debounce.500ms="searchQuery"
                       class="block w-full pl-10 pr-3 py-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-900 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm transition-all" 
                       placeholder="Cari nama, SKU, atau barcode...">
            </div>
            
            <div class="w-full md:w-56 shrink-0">
                <select x-model="statusFilter" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm transition-all cursor-pointer font-medium">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="w-full md:w-40 shrink-0">
                <select x-model="perPage" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm transition-all cursor-pointer font-medium">
                    <option value="10">10 Baris</option>
                    <option value="20">20 Baris</option>
                    <option value="30">30 Baris</option>
                    <option value="40">40 Baris</option>
                    <option value="50">50 Baris</option>
                    <option value="all">Semua (Maks 250)</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div id="table-container" class="relative" @click="handlePaginationClick($event)">
        <!-- Loading overlay -->
        <div x-show="isTableLoading" class="absolute inset-0 z-10 flex items-center justify-center bg-white/50 backdrop-blur-sm rounded-xl" style="display: none;">
            <svg class="w-8 h-8 text-emerald-500 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>
        
        <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-[11px] text-slate-500 uppercase tracking-wider bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th scope="col" class="px-6 py-3.5 font-semibold">Info Produk</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold">Kategori</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold">Harga Jual</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold text-center">Stok</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    
                    @forelse($products as $product)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($product->photo_url)
                                    <img src="{{ $product->photo_url }}" alt="{{ $product->name }}" loading="lazy" width="40" height="40" class="w-10 h-10 rounded-lg object-cover border border-slate-200 shrink-0 bg-white">
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center border border-slate-200 shrink-0 text-slate-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-bold text-slate-800">{{ $product->name }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">SKU: {{ $product->sku }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                @if($product->category)
                                    <x-category-icon :icon="$product->category->icon" class="w-3.5 h-3.5 text-slate-500 shrink-0" />
                                @endif
                                {{ $product->category->name ?? 'Tanpa Kategori' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-semibold text-slate-800">
                            Rp {{ number_format($product->sell_price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @php
                                $totalStock = $product->productStocks->sum('qty');
                            @endphp
                            
                            @if($totalStock > 10)
                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20">
                                    {{ $product->formatted_stock }}
                                </span>
                            @elseif($totalStock > 0)
                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-amber-50 text-amber-700 ring-1 ring-amber-600/20">
                                    {{ $product->formatted_stock }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-red-50 text-red-700 ring-1 ring-red-600/20">
                                    Habis
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('products.labels', ['product_id' => $product->id]) }}" class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors tooltip-btn" title="Cetak Label Barcode">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h2m4 0h2m4 0h2M3 12h18M5 17h14"></path></svg>
                                </a>
                                <button @click="openEditModal({{ json_encode($product) }})" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors tooltip-btn" title="Edit Data">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                </button>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline-block" onsubmit="event.preventDefault(); confirmDelete(this, 'Produk {{ $product->name }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors tooltip-btn" title="Hapus Produk">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                <h3 class="text-sm font-semibold text-slate-700">Tidak ada data produk</h3>
                                <p class="text-xs text-slate-500 mt-1">Belum ada produk yang ditambahkan ke sistem.</p>
                                <button class="mt-4 px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg text-sm font-medium transition-colors">
                                    Tambah Produk Pertama
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                    
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($products->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $products->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- Modal Tambah/Edit Produk -->
    <div x-show="isModalOpen" 
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">
        
        <div class="bg-white rounded-2xl w-full max-w-lg max-h-[90vh] flex flex-col shadow-xl overflow-hidden mx-4" @click.away="isModalOpen = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
            
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50 shrink-0">
                <h3 class="text-lg font-bold text-slate-800" x-text="modalMode == 'add' ? 'Tambah Produk Baru' : 'Edit Produk'"></h3>
                <button @click="isModalOpen = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>

            <form :action="modalMode == 'add' ? '{{ route('products.store') }}' : '{{ url('products') }}/' + editId" method="POST" enctype="multipart/form-data" class="px-6 py-4 overflow-y-auto" @submit="isSubmitting = true">
                @csrf
                <!-- Mengubah x-if menjadi disabled binding -->
                <input type="hidden" name="_method" value="PUT" x-bind:disabled="modalMode == 'add'">
                <input type="hidden" name="id" x-bind:value="editId">
                <input type="hidden" name="remove_photo" :value="formRemovePhoto ? '1' : '0'">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Foto Produk <span class="text-xs font-normal text-slate-400">(Opsional)</span></label>
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-xl border-2 bg-slate-50 flex items-center justify-center overflow-hidden shrink-0"
                                 :class="formPhotoPreview ? 'border-emerald-200 border-solid' : 'border-dashed border-slate-200'">
                                <template x-if="formPhotoPreview">
                                    <img :src="formPhotoPreview" alt="Preview foto produk" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!formPhotoPreview">
                                    <svg class="w-6 h-6 text-slate-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" /></svg>
                                </template>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <label class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-medium rounded-lg cursor-pointer transition-colors">
                                        <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" /></svg>
                                        <span x-text="formPhotoPreview ? 'Ganti Foto' : 'Pilih Foto'"></span>
                                        <input type="file" name="photo" x-ref="photoInput" accept="image/jpeg,image/png,image/jpg,image/webp" @change="handlePhotoChange($event)" class="hidden">
                                    </label>
                                    <button type="button" x-show="formPhotoPreview" @click="clearPhotoState(true)" style="display: none;" class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 border border-red-200 rounded-lg transition-colors">
                                        Hapus Foto
                                    </button>
                                </div>
                                <p class="text-[11px] text-slate-400 mt-1.5">Format JPG, PNG, atau WEBP (maks. 2 MB).</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Produk</label>
                        <input type="text" name="name" x-model="formName" required class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Kode SKU</label>
                            <input type="text" name="sku" x-model="formSku" required class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Harga Beli (Rp)</label>
                            <input type="hidden" name="buy_price" x-bind:value="formBuyPrice">
                            <input type="text" x-model="formBuyPriceFormatted" @input="let res = formatRupiahInput($event.target.value); formBuyPrice = res.raw; formBuyPriceFormatted = res.formatted" class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm" autocomplete="off">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Harga Jual (Rp)</label>
                            <input type="hidden" name="sell_price" x-bind:value="formPrice">
                            <input type="text" x-model="formPriceFormatted" @input="let res = formatRupiahInput($event.target.value); formPrice = res.raw; formPriceFormatted = res.formatted" required class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm" autocomplete="off">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-sm font-medium text-slate-700">Kategori</label>
                                <a href="{{ route('categories.index') }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-medium">+ Kelola</a>
                            </div>
                            <select name="category_id" x-model="formCategoryId" required class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                                <option value="">Pilih Kategori...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-sm font-medium text-slate-700">Satuan Dasar (Ecer / Penyimpanan)</label>
                                <a href="{{ route('units.index') }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-medium">+ Kelola</a>
                            </div>
                            <select name="unit_id" x-model="formUnitId" required class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                                <option value="">Pilih Satuan...</option>
                                @foreach($units as $unit)
                                    <option value="{{ $unit->id }}">{{ $unit->name }} ({{ $unit->abbreviation }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <!-- Multi-Unit Section -->
                    <div class="mt-4 pt-4 border-t border-slate-200">
                        <label class="flex items-center gap-2 cursor-pointer mb-4">
                            <input type="checkbox" name="is_multi_unit" x-model="formIsMultiUnit" value="1" class="w-4 h-4 text-emerald-600 border-slate-300 rounded focus:ring-emerald-500">
                            <span class="text-sm font-bold text-slate-800">Aktifkan Multi Satuan (Grosir/Ecer)</span>
                        </label>
                        
                        <div x-show="formIsMultiUnit" class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-4" style="display: none;"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0">
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Satuan Grosir (Partai Besar)</label>
                                    <select name="alt_unit_id" x-model="formAltUnitId" :required="formIsMultiUnit" class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                                        <option value="">Pilih Satuan Grosir...</option>
                                        @foreach($units as $unit)
                                            <option value="{{ $unit->id }}">{{ $unit->name }} ({{ $unit->abbreviation }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Konversi Satuan</label>
                                    <div class="flex items-center text-sm">
                                        <span class="mr-2 text-slate-600 font-medium whitespace-nowrap">1 <span x-text="formAltUnitId ? ($el.closest('form').querySelector('select[name=alt_unit_id] option:checked').text.split(' ')[0] || 'Grosir') : 'Grosir'"></span> =</span>
                                        <div class="relative flex-1">
                                            <input type="number" step="0.01" name="conversion_rate" x-model="formConversionRate" :required="formIsMultiUnit" class="block w-full pl-3 pr-16 py-2 border border-slate-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm" placeholder="Misal: 25">
                                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                                <span class="text-slate-500 sm:text-sm font-medium" x-text="formUnitId ? ($el.closest('form').querySelector('select[name=unit_id] option:checked').text.split(' ')[0] || 'Dasar') : 'Dasar'"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Beli Grosir (Rp)</label>
                                    <input type="hidden" name="alt_buy_price" x-bind:value="formAltBuyPrice">
                                    <input type="text" x-model="formAltBuyPriceFormatted" @input="let res = formatRupiahInput($event.target.value); formAltBuyPrice = res.raw; formAltBuyPriceFormatted = res.formatted" class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm" autocomplete="off">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Jual Grosir (Rp)</label>
                                    <input type="hidden" name="alt_sell_price" x-bind:value="formAltSellPrice">
                                    <input type="text" x-model="formAltSellPriceFormatted" @input="let res = formatRupiahInput($event.target.value); formAltSellPrice = res.raw; formAltSellPriceFormatted = res.formatted" :required="formIsMultiUnit" class="block w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm" autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-4 border-t border-slate-100 flex justify-end gap-3">
                    <button type="button" @click="isModalOpen = false" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 rounded-lg hover:bg-slate-50 transition-colors text-sm font-medium">
                        Batal
                    </button>
                    <button type="submit" :disabled="isSubmitting" class="px-4 py-2 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 transition-colors shadow-sm text-sm font-medium shadow-emerald-500/20 disabled:opacity-70 disabled:cursor-not-allowed">
                        <span x-show="!isSubmitting" x-text="modalMode == 'add' ? 'Simpan Produk' : 'Perbarui Produk'"></span>
                        <span x-show="isSubmitting">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
</div>
@endsection
