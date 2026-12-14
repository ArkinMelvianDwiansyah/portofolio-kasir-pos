# CONTEXT_HANDOVER.md — Konteks Proyek & Rencana Multi-Theme

Dokumen ini merangkum konteks teknis, histori keputusan, serta status terakhir proyek agar sesi chat baru langsung memahami kondisi kode tanpa perlu mengulang penjelasan dari awal.

---

## 1. Latar Belakang Pemisahan Repo
- **Repo Asal (Produksi Live):** `nusa-indah-kasir` -> live di `https://pos.nusaindah.store` (tetap dipelihara terpisah untuk operasional toko nyata).
- **Repo Portofolio (Baru):** `portofolio-kasir-pos` (`https://github.com/ArkinMelvianDwiansyah/portofolio-kasir-pos.git`).
- **Tujuan Repo Baru:** Menjadi etalase portofolio aplikasi kasir & inventori yang mampu menampilkan beberapa **varian tema UI/UX penuh (Tema A, Tema B, Tema C, ...)** di atas satu backend Laravel yang solid.

---

## 2. Kondisi Baseline Kodebase Saat Fork
Baseline kode berasal dari commit terbaru `nusa-indah-kasir` (`8b47a74`) dengan ringkasan kondisi:
- **80 Routes aktif** mencakup Auth & Force Change Password, POS Kasir, Transaksi + Struk Thermal/Halfpage, Dashboard + Chart API, Master Produk + Cetak Label Barcode (`ProductLabelController`), Kategori, Satuan & Multi-Unit Conversion, Pelanggan + Detail Riwayat, Manajemen Stok + Riwayat + Stock Opname Terjadwal (`StockOpnameController`), Owner TV Display, Laporan Penjualan + Export Excel, Pengaturan Toko / Struk / Pembayaran (QRIS & Multi-Rekening) / Pajak & Diskon Global, Manajemen Karyawan (`Owner` only), Activity Log (`Owner` only), serta Database Backup Privat (`Owner` only).
- **44 View Blade** di `resources/views/` sebagai **Tema A (Default)** termasuk custom error pages `errors/{403,404,419,429,500,layout}.blade.php`.
- **Fitur yang baru saja dipastikan lengkap pada baseline:**
  - Hardening keamanan (server-side pricing, atomic checkout dengan `idempotency_key` & pengurutan `product_id`, RBAC Spatie Permission, throttle login & POS API).
  - AJAX table pagination & selector jumlah tampil (`per_page`: 10/20/30/40/semua) pada katalog produk, manajemen stok, transaksi kasir, laporan penjualan, dll.
  - Fitur extended: Stock Opname terjadwal, cetak label barcode produk, pengaturan pajak & diskon global, audit log aktivitas, dan backup database terkompresi (`php artisan db:backup --keep=7`).
- **Default Seed Accounts (`DatabaseSeeder.php`):**
  - Store default: `Toko Pusat NUSAINDAH`
  - Owner: `owner@nusaindah.com` / `password123`
  - Admin Toko: `admin@nusaindah.com` / `password123`
  - Kasir: `kasir@nusaindah.com` / `password123`

---

## 3. Catatan Penting Server aaPanel (Produksi / Demo)
Dari pengalaman deployment `pos.nusaindah.store`:
1. **SSH Deploy Key Per-Repo:** Jika satu VPS aaPanel menarik lebih dari 1 private repo GitHub, gunakan key ED25519 terpisah dan host alias di `~/.ssh/config` (misal `Host github-portofolio-kasir`) dengan `IdentitiesOnly yes`.
2. **Vite Build:** `npm ci && npm run build` wajib dijalankan di server aaPanel setelah `git pull` (karena `public/build/` tidak di-commit ke Git).
3. **Cache & Queue Driver:** Pada environment baru yang belum mengaktifkan Redis atau queue worker, pastikan `.env` menyesuaikan (`CACHE_STORE=database`, `QUEUE_CONNECTION=database` atau jalankan Redis jika tersedia).
4. **Nginx Error Handling:** Pastikan `fastcgi_intercept_errors off` di konfigurasi site Nginx aaPanel agar error Laravel 403/404/419/429/500 tampil dengan halaman Blade kustom proyek.
5. **Storage Symlink & Permission:** Selalu jalankan `php artisan storage:link`, `php artisan migrate --force`, dan `chown -R www:www ...` setelah deploy awal.

---

## 4. Rencana Kerja Selanjutnya di Workspace Ini
**Status saat handover:** Belum menulis Tema B terlebih dahulu. Menunggu user mengirim **gambar/referensi desain Tema B** pada sesi chat baru!

Urutan kerja yang direkomendasikan ketika user sudah mengirim desain Tema B:
1. **Analisis Desain Referensi:** Gunakan skill `antislop-pixel`, `ui-ux-pro-max`, `taste-skill` / `frontend-design`, dan `antislop-copywriting` untuk membaca struktur layout, tipografi, grid, density, palet warna, dan micro-interactions.
2. **Fondasi Theme Switcher + Ekstraksi JS Shared Logic:**
   - Tambahkan mekanisme resolver tema (misal `ThemeService` / middleware dengan `View::prependLocation(resource_path("views/themes/{$theme}"))`) + switcher di UI/URL (`?theme=...` / session).
   - Pisahkan Alpine component `posSystem()` & helper AJAX tabel dari inline script view Tema A ke `resources/js/` (atau shared partial/script module) agar Tema A & Tema B sama-sama memakai logic transaksi/validasi yang identik.
3. **Implementasi Tema B Bertahap (Full Layout Redesign):**
   - Mulai dari shell utama (`layouts/app`, `layouts/pos`, `auth/login`) dan halaman inti yang paling dilihat calon klien (`dashboard`, `pos/index`, `products/index`, `transactions/index`, `reports/sales`).
   - Pastikan view yang belum dibuat versi Tema B otomatis fallback bersih ke `resources/views/` (Tema A).
4. **Verifikasi Total:**
   - Jalankan `npm run build` dan `php vendor/bin/phpunit`.
   - Uji UI end-to-end di browser pada Tema A dan Tema B (desktop & mobile) sebelum push ke GitHub dan pull ke server demo aaPanel.
