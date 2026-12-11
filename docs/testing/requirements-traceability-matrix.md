# Requirements Traceability Matrix (RTM) — MozaRela

Memetakan hubungan antara persyaratan UAS, halaman, fitur, komponen antarmuka/backend, skenario pengujian, dan status akhir.

| ID | Halaman | Fitur | Komponen (UI & Backend) | Skenario Pengujian | Hasil |
|---|---|---|---|---|---|
| RTM-01 | `/` | Beranda, Hero, Search & Galeri | `views/public/home.php`, `PublicController::home`, `#mrLightboxModal` | TC-001, TC-013, TC-054, TC-058, TC-060 | **PASS** |
| RTM-02 | `/rooms` | Katalog & Pencarian Ketersediaan | `views/public/rooms.php`, `AvailabilityService::searchRoomTypes` | TC-002, TC-014 s/d TC-017, TC-055 | **PASS** |
| RTM-03 | `/rooms/{slug}` | Detail Kamar & Galeri Thumbnail | `views/public/room_detail.php`, `app.js` (`data-gallery-thumb`) | TC-003, TC-056, BB-047 | **PASS** |
| RTM-04 | `/facilities`, `/about`, `/contact` | Informasi Properti & Fasilitas | `views/public/facilities.php`, `about.php`, `contact.php` | TC-004, TC-005, TC-006, TC-057, TC-059 | **PASS** |
| RTM-05 | `/login`, `/register`, `/logout` | Autentikasi, Registrasi & CSRF | `PublicController`, `src/Helpers/auth.php`, `login.php`, `register.php` | TC-007, TC-008, TC-018 s/d TC-026, TC-052 | **PASS** |
| RTM-06 | `/customer/*` | Dashboard, Booking, Konkurensi & Batal | `CustomerController`, `BookingService` (`FOR UPDATE`, snapshot, expiration) | TC-027 s/d TC-036, TC-044 | **PASS** |
| RTM-07 | `/customer/booking/{code}/payment` & `/payments/{id}` | Pembayaran Simulasi & Detail | `CustomerController`, `PaymentService::createAttempt` | TC-037, TC-038, TC-039, TC-044 | **PASS** |
| RTM-08 | `/admin` | Dashboard KPI & Aksi Cepat | `AdminController::dashboard`, `ReportService::getAdminDashboardStats` | TC-040 | **PASS** |
| RTM-09 | `/admin/room-types`, `/admin/rooms` | CRUD Tipe & Unit Kamar (+ Arsip) | `AdminController::roomTypes*`, `rooms*`, `#mrConfirmModal` | TC-045, TC-046, TC-047 | **PASS** |
| RTM-10 | `/admin/amenities`, `/admin/gallery` | CRUD Fasilitas & Upload Galeri | `AdminController::amenities*`, `gallery*`, `src/Helpers/upload.php` | TC-048, TC-049, BB-020 | **PASS** |
| RTM-11 | `/admin/reservations/{id}`, `/admin/payments` | State Machine Reservasi & Verifikasi Bayar | `BookingService::transitionByAdmin`, `PaymentService::processVerification` | TC-041, TC-042, TC-043 | **PASS** |
| RTM-12 | `/admin/customers`, `/admin/users`, `/admin/settings` | Manajemen Pelanggan, User & Hotel | `AdminController::customers*`, `users*`, `settings*` | TC-051 | **PASS** |
| RTM-13 | `/admin/reports` | Laporan, Pendapatan Paid, CSV & Cetak | `AdminController::reports`, `ReportService::getFilteredReport`, `print.css` | TC-050, BB-047 | **PASS** |
| RTM-14 | Database `db_mozarela` | Integritas 10 Tabel & Clean SQL Import | `database/schema.sql`, `database/seed_media.sql`, MariaDB InnoDB | TC-053, TC-062 | **PASS** |
| RTM-15 | Lintas Browser & GUI Manual | Kompatibilitas Firefox & Klik Manual GUI | Firefox (tidak terpasang), Browser GUI | TC-061 (`BLOCKED`), TC-063 (`NOT TESTED`) | **BLOCKED / NOT TESTED** |
