# MAKALAH TUGAS BESAR UAS PEMROGRAMAN WEB

## RANCANG BANGUN SISTEM INFORMASI PEMESANAN HOTEL MOZARELA BERBASIS WEB MENGGUNAKAN PHP DAN MYSQL

---

**Disusun Untuk Memenuhi Tugas Ujian Akhir Semester (UAS)**
**Mata Kuliah:** Pemrograman Web — Tema 7 (Sistem Informasi Pemesanan Hotel)

**Identitas Penyusun:**
- **Nama Mahasiswa:** `[Nama Mahasiswa]`
- **NIM:** `[NIM]`
- **Kelas:** `[Kelas]`
- **Dosen Pengampu:** `[Nama Dosen Pengampu]`
- **Program Studi:** `[Program Studi]`
- **Universitas:** `[Nama Universitas]`
- **Tahun:** 2026

---

## KATA PENGANTAR

Puji syukur ke hadirat Tuhan Yang Maha Esa atas rahmat dan karunia-Nya sehingga makalah dan proyek aplikasi **Sistem Informasi Pemesanan Hotel MozaRela Berbasis Web Menggunakan PHP dan MySQL** dapat diselesaikan tepat waktu sebagai syarat pemenuhan Ujian Akhir Semester (UAS) mata kuliah Pemrograman Web.

Penyusunan sistem dan makalah ini melalui tahapan analisis permasalahan, analisis kebutuhan sistem, perancangan UML dan ERD, implementasi PHP 8 Native dengan basis data relasional InnoDB, pengujian Black Box, serta pendokumentasian hasil uji secara objektif. Penulis menyadari masih terdapat ruang penyempurnaan pada proyek ini, sehingga kritik dan saran yang membangun sangat diharapkan.

`[Kota]`, 2026  
`[Nama Mahasiswa]`

---

## DAFTAR ISI

- Kata Pengantar
- Daftar Gambar
- Daftar Tabel
- **BAB I — PENDAHULUAN** (1.1 Latar Belakang, 1.2 Identifikasi Masalah, 1.3 Rumusan Masalah, 1.4 Batasan Masalah, 1.5 Tujuan Penelitian, 1.6 Manfaat Penelitian)
- **BAB II — LANDASAN TEORI** (2.1 Pengertian Pemrograman Web, 2.2 Pengertian Website, 2.3 HTML, 2.4 CSS, 2.5 JavaScript, 2.6 PHP, 2.7 MySQL, 2.8 Bootstrap, 2.9 Database, 2.10 UML dan ERD, 2.11 Black Box Testing)
- **BAB III — ANALISIS DAN PERANCANGAN SISTEM** (3.1 Analisis Permasalahan, 3.2 Analisis Kebutuhan Sistem, 3.3 Analisis Kebutuhan Pengguna, 3.4 Perancangan Use Case Diagram, 3.5 Perancangan Activity Diagram, 3.6 Perancangan Flowchart, 3.7 Perancangan Database, 3.8 Perancangan ERD, 3.9 Perancangan Antarmuka Website)
- **BAB IV — IMPLEMENTASI DAN PENGUJIAN** (4.1 Persiapan Perangkat Lunak, 4.2 Implementasi HTML, 4.3 Implementasi CSS dan JavaScript, 4.4 Implementasi PHP, 4.5 Implementasi Database MySQL, 4.6 Hasil Implementasi Antarmuka, 4.7 Pengujian Black Box Testing, 4.8 Hasil Pengujian Sistem, 4.9 Pembahasan)
- **BAB V — PENUTUP** (5.1 Kesimpulan, 5.2 Saran)
- Daftar Pustaka
- Lampiran Source Code, Database, dan Screenshot Aplikasi

---

## DAFTAR GAMBAR

