@php
$currentRoute = request()->route()->getName();
$tabs = [
    [
        'name' => 'Profil Toko',
        'route' => 'settings.index',
    ],
    [
        'name' => 'Struk & Printer',
        'route' => 'settings.receipt',
    ],
    [
        'name' => 'Pembayaran',
        'route' => 'settings.payment',
    ],
    [
        'name' => 'Pajak & Diskon',
        'route' => 'settings.tax-discount',
    ],
    [
        'name' => 'Import Produk',
        'route' => 'settings.imports.index',
    ],
    [
        'name' => 'Import Pelanggan',
        'route' => 'settings.customers.imports.index',
    ],
];

if (auth()->user()?->hasRole('Owner')) {
    array_splice($tabs, 1, 0, [[
        'name' => 'Karyawan',
        'route' => 'settings.employees.index',
    ]]);
    $tabs[] = [
        'name' => 'Log Aktivitas',
        'route' => 'settings.activity-logs.index',
    ];
    $tabs[] = [
        'name' => 'Backup DB',
        'route' => 'settings.backup.index',
    ];
}
@endphp

<!-- Header Page -->
<div class="mb-4">
    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pengaturan Sistem</h1>
    <p class="text-sm text-slate-600 mt-1">Kelola identitas toko, akun karyawan, printer struk, pajak, audit aktivitas, dan cadangan sistem.</p>
</div>

<!-- Tabs Navigation -->
<div class="bg-white p-1.5 rounded-2xl border border-slate-200/80 inline-flex items-center flex-nowrap gap-1 w-fit max-w-full overflow-x-auto scrollbar-hide mb-5">
    @foreach($tabs as $tab)
        @php
            $isActive = $currentRoute === $tab['route'];
        @endphp

        <a href="{{ route($tab['route']) }}" 
           class="px-3 py-2 rounded-xl text-[12.5px] font-semibold transition-all duration-150 whitespace-nowrap shrink-0 {{ $isActive ? 'bg-emerald-500 text-white shadow-xs shadow-emerald-500/20' : 'text-slate-600 hover:text-slate-900 hover:bg-[#F4F6F9]' }}">
            {{ $tab['name'] }}
        </a>
    @endforeach
</div>
