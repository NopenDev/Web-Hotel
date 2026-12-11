# Test Plan — MozaRela Hotel Reservation & Management System

## 1. Tujuan Pengujian
Memastikan seluruh fungsionalitas, keamanan, integritas basis data, aturan bisnis reservasi, responsivitas lintas ukuran layar, dan kesiapan penyerahan UAS Pemrograman Web 2026 berjalan sesuai spesifikasi tanpa regresi.

## 2. Strategi & Metode Pengujian
- **Pengujian Otomatis End-to-End & Integrasi (`tests/full_system_qa.php`):** Menjalankan **72 skenario** HTTP & PDO nyata terhadap `http://localhost/mozarela/` dan `db_mozarela` (Publik, Customer, Worker, Admin, CRUD, Konkurensi 2 proses paralel, Remediasi Audit, Keamanan, dan Integritas DB) dengan jaminan *cleanup* pada blok `try/finally` serta kewajiban parameter kredensial CLI eksplisit.
- **Pengujian Instalasi Bersih Database:** Impor `database/schema.sql` dan `database/seed_media.sql` pada database uji bersih (`db_mozarela_qa_tmp`) lalu validasi **12 tabel InnoDB**.
- **Pemeriksaan Sintaks Statis:** `php -l` untuk seluruh file `.php` dan `node --check` untuk `assets/js/app.js`.
- **Pengujian Visual, Responsivitas & Kompatibilitas Browser:** Tangkapan layar headless Chrome & Edge pada 6 ukuran layar (`375px`, `430px`, `768px`, `1024px`, `1366px`, `1920px`) serta cetak PDF (`print.css`).

## 3. Standar Status Pengujian
- **PASS:** Skenario dieksekusi aktual dan hasil sesuai ekspektasi dengan bukti log/screenshot.
- **FAIL:** Skenario dieksekusi dan menghasilkan kesalahan.
- **BLOCKED:** Tidak dapat diuji karena alat/browser tidak tersedia di lingkungan (mis. Firefox tidak terpasang).
- **NOT TESTED:** Skenario belum dilaksanakan (mis. pengujian klik interaktif manual penuh seluruh ikon pada browser GUI).

## 4. Kriteria Kelulusan (Exit Criteria / Quality Gate)
- 0 error sintaks PHP & JavaScript.
- 0 bug prioritas tinggi (*Critical/High*) yang masih terbuka.
- 100% skenario otomatis inti (Autentikasi, RBAC, IDOR, Reservasi, Konkurensi *double booking*, Pembayaran simulasi, CRUD, Laporan, Keamanan) berstatus **PASS**.
- Seluruh status `BLOCKED` atau `NOT TESTED` dicatat jujur beserta alasannya.
