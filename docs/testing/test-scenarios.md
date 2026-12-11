# Test Scenarios — Daftar Lengkap 63 Skenario Pengujian

| ID | Kategori | Skenario Pengujian | Metode |
|---|---|---|---|
| TC-001 s/d TC-010 | Public & SEO | Akses seluruh 8 halaman publik + `/robots.txt` + `/sitemap.xml` mengembalikan HTTP 200 bersih | Otomatis (`tests/full_system_qa.php`) |
| TC-011 | Routing | Rute tidak dikenal mengembalikan HTTP 404 | Otomatis |
| TC-012 | Security | Akses langsung `/config/`, `/src/`, `/database/`, `/views/` diblokir HTTP 403 (`.htaccess`) | Otomatis |
| TC-013 | Assets | Seluruh 19 aset lokal (Bootstrap, Icons, CSS, JS, 12 foto hotel) tersedia di disk | Otomatis |
| TC-014 s/d TC-017 | Search & Validation | Pencarian tanggal valid, check-in masa lalu, check-out <= check-in, tamu melebihi kapasitas | Otomatis |
| TC-018 s/d TC-028 | Auth, Register & Security | Redirect `/customer`, validasi registrasi invalid, registrasi valid + tolak `role=admin`, email duplikat, CSRF 403, salah sandi (email tersimpan), SQLi login, akun inactive, login customer, blokir `/admin` 403, update profil + XSS escape | Otomatis |
| TC-029 s/d TC-036 | Reservation & Concurrency | Booking + tolak manipulasi `total_price=1`, overlap ditolak, boundary `check_in==check_out` diizinkan, snapshot harga kebal perubahan master, lazy expiration membebaskan unit, kamar maintenance ditolak, IDOR booking 404, **konkurensi 2 proses paralel pada unit 301** | Otomatis |
| TC-037 s/d TC-044 | Payment & State Machine | Transfer simulasi, IDOR payment 404, customer blokir verifikasi 403, login admin, tolak bayar tanpa alasan gagal, verifikasi `paid` + blokir bayar ganda, state machine `pending->confirmed->checked_in->checked_out` & kunci status akhir, `cash_at_hotel` + batal pending customer | Otomatis |
| TC-045 s/d TC-053 | Admin CRUD, Upload, Report & DB | Tipe kamar negatif ditolak, unit unik & tolak duplikat, arsip tipe kamar berelasi (`inactive`), upload PNG valid, tolak `.php`, laporan revenue `paid` + CSV valid, proteksi self-deactivate admin, `POST /logout`, integritas 0 orphan DB | Otomatis |
| TC-054 s/d TC-059 | Responsive (6 Viewport) | Pemeriksaan layout pada `375px`, `430px`, `768px`, `1024px`, `1366px`, dan `1920px` | Headless Chrome |
| TC-060 | Browser Compat (Edge) | Verifikasi rendering & login di Microsoft Edge `158.0.4370.61` | Headless Edge |
| TC-061 | Browser Compat (Firefox) | Verifikasi di Mozilla Firefox | Manual / Lingkungan |
| TC-062 | Clean DB Import | Import `schema.sql` + `seed_media.sql` pada database bersih (`db_mozarela_qa_tmp`) | CLI MySQL |
| TC-063 | Interactive GUI Audit | Pengujian klik manual penuh seluruh ikon & transisi UI states di browser GUI | Manual GUI |
