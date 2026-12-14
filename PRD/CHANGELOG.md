# Changelog

Semua perubahan penting pada proyek ARKIN Kasir & Stock akan didokumentasikan di file ini.

Format berdasarkan [Keep a Changelog](https://keepachangelog.com/id/1.0.0/),
dan proyek ini mengikuti [Semantic Versioning](https://semver.org/lang/id/).

## [Unreleased]

### Ditambahkan
- Dokumentasi PRD lengkap (14 dokumen)
- Arsitektur sistem: Laravel 11 + Alpine.js + MySQL + Redis
- Skema database dengan 20+ tabel
- API Contract dengan 50+ endpoint
- Roadmap performa 4 fase (Core Web Vitals)
- Panduan keamanan + kepatuhan UU PDP
- CI/CD pipeline (GitHub Actions)
- **(2026-07-27)** Tabel `product_stock` sebagai cache saldo stok saat ini (`DATA_MODEL.md`), terpisah dari ledger `stock_movements`
- **(2026-07-27)** Fitur Import Produk Massal via Excel/CSV, queue-based untuk file besar (`PRD_PUSAT.md` §4.1)
- **(2026-07-27)** Target metrik performa spesifik untuk katalog 2000+ produk (`PRD_PERFORMANCE_OPTIMIZATION.md` §1, §11)
- **(2026-07-27)** Aturan Atomic Stock Update wajib untuk mencegah oversell saat konkurensi tinggi (`CLAUDE.md` §3, `DATA_MODEL.md`) — termasuk idempotency key (`transactions.idempotency_key`), urutan produk anti-deadlock, dan retry attempts
- **(2026-07-27)** Section Git Workflow & Version Control (`CLAUDE.md` §12)
- **(2026-07-27)** Skenario Load Testing, Concurrency Testing, dan Idempotency Testing (`TESTING.md` §10, §11)
- **(2026-07-27)** Import Produk Massal dipecah jadi 2 tahap (Master Produk vs Stok Awal per Toko) untuk kejelasan arsitektur multi-toko (`PRD_PUSAT.md` §4.1)

### Diubah
- **(2026-07-27)** Tailwind CSS v4 dipindahkan dari blacklist ke whitelist dependency (`PRD_CODE_LEAN.md`) — keputusan lama berbasis asumsi bundle size yang sudah usang
- **(2026-07-27)** Spek VPS minimum dinaikkan dari 2GB/1vCPU ke 4GB/2vCPU, konfigurasi PHP-FPM & MySQL disesuaikan (`DEPLOYMENT_CHECKLIST.md`)

## [0.1.0] - 2026-07-22

### Ditambahkan
- Initial project documentation
- PRD Pusat dengan 6 modul (Kasir, Stok, Laporan, User, Pengaturan, Pelanggan)
- Data Model dengan ERD lengkap
- API Contract v1
- Security guidelines
- Deployment checklist
- Performance optimization roadmap
