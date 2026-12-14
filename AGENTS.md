# AGENTS.md — Portofolio Kasir POS (Multi-Theme UI Edition)

> Repo ini adalah workspace **portofolio & pengembangan Multi-Theme UI** yang di-fork bersih dari `nusa-indah-kasir` agar store produksi live (`pos.nusaindah.store`) tetap terisolasi dan aman.

---

## 1. Tech Stack & Struktur Inti
- **Backend:** PHP `^8.3`, Laravel `^13.8`, `spatie/laravel-permission` `^8.3`, `maatwebsite/excel` `^3.1`, `picqer/php-barcode-generator` `^3.2`.
- **Frontend:** Blade templates (`resources/views/`), Alpine.js `^3.15.12` via Vite, Tailwind CSS `^4.0.0` (`@tailwindcss/vite`), SweetAlert2 CDN (sudah dipakai di layout admin). **Dilarang menggunakan React/Vue.**
- **Assets:** Entry point Vite ada di `vite.config.js` (`resources/css/app.css`, `resources/js/app.js`). Jangan ubah Blade/Tailwind tanpa menjalankan `npm run build`.
- **Testing:** PHPUnit `^12.5` menggunakan SQLite `:memory:` sesuai `phpunit.xml`.
- **Docs tambahan di repo:** Baca juga [PRD/AGENTS.md](PRD/AGENTS.md) dan [PRD/CONTEXT_HANDOVER.md](PRD/CONTEXT_HANDOVER.md).

---

## 2. Invarian Keamanan & Logika Bisnis (WAJIB DIPERTAHANKAN DI SEMUA TEMA UI)
Saat mendesain ulang UI, layout, atau halaman di tema mana pun, **jangan pernah merusak kontrak backend berikut**:
1. **Server-Side Pricing & Atomic Checkout:** `App\Services\TransactionService::processCheckout()` mengurutkan item berdasarkan `product_id` di dalam `DB::transaction`, memakai `idempotency_key` untuk mencegah double-charge, serta menghitung harga satuan/konversi/pajak di server. Frontend dilarang dipercaya sebagai sumber harga final.
2. **RBAC & Middleware (`routes/web.php`, `bootstrap/app.php`):**
   - Semua route terautentikasi wajib melewati `['auth', 'force_password_change']`.
   - `Owner|Admin Toko|Kasir`: POS (`/pos`, `/api/pos/products`, `/api/pos/stock-sync` dengan `throttle:30,1`), `/checkout`, dan `/transactions*`.
   - `Owner|Admin Toko`: `/dashboard`, `/api/dashboard/chart-data`, `/products*`, `/categories*`, `/units*`, `/customers*`, `/stock*`, `/stock-opname*`, `/owner-display`, `/reports/sales*`, dan `/settings*` (kecuali employees, activity-logs, backup).
   - `Owner` saja: `/settings/employees*`, `/settings/activity-logs`, `/settings/backup*`.
3. **Rate Limiting & Error Pages:** `POST /login` memakai `throttle:5,1`; JSON API error mengembalikan JSON untuk `api/*` atau `expectsJson()`; view error kustom tersedia di `resources/views/errors/{403,404,419,429,500,layout}.blade.php`.
4. **Kepatuhan Frontend Contract:** Form/AJAX di Blade harus selalu mempertahankan CSRF token (`meta[name="csrf-token"]` / `@csrf`), route name Laravel (`route(...)`), dan payload JSON/query parameter yang diharapkan controller.

---

## 3. UI & Anti-Slop Skills Lokal (`.agents/skills/`)
Folder `.agents/skills/` sudah berisi **13 skill lokal** (di-ignore dari Git oleh `.gitignore` agar repo & aaPanel tetap ringan):
- **Design & System:** `frontend-design`, `ui-ux-pro-max`, `design-system`, `ui-styling`, `taste-skill` (`name: design-taste-frontend`).
- **Anti-Slop, Pixel Reproduction & Aksesibilitas:** `antislop-pixel` (prioritas utama saat user memberi gambar/screenshot referensi desain Tema B/C/D!), `antislop-design`, `antislop`, `antislop-ui`, `antislop-layoutmobile`, `antislop-human`, `antislop-copywriting` (gunakan gaya microcopy bahasa Indonesia natural POS), `antislop-code`.

**Aturan pakai skill:** Sebelum mendesain atau merombak UI tema baru, baca `SKILL.md` yang relevan (terutama `antislop-pixel` jika berbasis gambar referensi, `ui-ux-pro-max` / `frontend-design` / `taste-skill` untuk arah visual & komponen, serta `antislop-human` & `antislop-layoutmobile` untuk kontras & responsivitas).

---

## 4. Arah Arsitektur Multi-Theme Portfolio
User menginginkan **ganti tema = ganti layout & pengalaman UI secara penuh** (bukan sekadar ganti palet warna), dengan backend/fungsi yang tetap sama:
1. Pertahankan `resources/views/` saat ini sebagai **Tema A (Default / Classic)**.
2. Implementasikan Tema B, C, dst. di bawah namespace terpisah (misal `resources/views/themes/<slug>/...`) menggunakan `View::prependLocation(...)` melalui middleware/provider berbasis konfigurasi/query/session theme switcher, sehingga halaman yang belum di-override otomatis fallback ke Tema A tanpa duplikasi controller.
3. Pisahkan logika JS bisnis POS/AJAX (`posSystem`, pagination filter, table AJAX) ke modul JS bersama agar semua tema memanggil kontrak logic yang identik tanpa bug atau duplikasi kode.
4. Jika diminta mode demo klien publik, hindari destructive action/mutasi user owner tanpa proteksi yang sesuai.

---

## 5. Checklist Verifikasi Wajib Sebelum Selesai
Setiap perubahan fitur atau tema UI wajib lolos pengecekan berikut sebelum dilaporkan selesai:
1. `npm run build` — asset Vite terkompilasi tanpa error.
2. `php vendor/bin/phpunit` — test suite lulus tanpa failure.
3. Verifikasi browser / visual — tidak ada console error JS, tidak ada overflow horizontal (mobile & desktop), semua tombol/form/checkout/tabel berfungsi normal.
4. Tidak ada file sensitif (`.env`, kredensial, dump SQL, upload sementara) yang ikut ter-commit ke Git.
