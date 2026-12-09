# MozaRela — Sistem Informasi Pemesanan Hotel

**Judul Proyek UAS:** Rancang Bangun Sistem Informasi Pemesanan Hotel MozaRela Berbasis Web Menggunakan PHP dan MySQL.

Aplikasi web pemesanan dan manajemen hotel properti tunggal (*single property*) menggunakan **HTML5, CSS3, JavaScript, PHP 8 Native (PDO), MySQL/MariaDB InnoDB, dan Bootstrap 5** (dengan aset Bootstrap & Bootstrap Icons lokal agar dapat berjalan tanpa ketergantungan internet).

---

## 1. Instalasi XAMPP

1. Unduh dan pasang **XAMPP** (PHP 8.x dan MySQL/MariaDB).
2. Letakkan folder proyek `mozarela` di dalam direktori `htdocs` XAMPP, misalnya:
   ```
   d:\aplikasi\xampp\htdocs\mozarela
   ```
3. Buka **XAMPP Control Panel**, lalu jalankan layanan **Apache** dan **MySQL**.
4. Pastikan modul `mod_rewrite` Apache aktif (aktif secara default pada XAMPP).

## 2. Import Database SQL (`db_mozarela`)

Anda dapat mengimpor skema database melalui **phpMyAdmin** atau **CLI MySQL**:

- **Melalui phpMyAdmin:**
  1. Buka `http://localhost/phpmyadmin/`.
  2. Klik tab **Import**, pilih file `database/schema.sql`, lalu klik **Go**.
- **Melalui Terminal/PowerShell:**
  ```powershell
  cmd /c "d:\aplikasi\xampp\mysql\bin\mysql.exe -u root < d:\aplikasi\xampp\htdocs\mozarela\database\schema.sql"
  ```

Skema ini akan otomatis membuat database `db_mozarela` beserta 10 tabel InnoDB (`users`, `room_types`, `rooms`, `room_images`, `amenities`, `room_type_amenities`, `hotel_facilities`, `reservations`, `payments`, `hotel_settings`) dan data awal (*seed*) tipe kamar, unit kamar, amenities, fasilitas hotel, serta pengaturan default.

## 3. Konfigurasi Database

1. Salin `config/database.example.php` menjadi `config/database.php`.
2. Sesuaikan kredensial MySQL lokal Anda (default XAMPP: `username = 'root'`, `password = ''`).
3. File `config/database.php` tercatat di `.gitignore` agar kredensial lokal tidak ikut dibagikan ke repositori.

## 4. Membuat Akun Administrator (Seed Admin CLI)

Demi keamanan, password administrator **tidak** ditanam secara permanen di kode sumber. Buat akun admin melalui CLI:

```powershell
php d:\aplikasi\xampp\htdocs\mozarela\database\create_admin.php
```

Script akan meminta nama lengkap, email, dan password (min. 8 karakter) lalu menyimpannya menggunakan `password_hash()`.

## 5. Menjalankan Aplikasi

1. Pastikan Apache dan MySQL XAMPP berjalan.
2. Buka browser dan kunjungi:
   - Situs Publik: `http://localhost/mozarela/`
   - Katalog Kamar: `http://localhost/mozarela/rooms`
   - Login: `http://localhost/mozarela/login`
   - Registrasi Pelanggan: `http://localhost/mozarela/register`
   - Dashboard Pelanggan: `http://localhost/mozarela/customer`
   - Dashboard Admin: `http://localhost/mozarela/admin`

## 6. Akun Demo yang Aman

- **Admin:** Dibuat melalui `php database/create_admin.php`. Pada pengujian lokal lingkungan ini telah dibuat akun `admin@mozarela.local` (ubah atau buat ulang dengan password pilihan Anda melalui CLI).
- **Pelanggan (Customer):** Daftar secara mandiri melalui halaman `http://localhost/mozarela/register`. Registrasi publik selalu menetapkan peran `customer` di server.

## 7. Pengujian (Black Box & Concurrency)

Hasil pengujian Black Box aktual (54 skenario, termasuk pengujian konkurensi *double booking* dengan `SELECT ... FOR UPDATE`, CSRF, XSS, SQLi, lazy expiration, dan price snapshot) terdokumentasi secara jujur di:
- `docs/black-box-test-cases.md`

## 8. Troubleshooting

- **Halaman selain `/` menampilkan 404:** Pastikan file `.htaccess` ada di root `mozarela/` dan konfigurasi Apache `AllowOverride All` aktif untuk direktori `htdocs`.
- **Gagal koneksi database:** Pastikan layanan MySQL XAMPP menyala dan kredensial di `config/database.php` sesuai.
- **Gagal unggah foto kamar:** Pastikan direktori `assets/img/uploads/` memiliki izin tulis, format file JPG/PNG/WEBP, dan ukuran maksimal 2 MB.
- **Informasi kontak di halaman Kontak kosong:** Ini adalah perilaku yang disengaja sesuai aturan proyek agar tidak menampilkan data hotel fiktif. Isi alamat, telepon, email, dan kebijakan melalui menu **Admin → Pengaturan Hotel**.
