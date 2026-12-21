# Changelog — POS Retail (Classic Emerald)

Semua perubahan penting pada proyek **POS Retail** (`portofolio-kasir-pos`) didokumentasikan di file ini.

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
