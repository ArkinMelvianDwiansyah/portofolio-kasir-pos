@extends('layouts.app')

@section('title', 'Overview')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-6" x-data="taveDashboardData()" x-init="initDashboard()">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Ringkasan Outlet F&amp;B</p>
            <h1 class="text-2xl font-bold text-slate-900 mt-0.5 tracking-tight">Selamat datang, {{ trim(auth()->user()->name ?? 'Administrator') }}</h1>
            <p class="text-sm text-slate-600 mt-1">Periode aktif: <span class="font-semibold text-slate-900" x-text="label"></span></p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto">
            <label for="tave-dash-filter" class="sr-only">Filter Periode</label>
            <select id="tave-dash-filter" x-model="filter" @change="fetchData()" class="flex-1 md:flex-none min-w-[160px] bg-white border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 px-3 py-2.5 font-medium">
                <option value="7_days">7 Hari Terakhir</option>
                <option value="this_month">Bulan Ini</option>
                <option value="this_year">Tahun Ini</option>
            </select>
            <a href="{{ route('reports.sales') }}" class="px-4 py-2.5 bg-white hover:bg-slate-50 border border-slate-200 text-slate-800 rounded-xl text-sm font-semibold transition-colors inline-flex items-center gap-2 whitespace-nowrap">
                <svg class="w-4 h-4 text-sky-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Laporan Lengkap
            </a>
        </div>
    </div>

    <!-- KPI Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 relative">
        <div x-show="isLoading" class="absolute inset-0 z-10 flex items-center justify-center bg-[#F6F8FB]/70 backdrop-blur-xs rounded-2xl" style="display: none;">
            <span class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-600 shadow-xs">Memuat ringkasan...</span>
        </div>

        <!-- Omzet -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pendapatan</span>
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-3 tabular-nums" x-text="formatRp(summary.revenue)"></p>
            <div class="mt-3 flex items-center gap-2 text-xs">
                <span class="px-2 py-0.5 rounded-md font-bold tabular-nums" :class="badgeClass(summary.revenue_change)" x-text="badgeLabel(summary.revenue_change)"></span>
                <span class="text-slate-500">vs periode lalu</span>
            </div>
        </div>

        <!-- Total Order -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Order</span>
                <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-3 tabular-nums" x-text="formatNumber(summary.transactions)"></p>
            <div class="mt-3 flex items-center gap-2 text-xs">
                <span class="px-2 py-0.5 rounded-md font-bold tabular-nums" :class="badgeClass(summary.transactions_change)" x-text="badgeLabel(summary.transactions_change)"></span>
                <span class="text-slate-500">vs periode lalu</span>
            </div>
        </div>

        <!-- Menu Terjual -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Porsi Terjual</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 border border-amber-100 flex items-center justify-center">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-3 tabular-nums" x-text="formatNumber(summary.items_sold)"></p>
            <div class="mt-3 flex items-center gap-2 text-xs">
                <span class="px-2 py-0.5 rounded-md font-bold tabular-nums" :class="badgeClass(summary.items_sold_change)" x-text="badgeLabel(summary.items_sold_change)"></span>
                <span class="text-slate-500">vs periode lalu</span>
            </div>
        </div>

        <!-- Peringatan Stok -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Stok Menipis</span>
                <div class="w-9 h-9 rounded-xl bg-red-50 text-red-600 border border-red-100 flex items-center justify-center">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-3 tabular-nums">
                <span x-text="summary.low_stock_count"></span>
                <span class="text-sm font-semibold text-slate-500">menu</span>
            </p>
            <div class="mt-3">
                <a href="{{ route('stock.index') }}" class="text-xs font-semibold text-sky-600 hover:text-sky-700">Kelola stok &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Tren Omzet -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Tren Penjualan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Perbandingan omzet harian/bulanan</p>
                </div>
                <span x-show="maxTrend > 0"
                      style="display: none;"
                      class="text-xs font-semibold text-sky-700 bg-sky-50 border border-sky-100 px-2.5 py-1 rounded-lg tabular-nums">
                    Puncak: <span x-text="formatRp(maxTrend)"></span>
                </span>
            </div>

            <div class="flex-1 w-full overflow-x-auto pb-1">
                <div class="flex flex-col justify-end min-h-[225px] min-w-[440px]">
                    <div class="h-48 w-full flex gap-3 relative">
                        <!-- Y-Axis Labels when data exists -->
                        <div x-show="maxTrend > 0"
                             style="display: none;"
                             class="flex flex-col justify-between items-end pr-2 text-[11px] font-medium text-slate-400 tabular-nums select-none shrink-0 pb-1">
                            <span x-text="formatShortRp(maxTrend)"></span>
                            <span x-text="formatShortRp(Math.round(maxTrend / 2))"></span>
                            <span>0</span>
                        </div>

                        <!-- Plot Area -->
                        <div class="flex-1 h-full relative flex items-end justify-between gap-2 px-2 border-b border-slate-200">
                            <!-- Subtle Horizontal Gridlines -->
                            <div class="absolute inset-0 flex flex-col justify-between pointer-events-none">
                                <div class="border-t border-dashed border-slate-100 w-full"></div>
                                <div class="border-t border-dashed border-slate-100 w-full"></div>
                                <div></div>
                            </div>

                            <!-- Clean Empty State -->
                            <div x-show="trendData.current.length > 0 && maxTrend === 0"
                                 style="display: none;"
                                 class="absolute inset-0 flex flex-col items-center justify-center gap-2 z-10 px-4 text-center">
                                <p class="text-sm font-medium text-slate-600">Belum ada transaksi pada periode ini</p>
                                <a href="{{ route('pos.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 text-xs font-semibold transition-colors border border-sky-200/80">
                                    Mulai Order di Kasir &rarr;
                                </a>
                            </div>

                            <!-- Slender Capsule Bars -->
                            <template x-for="(value, index) in trendData.current" :key="index">
                                <div class="flex-1 h-full flex flex-col justify-end items-center relative z-10">
                                    <div x-show="maxTrend > 0 && value > 0"
                                         class="w-full max-w-[34px] rounded-t-lg relative group transition-all duration-300"
                                         :class="getBarClass(value)"
                                         :style="`height: ${getBarHeight(value)}%;`">
                                        <div class="hidden group-hover:block absolute -top-9 right-0 sm:left-1/2 sm:right-auto sm:-translate-x-1/2 bg-slate-900 text-white text-xs py-1 px-2.5 rounded-lg whitespace-nowrap z-50 pointer-events-none shadow-md tabular-nums"
                                             x-text="trendData.labels[index] + ': ' + formatRp(value)"></div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="flex mt-2.5 text-xs text-slate-500 font-medium" :class="maxTrend > 0 ? 'pl-14 pr-2' : 'px-2'">
                        <template x-for="(lbl, index) in trendData.labels" :key="index">
                            <span x-text="lbl" class="flex-1 text-center truncate" :class="isMax(trendData.current[index]) ? 'text-sky-700 font-bold' : ''"></span>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Menu -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 flex flex-col">
            <h3 class="text-base font-bold text-slate-900 mb-1">5 Menu Terlaris</h3>
            <p class="text-xs text-slate-500 mb-4">Berdasarkan total omzet</p>
            <div class="relative flex-1 w-full min-h-[210px]">
                <canvas id="topProductsChart"></canvas>
            </div>
        </div>

        <!-- Jam Sibuk -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 flex flex-col">
            <h3 class="text-base font-bold text-slate-900 mb-1">Jam Sibuk Outlet</h3>
            <p class="text-xs text-slate-500 mb-4">Distribusi jumlah transaksi per jam</p>
            <div class="relative flex-1 w-full min-h-[230px]">
                <canvas id="peakHoursChart"></canvas>
            </div>
        </div>

        <!-- Metode Pembayaran & Satuan -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 flex flex-col gap-6">
            <div>
                <h3 class="text-sm font-bold text-slate-900 mb-3 text-center">Metode Pembayaran</h3>
                <div class="relative w-full h-[170px] flex justify-center">
                    <canvas id="paymentMethodsChart"></canvas>
                </div>
            </div>
            <div class="border-t border-slate-100 pt-5">
                <h3 class="text-sm font-bold text-slate-900 mb-3 text-center">Rasio Satuan</h3>
                <div class="relative w-full h-[170px] flex justify-center">
                    <canvas id="wholesaleRetailChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Terbaru -->
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Order Terbaru</h3>
                <p class="text-xs text-slate-500">5 transaksi terakhir yang masuk</p>
            </div>
            <a href="{{ route('transactions.index') }}" class="text-xs font-semibold text-sky-600 hover:text-sky-700">Lihat Semua &rarr;</a>
        </div>
        <div class="p-5 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-3">
            @forelse($recentTransactions as $trx)
                <a href="{{ route('transactions.index', ['search' => $trx->receipt_number]) }}"
                   class="p-4 rounded-2xl border border-slate-200/80 bg-[#F8FAFC] hover:bg-white hover:border-sky-300 transition-all flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-slate-900 truncate">{{ $trx->receipt_number }}</span>
                            <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-[10px] font-bold uppercase text-slate-600">{{ $trx->payment_method }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1 truncate">{{ $trx->created_at->diffForHumans() }} &middot; {{ $trx->user->name ?? 'Kasir' }}</p>
                        @if($trx->order_type_label || $trx->guest_name)
                            <p class="text-[11px] font-semibold text-sky-700 mt-1 truncate">
                                {{ $trx->order_type_label ?? 'Order' }}@if($trx->table_number) &middot; Meja {{ $trx->table_number }}@endif
                                @if($trx->guest_name) &middot; {{ $trx->guest_name }}@endif
                            </p>
                        @endif
                    </div>
                    <p class="text-base font-extrabold text-slate-900 tabular-nums">Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</p>
                </a>
            @empty
                <div class="col-span-full py-8 text-center text-sm text-slate-500">Belum ada order pada periode ini.</div>
            @endforelse
        </div>
    </div>
