# Test Environment — Spesifikasi Lingkungan Pengujian

| Komponen | Versi / Detail Aktual |
|---|---|
| **Sistem Operasi** | Microsoft Windows (64-bit) |
| **Web Server** | XAMPP Apache HTTP Server (`mod_rewrite` aktif) |
| **PHP Runtime** | PHP `8.5.12` (CLI & Apache Module, PDO & `fileinfo` aktif) |
| **Database Server** | MariaDB `10.11.16` (Win64, engine InnoDB, charset `utf8mb4_unicode_ci`) |
| **Nama Database Utama** | `db_mozarela` (10 tabel InnoDB) |
| **Database Uji Clean Import** | `db_mozarela_qa_tmp` (dibuat, diverifikasi 10 tabel, lalu dihapus bersih) |
| **Frontend Vendor Lokal** | Bootstrap `5.3.3` & Bootstrap Icons `1.11.3` (`assets/vendor/`) |
| **Node.js (JS Lint)** | `node --check assets/js/app.js` (exit code `0`) |
| **Browser Uji 1** | Google Chrome `158.0.8127.108` |
| **Browser Uji 2** | Microsoft Edge `158.0.4370.61` |
| **Browser Uji 3** | Mozilla Firefox — **Tidak Terpasang** (`TC-061: BLOCKED`) |
| **URL Pengujian** | `http://localhost/mozarela/` |
| **Skrip Otomatisasi** | `tests/full_system_qa.php` (PHP CLI + cURL + PDO + multi-process `proc_open`) |
