@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="space-y-6">
    
    <!-- Header Page & Date Filter -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Laporan Penjualan</h1>
            <p class="text-sm text-slate-600 mt-1">Ringkasan transaksi dan pendapatan outlet pada periode terpilih.</p>
        </div>
        
        <form method="GET" action="{{ route('reports.sales') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 bg-white p-2 rounded-2xl border border-slate-200/80 w-full md:w-auto">
            @if(request('per_page'))
                <input type="hidden" name="per_page" value="{{ request('per_page') }}">
            @endif
            <div class="flex items-center gap-2 justify-between sm:justify-start px-2">
                <span class="text-xs font-semibold text-slate-500">Dari</span>
                <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="flex-1 sm:flex-none px-3 py-1.5 border border-slate-200 rounded-xl bg-[#F8FAFC] focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
            </div>
            <div class="flex items-center gap-2 justify-between sm:justify-start px-2">
                <span class="text-xs font-semibold text-slate-500">s/d</span>
                <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="flex-1 sm:flex-none px-3 py-1.5 border border-slate-200 rounded-xl bg-[#F8FAFC] focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
            </div>
            <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-sm font-semibold transition-colors">
                Filter
            </button>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        
        <!-- Total Pendapatan -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 relative overflow-hidden group hover:border-emerald-500 transition-colors">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-out z-0"></div>
            <div class="relative z-10 flex flex-col h-full">
                <div class="w-11 h-11 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                </div>
                <h3 class="text-slate-500 text-sm font-medium mb-1">Total Pendapatan</h3>
                <p class="text-3xl font-extrabold text-slate-900 tracking-tight tabular-nums">Rp {{ number_format($totalProductRevenue, 0, ',', '.') }}</p>
                @if(isset($totalShipping) && $totalShipping > 0)
                <p class="text-xs text-blue-500 font-medium mt-1">+ Rp {{ number_format($totalShipping, 0, ',', '.') }} (Ongkir)</p>
                @else
                <div class="mb-4"></div>
                @endif
                <div class="mt-auto pt-4 border-t border-slate-100">
                    <p class="text-sm text-slate-500 flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                        Periode: {{ $startDate->format('d M') }} - {{ $endDate->format('d M Y') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden group hover:border-blue-500 transition-colors">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-out z-0"></div>
            <div class="relative z-10 flex flex-col h-full">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                </div>
                <h3 class="text-slate-500 font-medium mb-1">Total Transaksi Selesai</h3>
                <p class="text-3xl font-black text-slate-800 tracking-tight">{{ number_format($totalTransactions) }} <span class="text-lg text-slate-400 font-medium">struk</span></p>
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <p class="text-sm text-slate-500 flex items-center gap-1">
                        Dari semua metode pembayaran
                    </p>
                </div>
            </div>
        </div>

        <!-- Rata-rata per Transaksi -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden group hover:border-amber-500 transition-colors">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-out z-0"></div>
            <div class="relative z-10 flex flex-col h-full">
                <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path><path d="M22 12A10 10 0 0 0 12 2v10z"></path></svg>
                </div>
                <h3 class="text-slate-500 font-medium mb-1">Rata-Rata Nilai Belanja</h3>
                <p class="text-3xl font-black text-slate-800 tracking-tight">Rp {{ $totalTransactions > 0 ? number_format($totalRevenue / $totalTransactions, 0, ',', '.') : '0' }}</p>
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <p class="text-sm text-slate-500 flex items-center gap-1">
                        Per satu kali checkout
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Layout Bawah (Tabel Transaksi & Top Produk) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Daftar Transaksi -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-slate-200/80 flex flex-wrap justify-between items-center gap-3 bg-[#F8FAFC]">
                <h3 class="font-bold text-slate-900">Daftar Transaksi ({{ $totalTransactions }})</h3>
                <div class="flex items-center gap-3">
                    <form method="GET" action="{{ route('reports.sales') }}" class="flex items-center gap-2">
                        <input type="hidden" name="start_date" value="{{ $startDate->format('Y-m-d') }}">
                        <input type="hidden" name="end_date" value="{{ $endDate->format('Y-m-d') }}">
                        <label for="report_per_page" class="text-xs font-medium text-slate-500">Tampil:</label>
                        <select id="report_per_page" name="per_page" onchange="this.form.submit()" class="px-2.5 py-1.5 border border-slate-200 rounded-xl bg-white text-slate-700 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 cursor-pointer">
                            <option value="10" {{ ($perPage ?? '10') == '10' ? 'selected' : '' }}>10 Baris</option>
                            <option value="20" {{ ($perPage ?? '10') == '20' ? 'selected' : '' }}>20 Baris</option>
                            <option value="30" {{ ($perPage ?? '10') == '30' ? 'selected' : '' }}>30 Baris</option>
                            <option value="40" {{ ($perPage ?? '10') == '40' ? 'selected' : '' }}>40 Baris</option>
                            <option value="50" {{ ($perPage ?? '10') == '50' ? 'selected' : '' }}>50 Baris</option>
                            <option value="all" {{ ($perPage ?? '10') == 'all' ? 'selected' : '' }}>Semua (Maks 250)</option>
                        </select>
                    </form>
                    <a href="{{ route('reports.sales.export', request()->all()) }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 bg-white border border-slate-200 px-3 py-1.5 rounded-xl flex items-center gap-1.5 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                        Export CSV
                    </a>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-xs text-slate-600 uppercase bg-[#F8FAFC] border-b border-slate-200/80">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 font-bold">Tanggal &amp; Waktu</th>
                            <th scope="col" class="px-6 py-3.5 font-bold">No. Struk</th>
                            <th scope="col" class="px-6 py-3.5 font-bold">Pelanggan</th>
                            <th scope="col" class="px-6 py-3.5 font-bold">Metode</th>
                            <th scope="col" class="px-6 py-3.5 font-bold text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($transactions as $tx)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-3 whitespace-nowrap text-slate-600">
                                {{ $tx->created_at->format('d/m/Y') }} <span class="text-slate-400 text-xs ml-1">{{ $tx->created_at->format('H:i') }}</span>
                            </td>
                            <td class="px-6 py-3 font-medium text-slate-800">
                                <a href="{{ route('transactions.receipt', $tx->id) }}" target="_blank" class="hover:text-emerald-600 underline decoration-dashed underline-offset-4">
                                    {{ $tx->receipt_number }}
                                </a>
                            </td>
                            <td class="px-6 py-3">
                                {{ $tx->customer->name ?? 'Umum' }}
                            </td>
                            <td class="px-6 py-3">
                                <span class="uppercase text-xs font-bold">{{ $tx->payment_method === 'transfer' && $tx->storeBankAccount ? 'TRANSFER (' . $tx->storeBankAccount->bank_name . ')' : $tx->payment_method }}</span>
                            </td>
                            <td class="px-6 py-3 text-right font-semibold text-slate-800">
                                Rp {{ number_format($tx->grand_total, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                Tidak ada data transaksi pada rentang tanggal tersebut.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($transactions->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 mt-auto">
                {{ $transactions->links() }}
            </div>
            @endif
        </div>

        <!-- Top Produk -->
        <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-slate-200/80 bg-[#F8FAFC]">
                <h3 class="font-bold text-slate-900">Top 5 Produk Terlaris</h3>
            </div>
            
            <div class="p-6 flex flex-col gap-4">
                @forelse($topProducts as $name => $data)
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-bold text-slate-800 truncate pr-2">{{ $name }}</span>
                        <span class="text-xs font-semibold bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded">{{ $data['qty'] }} Terjual</span>
                    </div>
                    <p class="text-xs text-slate-500 mb-2">Total Penjualan: Rp {{ number_format($data['revenue'], 0, ',', '.') }}</p>
                    
                    <!-- Progress Bar (Max diasumsikan nilai item pertama) -->
                    @php $maxQty = reset($topProducts)['qty']; @endphp
                    <div class="w-full bg-slate-100 rounded-full h-1.5">
                        <div class="bg-emerald-500 h-1.5 rounded-full" style="width: {{ $maxQty > 0 ? ($data['qty'] / $maxQty) * 100 : 0 }}%"></div>
                    </div>
                </div>
                @empty
                <div class="py-8 text-center text-slate-500 text-sm">
                    Belum ada data penjualan.
                </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
