# Perancangan Sistem & Diagram — MozaRela

Seluruh diagram di bawah ini disusun berdasarkan implementasi aktual source code PHP 8 Native (`index.php`, `src/Controllers/`, `src/Services/`) dan skema database `db_mozarela` (`database/schema.sql`, **12 tabel InnoDB** pada MariaDB 10.11.16) dengan **4 role pengguna** (`guest`, `customer`, `worker`, `admin`) dan **35 halaman/rute UI**.

---

## A. Use Case Diagram

```mermaid
flowchart LR
  Guest["Pengunjung (guest)"]
  Customer["Customer / Pelanggan (customer)"]
  Worker["Worker / Staf Hotel (worker)"]
  Admin["Admin (admin)"]

  Guest --> UC1["Lihat Beranda, Katalog, Detail, Fasilitas & Kontak"]
  Guest --> UC2["Cek Ketersediaan Tanggal & Kapasitas"]
  Guest --> UC4["Registrasi Customer & Login"]

  Customer --> UC2
  Customer --> UC5["Buat Reservasi Tipe Kamar"]
  Customer --> UC6["Kirim Pembayaran Simulasi"]
  Customer --> UC7["Lihat Riwayat & Batalkan Pending"]
  Customer --> UC8["Kelola Profil & Ubah Password"]
  Customer --> UC9["Logout (POST)"]

  Worker --> UC16["Lihat Dashboard Worker & Jadwal Hari Ini"]
  Worker --> UC17["Proses Check-In & Check-Out Tamu"]
  Worker --> UC18["Perbarui Status Operasional / Kebersihan Kamar"]
  Worker --> UC19["Buat Laporan Kerusakan / Inspeksi Kamar"]
  Worker --> UC9

  Admin --> UC10["Lihat Dashboard KPI & Statistik"]
  Admin --> UC11["CRUD Tipe Kamar, Unit, Fasilitas & Galeri"]
  Admin --> UC12["Proses Reservasi & Verifikasi Pembayaran"]
  Admin --> UC14["Kelola Customer, Worker, User & Laporan Masalah"]
  Admin --> UC15["Lihat Laporan Keuangan, Ekspor CSV & Pengaturan Hotel"]
  Admin --> UC9
```

---

## B. Activity Diagram (5 Alur Utama)

### B.1 Activity Diagram — Login
```mermaid
flowchart TD
  S([Mulai]) --> A["Buka Halaman /login"]
  A --> B["Input Email & Kata Sandi + Submit POST + CSRF"]
  B --> C{"Token CSRF Valid?"}
  C -->|Tidak| E1["HTTP 403 Token Tidak Valid"] --> Z([Selesai])
  C -->|Ya| D{"Email Ada & Password Cocok?"}
  D -->|Tidak| E2["Tampilkan Pesan Error & Pertahankan Email"] --> A
  D -->|Ya| F{"account_status == active?"}
  F -->|Tidak| E3["Tolak Login: Akun Nonaktif"] --> A
  F -->|Ya| G["session_regenerate_id(true) & Update last_login_at"]
  G --> H{"Role Pengguna?"}
  H -->|admin| I["Redirect /admin"] --> Z
  H -->|worker| W["Redirect /worker"] --> Z
  H -->|customer| J["Redirect /customer"] --> Z
```

### B.2 Activity Diagram — Pencarian Kamar
```mermaid
flowchart TD
  S([Mulai]) --> A["Input Check-In, Check-Out, Tamu, Maks. Harga, Kata Kunci"]
  A --> B["Kirim GET /rooms atau /customer/search"]
  B --> C["Validasi Tanggal (check_in >= hari ini, check_out > check_in)"]
  C -->|Tidak Valid| D["Tampilkan Pesan Validasi Tanggal"] --> Z([Selesai])
  C -->|Valid| E["Jalankan Lazy Expiration Pending (expires_at < NOW())"]
  E --> F["Hitung Unit Aktif Tanpa Overlap per Tipe Kamar"]
  F --> G["Tampilkan Daftar Tipe Kamar & Jumlah Unit Tersedia"] --> Z
```

### B.3 Activity Diagram — Reservasi Kamar
```mermaid
flowchart TD
  S([Mulai]) --> A["Customer Pilih Tipe Kamar & Tanggal (/customer/book)"]
  A --> B["Submit POST + CSRF"]
  B --> C["Validasi Tanggal, Kapasitas Tamu & Tipe Kamar Aktif"]
  C -->|Gagal| D["Kembali ke Form dengan Pesan Error"] --> Z([Selesai])
  C -->|Lolos| E["BEGIN TRANSACTION + Lazy Expiration"]
  E --> F["SELECT rooms aktif ORDER BY room_number FOR UPDATE"]
  F --> G["Cek Overlap Reservasi Aktif FOR UPDATE"]
  G -->|Tidak Ada Unit Kosong| H["ROLLBACK + Pesan Kamar Penuh"] --> Z
  G -->|Unit Ditemukan| I["Hitung Total Harga di Server (malam x base_price)"]
  I --> J["Generate Booking Code Unik & INSERT pending (expires_at +30m)"]
  J --> K["COMMIT + Redirect /customer/booking/{code}/confirmation"] --> Z
```

