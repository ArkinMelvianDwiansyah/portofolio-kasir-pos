@extends('layouts.app')

@section('title', 'Cetak Label Barcode & Harga')

@section('content')
<style>
    @media print {
        body * { visibility: hidden !important; }
        #printableLabelsArea, #printableLabelsArea * { visibility: visible !important; }
        #printableLabelsArea {
            position: fixed !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            padding: 6mm !important;
            margin: 0 !important;
            background: #fff !important;
        }
        @page { margin: 5mm; }
    }
</style>

<div class="space-y-6" x-data="labelPrinter()">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 print:hidden">
        <div>
            <div class="flex items-center gap-3">
                <a href="{{ route('products.index') }}" class="px-3 py-1.5 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg text-xs font-semibold text-slate-700">&larr; Katalog Produk</a>
                <h1 class="text-2xl font-bold text-slate-800">Cetak Label Barcode &amp; Rak Harga</h1>
            </div>
            <p class="text-slate-500 text-sm mt-1">Pilih produk dan jumlah stiker. Produk tanpa barcode pabrikan otomatis memakai kode SKU-nya.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Panel Kiri: Pilih Produk -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-5 space-y-5 print:hidden">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Cari &amp; Tambah Produk</label>
                <input type="text" x-model="search" placeholder="Ketik nama, SKU, atau barcode..."
                       class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm bg-[#F8FAFC] focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                <div class="mt-2 max-h-48 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100">
                    <template x-for="p in filteredCatalog.slice(0, 20)" :key="p.id">
                        <button type="button" @click="addItem(p)" class="w-full text-left px-3.5 py-2.5 hover:bg-emerald-50 flex justify-between items-center gap-2 transition-colors">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-800 truncate" x-text="p.name"></p>
                                <p class="text-xs text-slate-500" x-text="'SKU: ' + p.sku + (p.barcode ? ' | Barcode: ' + p.barcode : '')"></p>
                            </div>
                            <span class="text-xs font-bold text-emerald-600 shrink-0">+ Tambah</span>
                        </button>
                    </template>
                    <div x-show="filteredCatalog.length === 0" class="p-4 text-center text-xs text-slate-400">Produk tidak ditemukan.</div>
                </div>
            </div>

            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="text-xs font-bold uppercase text-slate-500">Daftar Cetak (<span x-text="selectedItems.length"></span> produk)</label>
                    <button x-show="selectedItems.length > 0" type="button" @click="selectedItems = []; previewHtml = ''" class="text-xs text-red-500 hover:underline">Kosongkan</button>
                </div>

                <div class="space-y-2 max-h-56 overflow-y-auto">
                    <template x-for="(item, idx) in selectedItems" :key="item.product_id">
                        <div class="flex items-center justify-between gap-2 p-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-slate-800 truncate" x-text="item.name"></p>
                                <p class="text-[11px] text-slate-500" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(item.sell_price)"></p>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <input type="number" min="1" max="100" x-model.number="item.qty" class="w-16 px-2 py-1 border border-slate-300 rounded-lg text-center text-xs font-bold bg-white">
                                <button type="button" @click="selectedItems.splice(idx, 1)" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg">&times;</button>
                            </div>
                        </div>
                    </template>
                    <div x-show="selectedItems.length === 0" class="p-4 border border-dashed border-slate-200 rounded-xl text-center text-xs text-slate-400">
                        Belum ada produk dipilih.
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Jenis &amp; Ukuran Label</label>
                <div class="grid grid-cols-2 gap-2.5">
                    <button type="button" @click="layout = 'barcode_sticker'"
                            :class="layout === 'barcode_sticker' ? 'border-emerald-500 bg-emerald-50 text-emerald-700' : 'border-slate-200 text-slate-600'"
                            class="p-3 rounded-xl border text-left transition-colors">
                        <p class="text-xs font-bold">Stiker Barcode Produk</p>
                        <p class="text-[11px] opacity-80 mt-0.5">Grid stiker barcode + harga (maks 4 kolom A4)</p>
                    </button>
                    <button type="button" @click="layout = 'shelf_tag'"
                            :class="layout === 'shelf_tag' ? 'border-emerald-500 bg-emerald-50 text-emerald-700' : 'border-slate-200 text-slate-600'"
                            class="p-3 rounded-xl border text-left transition-colors">
                        <p class="text-xs font-bold">Label Harga Rak</p>
                        <p class="text-[11px] opacity-80 mt-0.5">Harga tampil besar + info grosir + barcode mini</p>
                    </button>
                </div>
            </div>

            <div class="flex gap-2.5 pt-2">
                <button type="button" @click="generatePreview()" :disabled="selectedItems.length === 0 || isLoading"
                        class="flex-1 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 disabled:opacity-50 text-slate-800 rounded-xl text-sm font-semibold transition-colors">
                    <span x-text="isLoading ? 'Membuat Barcode...' : 'Buat Pratinjau Label'"></span>
                </button>
                <button type="button" @click="window.print()" :disabled="!previewHtml"
                        class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 disabled:bg-slate-200 disabled:text-slate-400 text-white rounded-xl text-sm font-semibold transition-colors">
                    Cetak
                </button>
            </div>
        </div>

        <!-- Panel Kanan: Preview Area -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-6 min-h-[420px]">
            <div x-show="!previewHtml" class="h-full flex flex-col items-center justify-center text-slate-400 py-16 print:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mb-3 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7h2m4 0h2m4 0h2m4 0h0M3 12h18M5 17h14" /></svg>
                <p class="text-sm font-medium">Pilih produk di panel kiri lalu klik <strong>Buat Pratinjau Label</strong></p>
            </div>

            <div id="printableLabelsArea" x-html="previewHtml"></div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('labelPrinter', () => ({
            catalog: @json($products),
            search: '',
            layout: 'barcode_sticker',
            selectedItems: [],
            previewHtml: '',
            isLoading: false,

            init() {
                const preId = {{ $preselectedId ?: 'null' }};
                if (preId) {
                    const found = this.catalog.find(p => p.id === preId);
                    if (found) {
                        this.addItem(found);
                        this.generatePreview();
                    }
                }
            },

            get filteredCatalog() {
                const q = this.search.trim().toLowerCase();
                if (!q) return this.catalog;
                return this.catalog.filter(p =>
                    (p.name && p.name.toLowerCase().includes(q)) ||
                    (p.sku && p.sku.toLowerCase().includes(q)) ||
                    (p.barcode && p.barcode.toLowerCase().includes(q))
                );
            },

            addItem(product) {
                const existing = this.selectedItems.find(i => i.product_id === product.id);
                if (existing) {
                    existing.qty++;
                    return;
                }
                this.selectedItems.push({
                    product_id: product.id,
                    name: product.name,
                    sell_price: product.sell_price,
                    qty: 4
                });
            },

            async generatePreview() {
                if (this.selectedItems.length === 0 || this.isLoading) return;
                this.isLoading = true;
                try {
                    const res = await fetch('{{ route("products.labels.render") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            layout: this.layout,
                            items: this.selectedItems.map(i => ({ product_id: i.product_id, qty: i.qty }))
                        })
                    });
                    const data = await res.json();
                    if (res.ok && data.success) {
                        this.previewHtml = data.html;
                    } else {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: data.message || 'Gagal merender label.' });
                    }
                } catch (e) {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal terhubung ke server.' });
                } finally {
                    this.isLoading = false;
                }
            }
        }));
    });
</script>
@endsection
