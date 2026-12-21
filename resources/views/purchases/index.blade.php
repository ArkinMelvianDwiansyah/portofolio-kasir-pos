@extends('layouts.app')

@section('title', 'Pembelian & Kulakan (PO)')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pembelian &amp; Kulakan (PO)</h1>
            <p class="text-sm text-slate-600 mt-1">Catat kulakan eceran maupun grosir dari supplier, konversi satuan otomatis, dan sinkronisasi HPP produk.</p>
        </div>
        <div class="flex items-center gap-2.5 w-full sm:w-auto">
            <a href="{{ route('suppliers.index') }}" class="px-3.5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 rounded-xl text-sm font-semibold transition-colors flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18"></path><path d="M5 21V7l8-4v18"></path><path d="M19 21V11l-6-4"></path></svg>
                <span>Supplier</span>
            </a>
            <a href="{{ route('purchases.create') }}" class="flex-1 sm:flex-none px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-sm font-semibold transition-colors shadow-sm shadow-emerald-500/20 flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>Buat PO Baru</span>
            </a>
        </div>
    </div>

    <!-- 3 Bento KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 flex items-start justify-between gap-4">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total PO Bulan Ini</p>
                <p class="text-2xl font-bold text-slate-900 mt-1.5 tabular-nums">{{ number_format($kpi['monthly_count'], 0, ',', '.') }}</p>
                <p class="text-xs text-slate-500 mt-1">Dokumen kulakan tercatat</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 flex items-start justify-between gap-4">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Menunggu Diterima</p>
                <p class="text-2xl font-bold {{ $kpi['draft_count'] > 0 ? 'text-amber-600' : 'text-slate-900' }} mt-1.5 tabular-nums">{{ number_format($kpi['draft_count'], 0, ',', '.') }}</p>
                <p class="text-xs text-slate-500 mt-1">PO Draft belum masuk stok</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 border border-amber-200/60 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 flex items-start justify-between gap-4">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nilai Kulakan Bulan Ini</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1.5 tabular-nums truncate">Rp {{ number_format($kpi['monthly_spend'], 0, ',', '.') }}</p>
                <p class="text-xs text-slate-500 mt-1">Total PO berstatus Diterima</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80">
        <form method="GET" action="{{ route('purchases.index') }}" class="w-full flex flex-col md:flex-row md:items-center gap-3">
            <div class="relative w-full flex-1">
                <label for="po-search" class="sr-only">Cari nomor PO atau supplier</label>
                <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                </div>
                <input id="po-search" type="text" name="search" value="{{ request('search') }}" class="bg-[#F8FAFC] border border-slate-200 text-slate-900 placeholder-slate-400 text-sm rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 block w-full pl-10 pr-3 py-2.5" placeholder="Cari nomor PO, nama supplier, atau catatan...">
            </div>

            <select name="supplier_id" onchange="this.form.submit()" class="bg-[#F8FAFC] border border-slate-200 text-slate-800 text-sm rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 w-full md:w-52 shrink-0 px-3 py-2.5 font-medium">
                <option value="">Semua Supplier</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ (string) request('supplier_id') === (string) $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                @endforeach
            </select>

            <select name="status" onchange="this.form.submit()" class="bg-[#F8FAFC] border border-slate-200 text-slate-800 text-sm rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 w-full md:w-44 shrink-0 px-3 py-2.5 font-medium">
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Diterima</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>

            <button type="submit" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-semibold transition-colors shrink-0">
                Filter
            </button>
            @if(request()->hasAny(['search', 'supplier_id', 'status']))
                <a href="{{ route('purchases.index') }}" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-medium transition-colors text-center shrink-0">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Purchase Orders -->
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-[11px] text-slate-500 uppercase tracking-wider bg-[#F8FAFC] border-b border-slate-200/80">
                    <tr>
                        <th scope="col" class="px-6 py-3.5 font-semibold">No. PO &amp; Tanggal</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold">Supplier</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold text-center">Item</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold text-right">Total Kulakan</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold text-center">Status</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($purchases as $purchase)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-6 py-4">
                            <a href="{{ route('purchases.show', $purchase) }}" class="font-bold text-slate-900 hover:text-emerald-600 transition-colors tabular-nums">
                                {{ $purchase->purchase_number }}
                            </a>
                            <p class="text-xs text-slate-500 mt-0.5 tabular-nums">
                                {{ $purchase->created_at->format('d M Y, H:i') }} &bull; {{ $purchase->user?->name ?? 'Admin' }}
                            </p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-800">{{ $purchase->supplier?->name ?? 'Pembelian Umum / Tanpa Supplier' }}</p>
                            @if($purchase->notes)
                                <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $purchase->notes }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold tabular-nums bg-slate-100 text-slate-700 border border-slate-200">
                                {{ $purchase->items_count }} item
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-slate-900 tabular-nums whitespace-nowrap">
                            Rp {{ number_format((float) $purchase->grand_total, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($purchase->status === 'completed')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                    Diterima
                                </span>
                            @elseif($purchase->status === 'cancelled')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-red-50 text-red-700 border border-red-200 whitespace-nowrap">
                                    Dibatalkan
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 whitespace-nowrap">
                                    Draft
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="inline-flex items-center justify-end gap-2">
                                <a href="{{ route('purchases.show', $purchase) }}" class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 rounded-xl text-xs font-semibold transition-colors border border-slate-200">
                                    Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-14 text-center">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-700">Belum ada Purchase Order</p>
                            <p class="text-xs text-slate-500 mt-1">Klik tombol "Buat PO Baru" untuk mencatat kulakan barang dari supplier.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($purchases->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $purchases->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
