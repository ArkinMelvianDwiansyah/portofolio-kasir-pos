@extends('layouts.app')

@section('title', 'Dashboard Analitik')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-6" x-data="dashboardData()" x-init="initDashboard()">
    
    <!-- Welcome Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Selamat datang kembali, {{ trim(auth()->user()->name ?? 'Administrator') }}</h1>
            <p class="text-sm text-slate-500 mt-1">Ringkasan performa toko untuk periode: <span class="font-semibold text-slate-700" x-text="label"></span></p>
        </div>
        
        <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto">
            <select x-model="filter" @change="fetchData()" class="flex-1 md:flex-none min-w-[160px] bg-white border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 px-3 py-2 shadow-xs font-medium">
                <option value="7_days">7 Hari Terakhir</option>
                <option value="this_month">Bulan Ini</option>
                <option value="this_year">Tahun Ini</option>
            </select>
            <a href="{{ route('reports.sales') }}" class="flex-1 md:flex-none px-4 py-2 bg-white hover:bg-slate-50 border border-slate-200 text-slate-800 rounded-xl text-sm font-semibold shadow-xs transition-colors flex items-center justify-center gap-2 whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-emerald-600"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                Laporan Lengkap
            </a>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 relative">
        
        <!-- Loading Overlay for Stats -->
        <div x-show="isLoading" class="absolute inset-0 z-10 flex items-center justify-center bg-slate-50/60 backdrop-blur-xs rounded-2xl" style="display: none;">
            <span class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-600 shadow-xs">Memuat ringkasan...</span>
        </div>

        <!-- Pendapatan Card -->
        <div class="bg-gradient-to-br from-white to-emerald-50/40 p-5 rounded-2xl border border-slate-200/80 shadow-xs relative overflow-hidden group hover:shadow-md hover:border-emerald-300 transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-center gap-2.5 mb-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                </div>
                <h3 class="text-slate-500 font-semibold text-xs uppercase tracking-wider whitespace-nowrap truncate">Pendapatan</h3>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-slate-900 tabular-nums tracking-tight" x-text="formatRp(summary.revenue)"></h2>
                <template x-if="summary.shipping > 0">
                    <p class="text-[11px] text-blue-600 font-medium mt-0.5 tabular-nums">+ <span x-text="formatRp(summary.shipping)"></span> (Ongkir)</p>
                </template>
            </div>
            <div class="mt-3.5 flex items-center gap-2 text-xs">
                <span class="inline-flex items-center gap-1 font-semibold px-2 py-0.5 rounded-md tabular-nums" :class="badgeClass(summary.revenue_change)" x-text="badgeLabel(summary.revenue_change)"></span>
                <span class="text-slate-400">vs periode lalu</span>
            </div>
        </div>

        <!-- Transaksi Card -->
        <div class="bg-gradient-to-br from-white to-blue-50/40 p-5 rounded-2xl border border-slate-200/80 shadow-xs relative overflow-hidden group hover:shadow-md hover:border-blue-300 transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-center gap-2.5 mb-3">
                <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                </div>
                <h3 class="text-slate-500 font-semibold text-xs uppercase tracking-wider whitespace-nowrap truncate">Total Transaksi</h3>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 tabular-nums tracking-tight" x-text="formatNumber(summary.transactions)"></h2>
            <div class="mt-3.5 flex items-center gap-2 text-xs">
                <span class="inline-flex items-center gap-1 font-semibold px-2 py-0.5 rounded-md tabular-nums" :class="badgeClass(summary.transactions_change)" x-text="badgeLabel(summary.transactions_change)"></span>
                <span class="text-slate-400">vs periode lalu</span>
            </div>
        </div>
        
        <!-- Barang Terjual Card -->
        <div class="bg-gradient-to-br from-white to-amber-50/40 p-5 rounded-2xl border border-slate-200/80 shadow-xs relative overflow-hidden group hover:shadow-md hover:border-amber-300 transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-center gap-2.5 mb-3">
                <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                </div>
                <h3 class="text-slate-500 font-semibold text-xs uppercase tracking-wider whitespace-nowrap truncate">Barang Terjual</h3>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 tabular-nums tracking-tight" x-text="formatNumber(summary.items_sold)"></h2>
            <div class="mt-3.5 flex items-center gap-2 text-xs">
                <span class="inline-flex items-center gap-1 font-semibold px-2 py-0.5 rounded-md tabular-nums" :class="badgeClass(summary.items_sold_change)" x-text="badgeLabel(summary.items_sold_change)"></span>
                <span class="text-slate-400">vs periode lalu</span>
            </div>
        </div>

        <!-- Low Stock Card -->
        <div class="bg-gradient-to-br from-white to-red-50/40 p-5 rounded-2xl border border-slate-200/80 shadow-xs relative overflow-hidden group hover:shadow-md hover:border-red-300 transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-center gap-2.5 mb-3">
                <div class="w-9 h-9 rounded-xl bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                </div>
                <h3 class="text-slate-500 font-semibold text-xs uppercase tracking-wider whitespace-nowrap truncate">Stok Menipis</h3>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 tabular-nums tracking-tight">
                <span x-text="summary.low_stock_count"></span> 
                <span class="text-sm font-medium text-slate-500">Barang</span>
            </h2>
            <div class="mt-3.5 flex items-center gap-2 text-xs">
                <a href="{{ route('stock.index') }}" class="text-red-600 font-semibold hover:text-red-700 transition-colors">Lihat detail stok &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Main Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 relative">
        <!-- Loader Overlays -->
        <div x-show="isLoading" class="absolute inset-0 z-10 flex items-center justify-center bg-slate-50/50 backdrop-blur-sm rounded-2xl" style="display: none;"></div>
        
        <!-- Tren Penjualan (2 Kolom) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col">
            <h3 class="text-lg font-bold text-slate-800 mb-6">Tren Penjualan (Omzet)</h3>
            
            <div class="flex-1 w-full overflow-x-auto pb-2">
                <div class="flex flex-col justify-end min-h-[300px] min-w-[500px]">
                    <div class="h-64 w-full flex justify-between gap-2 px-2 relative border-b border-slate-200">
                        <!-- Empty State -->
                        <div x-show="trendData.current.length > 0 && Math.max(...trendData.current) === 0" class="absolute inset-0 flex items-center justify-center">
                            <span class="text-slate-400 text-sm">Belum ada data penjualan di periode ini</span>
                        </div>

                        <template x-for="(value, index) in trendData.current" :key="index">
                            <div class="w-full h-full flex flex-col justify-end items-center relative">
                                <div x-show="maxTrend > 0 && value > 0"
                                     class="w-full max-w-[34px] rounded-t-lg relative group transition-all duration-500"
                                     :class="getBarClass(value)"
                                     :style="`height: ${getBarHeight(value)}%;`">
                                    
                                    <!-- Tooltip -->
                                    <div class="hidden group-hover:block absolute -top-10 right-0 sm:left-1/2 sm:right-auto sm:-translate-x-1/2 bg-slate-800 text-white text-xs py-1.5 px-3 rounded-lg whitespace-nowrap z-50 pointer-events-none shadow-lg tabular-nums"
                                         x-text="trendData.labels[index] + ': ' + formatRp(value)">
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                    
                    <div class="flex justify-between mt-4 px-2 text-xs text-slate-400 font-medium">
                        <template x-for="(label, index) in trendData.labels" :key="index">
                            <span x-text="label" class="flex-1 text-center truncate" :class="isMax(trendData.current[index]) ? 'text-emerald-500 font-bold' : ''"></span>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col">
            <h3 class="text-lg font-bold text-slate-800 mb-4">5 Produk Terlaris (Berdasarkan Omzet)</h3>
            <div class="relative flex-1 w-full" style="min-height: 300px;">
                <canvas id="topProductsChart"></canvas>
            </div>
        </div>

        <!-- Peak Hours -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Jam Ramai (Peak Hours)</h3>
            <div class="relative flex-1 w-full" style="min-height: 250px;">
                <canvas id="peakHoursChart"></canvas>
            </div>
        </div>

        <!-- Donut Charts (Payment & Wholesale) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col gap-6">
            <div class="flex-1">
                <h3 class="text-md font-bold text-slate-800 mb-4 text-center">Penjualan Grosir vs Eceran</h3>
                <div class="relative w-full flex justify-center" style="height: 180px;">
                    <canvas id="wholesaleRetailChart"></canvas>
                </div>
            </div>
            <div class="border-t border-slate-100 pt-6 flex-1">
                <h3 class="text-md font-bold text-slate-800 mb-4 text-center">Metode Pembayaran</h3>
                <div class="relative w-full flex justify-center" style="height: 180px;">
                    <canvas id="paymentMethodsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="lg:col-span-3 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="text-lg font-bold text-slate-800">Transaksi Terakhir</h3>
                <a href="{{ route('transactions.index') }}" class="text-sm font-medium text-emerald-500 hover:text-emerald-600">Lihat Semua</a>
            </div>
            <div class="p-6 bg-slate-50/50">
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
                    @forelse($recentTransactions as $trx)
                        <div class="p-5 bg-white border border-slate-200 shadow-sm hover:border-emerald-300 hover:shadow-md rounded-2xl transition-all duration-300 flex flex-col justify-between group cursor-pointer relative overflow-hidden" onclick="window.location.href='{{ route('transactions.index', ['search' => $trx->receipt_number]) }}'">
                            
                            <!-- Aksen warna subtle di kiri -->
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-emerald-400 to-teal-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-500 group-hover:bg-emerald-500 group-hover:text-white transition-colors shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800 text-sm truncate group-hover:text-emerald-600 transition-colors">{{ $trx->receipt_number }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5 truncate">{{ $trx->created_at->diffForHumans() }} &bull; {{ $trx->user->name ?? 'Kasir' }}</p>
                                </div>
                            </div>
                            
                            <div class="flex items-end justify-between mt-auto">
                                <span class="inline-block px-2 py-1 bg-slate-100 text-slate-600 text-[10px] font-bold rounded flex-shrink-0 uppercase tracking-wider">{{ $trx->payment_method }}</span>
                                <p class="font-bold text-emerald-600 text-lg whitespace-nowrap">Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-1 md:col-span-2 xl:col-span-4 w-full text-center py-10 bg-white rounded-2xl border border-dashed border-slate-300 text-slate-400">
                            Belum ada transaksi di periode ini
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        
    </div>
