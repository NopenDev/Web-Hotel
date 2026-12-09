# MAKALAH UAS PEMROGRAMAN WEB

## RANCANG BANGUN SISTEM INFORMASI PEMESANAN HOTEL MOZARELA BERBASIS WEB MENGGUNAKAN PHP DAN MYSQL

---

**Disusun Oleh:**
- Nama: `[Nama Mahasiswa]`
- NIM: `[NIM]`
- Kelas: `[Kelas]`
- Mata Kuliah: Pemrograman Web (Tema 7 — Sistem Informasi Pemesanan Hotel)
- Dosen Pengampu: `[Nama Dosen Pengampu]`
- Program Studi / Universitas: `[Nama Universitas]`
- Tahun: 2026

---

## BAB I — PENDAHULUAN

### 1.1 Latar Belakang
Proses pemesanan kamar hotel secara manual melalui pencatatan kertas atau pesan tidak terstruktur rentan menimbulkan kesalahan ketersediaan kamar (*double booking*), ketidakkonsistenan perhitungan tarif, serta kesulitan pelacakan status pembayaran dan laporan transaksi. Oleh karena itu, diperlukan sistem informasi pemesanan hotel berbasis web yang terintegrasi dengan basis data relasional untuk mengelola katalog kamar, alokasi unit kamar secara otomatis, simulasi pembayaran, dan pelaporan operasional.

### 1.2 Identifikasi Masalah
1. Belum tersedianya pengecekan ketersediaan kamar secara *real-time* berdasarkan rentang tanggal *check-in*, *check-out*, dan kapasitas tamu.
2. Risiko *double booking* ketika dua pemesanan terjadi bersamaan pada rentang tanggal yang bertabrakan.
3. Perubahan harga master kamar berpotensi memengaruhi catatan transaksi lama apabila tidak disimpan sebagai *snapshot* harga.
4. Pencatatan verifikasi pembayaran, status *check-in/check-out*, dan rekap laporan pendapatan masih memerlukan mekanisme terstruktur.

### 1.3 Rumusan Masalah
Bagaimana merancang dan membangun Sistem Informasi Pemesanan Hotel MozaRela berbasis web menggunakan PHP 8 Native, MySQL (InnoDB), HTML5, CSS3, JavaScript, dan Bootstrap 5 yang aman, konsisten, dan responsif?

### 1.4 Batasan Masalah
1. Sistem dirancang untuk satu properti hotel (*single property*) dengan nama proyek fiktif **MozaRela**.
2. Data operasional hotel (alamat, telepon, email, kebijakan) disediakan sebagai konfigurasi dinamis (`hotel_settings`) agar diisi pemilik proyek, bukan data fiktif permanen.
3. Modul pembayaran bersifat **simulasi** (*cash at hotel* dan *bank transfer simulated*) tanpa mengumpulkan data kartu kredit/PIN maupun terhubung ke *payment gateway* nyata.
4. Setiap reservasi memesan 1 unit kamar aktif dari tipe kamar yang dipilih pelanggan.

### 1.5 Tujuan Penelitian
1. Membangun aplikasi web pemesanan hotel yang melayani 3 peran pengguna: Pengunjung Publik (*Public*), Pelanggan (*Customer*), dan Administrator (*Admin*).
2. Menerapkan aturan validasi tanggal, kapasitas, *lazy expiration* untuk reservasi `pending`, *price snapshot*, serta transaksi basis data dan *row locking* (`SELECT ... FOR UPDATE`) untuk mencegah *double booking*.
3. Menyediakan dokumentasi perancangan sistem, basis data, serta hasil pengujian Black Box yang transparan.

### 1.6 Manfaat Penelitian
- **Bagi Pengelola Hotel:** Memudahkan manajemen inventori tipe/unit kamar, verifikasi pembayaran, pemrosesan status reservasi, dan ekspor laporan pendapatan.
- **Bagi Pelanggan:** Memudahkan pengecekan ketersediaan kamar, pemesanan daring, pelacakan kode booking, dan riwayat pembayaran.
- **Bagi Akademik:** Menjadi implementasi nyata pemrograman web terstruktur menggunakan PHP 8 Native PDO dan MySQL InnoDB.

---

## BAB II — LANDASAN TEORI

