@extends('layouts.app')

@section('title', 'Manajemen Supplier')

@section('content')
<div class="space-y-6" x-data="{
    isModalOpen: {{ $errors->any() ? 'true' : 'false' }},
    isEdit: false,
    formAction: '{{ route('suppliers.store') }}',
    supplierId: '',
    name: '{{ old('name') }}',
    contact_person: '{{ old('contact_person') }}',
    phone: '{{ old('phone') }}',
    email: '{{ old('email') }}',
    address: `{{ old('address') }}`,
    is_active: true,

    openCreateModal() {
        this.isEdit = false;
        this.formAction = '{{ route('suppliers.store') }}';
        this.supplierId = '';
        this.name = '';
        this.contact_person = '';
        this.phone = '';
        this.email = '';
        this.address = '';
        this.is_active = true;
        this.isModalOpen = true;
    },

    openEditModal(supplier) {
        this.isEdit = true;
        this.formAction = '/suppliers/' + supplier.id;
        this.supplierId = supplier.id;
        this.name = supplier.name || '';
        this.contact_person = supplier.contact_person || '';
        this.phone = supplier.phone || '';
        this.email = supplier.email || '';
        this.address = supplier.address || '';
        this.is_active = Boolean(supplier.is_active);
        this.isModalOpen = true;
    }
}">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Manajemen Supplier</h1>
            <p class="text-sm text-slate-600 mt-1">Kelola daftar pemasok dan distributor kulakan barang grosir toko Anda.</p>
        </div>
        <div class="flex items-center gap-2.5 w-full sm:w-auto">
            <a href="{{ route('purchases.index') }}" class="px-3.5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 rounded-xl text-sm font-semibold transition-colors flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                <span>Pembelian (PO)</span>
            </a>
            <button type="button" @click="openCreateModal()" class="flex-1 sm:flex-none px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-sm font-semibold transition-colors shadow-sm shadow-emerald-500/20 flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>Tambah Supplier</span>
            </button>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80">
        <form method="GET" action="{{ route('suppliers.index') }}" class="w-full flex flex-col md:flex-row md:items-center gap-3">
            <div class="relative w-full flex-1">
                <label for="supplier-search" class="sr-only">Cari supplier</label>
                <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                </div>
                <input id="supplier-search" type="text" name="search" value="{{ request('search') }}" class="bg-[#F8FAFC] border border-slate-200 text-slate-900 placeholder-slate-400 text-sm rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 block w-full pl-10 pr-3 py-2.5" placeholder="Cari nama supplier, PIC, telepon, atau email...">
            </div>

            <select name="status" onchange="this.form.submit()" class="bg-[#F8FAFC] border border-slate-200 text-slate-800 text-sm rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 w-full md:w-44 shrink-0 px-3 py-2.5 font-medium">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>

            <button type="submit" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-semibold transition-colors shrink-0">
                Cari
            </button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('suppliers.index') }}" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-medium transition-colors text-center shrink-0">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Supplier -->
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-[11px] text-slate-500 uppercase tracking-wider bg-[#F8FAFC] border-b border-slate-200/80">
                    <tr>
                        <th scope="col" class="px-6 py-3.5 font-semibold">Supplier &amp; Alamat</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold">Kontak / PIC</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold text-center">Riwayat PO</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold text-center">Status</th>
                        <th scope="col" class="px-6 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($suppliers as $supplier)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-6 py-4">
                            <p class="font-bold text-slate-900">{{ $supplier->name }}</p>
                            <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $supplier->address ?: 'Alamat belum diisi' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-800">{{ $supplier->contact_person ?: '-' }}</p>
                            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-0.5 text-xs text-slate-500 mt-0.5">
                                @if($supplier->phone)
                                    <span class="tabular-nums">{{ $supplier->phone }}</span>
                                @endif
                                @if($supplier->email)
                                    <span>&bull; {{ $supplier->email }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('purchases.index', ['supplier_id' => $supplier->id]) }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold tabular-nums bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-200 transition-colors">
                                {{ $supplier->purchases_count }} PO
                            </a>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($supplier->is_active)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="inline-flex items-center justify-end gap-2">
                                <button type="button"
                                        @click="openEditModal({{ Js::from($supplier->only(['id', 'name', 'contact_person', 'phone', 'email', 'address', 'is_active'])) }})"
                                        class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 rounded-xl text-xs font-semibold transition-colors border border-slate-200">
                                    Edit
                                </button>
                                <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="inline" onsubmit="event.preventDefault(); confirmDelete(this, 'Supplier {{ addslashes($supplier->name) }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-white hover:bg-red-50 text-red-600 rounded-xl text-xs font-semibold transition-colors border border-slate-200 hover:border-red-200">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-14 text-center">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18"></path><path d="M5 21V7l8-4v18"></path><path d="M19 21V11l-6-4"></path></svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-700">Belum ada data supplier</p>
                            <p class="text-xs text-slate-500 mt-1">Tambahkan distributor atau grosir pemasok barang untuk mulai membuat Purchase Order.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($suppliers->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $suppliers->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Tambah / Edit Supplier -->
    <div x-show="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" style="display: none;">
        <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl border border-slate-100 overflow-hidden" @click.away="isModalOpen = false">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/80">
                <div>
                    <h3 class="text-base font-bold text-slate-900" x-text="isEdit ? 'Edit Data Supplier' : 'Tambah Supplier Baru'"></h3>
                    <p class="text-xs text-slate-500 mt-0.5">Informasi pemasok untuk dokumen Purchase Order.</p>
                </div>
                <button type="button" @click="isModalOpen = false" class="p-1.5 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>

            <form :action="formAction" method="POST" class="p-6 space-y-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Perusahaan / Supplier <span class="text-red-500">*</span></label>
                    <input type="text" name="name" x-model="name" required placeholder="Contoh: PT Sumber Makmur Sembako" class="block w-full px-3.5 py-2.5 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Kontak / PIC</label>
                        <input type="text" name="contact_person" x-model="contact_person" placeholder="Contoh: Budi Santoso" class="block w-full px-3.5 py-2.5 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">No. Telepon / WhatsApp</label>
                        <input type="text" name="phone" x-model="phone" placeholder="0812-xxxx-xxxx" class="block w-full px-3.5 py-2.5 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                    <input type="email" name="email" x-model="email" placeholder="order@supplier.co.id" class="block w-full px-3.5 py-2.5 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Gudang / Kantor</label>
                    <textarea name="address" x-model="address" rows="2" placeholder="Alamat lengkap supplier..." class="block w-full px-3.5 py-2.5 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"></textarea>
                </div>

                <label class="inline-flex items-center gap-2.5 cursor-pointer pt-1">
                    <input type="checkbox" name="is_active" value="1" x-model="is_active" class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span class="text-sm font-medium text-slate-700">Supplier Aktif (tampil saat membuat PO)</span>
                </label>

                <div class="pt-4 border-t border-slate-100 flex justify-end gap-2.5">
                    <button type="button" @click="isModalOpen = false" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 rounded-xl text-sm font-semibold transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-sm font-semibold shadow-sm shadow-emerald-500/20 transition-colors" x-text="isEdit ? 'Simpan Perubahan' : 'Simpan Supplier'"></button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
