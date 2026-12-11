# Test Scope — Inventarisasi Halaman, Fitur & Cakupan Pengujian

## 1. Inventarisasi 29 Halaman Aplikasi
- **Publik (8 Halaman):** `/` (Beranda), `/rooms` (Katalog), `/rooms/{slug}` (Detail Kamar), `/facilities` (Fasilitas), `/about` (Tentang), `/contact` (Kontak), `/login` (Masuk), `/register` (Registrasi), ditambah `/robots.txt` dan `/sitemap.xml`.
- **Pelanggan / Customer (9 Halaman):** `/customer`, `/customer/search`, `/customer/book`, `/customer/booking/{code}/confirmation`, `/customer/booking/{code}/payment`, `/customer/payments/{id}`, `/customer/reservations`, `/customer/reservations/{id}`, `/customer/profile`.
- **Administrator (12 Halaman):** `/admin`, `/admin/room-types`, `/admin/rooms`, `/admin/amenities`, `/admin/gallery`, `/admin/reservations`, `/admin/reservations/{id}`, `/admin/payments`, `/admin/customers`, `/admin/users`, `/admin/reports`, `/admin/settings`.

## 2. Inventarisasi Elemen Interaktif & Backend Terlibat
- **Navigasi & Layout:** Navbar publik responsif + tombol *Reservasi*, sidebar Deep Olive (desktop) & Offcanvas (mobile), dropdown notifikasi DB nyata, dropdown profil + form `POST /logout` + CSRF.
- **Formulir & Validasi:** Pencarian tanggal/kapasitas/harga, Login (email preserved + ikon mata), Registrasi, Booking kamar, Pembayaran simulasi, Pembatalan pending, Profil/Ubah sandi, CRUD Tipe Kamar, Unit Kamar, Amenities/Fasilitas (+ upload foto), Galeri Foto, Pemrosesan Status Reservasi, Verifikasi/Tolak/Refund Pembayaran, Manajemen User, Filter Laporan + Ekspor CSV + Cetak, Pengaturan Hotel.
- **Komponen JS (`assets/js/app.js`):** Sinkronisasi tanggal check-in/out, pratinjau tarif, *loading state* submit, Modal Konfirmasi Bootstrap 5 (`#mrConfirmModal`), toggle sandi, *thumbnail switcher* detail kamar, dan Lightbox galeri (`#mrLightboxModal`).
- **Database (`db_mozarela`, 10 Tabel InnoDB):** `users`, `room_types`, `rooms`, `room_images`, `amenities`, `room_type_amenities`, `hotel_facilities`, `reservations`, `payments`, `hotel_settings`.

## 3. Di Luar Cakupan (*Out of Scope*)
- Integrasi *payment gateway* bank/kartu sungguhan (sesuai spesifikasi UAS, pembayaran bersifat simulasi).
- Pengujian pada browser Mozilla Firefox (tidak terpasang di mesin pengujian -> dicatat `BLOCKED`).