- **Gambar 3.1** Use Case Diagram Sistem MozaRela (`docs/diagrams.md`)
- **Gambar 3.2** Activity Diagram Proses Reservasi & Alokasi Unit (`docs/diagrams.md`)
- **Gambar 3.3** Flowchart Sistem Keseluruhan (`docs/diagrams.md`)
- **Gambar 3.4** Entity Relationship Diagram (ERD) 10 Tabel `db_mozarela` (`docs/diagrams.md`)
- **Gambar 4.1** Tampilan Beranda Publik Desktop 1366px (`docs/screenshots/01_home_desktop_1366.png`)
- **Gambar 4.2** Tampilan Katalog Kamar (`docs/screenshots/02_rooms_catalog_1366.png`)
- **Gambar 4.3** Tampilan Detail Kamar dengan Galeri Thumbnail (`docs/screenshots/03_room_detail_1366.png`)
- **Gambar 4.4** Tampilan Fasilitas Hotel (`docs/screenshots/04_facilities_1366.png`)
- **Gambar 4.5** Tampilan Halaman Login (`docs/screenshots/05_login_1366.png`)
- **Gambar 4.6** Tampilan Responsif Mobile 375px (`docs/screenshots/06_home_mobile_375.png`)
- **Gambar 4.7** Tampilan Responsif Tablet 768px (`docs/screenshots/07_rooms_tablet_768.png`)

## DAFTAR TABEL

- **Tabel 3.1** Analisis Hak Akses Pengguna
- **Tabel 3.2** Kebutuhan Perangkat Keras dan Perangkat Lunak
- **Tabel 3.3** Struktur 10 Tabel Database `db_mozarela`
- **Tabel 4.1** Ringkasan Pengujian Black Box Testing (54 Skenario)

---

## BAB I — PENDAHULUAN

### 1.1 Latar Belakang
Pengelolaan pemesanan kamar hotel secara konvensional melalui pencatatan manual rentan menyebabkan ketidaksesuaian informasi ketersediaan kamar, risiko pemesanan ganda (*double booking*), kesalahan perhitungan total biaya menginap, serta keterlambatan rekapitulasi laporan keuangan. Perkembangan teknologi web memungkinkan hotel menyediakan layanan informasi kamar, pengecekan ketersediaan secara langsung, serta manajemen transaksi terpusat melalui satu sistem informasi berbasis web.

### 1.2 Identifikasi Masalah
1. Belum tersedianya mekanisme pengecekan ketersediaan unit kamar secara *real-time* berdasarkan tanggal *check-in*, *check-out*, dan kapasitas tamu.
2. Potensi terjadinya *double booking* ketika dua pengguna memesan tipe kamar yang sama secara bersamaan.
3. Perubahan tarif master kamar berisiko mengubah catatan nominal transaksi lama bila tidak disimpan sebagai *price snapshot*.
4. Diperlukan sistem pemisahan hak akses yang aman antara pengunjung publik, pelanggan (*customer*), dan pengelola hotel (*admin*).

### 1.3 Rumusan Masalah
Bagaimana merancang, mengimplementasikan, dan menguji Sistem Informasi Pemesanan Hotel MozaRela berbasis web menggunakan HTML5, CSS3, JavaScript, PHP 8 Native (PDO), database MySQL-compatible (MariaDB InnoDB), dan Bootstrap 5 yang aman, responsif, serta memenuhi seluruh ketentuan UAS Pemrograman Web?

### 1.4 Batasan Masalah
1. Aplikasi dibangun untuk satu properti hotel (*single property*) bernama fiktif **MozaRela**.
2. Setiap reservasi mengalokasikan satu unit kamar aktif dari tipe kamar yang dipilih pelanggan.
3. Masa berlaku reservasi berstatus `pending` diatur 30 menit melalui mekanisme *lazy expiration* di sisi server.
4. Modul pembayaran bersifat **simulasi** (*cash at hotel* dan *bank transfer simulated*), tanpa integrasi *payment gateway* nyata maupun pengumpulan data kartu/PIN perbankan.
5. Pajak dan *service charge* belum diterapkan; identitas dan foto hotel yang disertakan merupakan aset demonstrasi yang dapat diubah melalui menu Pengaturan Hotel dan Galeri Foto.

### 1.5 Tujuan Penelitian
1. Membangun aplikasi web pemesanan hotel MozaRela yang mencakup 29 halaman (8 publik, 9 pelanggan, 12 admin) serta 10 fitur minimum UAS.
2. Menerapkan aturan bisnis reservasi yang akurat di sisi server (validasi tanggal, kapasitas, pencegahan *double booking* dengan transaksi & `FOR UPDATE`, *price snapshot*, dan *state machine* status).
3. Menghasilkan dokumentasi analisis, perancangan UML/ERD, serta hasil pengujian Black Box yang jujur dan terverifikasi.

