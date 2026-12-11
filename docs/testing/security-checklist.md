# Security Checklist — Pemeriksaan Keamanan MozaRela

- **Tanggal Audit Keamanan:** 2026-12-11
- **Lingkungan:** Localhost XAMPP (`http://localhost/mozarela/`)

| No. | Aspek Keamanan | Mekanisme Implementasi | Bukti Pengujian | Status |
|---:|---|---|---|---|
| 1 | SQL Injection (SQLi) | PDO Prepared Statements (`ATTR_EMULATE_PREPARES => false`) di seluruh query | `TC-024`: `' OR 1=1 --` gagal bypass login | **PASS** |
| 2 | Cross-Site Scripting (XSS) | Helper `e()` (`htmlspecialchars(..., ENT_QUOTES \| ENT_SUBSTITUTE, 'UTF-8')`) pada semua output view | `TC-028`: `<script>alert(9)</script>` dirender ter-escape | **PASS** |
| 3 | Cross-Site Request Forgery (CSRF) | Token acak 64-hex per session (`csrf_field()` & `verify_csrf()` `hash_equals`) pada seluruh POST | `TC-022`: POST dengan CSRF invalid ditolak HTTP 403 | **PASS** |
| 4 | Session Handling | `session_regenerate_id(true)` setelah login, cookie `HttpOnly` & `SameSite=Lax`, logout via `POST` | `TC-026`, `TC-052`: Session baru & hancur saat logout | **PASS** |
| 5 | Password Hashing | `password_hash($pw, PASSWORD_DEFAULT)` & `password_verify()` | `TC-020`, `TC-023`, `TC-040` | **PASS** |
| 6 | Privilege Escalation | Registrasi publik hardcode `role = 'customer'`, mengabaikan parameter POST `role` | `TC-020`: POST `role=admin` tetap tersimpan `customer` | **PASS** |
| 7 | Broken Access Control (RBAC 4 Role) | `require_role('admin')`, `require_role('worker')`, `require_role('customer')` di sisi server | `TC-027`, `TC-039`, `TC-054`–`TC-062`: Akses lintas role ditolak HTTP 403/302 | **PASS** |
| 8 | IDOR (Lintas Pelanggan) | Semua query reservasi & pembayaran customer memfilter `user_id = $_SESSION['user_id']` | `TC-035`, `TC-038`: Customer B akses data A -> HTTP 404 | **PASS** |
| 9 | Manipulasi Harga Reservasi | `BookingService` mengunci `room_types` `FOR UPDATE` dan menghitung ulang `nights * base_price` di server | `TC-029`, `TC-032`: Input `total_price=1` diabaikan, tersimpan Rp 3.700.000 | **PASS** |
| 10 | Upload File Berbahaya | Validasi `finfo` MIME (`jpg/png/webp`), `getimagesize()`, batas 2 MB, tolak ekstensi ganda `.php`, nama file acak | `TC-048`, `TC-049`: PNG valid diterima; `.php` ditolak | **PASS** |
| 11 | Proteksi Direktori Internal | `.htaccess` memblokir `^(config\|src\|views\|database)/` dengan HTTP 403 | `TC-012`: Seluruh 4 path mengembalikan HTTP 403 | **PASS** |
| 12 | Kredensial & Error Disclosure | `config/database.php` di `.gitignore`, `create_admin.php` CLI-only, `full_system_qa.php` tanpa kredensial default, global `catch (Throwable)` | Audit `.gitignore`, `index.php`, `README.md`, `NO_ARGS_EXIT=2` | **PASS** |
| 13 | Anti-Enumerasi Akun Login | Pesan gagal login seragam untuk email tidak terdaftar maupun sandi salah (`PublicController::loginSubmit`) | `TC-023`, `TC-024`: Pesan generik seragam, email tetap tersimpan | **PASS** |
| 14 | CSV Formula Injection | Prefix apostrof (`'`) pada sel berawalan `=`, `+`, `-`, `@`, `\t`, `\r` di `AdminController::reports()` | `TC-072`: `=SUM(1,2)` diekspor sebagai `'=SUM(1,2)` | **PASS** |
| 15 | Host Header Injection (Canonical/SEO) | Validasi `$_SERVER['HTTP_HOST']` terhadap `allowed_hosts` (`config/app.php`) di `absolute_url()` | Uji `curl -H "Host: evil.attacker.com"` -> fallback `localhost` | **PASS** |
