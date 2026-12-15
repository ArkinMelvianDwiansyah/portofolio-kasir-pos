@extends('layouts.app')

@section('title', 'Dashboard Analitik')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-6" x-data="dashboardMetrics({ theme: 'emerald' })" x-init="initDashboard()">

    <!-- Welcome Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Ringkasan Bisnis</p>
            <h1 class="text-2xl font-bold text-slate-900 mt-0.5 tracking-tight">Selamat datang kembali, {{ trim(auth()->user()->name ?? 'Administrator') }}</h1>
            <p class="text-sm text-slate-500 mt-1">Periode aktif: <span class="font-semibold text-slate-800" x-text="label"></span></p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto">
            <select x-model="filter" @change="fetchData()" class="flex-1 md:flex-none min-w-[160px] bg-white border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 px-3 py-2 font-medium">
                <option value="7_days">7 Hari Terakhir</option>
                <option value="this_month">Bulan Ini</option>
                <option value="this_year">Tahun Ini</option>
            </select>
            <a href="{{ route('reports.sales') }}" class="flex-1 md:flex-none px-4 py-2 bg-white hover:bg-slate-50 border border-slate-200 text-slate-800 rounded-xl text-sm font-semibold transition-colors flex items-center justify-center gap-2 whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-emerald-600"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                Laporan Lengkap
            </a>
        </div>
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- Pendapatan -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 flex flex-col justify-between hover:border-emerald-300 transition-colors">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider truncate">Pendapatan</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-2xl font-extrabold text-slate-900 tabular-nums tracking-tight" x-text="formatRp(summary.revenue)"></p>
                <template x-if="summary.shipping > 0">
                    <p class="text-[11px] text-sky-600 font-medium mt-0.5 tabular-nums">+ <span x-text="formatRp(summary.shipping)"></span> (Ongkir)</p>
                </template>
            </div>
            <div class="mt-3 flex items-center gap-2 text-xs">
                <span class="px-2 py-0.5 rounded-md font-bold tabular-nums" :class="badgeClass(summary.revenue_change)" x-text="badgeLabel(summary.revenue_change)"></span>
                <span class="text-slate-500">vs periode lalu</span>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 flex flex-col justify-between hover:border-blue-300 transition-colors">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider truncate">Total Transaksi</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-3 tabular-nums tracking-tight" x-text="formatNumber(summary.transactions)"></p>
            <div class="mt-3 flex items-center gap-2 text-xs">
                <span class="px-2 py-0.5 rounded-md font-bold tabular-nums" :class="badgeClass(summary.transactions_change)" x-text="badgeLabel(summary.transactions_change)"></span>
                <span class="text-slate-500">vs periode lalu</span>
            </div>
        </div>

        <!-- Barang Terjual -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 flex flex-col justify-between hover:border-amber-300 transition-colors">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider truncate">Barang Terjual</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-3 tabular-nums tracking-tight" x-text="formatNumber(summary.items_sold)"></p>
            <div class="mt-3 flex items-center gap-2 text-xs">
                <span class="px-2 py-0.5 rounded-md font-bold tabular-nums" :class="badgeClass(summary.items_sold_change)" x-text="badgeLabel(summary.items_sold_change)"></span>
                <span class="text-slate-500">vs periode lalu</span>
            </div>
        </div>

        <!-- Stok Menipis -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 flex flex-col justify-between hover:border-red-300 transition-colors">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider truncate">Stok Menipis</span>
                <div class="w-9 h-9 rounded-xl bg-red-50 text-red-600 border border-red-100 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-3 tabular-nums tracking-tight">
                <span x-text="summary.low_stock_count"></span>
                <span class="text-sm font-semibold text-slate-500">Barang</span>
            </p>
            <div class="mt-3">
                <a href="{{ route('stock.index') }}" class="text-xs font-semibold text-red-600 hover:text-red-700 transition-colors">Lihat detail stok &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Bento Analytics Grid -->
    <x-dashboard-bento-grid
        accent="emerald"
        top-title="5 Produk Terlaris"
        top-subtitle="Kontribusi omzet per barang pada periode terpilih"
        peak-title="Jam Ramai (Peak Hours)"
        peak-subtitle="Distribusi transaksi sepanjang 24 jam"
        retail-label="Eceran (Base)"
    />

    <!-- Recent Transactions -->
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Transaksi Terakhir</h3>
                <p class="text-xs text-slate-500">5 transaksi selesai terbaru</p>
            </div>
            <a href="{{ route('transactions.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">Lihat Semua &rarr;</a>
        </div>
        <div class="p-5 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-3">
            @forelse($recentTransactions as $trx)
                <a href="{{ route('transactions.index', ['search' => $trx->receipt_number]) }}"
                   class="p-3.5 2xl:p-4 rounded-2xl border border-slate-200/80 bg-[#F8FAFC] hover:bg-white hover:border-emerald-300 transition-all flex flex-col justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold text-slate-900 tracking-tight break-all">{{ $trx->receipt_number }}</p>
                        <p class="text-[11px] text-slate-500 mt-1 truncate">{{ $trx->created_at->diffForHumans() }} &middot; {{ $trx->user->name ?? 'Kasir' }}</p>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-x-1.5 gap-y-1 pt-2 border-t border-slate-200/60">
                        <p class="text-[13px] 2xl:text-[15px] font-extrabold text-emerald-600 tabular-nums whitespace-nowrap">Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</p>
                        <span class="shrink-0 whitespace-nowrap px-1.5 2xl:px-2 py-0.5 rounded-md bg-white border border-slate-200 text-[9px] 2xl:text-[10px] font-bold uppercase text-slate-600">{{ $trx->payment_method }}</span>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-8 text-center text-sm text-slate-500">Belum ada transaksi di periode ini</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