### 2.1 Pemrograman Web & Website
Pemrograman web adalah proses perancangan dan pengembangan aplikasi yang dijalankan melalui protokol HTTP/HTTPS pada arsitektur *client-server* dan diakses melalui peramban (*web browser*).

### 2.2 HTML5, CSS3, dan JavaScript
- **HTML5** menyusun struktur semantik dokumen web (MDN Web Docs / W3C HTML Living Standard).
- **CSS3** mengatur tata letak, tipografi, *design tokens* (`:root` CSS custom properties), responsivitas, dan lembar gaya cetak (`@media print`).
- **JavaScript** menangani interaksi sisi klien seperti sinkronisasi tanggal check-in/check-out, pratinjau estimasi tarif, konfirmasi aksi destruktif, serta status *loading* tombol kirim.

### 2.3 PHP 8 & PDO
**PHP 8** adalah bahasa pemrograman sisi server (*server-side scripting*) untuk menangani logika bisnis, autentikasi sesi, validasi, dan akses basis data. **PDO (PHP Data Objects)** digunakan dengan *prepared statements* untuk mencegah *SQL Injection* serta mendukung transaksi ACID (`beginTransaction`, `commit`, `rollBack`).

### 2.4 MySQL / MariaDB (InnoDB)
**MySQL / MariaDB** adalah sistem manajemen basis data relasional (RDBMS) dengan *storage engine* **InnoDB** yang mendukung integritas referensial (*Foreign Key*), transaksi ACID, dan penguncian tingkat baris (*row-level locking*).

### 2.5 Bootstrap 5
**Bootstrap 5** adalah kerangka kerja antarmuka responsif berbasis *grid system* dan komponen aksesibel (seperti *navbar*, *offcanvas*, *dropdown*, dan *alert*). Pada proyek ini Bootstrap 5.3.3 dan Bootstrap Icons 1.11.3 disimpan secara lokal di `assets/vendor/`.

### 2.6 UML, ERD, dan Black Box Testing
- **UML** (Use Case, Activity Diagram, Flowchart) memodelkan aktor, alur kerja, dan logika sistem.
- **ERD (Entity Relationship Diagram)** memodelkan entitas, atribut, kunci utama/asing, dan kardinalitas relasi tabel.
- **Black Box Testing** menguji fungsionalitas perangkat lunak berdasarkan masukan (*input*) dan keluaran yang diharapkan (*expected output*) tanpa bergantung pada struktur kode internal.

---

## BAB III — ANALISIS DAN PERANCANGAN SISTEM

### 3.1 Analisis Kebutuhan Fungsional & Hak Akses
- **Public Visitor (8 halaman):** Beranda (`/`), Katalog Kamar (`/rooms`), Detail Kamar (`/rooms/{slug}`), Tentang (`/about`), Fasilitas (`/facilities`), Kontak (`/contact`), Login (`/login`), Registrasi (`/register`).
- **Customer (9 halaman):** Dashboard (`/customer`), Cari Kamar (`/customer/search`), Form Reservasi (`/customer/book`), Konfirmasi (`/customer/booking/{code}/confirmation`), Pembayaran Simulasi (`/customer/booking/{code}/payment`), Detail Pembayaran (`/customer/payments/{id}`), Riwayat Reservasi (`/customer/reservations`), Detail Reservasi (`/customer/reservations/{id}`), Profil (`/customer/profile`).
- **Admin (12 halaman):** Dashboard (`/admin`), Tipe Kamar (`/admin/room-types`), Unit Kamar (`/admin/rooms`), Fasilitas & Amenities (`/admin/amenities`), Galeri Foto (`/admin/gallery`), Reservasi (`/admin/reservations`), Detail/Proses Reservasi (`/admin/reservations/{id}`), Verifikasi Pembayaran (`/admin/payments`), Pelanggan (`/admin/customers`), Pengguna & Hak Akses (`/admin/users`), Laporan & Statistik (`/admin/reports`), Pengaturan Hotel (`/admin/settings`).

