# MozaRela — Sistem Informasi Pemesanan Hotel Berbasis Web

**Judul Proyek UAS:** Rancang Bangun Sistem Informasi Pemesanan Hotel MozaRela Berbasis Web Menggunakan PHP dan MySQL.

Aplikasi web pemesanan dan manajemen hotel properti tunggal (*single property*) dengan desain **Modern Boutique Hotel (Earthy Palette)** menggunakan **HTML5, CSS3, JavaScript, PHP 8 Native (PDO), MariaDB/MySQL (InnoDB), dan Bootstrap 5.3.3 + Bootstrap Icons lokal** (dapat berjalan sepenuhnya offline di XAMPP).

---

## 1. Persyaratan Software
- **OS:** Windows / macOS / Linux
- **Web Server & PHP:** XAMPP dengan Apache (`mod_rewrite` aktif) dan PHP 8.x (diuji pada PHP 8.5.12)
- **Database:** MySQL 8.x atau MariaDB 10.x dengan engine **InnoDB** (diuji pada MariaDB 10.11.16)
- **Editor:** Visual Studio Code
- **Browser:** Google Chrome / Microsoft Edge / Firefox modern

## 2. Instalasi XAMPP
1. Unduh dan pasang XAMPP dari situs resmi Apache Friends.
2. Buka **XAMPP Control Panel** untuk memastikan Apache dan MySQL terpasang dengan benar.

## 3. Penempatan Folder dalam `htdocs`
Ekstrak atau salin folder proyek `mozarela` ke dalam direktori `htdocs` XAMPP:
```
d:\aplikasi\xampp\htdocs\mozarela\
```

## 4. Menyalakan Apache dan MySQL/MariaDB
Buka **XAMPP Control Panel**, lalu klik **Start** pada layanan **Apache** dan **MySQL**.

## 5. Import Database `database/schema.sql`
- **Via phpMyAdmin:** Buka `http://localhost/phpmyadmin/`, klik tab **Import**, pilih `database/schema.sql`, lalu klik **Go**.
- **Via CLI (PowerShell):**
  ```powershell
  cmd /c "d:\aplikasi\xampp\mysql\bin\mysql.exe -u root < d:\aplikasi\xampp\htdocs\mozarela\database\schema.sql"
  ```
- *(Opsional — untuk langsung mengisi contoh foto kamar, 6 fasilitas bergambar, dan identitas contoh hotel):*
  ```powershell
  cmd /c "d:\aplikasi\xampp\mysql\bin\mysql.exe -u root < d:\aplikasi\xampp\htdocs\mozarela\database\seed_media.sql"
  ```

## 6. Menyalin `config/database.example.php`
Salin `config/database.example.php` menjadi `config/database.php`:
```powershell
Copy-Item config\database.example.php config\database.php
```

## 7. Mengatur Kredensial Lokal
Buka `config/database.php` dan sesuaikan `host`, `port`, `dbname` (`db_mozarela`), `username` (`root`), serta `password` sesuai konfigurasi XAMPP Anda. File `config/database.php` diabaikan oleh `.gitignore` agar kredensial lokal tidak ikut dibagikan.

## 8. Membuat Akun Admin Melalui CLI
Demi keamanan, **tidak ada password admin permanen** yang ditanam di source code. Buat akun admin melalui CLI:
```powershell
php d:\aplikasi\xampp\htdocs\mozarela\database\create_admin.php
```
Masukkan nama lengkap, email admin, dan kata sandi (minimal 8 karakter). Password otomatis disimpan sebagai hash menggunakan `password_hash()`.

## 9. Mengakses Homepage
Buka browser dan kunjungi:
- **Beranda Publik:** `http://localhost/mozarela/`
- **Katalog Kamar:** `http://localhost/mozarela/rooms`
- **Fasilitas Hotel:** `http://localhost/mozarela/facilities`
- **Tentang & Kontak:** `http://localhost/mozarela/about` & `http://localhost/mozarela/contact`

## 10. Login Admin
1. Buka `http://localhost/mozarela/login`.
2. Masuk menggunakan email dan kata sandi admin yang Anda buat pada Langkah 8.
3. Anda akan diarahkan otomatis ke `http://localhost/mozarela/admin`.

## 11. Mendaftar Sebagai Customer
1. Buka `http://localhost/mozarela/register`.
2. Isi nama lengkap, email, telepon (opsional), dan kata sandi (minimal 8 karakter).
3. Registrasi publik selalu menetapkan peran `customer` di server. Setelah mendaftar, masuk melalui `/login` untuk mengakses `http://localhost/mozarela/customer`.

## 12. Menjalankan Pengujian
- **Lint PHP (60 file):** `Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }`
- **Lint JavaScript:** `node --check assets/js/app.js`
- **Full System QA Automation (72 Skenario CLI — jalankan hanya di DB lokal/uji):**
  ```powershell
  php tests\full_system_qa.php --admin-email=<email_admin> --admin-pass=<password_admin>
  ```
- **Laporan QA & Black Box Testing (82 Skenario: 80 PASS, 0 FAIL, 1 BLOCKED Firefox, 1 NOT TESTED GUI):** Lihat [docs/testing/test-results.md](docs/testing/test-results.md) dan [docs/black-box-test-cases.md](docs/black-box-test-cases.md) beserta bukti tangkapan layar di `docs/screenshots/` & `docs/testing/screenshots/`.

## 13. Lokasi Dokumentasi & File Hasil UAS
- **Matriks Audit UAS:** `docs/AUDIT_MATRIX.md`
- **Diagram Sistem (Use Case, 5 Activity, Flowchart, Navigasi, ERD, UI/UX):** `docs/diagrams.md`
- **Makalah UAS (Markdown, PDF, & DOCX):**
  - `docs/MAKALAH_UAS_MOZARELA.md`
  - `docs/MAKALAH_UAS_MOZARELA.pdf`
  - `docs/MAKALAH_UAS_MOZARELA.docx`
- **Hasil Pengujian Black Box:** `docs/black-box-test-cases.md`
- **Screenshot Bukti Aplikasi & Responsivitas:** `docs/screenshots/`
- **Skema Database (12 Tabel InnoDB):** `database/schema.sql` & `database/seed_media.sql`
- **Dokumentasi Multi-Role (4 Role — 35 Halaman) & QA Lengkap:** `docs/multi-role-rbac.md` & `docs/testing/`

> **Catatan Data Demonstrasi:** Identitas hotel, deskripsi, dan foto yang disertakan merupakan aset demonstrasi yang dapat diganti kapan saja melalui menu **Admin → Pengaturan Hotel** (`/admin/settings`) dan **Admin → Galeri Foto** (`/admin/gallery`). Seluruh transaksi pembayaran pada aplikasi ini bersifat **simulasi**.