### B.4 Activity Diagram — Pembayaran Simulasi
```mermaid
flowchart TD
  S([Mulai]) --> A["Customer Buka /customer/booking/{code}/payment"]
  A --> B["Cek Ownership (user_id == session) & Status Reservasi"]
  B --> C["Pilih Metode (Transfer Simulasi / Tunai di Hotel) & Catatan"]
  C --> D["Submit POST + CSRF"]
  D --> E["Server Set Nominal = reservation.total_price & Kode Referensi Unik"]
  E --> F["INSERT payments (status = pending_verification)"]
  F --> G["Redirect /customer/payments/{id}"] --> Z([Selesai])
```

### B.5 Activity Diagram — Pengelolaan Reservasi oleh Admin
```mermaid
flowchart TD
  S([Mulai]) --> A["Admin Buka /admin/reservations/{id}"]
  A --> B["Tinjau Data Tamu, Unit Teralokasi, Harga Snapshot & Pembayaran"]
  B --> C{"Status Saat Ini?"}
  C -->|pending| D["Confirm -> confirmed ATAU Reject (+ alasan) -> rejected"]
  C -->|confirmed| E["Check-In -> checked_in ATAU Cancel (+ alasan) -> cancelled"]
  C -->|checked_in| F["Check-Out -> checked_out"]
  C -->|Status Akhir| G["Tidak Dapat Diubah (Read-Only)"]
  D --> H["Validasi State Machine & UPDATE reservations"]
  E --> H
  F --> H
  H --> I["Tampilkan Flash Sukses"] --> Z([Selesai])
  G --> Z
```

---

## C. Flowchart Sistem Keseluruhan

```mermaid
flowchart TD
  Start([Pengunjung Buka /mozarela/]) --> Browse["Jelajahi Beranda, Katalog Kamar, Fasilitas, Galeri"]
  Browse --> Search["Cari Ketersediaan (Check-In, Check-Out, Tamu)"]
  Search --> Detail["Lihat Detail Kamar (/rooms/{slug})"]
  Detail --> Auth{"Sudah Login Customer?"}
  Auth -->|Belum| Login["Login (/login) atau Registrasi (/register)"] --> Book
  Auth -->|Sudah| Book["Buat Reservasi (/customer/book)"]
  Book --> Confirm["Terima Kode Booking (/customer/booking/{code}/confirmation)"]
  Confirm --> Pay["Kirim Pembayaran Simulasi (/payment)"]
  Pay --> AdminProc["Admin Verifikasi Bayar & Konfirmasi Reservasi (/admin)"]
  AdminProc --> Stay["Check-In -> Menginap -> Check-Out"]
  Stay --> Report["Rekap Laporan & Ekspor CSV/Cetak (/admin/reports)"]
  Report --> End([Selesai])
```

---

## D. Struktur Navigasi (35 Halaman — 4 Role)

```mermaid
flowchart TD
  Root["MozaRela (/mozarela/)"]
  Root --> Pub["Publik / Guest (8 Halaman)"]
  Root --> Cust["Customer (9 Halaman — Auth Customer)"]
  Root --> Wk["Worker / Staf Hotel (5 Halaman — Auth Worker)"]
  Root --> Adm["Admin (13 Halaman — Auth Admin)"]

  Pub --> P1["/ (Beranda)"]
  Pub --> P2["/rooms & /rooms/{slug}"]
  Pub --> P3["/facilities, /about, /contact"]
  Pub --> P4["/login & /register"]

  Cust --> C1["/customer (Dashboard)"]
  Cust --> C2["/customer/search & /customer/book"]
  Cust --> C3["/customer/booking/{code}/confirmation & /payment"]
  Cust --> C4["/customer/payments/{id}"]
  Cust --> C5["/customer/reservations & /customer/reservations/{id}"]
  Cust --> C6["/customer/profile"]

  Wk --> W1["/worker (Dashboard Operasional)"]
  Wk --> W2["/worker/arrivals (Check-In)"]
  Wk --> W3["/worker/departures (Check-Out)"]
  Wk --> W4["/worker/rooms (Status Kebersihan & Lapor Masalah)"]
  Wk --> W5["/worker/profile (Profil Staf)"]

  Adm --> A1["/admin (Dashboard & Aksi Cepat)"]
  Adm --> A2["/admin/room-types, /admin/rooms, /admin/amenities, /admin/gallery"]
  Adm --> A3["/admin/reservations & /admin/reservations/{id}"]
  Adm --> A4["/admin/payments"]
  Adm --> A5["/admin/customers, /admin/workers & /admin/users"]
  Adm --> A6["/admin/reports & /admin/settings"]
```

---