### 1.6 Manfaat Penelitian
- **Bagi Pengelola Hotel:** Mempermudah manajemen tipe/unit kamar, verifikasi pembayaran simulasi, status *check-in/check-out*, serta laporan pendapatan dan ekspor CSV.
- **Bagi Pelanggan:** Memudahkan pencarian kamar, perbandingan harga/fasilitas, pemesanan daring, dan pemantauan status reservasi.
- **Bagi Akademik:** Menjadi referensi penerapan arsitektur PHP 8 Native modular dengan PDO dan keamanan web standar.

---

## BAB II — LANDASAN TEORI

### 2.1 Pengertian Pemrograman Web
Pemrograman web adalah proses perancangan dan pengembangan aplikasi perangkat lunak yang berjalan di atas protokol HTTP/HTTPS dengan arsitektur *client-server*, di mana browser bertindak sebagai klien dan server memproses logika serta pertukaran data (MDN Web Docs).

### 2.2 Pengertian Website
Website merupakan kumpulan halaman digital saling terhubung di bawah satu domain atau alamat lokal yang menyajikan informasi statis maupun layanan dinamis berbasis basis data.

### 2.3 HTML
HTML (*HyperText Markup Language*), khususnya **HTML5**, adalah bahasa markah standar yang digunakan untuk membentuk struktur semantik dokumen web seperti navigasi, formulir, tabel, dan media (WHATWG HTML Living Standard).

### 2.4 CSS
CSS (*Cascading Style Sheets*), khususnya **CSS3**, mengatur presentasi visual halaman web meliputi palet warna melalui *CSS Custom Properties* (`:root`), tata letak responsif (*Grid* & *Flexbox*), tipografi, dan lembar gaya cetak (`@media print`) (MDN Web Docs).

### 2.5 JavaScript
JavaScript adalah bahasa pemrograman sisi klien yang memberikan interaktivitas langsung pada browser, seperti sinkronisasi tanggal check-in/check-out, pratinjau estimasi tarif, penggantian thumbnail galeri, tombol lihat sandi, serta modal konfirmasi (MDN Web Docs).

### 2.6 PHP
PHP (*Hypertext Preprocessor*) versi **PHP 8** adalah bahasa pemrograman sisi server untuk menangani *routing*, autentikasi sesi, validasi input, pengelolaan file unggahan, serta komunikasi basis data menggunakan ekstensi **PDO** (*PHP Data Objects*) dengan *prepared statements* (PHP Documentation Group).

### 2.7 MySQL
MySQL adalah sistem manajemen basis data relasional (RDBMS) berbasis SQL. Pada lingkungan pengembangan XAMPP proyek ini digunakan **MariaDB 10.11.16** yang kompatibel penuh dengan MySQL serta mendukung *storage engine* **InnoDB** untuk *Foreign Key*, transaksi ACID, dan *row-level locking* (`SELECT ... FOR UPDATE`) (MySQL & MariaDB Documentation).

### 2.8 Bootstrap
Bootstrap 5 (**v5.3.3**) merupakan kerangka kerja antarmuka responsif berbasis *12-column grid* dan komponen UI aksesibel (*navbar*, *offcanvas*, *modal*, *accordion*) yang dipadukan dengan **Bootstrap Icons v1.11.3** secara lokal (Bootstrap Documentation).

### 2.9 Database
Database relasional adalah kumpulan data terstruktur yang disimpan dalam tabel-tabel saling berelasi menggunakan *Primary Key* (PK) dan *Foreign Key* (FK) untuk menjaga integritas referensial dan menghindari redundansi data.

### 2.10 UML dan ERD
- **UML** (*Unified Modeling Language*) digunakan untuk memodelkan kebutuhan dan alur sistem melalui *Use Case Diagram*, *Activity Diagram*, dan *Flowchart*.
- **ERD** (*Entity Relationship Diagram*) memodelkan entitas, atribut, kunci utama/asing, serta kardinalitas hubungan antar tabel database.

