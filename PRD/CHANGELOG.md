# Changelog — POS Retail (Classic Emerald)

Semua perubahan penting pada proyek **POS Retail** (`portofolio-kasir-pos`) didokumentasikan di file ini.

## [2.1.0] - 2026-12-21

### Ditambahkan
- **Modul Supplier & Purchase Order (PO) Kulakan Grosir:**
  - Migrasi tambahan `2026_12_21_000001_add_unit_columns_to_purchase_items_table` (`qty` desimal, `purchase_unit`, `base_qty`, serta flag `update_product_buy_price` pada `purchases`).
  - Model `Supplier`, `Purchase`, `PurchaseItem`, layanan atomik `PurchaseService` (`createPurchase`, `receivePurchase` dengan `lockForUpdate` + urutan kunci `product_id`, `cancelPurchase`), `SupplierController`, dan `PurchaseController` dengan RBAC `Owner|Admin Toko` serta isolasi `store_id`.
  - 4 halaman Blade Classic Emerald Bento (`suppliers/index`, `purchases/index`, `purchases/create` interaktif multi-satuan, `purchases/show` printable) beserta tautan sidebar **Pembelian (PO)** dan **Supplier**.
  - Integrasi mutasi stok PO (`PurchaseItem::class`) ke Kartu Riwayat Stok (`/stock/{stock}/history`) dengan lencana **Pembelian PO**.
- **Seeder & Command Demo Retail/Grosir:** `RetailGrosirDemoSeeder` dan `php artisan pos:demo-retail {--clean}` untuk mengisi 12 produk multi-satuan grosir, 3 supplier, dan 2 PO contoh sekaligus membersihkan sisa data F&B secara aman.
- **Pengujian Regresi:** `SupplierAndPurchaseOrderTest` (RBAC, proteksi hapus supplier, konversi grosir + auto-HPP + idempotensi penerimaan PO, isolasi toko, guard foto hilang, dan command `pos:demo-retail --clean`).

### Diperbaiki (Hasil Audit Live `pos.jalaninweb.com`)
- `Product::getPhotoUrlAttribute()` kini memverifikasi keberadaan file di `public/` maupun `Storage::disk('public')` agar foto yang sudah dihapus tidak menghasilkan HTTP 404.
- Perbaikan `<title>` dinamis pada `layouts/app.blade.php`, teks footer login (`v2.0.0`), placeholder pencarian kasir POS, placeholder footer struk retail, label shift anti-wrap pada `dashboard-bento-grid`, serta TV Monitor (`Pcs / Dus`, hari Bahasa Indonesia `Sen–Min`, badge satu baris, dan pembersihan CSS F&B lama).

## [2.0.0] - 2026-12-21

### Diubah
- Pemisahan penuh menjadi produk standalone **POS Retail (Classic Emerald)** sementara edisi Cafe & Resto dipindahkan ke repository terpisah (`fnb-kasir-stock`).
- Redesign **Bento Dashboard**, **Bento TV Monitor** (dropdown solid & auto-exit wallpaper mode), dan **Bento Settings Navigation Dock**.
- Penambahan test regresi `RetailPosFlowTest` untuk memastikan UI murni retail, checkout multi-satuan grosir (`sale_unit: alt`), dan komposisi analitik Eceran vs Grosir.

### Dihapus
- Layer multi-theme runtime (`ThemeManager`, `ResolveTheme`, `POST /theme`, pengaturan tema).
- Seluruh aset, view, seeder, dan field khusus F&B (`resources/views/themes/fnb-tave/`, `public/images/demo-fnb/`, `FnbDemoSeeder`, `SeedFnbDemoCommand`, `order_type`, `table_number`, `guest_name`, item `notes`).
- *Dead code* tanpa pemanggil aktif (`Supplier`, `Purchase`, `PurchaseItem`, `HeldTransaction`, `UnitConversion`, `StockService`, `ProductImportService`, `ProcessProductImportJob`, `DummyProductSeeder`, `welcome.blade.php`, dan stub `ProductController::import()`).

## [1.0.0] - 2026-12-15
- Baseline arsitektur Laravel 13 + Alpine.js + Tailwind CSS v4 dengan atomic checkout, multi-satuan grosir, cetak label barcode, Stock Opname, Pajak/Diskon Global, Audit Log, dan Backup DB.
