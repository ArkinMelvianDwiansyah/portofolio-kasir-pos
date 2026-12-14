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
        'name' => 'Metode Pembayaran',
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
        'name' => 'Akun Karyawan',
        'route' => 'settings.employees.index',
    ]]);
    $tabs[] = [
        'name' => 'Log Aktivitas',
        'route' => 'settings.activity-logs.index',
    ];
    $tabs[] = [
        'name' => 'Backup Database',
        'route' => 'settings.backup.index',
    ];
}
@endphp

<!-- Header Page -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Pengaturan Sistem</h1>
    <p class="text-slate-500 mt-1">Kelola data master, pengguna, pajak, audit aktivitas, dan cadangan sistem</p>
</div>

<!-- Tabs Navigation -->
<div class="bg-white p-2 rounded-2xl border border-slate-200 shadow-sm flex flex-wrap gap-1 mb-6">
    @foreach($tabs as $tab)
        @php
            $isActive = $currentRoute === $tab['route'];
        @endphp

        <a href="{{ route($tab['route']) }}" 
           class="px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ $isActive ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/30' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
            {{ $tab['name'] }}
        </a>
    @endforeach
</div>