### 2.11 Black Box Testing
Black Box Testing adalah metode pengujian perangkat lunak yang berfokus pada spesifikasi fungsional—memverifikasi keluaran (*actual result*) berdasarkan masukan (*input*) dan skenario tertentu tanpa bergantung pada struktur internal kode sumber.

---

## BAB III — ANALISIS DAN PERANCANGAN SISTEM

### 3.1 Analisis Permasalahan
Berdasarkan identifikasi masalah pada Bab I, sistem pemesanan hotel harus menggantikan pencatatan manual dengan pengecekan inventori kamar berbasis query relasional, penguncian baris transaksi saat alokasi unit untuk menghindari *double booking*, serta pemisahan peran pengguna secara ketat di sisi server.

### 3.2 Analisis Kebutuhan Sistem
- **Kebutuhan Fungsional:** Autentikasi (login/registrasi/logout POST), katalog & pencarian ketersediaan kamar, reservasi dengan alokasi unit otomatis, pembayaran simulasi & verifikasi admin, CRUD master kamar/fasilitas/galeri, manajemen pelanggan & user, laporan pendapatan terverifikasi, ekspor CSV, cetak, serta pengaturan profil hotel.
- **Kebutuhan Nonfungsional:** Keamanan (*password hashing*, PDO *prepared statements*, CSRF token, XSS escaping, validasi MIME upload), responsivitas lintas layar (`375px`–`1366px`), aksesibilitas (*skip-link*, `:focus-visible`, *alt text*), serta kemampuan berjalan offline menggunakan aset Bootstrap lokal.

**Tabel 3.2 — Kebutuhan Perangkat Keras dan Perangkat Lunak**

| Kategori | Spesifikasi Minimum / Aktual Pengujian |
|---|---|
| Perangkat Keras | Komputer/Laptop RAM min. 4 GB, penyimpanan kosong min. 500 MB |
| Sistem Operasi | Windows 10 / 11 (64-bit) |
| Server Lokal | XAMPP (Apache HTTP Server dengan `mod_rewrite`) |
| Bahasa & Runtime | PHP 8.5.12 (PDO aktif) |
| Database | MariaDB 10.11.16 (kompatibel MySQL, engine InnoDB) |
| Editor & Browser | Visual Studio Code, Google Chrome / Microsoft Edge |

### 3.3 Analisis Kebutuhan Pengguna

**Tabel 3.1 — Analisis Hak Akses Pengguna**

| Peran (Role) | Hak Akses Utama |
|---|---|
| **Pengunjung (`guest`)** | Melihat Beranda, Katalog Kamar, Detail Kamar, Fasilitas, Tentang, Kontak, mencari ketersediaan, Registrasi, dan Login |
| **Customer / Pelanggan (`customer`)** | Mengakses Dashboard Customer (`/customer`), mencari & membuat reservasi, mengirim pembayaran simulasi, melihat riwayat & detail milik sendiri, membatalkan reservasi `pending`, mengelola profil & sandi, Logout |
| **Worker / Staf Hotel (`worker`)** | Mengakses Dashboard Worker (`/worker`), memproses Check-In (`/worker/arrivals`) & Check-Out (`/worker/departures`), memperbarui status operasional/kebersihan kamar (`/worker/rooms`), mengirim laporan kerusakan/inspeksi, dan tercatat di `worker_activity_logs` |
| **Admin (`admin`)** | Mengakses Dashboard Admin (`/admin`), CRUD tipe/unit kamar, fasilitas, galeri, memproses reservasi, memverifikasi pembayaran, mengelola Customer & Worker (`/admin/workers`), menindaklanjuti laporan masalah kamar, melihat/ekspor/cetak laporan, dan mengatur profil hotel |

### 3.4 Perancangan Use Case Diagram
Rancangan lengkap *Use Case Diagram* dengan 3 aktor (*Pengunjung Publik*, *Customer*, *Admin*) terdokumentasi pada **Gambar 3.1** di `docs/diagrams.md` Bagian A.

### 3.5 Perancangan Activity Diagram
Lima *Activity Diagram* utama (Login, Pencarian Kamar, Reservasi Kamar dengan `FOR UPDATE`, Pembayaran Simulasi, dan Pengelolaan Reservasi Admin) terdokumentasi pada **Gambar 3.2** di `docs/diagrams.md` Bagian B.

