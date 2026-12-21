@extends('layouts.app')

@section('title', 'Detail PO ' . $purchase->purchase_number)

@section('content')
<div class="space-y-6">
    <!-- Action Header (Non-Print) -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 print:hidden">
        <div>
            <a href="{{ route('purchases.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-emerald-600 transition-colors mb-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Daftar PO
            </a>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight tabular-nums">{{ $purchase->purchase_number }}</h1>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="window.print()" class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 rounded-xl text-sm font-semibold transition-colors inline-flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                <span>Cetak PO</span>
            </button>

            @if($purchase->status === 'draft')
                <form action="{{ route('purchases.receive', $purchase) }}" method="POST" id="receive-po-form" class="inline">
                    @csrf
                    <button type="button" onclick="confirmReceivePo()" class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-sm font-semibold shadow-sm shadow-emerald-500/20 transition-colors inline-flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Terima Barang &amp; Tambah Stok</span>
                    </button>
                </form>

                <form action="{{ route('purchases.cancel', $purchase) }}" method="POST" id="cancel-po-form" class="inline">
                    @csrf
                    <button type="button" onclick="confirmCancelPo()" class="px-3.5 py-2 bg-white hover:bg-amber-50 text-amber-700 border border-amber-200 rounded-xl text-sm font-semibold transition-colors">
                        Batalkan PO
                    </button>
                </form>
            @endif

            @if($purchase->status !== 'completed')
                <form action="{{ route('purchases.destroy', $purchase) }}" method="POST" class="inline" onsubmit="event.preventDefault(); confirmDelete(this, 'Purchase Order {{ $purchase->purchase_number }}');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3.5 py-2 bg-white hover:bg-red-50 text-red-600 border border-slate-200 hover:border-red-200 rounded-xl text-sm font-semibold transition-colors">
                        Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Printable Document Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden print:border-none print:shadow-none">
        <!-- Document Top Header -->
        <div class="p-6 border-b border-slate-200/80 flex flex-col sm:flex-row justify-between items-start gap-4 bg-[#F8FAFC]">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">Dokumen Purchase Order</p>
                <h2 class="text-xl font-bold text-slate-900 mt-1">{{ $purchase->store?->name ?? config('app.name', 'POS Grosir') }}</h2>
                @if($purchase->store?->address)
                    <p class="text-xs text-slate-500 mt-0.5">{{ $purchase->store->address }}</p>
                @endif
            </div>
            <div class="sm:text-right">
                <div class="flex sm:justify-end items-center gap-2">
                    <span class="text-base font-bold text-slate-900 tabular-nums">{{ $purchase->purchase_number }}</span>
                    @if($purchase->status === 'completed')
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Diterima</span>
                    @elseif($purchase->status === 'cancelled')
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-red-50 text-red-700 border border-red-200">Dibatalkan</span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">Draft</span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-1.5 tabular-nums">Dibuat: {{ $purchase->created_at->format('d M Y, H:i') }}</p>
                @if($purchase->received_at)
                    <p class="text-xs text-emerald-700 font-medium mt-0.5 tabular-nums">Diterima: {{ $purchase->received_at->format('d M Y, H:i') }}</p>
                @endif
            </div>
        </div>

        <!-- Metadata Grid -->
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6 border-b border-slate-100">
            <div class="space-y-1.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kepada Supplier</p>
                <p class="text-sm font-bold text-slate-900">{{ $purchase->supplier?->name ?? 'Pembelian Umum / Tanpa Supplier' }}</p>
                @if($purchase->supplier?->contact_person)
                    <p class="text-xs text-slate-600">PIC: {{ $purchase->supplier->contact_person }}</p>
                @endif
                @if($purchase->supplier?->phone || $purchase->supplier?->email)
                    <p class="text-xs text-slate-500 tabular-nums">
                        {{ $purchase->supplier->phone }}
                        @if($purchase->supplier->phone && $purchase->supplier->email) &bull; @endif
                        {{ $purchase->supplier->email }}
                    </p>
                @endif
                @if($purchase->supplier?->address)
                    <p class="text-xs text-slate-500">{{ $purchase->supplier->address }}</p>
                @endif
            </div>

            <div class="space-y-1.5 md:text-right">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Informasi Pemrosesan</p>
                <p class="text-sm font-semibold text-slate-800">Petugas: {{ $purchase->user?->name ?? 'Administrator' }}</p>
                <p class="text-xs text-slate-600">
                    Sinkronisasi HPP Produk:
                    <strong class="{{ $purchase->update_product_buy_price ? 'text-emerald-700' : 'text-slate-600' }}">
                        {{ $purchase->update_product_buy_price ? 'Aktif (Update Otomatis)' : 'Nonaktif' }}
                    </strong>
                </p>
                @if($purchase->notes)
                    <p class="text-xs text-slate-500 mt-1">Catatan: {{ $purchase->notes }}</p>
                @endif
            </div>
        </div>

        <!-- Item Breakdown Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-[11px] text-slate-500 uppercase tracking-wider bg-[#F8FAFC] border-b border-slate-200/80">
                    <tr>
                        <th scope="col" class="px-6 py-3.5 font-semibold">Produk</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold text-center">Qty Beli</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold text-center">Konversi Stok</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold text-right">Harga Beli</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($purchase->items as $item)
                    <tr>
                        <td class="px-6 py-4">
                            <p class="font-bold text-slate-900">{{ $item->product?->name ?? 'Produk Dihapus' }}</p>
                            <p class="text-xs text-slate-500 mt-0.5 tabular-nums">SKU: {{ $item->product?->sku ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-4 text-center font-semibold text-slate-800 tabular-nums whitespace-nowrap">
                            {{ $item->formatted_qty }}
                            @if($item->purchase_unit === 'alt')
                                <span class="ml-1 text-[10px] font-bold uppercase px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">Grosir</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold tabular-nums bg-slate-100 text-slate-700">
                                +{{ $item->formatted_base_qty }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right text-slate-700 font-medium tabular-nums whitespace-nowrap">
                            Rp {{ number_format((float) $item->buy_price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-slate-900 tabular-nums whitespace-nowrap">
                            Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-[#F8FAFC] border-t border-slate-200/80">
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-right font-bold text-slate-700">Grand Total Kulakan</td>
                        <td class="px-6 py-4 text-right text-lg font-bold text-emerald-600 tabular-nums whitespace-nowrap">
                            Rp {{ number_format((float) $purchase->grand_total, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

@if($purchase->status === 'draft')
<script>
function confirmReceivePo() {
    Swal.fire({
        ...swalModalDefaults,
        icon: 'question',
        title: 'Terima Barang PO?',
        text: 'Stok seluruh produk pada PO {{ $purchase->purchase_number }} akan langsung ditambahkan dan tercatat pada Kartu Riwayat Stok.',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Terima & Tambah Stok',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('receive-po-form').submit();
        }
    });
}

function confirmCancelPo() {
    Swal.fire({
        ...swalModalDefaults,
        icon: 'warning',
        title: 'Batalkan Purchase Order?',
        text: 'PO {{ $purchase->purchase_number }} akan berstatus Dibatalkan dan tidak dapat diterima lagi.',
        showCancelButton: true,
        confirmButtonColor: '#f59e0b',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Batalkan PO',
        cancelButtonText: 'Kembali'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('cancel-po-form').submit();
        }
    });
}
</script>
@endif
@endsection