</div>

<script>
let taveCharts = {};

function taveDashboardData() {
    return {
        filter: '7_days',
        isLoading: true,
        summary: {
            revenue: 0, shipping: 0, revenue_change: 0,
            transactions: 0, transactions_change: 0,
            items_sold: 0, items_sold_change: 0,
            low_stock_count: 0
        },
        label: '7 Hari Terakhir',
        trendData: { labels: [], current: [], previous: [] },

        formatRp(val) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(val || 0);
        },
        formatShortRp(val) {
            const num = Number(val || 0);
            if (num >= 1000000) return 'Rp ' + (num / 1000000).toFixed(1).replace(/\.0$/, '') + 'jt';
            if (num >= 1000) return 'Rp ' + Math.round(num / 1000) + 'rb';
            return 'Rp ' + num;
        },
        formatNumber(val) {
            return new Intl.NumberFormat('id-ID').format(val || 0);
        },
        badgeClass(val) {
            const num = Number(val || 0);
            if (num > 0) return 'bg-green-50 text-green-700';
            if (num < 0) return 'bg-red-50 text-red-700';
            return 'bg-slate-100 text-slate-600';
        },
        badgeLabel(val) {
            const num = Number(val || 0);
            if (num > 0) return '+' + Math.abs(num) + '%';
            if (num < 0) return '-' + Math.abs(num) + '%';
            return '0%';
        },

        async fetchData() {
            this.isLoading = true;
            try {
                const res = await fetch(`/api/dashboard/chart-data?filter=${this.filter}`);
                const data = await res.json();
                this.summary = data.summary;
                this.label = data.label;
                this.updateCharts(data);
            } catch (e) {
                console.error('Gagal mengambil data dashboard', e);
            } finally {
                this.isLoading = false;
            }
        },

        initDashboard() {
            this.initCharts();
            this.fetchData();
        },

        get maxTrend() {
            if (!this.trendData.current || this.trendData.current.length === 0) return 0;
            return Math.max(...this.trendData.current);
        },
        getBarHeight(val) {
            const max = this.maxTrend;
            if (max === 0) return 0;
            return Math.max(2, (val / max) * 100);
        },
        isMax(val) {
            return val === this.maxTrend && val > 0;
        },
        getBarClass(val) {
            if (val === 0) return 'bg-slate-100';
            const ratio = val / this.maxTrend;
            if (ratio === 1) return 'bg-sky-600 shadow-sm shadow-sky-600/20';
            if (ratio >= 0.7) return 'bg-sky-400';
            if (ratio >= 0.4) return 'bg-sky-300';
            return 'bg-sky-200';
        },

        initCharts() {
            Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
            Chart.defaults.color = '#64748b';

            const emptyPlugin = {
                id: 'emptyState',
                afterDraw(chart) {
                    const { datasets } = chart.data;
                    const hasData = datasets.some((ds) => ds.data && ds.data.some((val) => Number(val) > 0));
                    if (!hasData) {
                        const ctx = chart.ctx;
                        chart.clear();
                        ctx.save();
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.font = '13px Plus Jakarta Sans, sans-serif';
                        ctx.fillStyle = '#64748b';
                        ctx.fillText('Belum ada data pada periode ini', chart.width / 2, chart.height / 2);
                        ctx.restore();
                    }
                }
            };
            Chart.register(emptyPlugin);

            taveCharts.topProducts = new Chart(document.getElementById('topProductsChart'), {
                type: 'bar',
                data: { labels: [], datasets: [{ label: 'Omzet', data: [], backgroundColor: '#0284c7', borderRadius: 6, barPercentage: 0.55, maxBarThickness: 26 }] },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: { callbacks: { label: (ctx) => this.formatRp(ctx.raw) } } },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: { display: false },
                            ticks: {
                                maxTicksLimit: 4,
                                autoSkipPadding: 14,
                                font: { size: 10 },
                                callback: (val) => val === 0 ? '0' : (val >= 1000000 ? (val / 1000000).toFixed(1).replace(/\.0$/, '') + 'jt' : Math.round(val / 1000) + 'rb')
                            }
                        },
                        y: { grid: { display: false } }
                    }
                }
            });

            taveCharts.peakHours = new Chart(document.getElementById('peakHoursChart'), {
                type: 'bar',
                data: { labels: [], datasets: [{ label: 'Transaksi', data: [], backgroundColor: '#0ea5e9', borderRadius: 6, maxBarThickness: 32 }] },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1 } }, x: { grid: { display: false } } }
                }
            });

            taveCharts.wholesaleRetail = new Chart(document.getElementById('wholesaleRetailChart'), {
                type: 'doughnut',
                data: { labels: [], datasets: [{ data: [], backgroundColor: ['#0284c7', '#38bdf8', '#94a3b8'], borderWidth: 0 }] },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } }, tooltip: { callbacks: { label: (ctx) => ctx.label + ': ' + this.formatRp(ctx.raw) } } },
                    cutout: '72%'
                }
            });

            taveCharts.paymentMethods = new Chart(document.getElementById('paymentMethodsChart'), {
                type: 'doughnut',
                data: { labels: [], datasets: [{ data: [], backgroundColor: ['#0284c7', '#10b981', '#f59e0b', '#6366f1'], borderWidth: 0 }] },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } }, tooltip: { callbacks: { label: (ctx) => ctx.label + ': ' + this.formatRp(ctx.raw) } } },
                    cutout: '72%'
                }
            });
        },

        updateCharts(data) {
            this.trendData = data.trend;

            taveCharts.topProducts.data.labels = data.top_products.map((p) => p.name.length > 18 ? p.name.substring(0, 18) + '...' : p.name);
            taveCharts.topProducts.data.datasets[0].data = data.top_products.map((p) => p.total_revenue);
            taveCharts.topProducts.update();

            taveCharts.peakHours.data.labels = data.peak_hours.labels;
            taveCharts.peakHours.data.datasets[0].data = data.peak_hours.data;
            taveCharts.peakHours.update();

            const wrKeys = Object.keys(data.wholesale_retail);
            taveCharts.wholesaleRetail.data.labels = wrKeys.map((k) => k === 'base' ? 'Eceran / Porsi' : 'Grosir');
            taveCharts.wholesaleRetail.data.datasets[0].data = Object.values(data.wholesale_retail);
            taveCharts.wholesaleRetail.update();

            const pmKeys = Object.keys(data.payment_methods);
            taveCharts.paymentMethods.data.labels = pmKeys.map((k) => k.toUpperCase());
            taveCharts.paymentMethods.data.datasets[0].data = Object.values(data.payment_methods);
            taveCharts.paymentMethods.update();
        }
    };
}
</script>
@endsection