### 3.6 Perancangan Flowchart
Flowchart alur sistem *end-to-end* dari pengunjung membuka situs hingga pelaporan admin serta peta navigasi 29 halaman terdokumentasi pada **Gambar 3.3** di `docs/diagrams.md` Bagian C dan D.

### 3.7 Perancangan Database
Database diberi nama **`db_mozarela`** dengan charset `utf8mb4_unicode_ci` dan engine **InnoDB**.

**Tabel 3.3 — Struktur 10 Tabel Database `db_mozarela`**

| No. | Nama Tabel | Primary Key | Foreign Key / Relasi | Fungsi Utama |
|---:|---|---|---|---|
| 1 | `users` | `id` | — (`email` UNIQUE) | Menyimpan akun admin & customer beserta `password_hash`, `role`, `account_status` |
| 2 | `room_types` | `id` | — (`slug` UNIQUE) | Master tipe kamar, kapasitas (`max_guests`), dan tarif dasar (`base_price`) |
| 3 | `rooms` | `id` | `room_type_id -> room_types.id` | Master unit fisik kamar (`room_number` UNIQUE, status `active/maintenance/inactive`) |
| 4 | `room_images` | `id` | `room_type_id -> room_types.id`, `uploaded_by -> users.id` | Galeri foto per tipe kamar (`image_path`, `is_primary`, `sort_order`) |
| 5 | `amenities` | `id` | — (`name` UNIQUE) | Master fasilitas di dalam kamar (Wi-Fi, AC, TV, dll.) |
| 6 | `room_type_amenities` | `(room_type_id, amenity_id)` | FK ke `room_types.id` & `amenities.id` | Tabel relasi *many-to-many* tipe kamar dengan amenities |
| 7 | `hotel_facilities` | `id` | — | Fasilitas umum hotel (`name`, `description`, `image_path`, `status`) |
| 8 | `reservations` | `id` | `user_id -> users.id`, `room_id -> rooms.id` | Transaksi reservasi (`booking_code` UNIQUE, snapshot harga, status, `expires_at`) |
| 9 | `payments` | `id` | `reservation_id -> reservations.id`, `verified_by -> users.id` | Percobaan pembayaran simulasi (`payment_method`, `payment_status`, `reference_code` UNIQUE) |
| 10 | `hotel_settings` | `id` (singleton=1) | `updated_by -> users.id` | Profil hotel, alamat, kontak, jam check-in/out, dan kebijakan pembatalan |
| 11 | `worker_activity_logs` | `id` | `user_id -> users.id` | Audit log tindakan operasional Worker & Admin (check-in, check-out, status kamar, laporan) |
| 12 | `room_issue_reports` | `id` | `room_id -> rooms.id`, `reported_by` & `resolved_by -> users.id` | Laporan masalah kebersihan/kerusakan kamar dari Worker dan tindak lanjut Admin |

### 3.8 Perancangan ERD
Diagram ERD 10 tabel aktual beserta atribut kunci dan kardinalitas terdokumentasi pada **Gambar 3.4** di `docs/diagrams.md` Bagian E.

### 3.9 Perancangan Antarmuka Website
Antarmuka menerapkan konsep **Modern Boutique Hotel** dengan palet warna **Earthy** (`assets/css/tokens.css`): Warm Ivory (`#FAF7F2`), Sand Beige (`#F1EAE0`), Earth Brown (`#7C583B`), Deep Olive (`#2F3E34`), dan Charcoal (`#23211E`), dipadukan tipografi `Lora` (heading editorial) dan `DM Sans` (antarmuka) serta desain berorientasi fotografi (12 foto lokal unik).

---

## BAB IV — IMPLEMENTASI DAN PENGUJIAN

### 4.1 Persiapan Perangkat Lunak
Aplikasi dijalankan di direktori `d:\aplikasi\xampp\htdocs\mozarela\` menggunakan XAMPP Apache dan MariaDB 10.11.16 (`PHP 8.5.12`), diakses melalui `http://localhost/mozarela/`. Bootstrap 5.3.3 dan Bootstrap Icons 1.11.3 disimpan lokal di `assets/vendor/`.