## E. Entity Relationship Diagram (ERD — 12 Tabel Aktual `db_mozarela`)

```mermaid
erDiagram
  users {
    BIGINT id PK
    VARCHAR full_name
    VARCHAR email UK
    VARCHAR phone
    VARCHAR password_hash
    ENUM role
    ENUM account_status
    DATETIME last_login_at
  }
  room_types {
    BIGINT id PK
    VARCHAR slug UK
    VARCHAR name
    TEXT description
    TINYINT max_guests
    DECIMAL base_price
    ENUM status
  }
  rooms {
    BIGINT id PK
    VARCHAR room_number UK
    BIGINT room_type_id FK
    VARCHAR floor_label
    ENUM status
    ENUM operational_status
    VARCHAR notes
  }
  room_images {
    BIGINT id PK
    BIGINT room_type_id FK
    VARCHAR image_path
    VARCHAR alt_text
    SMALLINT sort_order
    TINYINT is_primary
    BIGINT uploaded_by FK
  }
  amenities {
    BIGINT id PK
    VARCHAR name UK
    VARCHAR icon_key
    VARCHAR description
  }
  room_type_amenities {
    BIGINT room_type_id PK,FK
    BIGINT amenity_id PK,FK
  }
  hotel_facilities {
    BIGINT id PK
    VARCHAR name
    VARCHAR description
    VARCHAR icon_key
    VARCHAR image_path
    SMALLINT display_order
    ENUM status
  }
  reservations {
    BIGINT id PK
    VARCHAR booking_code UK
    BIGINT user_id FK
    BIGINT room_id FK
    DATE check_in
    DATE check_out
    TINYINT guest_count
    DECIMAL price_per_night
    DECIMAL total_price
    ENUM status
    DATETIME expires_at
  }
  payments {
    BIGINT id PK
    BIGINT reservation_id FK
    ENUM payment_method
    DECIMAL amount
    ENUM payment_status
    VARCHAR reference_code UK
    BIGINT verified_by FK
    DATETIME verified_at
  }
  hotel_settings {
    TINYINT id PK
    VARCHAR hotel_name
    VARCHAR tagline
    TEXT description
    VARCHAR address
    VARCHAR phone
    VARCHAR email
    TIME check_in_time
    TIME check_out_time
    BIGINT updated_by FK
  }
  worker_activity_logs {
    BIGINT id PK
    BIGINT user_id FK
    VARCHAR action_type
    VARCHAR entity_type
    BIGINT entity_id
    TEXT description
    DATETIME created_at
  }
  room_issue_reports {
    BIGINT id PK
    BIGINT room_id FK
    BIGINT reported_by FK
    ENUM issue_type
    TEXT description
    ENUM status
    BIGINT resolved_by FK
    TEXT admin_note
  }

  users ||--o{ reservations : "membuat"
  users ||--o{ payments : "memverifikasi"
  users ||--o{ room_images : "mengunggah"
  users ||--o{ hotel_settings : "memperbarui"
  room_types ||--o{ rooms : "memiliki_unit"
  room_types ||--o{ room_images : "memiliki_foto"
  room_types ||--o{ room_type_amenities : "memiliki"
  amenities ||--o{ room_type_amenities : "terhubung_ke"
  rooms ||--o{ reservations : "dialokasikan_pada"
  rooms ||--o{ room_issue_reports : "dilaporkan_pada"
  users ||--o{ room_issue_reports : "melaporkan_atau_menyelesaikan"
  users ||--o{ worker_activity_logs : "mencatat_aktivitas"
  reservations ||--o{ payments : "memiliki_percobaan"
```

---

## F. Rancangan UI/UX (Modern Boutique Hotel — Earthy Palette)

- **Palet Warna (`assets/css/tokens.css`):** Warm Ivory (`#FAF7F2`), Sand Beige (`#F1EAE0`), Soft Sand (`#DFD4C3`), Earth Brown (`#7C583B` / `#63442C`), Deep Olive (`#2F3E34` / `#435749`), Charcoal (`#23211E`).
- **Tipografi:** Heading editorial (`Lora`, fallback `Georgia, serif`) dan antarmuka (`DM Sans`, fallback `'Segoe UI', system-ui, sans-serif`).
- **Layout Publik (`views/layouts/public.php`):** Navbar responsif dengan CTA *Reservasi*, skip-link aksesibilitas, hero fotografis full-bleed, bilah pencarian ketersediaan, galeri foto editorial dengan modal lightbox, katalog kamar komparatif, detail kamar dengan thumbnail interaktif, halaman fasilitas berselang-seling, serta footer informatif.
- **Layout Dashboard (`views/layouts/dashboard.php`):** Sidebar Deep Olive (desktop) & offcanvas (mobile), topbar dengan notifikasi berbasis query nyata, panel aksi cepat petugas, tabel responsif, dan modal konfirmasi Bootstrap 5 (`#mrConfirmModal`) untuk aksi destruktif.