</div>

<script>
let dashboardCharts = {};

function dashboardData() {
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
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(val);
        },
        formatNumber(val) {
            return new Intl.NumberFormat('id-ID').format(val);
        },
        badgeClass(val) {
            const num = Number(val || 0);
            if (num > 0) return 'text-emerald-700 bg-emerald-50';
            if (num < 0) return 'text-red-700 bg-red-50';
            return 'text-slate-600 bg-slate-100';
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
                console.error("Gagal mengambil data dashboard", e);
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
            let max = this.maxTrend;
            if (max === 0) return 0; // if all zero, let min-height handle it
            return Math.max(1, (val / max) * 100);
        },
        isMax(val) {
            return val === this.maxTrend && val > 0;
        },
        getBarClass(val) {
            if (val === 0) return 'bg-slate-100';
            
            let ratio = val / this.maxTrend;
            if (ratio === 1) return 'bg-emerald-400 shadow-[0_0_15px_rgba(16,185,129,0.3)]';
            if (ratio >= 0.7) return 'bg-emerald-300';
            if (ratio >= 0.4) return 'bg-emerald-200';
            return 'bg-emerald-100';
        },
        
        initCharts() {
            Chart.defaults.font.family = "'Inter', sans-serif";
            Chart.defaults.color = '#64748b';
            
            // Empty State Plugin
            const emptyPlugin = {
                id: 'emptyState',
                afterDraw(chart) {
                    const { datasets } = chart.data;
                    let hasData = false;
                    for(let i = 0; i < datasets.length; i++) {
                        if(datasets[i].data && datasets[i].data.length > 0 && datasets[i].data.some(val => Number(val) > 0)) {
                            hasData = true; break;
                        }
                    }
                    if(!hasData) {
                        const ctx = chart.ctx;
                        const width = chart.width;
                        const height = chart.height;
                        chart.clear();
                        ctx.save();
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.font = '14px Inter, sans-serif';
                        ctx.fillStyle = '#94a3b8';
                        ctx.fillText('Belum ada data penjualan di periode ini', width / 2, height / 2);
                        ctx.restore();
                    }
                }
            };
            // Center Text Plugin for Doughnut Charts
            const centerTextPlugin = {
                id: 'centerText',
                beforeDraw: function(chart) {
                    if (chart.config.type !== 'doughnut') return;
                    const ctx = chart.ctx;
                    const data = chart.data.datasets[0].data;
                    if (!data || data.length === 0) return;
                    
                    const sum = data.reduce((a, b) => Number(a) + Number(b), 0);
                    if (sum === 0) return;

                    ctx.save();
                    
                    // Format Bahasa Indonesia: Jt untuk Juta, M untuk Milyar
                    let text = '';
                    if (sum >= 1000000000) {
                        text = 'Rp ' + (sum / 1000000000).toFixed(1).replace('.', ',') + ' M';
                    } else if (sum >= 1000000) {
                        text = 'Rp ' + (sum / 1000000).toFixed(1).replace('.', ',') + ' Jt';
                    } else if (sum >= 1000) {
                        text = 'Rp ' + (sum / 1000).toFixed(0) + ' Rb';
                    } else {
                        text = 'Rp ' + sum;
                    }
                    
                    ctx.font = 'bold 1.15rem Inter, sans-serif';
                    ctx.fillStyle = '#1e293b';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    
                    const centerX = (chart.chartArea.left + chart.chartArea.right) / 2;
                    const centerY = (chart.chartArea.top + chart.chartArea.bottom) / 2;
                    ctx.fillText(text, centerX, centerY);
                    ctx.restore();
                }
            };
            Chart.register(emptyPlugin, centerTextPlugin);

            // 2. Top Products (Horizontal Bar)
            dashboardCharts.topProducts = new Chart(document.getElementById('topProductsChart'), {
                type: 'bar',
                data: { labels: [], datasets: [{
                    label: 'Omzet',
                    data: [],
                    backgroundColor: '#3b82f6',
                    borderRadius: 4
                }]},
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: { label: (context) => this.formatRp(context.raw) } }
                    },
                    scales: {
                        x: { beginAtZero: true, grid: { display: false }, ticks: { callback: (val) => 'Rp ' + (val/1000) + 'k' } },
                        y: { grid: { display: false } }
                    }
                }
            });

            // 3. Peak Hours (Bar)
            dashboardCharts.peakHours = new Chart(document.getElementById('peakHoursChart'), {
                type: 'bar',
                data: { labels: [], datasets: [{
                    label: 'Total Transaksi',
                    data: [],
                    backgroundColor: '#f59e0b',
                    borderRadius: 4
                }]},
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { borderDash: [2, 4], color: '#f1f5f9' }, ticks: { stepSize: 1 } },
                        x: { grid: { display: false } }
                    }
                }
            });

            // 4. Wholesale vs Retail (Doughnut)
            dashboardCharts.wholesaleRetail = new Chart(document.getElementById('wholesaleRetailChart'), {
                type: 'doughnut',
                data: { labels: [], datasets: [{
                    data: [],
                    backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#ef4444', '#8b5cf6'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]},
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 15, font: { family: "'Inter', sans-serif" } } },
                        tooltip: { callbacks: { label: (context) => context.label + ': ' + this.formatRp(context.raw) } }
                    },
                    cutout: '75%',
                    radius: '90%'
                }
            });

            // 5. Payment Methods (Doughnut)
            dashboardCharts.paymentMethods = new Chart(document.getElementById('paymentMethodsChart'), {
                type: 'doughnut',
                data: { labels: [], datasets: [{
                    data: [],
                    backgroundColor: ['#6366f1', '#ec4899', '#14b8a6', '#f97316'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]},
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 15, font: { family: "'Inter', sans-serif" } } },
                        tooltip: { callbacks: { label: (context) => context.label + ': ' + this.formatRp(context.raw) } }
                    },
                    cutout: '75%',
                    radius: '90%'
                }
            });
        },
        
        updateCharts(data) {
            try {
                // Trend (CSS Data)
                this.trendData = data.trend;

                // Top Products
                dashboardCharts.topProducts.data.labels = data.top_products.map(p => p.name.length > 20 ? p.name.substring(0,20)+'...' : p.name);
                dashboardCharts.topProducts.data.datasets[0].data = data.top_products.map(p => p.total_revenue);
                dashboardCharts.topProducts.update();

                // Peak Hours
                dashboardCharts.peakHours.data.labels = data.peak_hours.labels;
                dashboardCharts.peakHours.data.datasets[0].data = data.peak_hours.data;
                dashboardCharts.peakHours.update();

                // Wholesale / Retail
                const wrKeys = Object.keys(data.wholesale_retail);
                if(wrKeys.length > 0) {
                    dashboardCharts.wholesaleRetail.data.labels = wrKeys.map(k => k === 'base' ? 'Eceran (Base)' : 'Grosir (Alt)');
                    dashboardCharts.wholesaleRetail.data.datasets[0].data = Object.values(data.wholesale_retail);
                } else {
                    dashboardCharts.wholesaleRetail.data.labels = [];
                    dashboardCharts.wholesaleRetail.data.datasets[0].data = [];
                }
                dashboardCharts.wholesaleRetail.update();

                // Payment Methods
                const pmKeys = Object.keys(data.payment_methods);
                if(pmKeys.length > 0) {
                    dashboardCharts.paymentMethods.data.labels = pmKeys.map(k => k.toUpperCase());
                    dashboardCharts.paymentMethods.data.datasets[0].data = Object.values(data.payment_methods);
                } else {
                    dashboardCharts.paymentMethods.data.labels = [];
                    dashboardCharts.paymentMethods.data.datasets[0].data = [];
                }
                dashboardCharts.paymentMethods.update();
            } catch (e) {
                console.error("Update Charts Error:", e);
                alert("Gagal merender grafik: " + e.message);
            }
        }
    }
}
</script>
@endsection