### 4.2 Implementasi HTML
Seluruh 29 tampilan memakai elemen HTML5 semantik (`<nav>`, `<main id="main-content">`, `<article>`, `<section>`, `<aside>`, `<footer>`), atribut `lang="id"`, *skip-link* aksesibilitas, label form terasosiasi (`for`/`id`), `alt` deskriptif, serta *structured data* JSON-LD Schema.org (`Hotel`, `HotelRoom`, `BreadcrumbList`, `FAQPage`).

### 4.3 Implementasi CSS dan JavaScript
- **CSS:** `assets/css/tokens.css` (design tokens Earthy), `assets/css/app.css` (layout hero full-bleed, galeri editorial masonry, thumbnail interaktif, sidebar Deep Olive, responsivitas `375px`–`1366px`, `:focus-visible`, dan `prefers-reduced-motion`), serta `assets/css/print.css` untuk kebutuhan cetak laporan & konfirmasi.
- **JavaScript:** `assets/js/app.js` mengelola sinkronisasi tanggal check-in/check-out, estimasi biaya, *loading state* tombol submit, modal konfirmasi Bootstrap 5 (`#mrConfirmModal`), tombol lihat/sembunyikan sandi, *thumbnail switcher* detail kamar, dan *lightbox* galeri foto.

### 4.4 Implementasi PHP
Arsitektur modular PHP 8 Native meliputi:
- `index.php` & `.htaccess`: Front controller URL bersih untuk 29 rute + `/sitemap.xml`.
- `src/Database.php`: Koneksi PDO singleton (`ATTR_EMULATE_PREPARES => false`).
- `src/Helpers/`: `auth.php` (session regeneration, CSRF HTTP 403, RBAC), `view.php` (`e()` XSS escaping, format rupiah/tanggal, badge status), `upload.php` (validasi MIME `finfo` + `getimagesize` + nama file acak), `seo.php` (JSON-LD & canonical).
- `src/Services/`: `AvailabilityService.php` (*lazy expiration* & overlap check), `BookingService.php` (transaksi + `SELECT ... FOR UPDATE` + *price snapshot*), `PaymentService.php`, dan `ReportService.php`.
- `src/Controllers/`: `PublicController.php`, `CustomerController.php`, dan `AdminController.php`.

### 4.5 Implementasi Database MySQL
Skema `database/schema.sql` dan data media contoh `database/seed_media.sql` telah diimpor ke `db_mozarela` pada MariaDB 10.11.16 (InnoDB). Penghapusan data master yang sudah direferensikan oleh unit atau transaksi menggunakan mekanisme arsip (`status = 'inactive'`) untuk menjaga integritas riwayat transaksi.

### 4.6 Hasil Implementasi Antarmuka
Tangkapan layar aktual hasil implementasi tersedia pada direktori `docs/screenshots/`:
1. `01_home_desktop_1366.png` — Beranda publik (Hero fotografis + bilah pencarian ketersediaan).
2. `02_rooms_catalog_1366.png` — Katalog kamar komparatif dengan filter & ketersediaan.
3. `03_room_detail_1366.png` — Detail kamar dengan galeri thumbnail interaktif & panel booking.
4. `04_facilities_1366.png` — Halaman fasilitas hotel dengan layout *alternating* & foto unik.
5. `05_login_1366.png` — Halaman login split-layout dengan tombol lihat sandi.
6. `06_home_mobile_375.png` & `07_rooms_tablet_768.png` — Verifikasi tampilan responsif mobile 375px & tablet 768px.
7. `08_print_preview_room_detail.pdf` — Bukti cetak menggunakan `print.css`.

### 4.7 Pengujian Black Box Testing
Pengujian Black Box dilakukan ulang pasca-redesign pada **2026-12-09** terhadap 54 skenario (`BB-001` s/d `BB-054`) yang terdokumentasi lengkap pada `docs/black-box-test-cases.md`.

### 4.8 Hasil Pengujian Sistem

**Tabel 4.1 — Ringkasan Hasil Pengujian Black Box (2026-12-09)**