### 3.2 Use Case Diagram
```mermaid
flowchart LR
  Public["Pengunjung Publik"]
  Customer["Pelanggan (Customer)"]
  Admin["Administrator"]

  Public --> UC1["Lihat Katalog, Detail, Fasilitas, Kontak"]
  Public --> UC2["Cek Ketersediaan Kamar"]
  Public --> UC3["Registrasi & Login"]

  Customer --> UC2
  Customer --> UC4["Buat Reservasi Tipe Kamar"]
  Customer --> UC5["Kirim Pembayaran Simulasi"]
  Customer --> UC6["Lihat Riwayat & Batalkan Pending"]
  Customer --> UC7["Kelola Profil & Password"]

  Admin --> UC8["CRUD Tipe/Unit Kamar, Fasilitas, Galeri"]
  Admin --> UC9["Konfirmasi, Tolak, Check-In, Check-Out"]
  Admin --> UC10["Verifikasi / Tolak / Refund Pembayaran"]
  Admin --> UC11["Kelola Pelanggan, User & Pengaturan Hotel"]
  Admin --> UC12["Lihat Laporan & Ekspor CSV / Cetak"]
```

### 3.3 Flowchart Alokasi Unit & Pencegahan Double Booking
```mermaid
flowchart TD
  A["Customer Kirim Form Reservasi"] --> B["Validasi Tanggal, Tamu, Kapasitas di Server"]
  B -->|Tidak Valid| C["Kembalikan Pesan Error"]
  B -->|Valid| D["BEGIN TRANSACTION + Lazy Expiration Pending"]
  D --> E["SELECT rooms aktif FOR UPDATE"]
  E --> F["Cek Overlap Reservasi Aktif FOR UPDATE"]
  F -->|Tidak Ada Unit Kosong| G["ROLLBACK + Pesan Kamar Penuh"]
  F -->|Unit Ditemukan| H["Hitung Total Harga Server & Buat Booking Code"]
  H --> I["INSERT reservations (status=pending, expires_at=+30m)"]
  I --> J["COMMIT + Redirect Konfirmasi"]
```

### 3.4 Perancangan Database & ERD (`db_mozarela`)
Database `db_mozarela` terdiri dari 10 tabel InnoDB:
1. `users` (`id` PK, `email` UNIQUE, `role`, `account_status`, `password_hash`)
2. `room_types` (`id` PK, `slug` UNIQUE, `max_guests`, `base_price`, `status`)
3. `rooms` (`id` PK, `room_number` UNIQUE, `room_type_id` FK -> `room_types.id`, `status`)
4. `room_images` (`id` PK, `room_type_id` FK, `uploaded_by` FK -> `users.id`, `image_path`, `is_primary`)
5. `amenities` (`id` PK, `name` UNIQUE, `icon_key`)
6. `room_type_amenities` (`room_type_id` PK/FK, `amenity_id` PK/FK)
7. `hotel_facilities` (`id` PK, `name`, `display_order`, `status`)
8. `reservations` (`id` PK, `booking_code` UNIQUE, `user_id` FK, `room_id` FK, `check_in`, `check_out`, `price_per_night`, `total_price`, `status`, `expires_at`)
9. `payments` (`id` PK, `reservation_id` FK, `payment_method`, `amount`, `payment_status`, `reference_code` UNIQUE, `verified_by` FK)
10. `hotel_settings` (`id` PK singleton=1, `hotel_name`, `tagline`, `address`, `phone`, `email`, `check_in_time`, `check_out_time`, `cancellation_policy`, `updated_by` FK)

```mermaid
erDiagram
  users ||--o{ reservations : creates
  users ||--o{ payments : verifies
  room_types ||--o{ rooms : has
  room_types ||--o{ room_images : has
  room_types ||--o{ room_type_amenities : links
  amenities ||--o{ room_type_amenities : links
  rooms ||--o{ reservations : allocated_to
  reservations ||--o{ payments : has
  users ||--o{ hotel_settings : updates
```

---

## BAB IV — IMPLEMENTASI DAN PENGUJIAN

### 4.1 Persiapan Perangkat Lunak
- **OS:** Windows
- **Web Server & PHP:** XAMPP Apache + PHP 8.5.12
- **Database:** MariaDB 10.11.16 (kompatibel MySQL InnoDB)
- **Asset UI:** Bootstrap 5.3.3 & Bootstrap Icons 1.11.3 lokal (`assets/vendor/`)

