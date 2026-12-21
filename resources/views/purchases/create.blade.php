@extends('layouts.app')

@section('title', 'Buat Purchase Order')

@section('content')
<div class="space-y-6" x-data="purchaseBuilder(@js($products))">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div>
            <a href="{{ route('purchases.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-emerald-600 transition-colors mb-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Daftar PO
            </a>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Buat Purchase Order (PO) Baru</h1>
            <p class="text-sm text-slate-600 mt-0.5">Pilih produk kulakan dalam satuan eceran atau grosir, lalu simpan sebagai Draft atau langsung terima ke stok.</p>
        </div>
    </div>

    <form action="{{ route('purchases.store') }}" method="POST" @submit="if (cart.length === 0) { $event.preventDefault(); Swal.fire({ ...swalModalDefaults, icon: 'warning', title: 'Daftar Item Kosong', text: 'Tambahkan minimal satu produk sebelum menyimpan PO.', confirmButtonColor: '#10b981' }); }">
        @csrf
        <input type="hidden" name="action" x-model="submitAction">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left Column: Product Picker + Selected Items -->
            <div class="lg:col-span-8 space-y-5">
                <!-- Product Picker Card -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                        <h2 class="text-sm font-bold text-slate-900">1. Tambah Produk ke PO</h2>
                        <span class="text-xs text-slate-500" x-text="catalog.length + ' produk tersedia'"></span>
                    </div>

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                        </div>
                        <input type="text"
                               x-model="search"
                               @focus="showPicker = true"
                               @keydown.escape="showPicker = false"
                               placeholder="Ketik nama produk, SKU, atau kategori untuk menambahkan..."
                               class="w-full pl-10 pr-4 py-2.5 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <!-- Quick Catalog Grid / Dropdown -->
                    <div class="mt-3 max-h-60 overflow-y-auto divide-y divide-slate-100 border border-slate-200/80 rounded-xl bg-slate-50/40">
                        <template x-for="product in filteredProducts" :key="product.id">
                            <div class="flex items-center justify-between gap-3 px-3.5 py-2.5 bg-white hover:bg-emerald-50/40 transition-colors">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <p class="text-sm font-semibold text-slate-900 truncate" x-text="product.name"></p>
                                        <span class="text-[11px] font-medium px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 tabular-nums" x-text="product.sku"></span>
                                        <template x-if="product.is_multi_unit">
                                            <span class="text-[11px] font-semibold px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200/70" x-text="'1 ' + product.alt_unit + ' = ' + product.conversion_rate + ' ' + product.base_unit"></span>
                                        </template>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-0.5 tabular-nums">
                                        Stok saat ini: <strong class="text-slate-700" x-text="product.formatted_stock"></strong>
                                        &bull; HPP: <span x-text="formatRp(product.is_multi_unit ? product.alt_buy_price : product.buy_price)"></span>/<span x-text="product.is_multi_unit ? product.alt_unit : product.base_unit"></span>
                                    </p>
                                </div>
                                <button type="button"
                                        @click="addProduct(product)"
                                        class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-500 text-emerald-700 hover:text-white border border-emerald-200 hover:border-emerald-500 rounded-lg text-xs font-semibold transition-colors shrink-0">
                                    + Tambah
                                </button>
                            </div>
                        </template>
                        <div x-show="filteredProducts.length === 0" class="px-4 py-6 text-center text-xs text-slate-500 bg-white">
                            Produk tidak ditemukan.
                        </div>
                    </div>
                </div>

                <!-- Selected PO Items -->
                <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-sm font-bold text-slate-900">2. Daftar Item Kulakan</h2>
                        <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200/70 tabular-nums" x-text="cart.length + ' baris produk'"></span>
                    </div>

                    <div x-show="cart.length === 0" class="px-6 py-12 text-center">
                        <p class="text-sm font-semibold text-slate-700">Belum ada produk dipilih</p>
                        <p class="text-xs text-slate-500 mt-1">Klik tombol <strong>+ Tambah</strong> pada daftar produk di atas untuk menyusun Purchase Order.</p>
                    </div>

                    <div x-show="cart.length > 0" class="divide-y divide-slate-100">
                        <template x-for="(item, index) in cart" :key="item.uid">
                            <div class="p-4 sm:p-5 space-y-3 hover:bg-slate-50/50 transition-colors">
                                <input type="hidden" :name="`items[${index}][product_id]`" :value="item.product_id">

                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 text-sm" x-text="item.name"></p>
                                        <p class="text-xs text-slate-500 mt-0.5 tabular-nums">
                                            SKU: <span x-text="item.sku"></span> &bull; Stok saat ini: <strong class="text-slate-700" x-text="item.formatted_stock"></strong>
                                        </p>
                                    </div>
                                    <button type="button" @click="removeItem(index)" class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors shrink-0" title="Hapus baris">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                                    <!-- Satuan -->
                                    <div class="sm:col-span-3">
                                        <label class="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1">Satuan Beli</label>
                                        <template x-if="item.is_multi_unit">
                                            <select :name="`items[${index}][purchase_unit]`"
                                                    x-model="item.purchase_unit"
                                                    @change="onUnitChange(item)"
                                                    class="w-full px-3 py-2 bg-[#F8FAFC] border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                                <option value="alt" x-text="item.alt_unit + ' (Grosir)'"></option>
                                                <option value="base" x-text="item.base_unit + ' (Eceran)'"></option>
                                            </select>
                                        </template>
                                        <template x-if="!item.is_multi_unit">
                                            <div>
                                                <input type="hidden" :name="`items[${index}][purchase_unit]`" value="base">
                                                <div class="w-full px-3 py-2 bg-slate-100 border border-slate-200 rounded-xl text-xs font-semibold text-slate-600" x-text="item.base_unit"></div>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- Qty -->
                                    <div class="sm:col-span-2">
                                        <label class="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1">Qty</label>
                                        <input type="number"
                                               :name="`items[${index}][qty]`"
                                               x-model.number="item.qty"
                                               min="0.001"
                                               step="any"
                                               required
                                               class="w-full px-3 py-2 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 tabular-nums focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                    </div>

                                    <!-- Harga Beli -->
                                    <div class="sm:col-span-4">
                                        <label class="block text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1">
                                            Harga Beli / <span x-text="item.purchase_unit === 'alt' ? item.alt_unit : item.base_unit"></span>
                                        </label>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-xs font-semibold text-slate-400">Rp</span>
                                            <input type="number"
                                                   :name="`items[${index}][buy_price]`"
                                                   x-model.number="item.buy_price"
                                                   min="0"
                                                   step="1"
                                                   required
                                                   class="w-full pl-9 pr-3 py-2 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 tabular-nums focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                        </div>
                                    </div>

                                    <!-- Subtotal -->
                                    <div class="sm:col-span-3 text-left sm:text-right">
                                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500 mb-1">Subtotal</p>
                                        <p class="text-sm font-bold text-slate-900 tabular-nums py-2" x-text="formatRp(lineSubtotal(item))"></p>
                                    </div>
                                </div>

                                <!-- Conversion Preview -->
                                <div class="flex flex-wrap items-center justify-between gap-2 pt-1 text-xs text-slate-500">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-semibold tabular-nums">
                                        Masuk Stok: +<span x-text="formatNumber(lineBaseQty(item))"></span> <span x-text="item.base_unit"></span>
                                    </span>
                                    <template x-if="item.purchase_unit === 'alt' && item.conversion_rate > 1">
                                        <span class="tabular-nums text-slate-500">
                                            HPP Eceran otomatis: <strong class="text-slate-700" x-text="formatRp(Math.round((Number(item.buy_price) || 0) / item.conversion_rate))"></strong>/<span x-text="item.base_unit"></span>
                                        </span>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky PO Summary & Submit -->
            <div class="lg:col-span-4 space-y-4 lg:sticky lg:top-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 space-y-4">
                    <h2 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3">3. Detail &amp; Ringkasan PO</h2>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="supplier_id" class="block text-xs font-semibold text-slate-700">Supplier Pemasok</label>
                            <a href="{{ route('suppliers.index') }}" class="text-[11px] font-semibold text-emerald-600 hover:underline">+ Kelola Supplier</a>
                        </div>
                        <select id="supplier_id" name="supplier_id" class="block w-full px-3.5 py-2.5 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm text-slate-800 font-medium focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="">-- Pilih Supplier (Opsional) --</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ (string) old('supplier_id') === (string) $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="po-notes" class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan / No. Faktur Supplier</label>
                        <textarea id="po-notes" name="notes" rows="2" placeholder="Misal: No. SJ-0291 / Restock mingguan..." class="block w-full px-3.5 py-2.5 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('notes') }}</textarea>
                    </div>

                    <label class="flex items-start gap-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200/80 cursor-pointer">
                        <input type="checkbox" name="update_product_buy_price" value="1" checked class="mt-0.5 w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 shrink-0">
                        <span class="text-xs text-slate-700 leading-relaxed">
                            <strong class="block text-slate-900">Update HPP Produk Otomatis</strong>
                            Saat barang diterima, harga beli eceran &amp; grosir di Katalog Produk otomatis menyesuaikan harga PO terbaru.
                        </span>
                    </label>

                    <div class="pt-3 border-t border-slate-100 space-y-2 text-sm">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Jumlah Baris Item</span>
                            <span class="font-semibold text-slate-900 tabular-nums" x-text="cart.length + ' produk'"></span>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                            <span class="font-bold text-slate-900">Grand Total Kulakan</span>
                            <span class="text-lg font-bold text-emerald-600 tabular-nums" x-text="formatRp(grandTotal)"></span>
                        </div>
                    </div>

                    <div class="pt-2 space-y-2.5">
                        <button type="submit"
                                @click="submitAction = 'receive'"
                                :disabled="cart.length === 0"
                                class="w-full py-2.5 px-4 bg-emerald-500 hover:bg-emerald-600 disabled:bg-slate-200 disabled:text-slate-400 text-white rounded-xl text-sm font-semibold shadow-sm shadow-emerald-500/20 transition-colors">
                            Simpan &amp; Terima Barang ke Stok
                        </button>
                        <button type="submit"
                                @click="submitAction = 'draft'"
                                :disabled="cart.length === 0"
                                class="w-full py-2.5 px-4 bg-white hover:bg-slate-50 disabled:bg-slate-50 disabled:text-slate-400 text-slate-700 border border-slate-200 rounded-xl text-sm font-semibold transition-colors">
                            Simpan sebagai Draft PO
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function purchaseBuilder(catalogProducts) {
    return {
        catalog: catalogProducts || [],
        search: '',
        showPicker: true,
        submitAction: 'draft',
        cart: [],
        uidCounter: 1,

        get filteredProducts() {
            const q = this.search.trim().toLowerCase();
            if (!q) return this.catalog.slice(0, 12);
            return this.catalog.filter(p =>
                (p.name || '').toLowerCase().includes(q) ||
                (p.sku || '').toLowerCase().includes(q) ||
                (p.category || '').toLowerCase().includes(q)
            ).slice(0, 20);
        },

        addProduct(product) {
            const defaultUnit = product.is_multi_unit ? 'alt' : 'base';
            const existing = this.cart.find(item => item.product_id === product.id && item.purchase_unit === defaultUnit);
            if (existing) {
                existing.qty = Number(existing.qty || 0) + 1;
                return;
            }

            this.cart.push({
                uid: this.uidCounter++,
                product_id: product.id,
                name: product.name,
                sku: product.sku,
                formatted_stock: product.formatted_stock,
                is_multi_unit: product.is_multi_unit,
                conversion_rate: Number(product.conversion_rate || 1),
                base_unit: product.base_unit,
                alt_unit: product.alt_unit,
                base_buy_price: Number(product.buy_price || 0),
                alt_buy_price: Number(product.alt_buy_price || 0),
                purchase_unit: defaultUnit,
                qty: 1,
                buy_price: defaultUnit === 'alt' ? Number(product.alt_buy_price || 0) : Number(product.buy_price || 0),
            });
        },

        onUnitChange(item) {
            item.buy_price = item.purchase_unit === 'alt' ? item.alt_buy_price : item.base_buy_price;
        },

        removeItem(index) {
            this.cart.splice(index, 1);
        },

        lineBaseQty(item) {
            const qty = Number(item.qty) || 0;
            const rate = item.purchase_unit === 'alt' ? Number(item.conversion_rate || 1) : 1;
            return Math.round(qty * rate * 1000) / 1000;
        },

        lineSubtotal(item) {
            return Math.round((Number(item.qty) || 0) * (Number(item.buy_price) || 0));
        },

        get grandTotal() {
            return this.cart.reduce((sum, item) => sum + this.lineSubtotal(item), 0);
        },

        formatRp(value) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(Number(value) || 0));
        },

        formatNumber(value) {
            return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 3 }).format(Number(value) || 0);
        }
    };
}
</script>
@endsection
