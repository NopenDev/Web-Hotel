# Laporan Pengujian Black Box Testing — MozaRela (Pasca-Redesign)

- **Tanggal Eksekusi Ulang Terakhir:** 2026-12-11 (WIB)
- **Lingkungan Uji:** Windows, XAMPP Apache + PHP 8.5.12 + MariaDB 10.11.16 (InnoDB, `db_mozarela` — 12 tabel), Headless Chrome/Edge
- **URL Target:** `http://localhost/mozarela/`
- **Ringkasan Hasil Black Box Inti (54 Skenario):** **52 PASS**, **0 FAIL**, **2 PENDING** *(uji klik interaktif manual penuh di browser GUI & Firefox tidak terpasang)* — **Diperluas menjadi 82 Skenario Full System QA (80 PASS, 0 FAIL, 1 BLOCKED, 1 NOT TESTED)** termasuk 15 skenario Multi-Role/Worker dan 4 skenario remediasi audit di [docs/testing/test-results.md](testing/test-results.md).

| ID | Fitur | Skenario | Data Input | Hasil yang Diharapkan | Hasil Aktual | Status | Bukti Screenshot / Log |
|---|---|---|---|---|---|---|---|
| BB-001 | Login | Login akun valid | Email & password customer/admin valid | Login berhasil & diarahkan sesuai role | Customer -> `/customer`, Admin -> `/admin` | **PASS** | `05_login_1366.png` |
| BB-002 | Login | Password salah | Email valid, password salah | Pesan error jelas, email tetap tersimpan | Ditolak dengan pesan sandi tidak valid; email tetap terisi | **PASS** | Log QA 2026-12-09 |
| BB-003 | Login | Email tidak terdaftar | `tidakada@test.local` | Pesan umum tanpa bocor detail akun | Ditolak dengan pesan umum identik | **PASS** | Log QA 2026-12-09 |
| BB-004 | Login | Akun nonaktif | Akun `account_status='inactive'` | Login ditolak | Ditolak dengan pesan akun dinonaktifkan | **PASS** | Log QA 2026-12-09 |
| BB-005 | Logout | Keluar via POST | `POST /logout` + CSRF | Session hancur, akses `/customer` redirect `/login` | Redirect HTTP 302 ke `/login` | **PASS** | Log QA 2026-12-09 |
| BB-006 | Otorisasi | Customer akses `/admin` | Session customer -> `GET /admin` | HTTP 403 Akses Ditolak | HTTP 403 Akses Ditolak | **PASS** | Log QA 2026-12-09 |
| BB-007 | Otorisasi | Publik akses `/customer` | Tanpa session -> `GET /customer` | Redirect ke `/login` | HTTP 302 ke `/login` | **PASS** | Log QA 2026-12-09 |
| BB-008 | Registrasi | Data valid | Nama, email unik, password >=8 | Akun customer tersimpan di `users` | Akun tersimpan dengan `password_hash()` | **PASS** | Log QA 2026-12-09 |
| BB-009 | Registrasi | Email duplikat | Email yang sudah terdaftar | Validasi menolak duplikat | Pesan email sudah terdaftar | **PASS** | Log QA 2026-12-09 |
| BB-010 | Registrasi | Manipulasi `role=admin` | POST menyertakan `role=admin` | Role tetap `customer` | Tersimpan `role='customer'` | **PASS** | Log QA 2026-12-09 |
| BB-011 | Profil | Edit nama & telepon | Nama & telepon baru | Data profil diperbarui | Data tersimpan & tampil | **PASS** | Log QA 2026-12-09 |
| BB-012 | Ownership | Customer B buka booking A | `GET /customer/reservations/{id_A}` | Akses ditolak / 404 | HTTP 404 Tidak Ditemukan | **PASS** | Log QA 2026-12-09 |
| BB-013 | Tipe Kamar | Admin tambah tipe valid | `Junior Suite QA`, harga 1.5jt | Record tersimpan | Tersimpan di `room_types` | **PASS** | Log QA 2026-12-09 |
| BB-014 | Tipe Kamar | Harga negatif / tamu 0 | `max_guests=0, base_price=-100` | Ditolak validasi server | Pesan "Validasi gagal" | **PASS** | Log QA 2026-12-09 |
| BB-015 | Tipe Kamar | Edit tipe berelasi unit | Ubah nama & harga tipe kamar | Master berubah, relasi aman | Update berhasil tanpa error FK | **PASS** | Log QA 2026-12-09 |
| BB-016 | Tipe Kamar | Hapus tipe berelasi unit | `POST delete` pada tipe berunit | Diarsipkan (`inactive`), riwayat aman | `status='inactive'` (arsip aman) | **PASS** | Log QA 2026-12-09 |
| BB-017 | Unit Kamar | Tambah nomor unik | Unit `401` | Tersimpan di `rooms` | Unit `401` tersimpan | **PASS** | Log QA 2026-12-09 |
| BB-018 | Unit Kamar | Nomor kamar duplikat | Unit `401` kedua kali | Validasi unique menolak | Pesan nomor kamar sudah digunakan | **PASS** | Log QA 2026-12-09 |
| BB-019 | Unit Kamar | Status `maintenance` | Unit `301` -> `maintenance` | Tidak dapat dipesan | Reservasi ditolak server | **PASS** | Log QA 2026-12-09 |
| BB-020 | Fasilitas | Tambah amenity baru | `Balkon Pribadi QA` | Tersimpan di `amenities` | Amenity tersimpan | **PASS** | `04_facilities_1366.png` |
| BB-021 | Galeri | Upload PNG valid | File PNG 1x1 | Tersimpan dengan nama acak | Tersimpan `room_20261209_...png` | **PASS** | Log QA 2026-12-09 |
| BB-022 | Galeri | Upload file `.php` | `evil.php` | Upload ditolak | Pesan "Format file tidak didukung" | **PASS** | Log QA 2026-12-09 |
| BB-023 | Pencarian | Tanggal valid & tersedia | `+10d` s/d `+12d`, 2 tamu | Menampilkan kamar tersedia | Daftar tipe kamar & unit tampil | **PASS** | `02_rooms_catalog_1366.png` |
| BB-024 | Pencarian | Check-in masa lalu | `-2d` s/d `+10d` | Pencarian ditolak | Pesan check-in tidak boleh masa lalu | **PASS** | Log QA 2026-12-09 |
| BB-025 | Pencarian | Check-out <= check-in | `+12d` s/d `+10d` | Pencarian ditolak | Pesan check-out harus sesudah check-in | **PASS** | Log QA 2026-12-09 |
| BB-026 | Pencarian | Tamu melebihi kapasitas | `guests=10` | Tipe kapasitas kecil tidak muncul | State kosong tampil | **PASS** | Log QA 2026-12-09 |
| BB-027 | Reservasi | Booking periode tersedia | Family Suite, 2 malam | Kode booking unik tersimpan | `MZR-20261209-...` tersimpan | **PASS** | `03_room_detail_1366.png` |
| BB-028 | Reservasi | Overlap pending aktif | Tanggal sama pada unit 301 | Ditolak server | Pesan unit sudah terpesan | **PASS** | Log QA 2026-12-09 |
| BB-029 | Reservasi | Pending sudah expired | `expires_at < NOW()` | Lazy expiration -> unit bebas | Status jadi `expired`, unit tersedia (1) | **PASS** | Log QA 2026-12-09 |
| BB-030 | Reservasi | Boundary check-in==check-out | Tanggal batas tepat | Tidak dianggap overlap | Booking baru berhasil dibuat | **PASS** | Log QA 2026-12-09 |
| BB-031 | Konkurensi | 2 proses paralel 1 unit | 2 worker PHP serentak unit 301 | Maks. 1 berhasil (0 double booking) | Worker1=REJECTED, Worker2=OK | **PASS** | Log QA 2026-12-09 |
| BB-032 | Reservasi | Harga master diubah | Ubah `base_price` pasca booking | Snapshot harga lama tetap | `price_per_night` lama tidak berubah | **PASS** | Log QA 2026-12-09 |
| BB-033 | Reservasi | Manipulasi `total_price=1` | Kirim `total_price=1` dari POST | Server hitung ulang & abaikan input | Tersimpan Rp 3.700.000 (2×1.85jt) | **PASS** | Log QA 2026-12-09 |
| BB-034 | Reservasi | Customer batal `pending` | `POST cancel` pada booking sendiri | Status `cancelled` & unit bebas | Status `cancelled`, unit tersedia (1) | **PASS** | Log QA 2026-12-09 |
| BB-035 | Otorisasi | Customer coba `confirmed` | Customer POST `/admin/reservations/{id}/status` | Ditolak HTTP 403 | HTTP 403 Akses Ditolak | **PASS** | Log QA 2026-12-09 |
| BB-036 | Reservasi | Admin confirm `pending` | `pending -> confirmed` | Status `confirmed` | Transisi berhasil | **PASS** | Log QA 2026-12-09 |
| BB-037 | Check-In | Admin check-in | `confirmed -> checked_in` | Status `checked_in` | Transisi berhasil | **PASS** | Log QA 2026-12-09 |
| BB-038 | Check-Out | Admin check-out | `checked_in -> checked_out` | Status `checked_out` | Transisi berhasil | **PASS** | Log QA 2026-12-09 |
| BB-039 | Pembayaran | Buat payment attempt | `bank_transfer_simulated` | Nominal server & row tercatat | Payment tercatat nominal sesuai tagihan | **PASS** | Log QA 2026-12-09 |
| BB-040 | Pembayaran | Kirim kode referensi | `SIM-QA-...` | Status `pending_verification` | Status `pending_verification` | **PASS** | Log QA 2026-12-09 |
| BB-041 | Pembayaran | Admin verifikasi valid | Aksi `approve` | Status `paid`, `verified_by` & waktu | `paid`, verifier=1, timestamp tercatat | **PASS** | Log QA 2026-12-09 |
| BB-042 | Pembayaran | Admin tolak pembayaran | Aksi `reject` + alasan | Status `rejected` & `admin_note` | `rejected` dengan alasan tersimpan | **PASS** | Log QA 2026-12-09 |
| BB-043 | Otorisasi | Customer coba set `paid` | Customer POST `/admin/payments` | Ditolak HTTP 403 | HTTP 403 Akses Ditolak | **PASS** | Log QA 2026-12-09 |
| BB-044 | Laporan | Filter tanggal/status | Query `ReportService::getFilteredReport` | Ringkasan sesuai tabel | Ringkasan & baris sinkron | **PASS** | Log QA 2026-12-09 |
| BB-045 | Laporan | Perhitungan pendapatan | Hanya status `paid` dihitung | Sama dengan `SUM(paid)` DB | Rp 7.400.000 == `SUM(paid)` DB | **PASS** | Log QA 2026-12-09 |
| BB-046 | Laporan | Ekspor CSV | `GET /admin/reports?export=csv` | Unduh `text/csv` sesuai filter | HTTP 200 `text/csv` valid | **PASS** | Log QA 2026-12-09 |
| BB-047 | Cetak | Print stylesheet | Render `--print-to-pdf` | Konten cetak bersih tanpa navbar/tombol | PDF cetak berhasil dirender bersih | **PASS** | `08_print_preview_room_detail.pdf` |
| BB-048 | CSRF | POST tanpa/CSRF salah | `_csrf=invalid_token` | Ditolak HTTP 403 | HTTP 403 Token Tidak Valid | **PASS** | Log QA 2026-12-09 |
| BB-049 | XSS | Input `<script>alert(1)</script>` | Nama profil berisi tag script | Ditampilkan escaped | Dirender `&lt;script&gt;...` | **PASS** | Log QA 2026-12-09 |
| BB-050 | SQLi | `' OR 1=1 --` pada login | Payload SQLi pada email/password | Tidak bypass autentikasi | Tetap di `/login`, ditolak | **PASS** | Log QA 2026-12-09 |
| BB-051 | Responsif | Viewport mobile 375px | `375x812` pada `/` | Form & konten tersusun vertikal rapi | Grid galeri & form responsif (overflow diperbaiki di CSS) | **PASS** | `06_home_mobile_375.png` |
| BB-052 | Responsif | Viewport tablet 768px | `768x1024` pada `/rooms` | Grid 2 kolom & navbar adaptif | Grid 2 kolom rapi, filter nyaman dibaca | **PASS** | `07_rooms_tablet_768.png` |
| BB-053 | Interaksi | Klik seluruh action icon | Klik manual seluruh tombol/ikon | Semua ikon berfungsi sesuai katalog | Belum diuji klik interaktif manual penuh di browser | **PENDING** | Menunggu uji klik manual |
| BB-054 | UX States | Empty/loading/error/success | Verifikasi visual seluruh state | Semua state tampil sesuai respons | Belum diuji visual interaktif penuh di browser | **PENDING** | Menunggu uji visual manual |