### 4.2 Struktur Implementasi Modular
- `index.php` + `.htaccess`: Front controller untuk seluruh 29 rute.
- `config/`: Konfigurasi aplikasi (`app.php`) dan database (`database.php` gitignored).
- `src/Database.php`: Singleton koneksi PDO.
- `src/Helpers/`: `auth.php` (session regeneration, CSRF, RBAC), `view.php` (XSS escaping `e()`, badge status, icon helper), `upload.php` (validasi MIME `finfo`, `getimagesize`, nama file acak).
- `src/Services/`: `AvailabilityService.php`, `BookingService.php`, `PaymentService.php`, `ReportService.php`.
- `src/Controllers/`: `PublicController.php`, `CustomerController.php`, `AdminController.php`.
- `views/`: Template `public.php`, `dashboard.php` (sidebar navy + mobile offcanvas), dan 29 tampilan modul.

### 4.3 Hasil Pengujian Black Box & Konkurensi
Pengujian aktual dilaksanakan pada **2026-12-01** terhadap aplikasi berjalan di `http://localhost/mozarela/` dan database `db_mozarela`. Detail lengkap 54 skenario tersedia pada file `docs/black-box-test-cases.md`:
- **49 skenario PASS** (autentikasi, otorisasi role, isolasi kepemilikan data, CRUD master, keamanan upload gambar, validasi tanggal/kapasitas, overlap & boundary date, *lazy expiration*, *price snapshot*, pencegahan manipulasi harga, verifikasi pembayaran, laporan & ekspor CSV, CSRF, XSS, SQLi, serta **BB-031 pengujian konkurensi 2 proses paralel** pada 1 unit kamar menghasilkan tepat 1 booking sukses dan 0 *double booking*).
- **5 skenario PENDING** (`BB-047`, `BB-051`, `BB-052`, `BB-053`, `BB-054`) terkait verifikasi visual/responsif browser dan *print preview*, menunggu pengambilan screenshot manual di browser Chrome.

### 4.4 Lampiran Screenshot Aplikasi (Diisi Setelah Pengambilan di Browser)
1. `[Screenshot Beranda Publik — http://localhost/mozarela/]`
2. `[Screenshot Katalog & Detail Kamar]`
3. `[Screenshot Halaman Login & Registrasi]`
4. `[Screenshot Dashboard Pelanggan & Pembayaran Simulasi]`
5. `[Screenshot Dashboard Admin & Verifikasi Pembayaran]`
6. `[Screenshot Laporan & Tampilan Mobile 375px]`
7. `[Screenshot phpMyAdmin Struktur Tabel db_mozarela]`

---

## BAB V — PENUTUP

### 5.1 Kesimpulan
Sistem Informasi Pemesanan Hotel MozaRela berhasil dirancang dan diimplementasikan menggunakan PHP 8 Native (PDO), MySQL InnoDB, HTML5, CSS3, JavaScript, dan Bootstrap 5 dengan cakupan 29 layar (8 publik, 9 pelanggan, 12 admin). Seluruh aturan bisnis inti—termasuk alokasi unit otomatis dengan *row locking* (`FOR UPDATE`), *lazy expiration*, *price snapshot*, isolasi data pelanggan, dan proteksi keamanan (CSRF, XSS, SQLi, upload validation)—telah terverifikasi melalui pengujian aktual.

### 5.2 Saran
1. Melengkapi 5 pengujian visual/responsif browser (`BB-047`, `BB-051`–`BB-054`) serta mengambil tangkapan layar aplikasi berjalan untuk lampiran makalah cetak.
2. Mengisi informasi resmi hotel (alamat, kontak, kebijakan, dan foto kamar resmi) melalui menu **Admin → Pengaturan Hotel** dan **Galeri Foto** sebelum presentasi UAS.

---

## DAFTAR PUSTAKA

1. PHP Documentation Group. *PHP Manual — PDO, Password Hashing, and Sessions*. https://www.php.net/manual/en/
2. MariaDB / MySQL Reference Manual. *InnoDB Storage Engine, Foreign Keys, and Locking Reads (`SELECT ... FOR UPDATE`)*. https://dev.mysql.com/doc/
3. Bootstrap Team. *Bootstrap 5.3 Documentation*. https://getbootstrap.com/docs/5.3/
4. MDN Web Docs. *HTML5, CSS3, and JavaScript Reference*. https://developer.mozilla.org/
