# CONTEXT_HANDOVER.md — POS Retail (Classic Emerald Standalone)

Dokumen ini merangkum status terkini repository **POS Retail** (`https://github.com/ArkinMelvianDwiansyah/portofolio-kasir-pos.git`) pasca pemisahan Opsi A dengan edisi F&B (`https://github.com/ArkinMelvianDwiansyah/fnb-kasir-stock.git`).

---

## 1. Fokus Produk & Identitas
- **Target Bisnis:** Toko kelontong, minimarket, agen sembako, toko pakan/pertanian, dan usaha retail eceran-grosir.
- **Identitas UI:** Classic Emerald (Sidebar gelap `#0F172A` + konten terang + POS kasir mode gelap cepat keyboard) dengan tipografi **Inter**.
- **Pemisahan Bersih:**
  - Layer multi-theme (`ThemeManager`, `ResolveTheme`, `POST /theme`, pengaturan tema) telah dihapus total.
  - Seluruh view, aset, seeder, dan field khusus F&B (`themes/fnb-tave`, `public/images/demo-fnb`, `FnbDemoSeeder`, `SeedFnbDemoCommand`, `order_type`, `table_number`, `guest_name`, item `notes`) telah dibersihkan.
  - *Dead code* lama (`Supplier`, `Purchase`, `PurchaseItem`, `HeldTransaction`, `UnitConversion`, `StockService`, `ProductImportService`, `ProcessProductImportJob`, `DummyProductSeeder`, `welcome.blade.php`) telah dihapus.

---

## 2. Fitur Inti yang Aktif
- **Kasir Utama (`/pos`):** Mode gelap cepat untuk barcode scanner & input cepat, mendukung tombol jual **Eceran (`base`)** dan **Grosir (`alt` / paket)** dengan konversi stok otomatis, diskon, pajak, ongkir, serta pembayaran Tunai / QRIS / Transfer Multi-Rekening.
- **Bento Dashboard (`/dashboard`):** KPI Pendapatan (+ Ongkir), Total Transaksi, Barang Terjual, Stok Menipis, Tren Penjualan (Batang kapsul & Kurva spline), 5 Produk Terlaris, Jam Ramai 24 jam + 4 shift, Metode Pembayaran, **Komposisi Satuan (`Eceran (Base)` vs `Grosir (Paket)`)**, dan Transaksi Terakhir.
- **Master Produk & Cetak Label (`/products`, `/products/labels`):** Upload foto produk, multi-satuan grosir, kategori berikon SVG (`App\Support\CategoryIcon`), cetak label barcode & rak harga (`ProductLabelController`), serta Import/Export Excel.
- **TV Monitor Bento (`/owner-display`):** Pantauan real-time KPI, tren 7 hari, 3 panel stok (*auto-scroll* + modal detail), ticker aktivitas live, dan pemilih tema/layout TV.
- **Supplier & Purchase Order / Kulakan (`/suppliers`, `/purchases`):** Master pemasok grosir + dokumen Purchase Order lengkap (Draft, Diterima, Dibatalkan, Cetak PO) dengan konversi satuan grosir (`alt`) ke stok dasar secara atomik (`PurchaseService`), opsi sinkronisasi HPP eceran & grosir otomatis, serta integrasi langsung ke Kartu Riwayat Stok (`Pembelian PO`) dan Audit Log.
- **Seeder Demo Retail/Grosir (`php artisan pos:demo-retail {--clean}`):** Mengisi 5 kategori retail berikon SVG, satuan eceran-grosir, 12 produk multi-satuan, 3 supplier, dan 2 contoh PO (1 Diterima, 1 Draft); opsi `--clean` membersihkan sisa produk/kategori F&B secara aman.
- **Backoffice & Keamanan:** Manajemen Stok + Stock Opname terjadwal, Pelanggan, Laporan Penjualan + CSV, Pengaturan Sistem (Bento Navigation Dock), Karyawan (`Owner`), Log Aktivitas (`Owner`), dan Backup Database Privat (`Owner`).

---

## 3. Akun Seed Bawaan (`DatabaseSeeder.php`)
- **Store Default:** `Toko Pusat NUSAINDAH`
- **Owner:** `owner@nusaindah.com` / `password123`
- **Admin Toko:** `admin@nusaindah.com` / `password123`
- **Kasir:** `kasir@nusaindah.com` / `password123`

---

## 4. Roadmap Pengembangan Retail Berikutnya (Opsional)
1. **Multi-Tier Harga Grosir** berdasarkan jumlah beli (misal beli ≥ 5 dus otomatis harga agen).
2. **Catatan Piutang / Tempo Pelanggan & Hutang Supplier** untuk transaksi tempo grosir.
3. **Retur Pembelian ke Supplier** terhubung langsung ke PO yang sudah diterima.

---

## 5. Catatan Deploy Server aaPanel
- Setelah `git pull origin main` di server live:
  ```bash
  php artisan migrate --force
  php artisan pos:demo-retail --clean
  npm run build
  php artisan optimize:clear
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache
  ```
- Pastikan Nginx site memiliki `fastcgi_intercept_errors off;` agar halaman error Laravel kustom aktif.