| Kelompok Pengujian | Jumlah Skenario | PASS | FAIL | PENDING |
|---|---:|---:|---:|---:|
| Autentikasi, Otorisasi, Ownership & Profil (BB-001 s/d BB-012) | 12 | 12 | 0 | 0 |
| CRUD Master Kamar, Fasilitas & Upload Galeri (BB-013 s/d BB-022) | 10 | 10 | 0 | 0 |
| Pencarian, Reservasi, Konkurensi & State Machine (BB-023 s/d BB-038) | 16 | 16 | 0 | 0 |
| Pembayaran Simulasi & Verifikasi Admin (BB-039 s/d BB-043) | 5 | 5 | 0 | 0 |
| Laporan, Ekspor CSV & Print Stylesheet (BB-044 s/d BB-047) | 4 | 4 | 0 | 0 |
| Keamanan CSRF, XSS & SQL Injection (BB-048 s/d BB-050) | 3 | 3 | 0 | 0 |
| Responsivitas & Interaksi UI (BB-051 s/d BB-054) | 4 | 2 | 0 | 2 |
| **Total** | **54** | **52** | **0** | **2** |

### 4.9 Pembahasan
Seluruh 52 skenario fungsional, keamanan, konkurensi (`BB-031` uji 2 proses paralel pada unit 301 menghasilkan tepat 1 reservasi sukses dan 0 *double booking*), cetak PDF (`BB-047`), dan responsivitas (`BB-051`, `BB-052`) dinyatakan **PASS** dengan 0 error PHP lint. Dua skenario (`BB-053` dan `BB-054`) tetap dicatat **PENDING** secara jujur menunggu klik interaktif manual penuh oleh penguji pada browser aktif.

---

## BAB V — PENUTUP

### 5.1 Kesimpulan
1. Sistem Informasi Pemesanan Hotel MozaRela berhasil dirancang, diimplementasikan, dan di-redesign dengan konsep *Modern Boutique Hotel (Earthy Palette)* menggunakan PHP 8 Native (PDO), MariaDB 10.11.16 InnoDB, HTML5, CSS3, JavaScript, dan Bootstrap 5 lokal.
2. Seluruh 29 halaman dan 10 fitur minimum UAS berjalan terintegrasi tanpa merusak backend maupun skema 10 tabel database.
3. Pengujian Black Box pasca-redesign mencatat **52 PASS, 0 FAIL, dan 2 PENDING** dengan bukti tangkapan layar aktual.

### 5.2 Saran
1. Melengkapi pengujian klik manual interaktif (`BB-053` dan `BB-054`) serta mengganti data/foto demonstrasi dengan data resmi properti melalui menu Pengaturan Hotel dan Galeri Foto sebelum penggunaan produksi.
2. Menambahkan notifikasi email konfirmasi otomatis apabila di masa depan sistem di-deploy ke server produksi dengan konfigurasi SMTP dan HTTPS.

---

## DAFTAR PUSTAKA

1. Bootstrap Team. *Bootstrap 5.3 Documentation*. Diakses 2026 dari https://getbootstrap.com/docs/5.3/
2. MariaDB Foundation. *MariaDB Server Documentation — InnoDB & Locking Reads*. Diakses 2026 dari https://mariadb.com/kb/en/documentation/
3. MDN Web Docs. *HTML, CSS, and JavaScript Web Technology Reference*. Diakses 2026 dari https://developer.mozilla.org/
4. MySQL Documentation Team. *MySQL Reference Manual — InnoDB Storage Engine*. Diakses 2026 dari https://dev.mysql.com/doc/
5. PHP Documentation Group. *PHP Manual — PDO, Sessions, and Password Hashing*. Diakses 2026 dari https://www.php.net/manual/en/

---

## LAMPIRAN

1. **Lampiran Source Code:** Seluruh file proyek PHP, CSS, JS, dan View pada repositori `mozarela/` (lihat `index.php`, `src/`, `views/`, `assets/`).
2. **Lampiran Database:** `database/schema.sql` dan `database/seed_media.sql`.
3. **Lampiran Diagram Sistem:** `docs/diagrams.md` dan `docs/use-case.puml`.
4. **Lampiran Bukti Screenshot & Cetak:** `docs/screenshots/01_home_desktop_1366.png` s/d `08_print_preview_room_detail.pdf`.
