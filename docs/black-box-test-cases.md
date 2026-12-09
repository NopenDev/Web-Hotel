# Black Box Test Cases — MozaRela (Hasil Pengujian Aktual)

- **Tanggal Eksekusi:** 2026-12-01 (WIB)
- **Lingkungan Uji:** Windows, XAMPP Apache + PHP 8.5.12 + MariaDB 10.11.16 (`db_mozarela`)
- **URL Target:** `http://localhost/mozarela/`
- **Ringkasan Hasil:** **49 PASS**, **0 FAIL**, **5 PENDING** (uji visual/responsif browser menunggu koneksi Chrome DevTools / inspeksi manual browser).

| ID | Modul | Skenario/Data uji | Expected result | Actual result | Status |
|---|---|---|---|---|---|
| BB-001 | Login | Email/password valid | Login berhasil dan role diarahkan benar | Login valid diarahkan ke `/customer` (dan admin ke `/admin`) | **PASS** |
| BB-002 | Login | Password salah | Pesan kredensial tidak valid; session tidak dibuat | Ditolak dengan pesan umum "Email atau kata sandi tidak valid." | **PASS** |
| BB-003 | Login | Email tidak terdaftar | Pesan umum tanpa membocorkan detail akun | Ditolak dengan pesan umum identik tanpa membocorkan keberadaan email | **PASS** |
| BB-004 | Login | Akun inactive | Login ditolak | Akun berstatus `inactive` ditolak dengan pesan akun dinonaktifkan | **PASS** |
| BB-005 | Logout | Klik logout | Session dihapus melalui POST; kembali ke halaman publik/login | `POST /logout` menghancurkan session; akses `/customer` kembali redirect 302 ke `/login` | **PASS** |
| BB-006 | Authorization | Customer akses `/admin` | HTTP 403/redirect aman; tidak ada data admin | Customer mengakses `/admin` mendapat HTTP 403 (Akses Ditolak) | **PASS** |
| BB-007 | Authorization | Public akses route customer | Diminta login | Akses `/customer` tanpa login mendapat HTTP 302 redirect ke `/login` | **PASS** |
| BB-008 | Register | Data valid | Akun customer dibuat | Akun customer tersimpan di tabel `users` dengan `password_hash()` | **PASS** |
| BB-009 | Register | Email duplikat | Validasi unique dan pesan sesuai | Pendaftaran ditolak dengan pesan email sudah terdaftar | **PASS** |
| BB-010 | Register | Request mencoba set role admin | Role tetap customer / request ditolak | Meski POST menyertakan `role=admin`, server menyimpan `role='customer'` | **PASS** |
| BB-011 | Profil | Customer edit nama/telepon | Data sendiri diperbarui | Profil customer berhasil diperbarui di database | **PASS** |
| BB-012 | Ownership | Customer A buka booking Customer B | Akses ditolak/tidak ditemukan | Customer B mengakses `/customer/reservations/{id}` milik A mendapat HTTP 404 | **PASS** |
| BB-013 | Room type | Admin tambah tipe kamar valid | Record tersimpan | Tipe kamar `Junior Suite QA` berhasil tersimpan di `room_types` | **PASS** |
| BB-014 | Room type | Harga negatif atau kapasitas 0 | Validasi menolak | Ditolak dengan pesan "Validasi gagal" | **PASS** |
| BB-015 | Room type | Edit tipe yang sudah punya unit | Data master berubah tanpa merusak relasi | Update nama/harga berhasil tanpa merusak FK unit kamar | **PASS** |
| BB-016 | Room type | Hapus tipe yang direferensikan | Ditolak/diarsipkan, riwayat aman | Tipe kamar yang punya unit diarsipkan (`status='inactive'`), bukan hard-delete | **PASS** |
| BB-017 | Rooms | Admin tambah nomor kamar unik | Kamar tersimpan | Unit kamar `401` tersimpan di tabel `rooms` | **PASS** |
| BB-018 | Rooms | Tambah nomor kamar duplikat | Validasi unique muncul | Penambahan nomor kamar `401` kedua ditolak dengan pesan sudah digunakan | **PASS** |
| BB-019 | Rooms | Status maintenance | Unit tidak tersedia untuk reservasi | Unit `301` berstatus `maintenance` gagal dipesan (ditolak server) | **PASS** |
| BB-020 | Amenities | Tambah fasilitas | Fasilitas tersimpan | Amenity baru berhasil tersimpan di tabel `amenities` | **PASS** |
| BB-021 | Gallery | Upload file gambar valid | Gambar tersimpan dengan nama aman dan tampil | File PNG valid tersimpan dengan nama acak `room_20261201_...png` | **PASS** |
| BB-022 | Gallery | Upload executable/ukuran berlebih | Upload ditolak | Upload file `.php` ditolak dengan pesan "Format file tidak didukung" | **PASS** |
| BB-023 | Search | Range tanggal valid dengan unit tersedia | Hasil sesuai inventory | Menampilkan daftar tipe kamar beserta jumlah unit tersedia | **PASS** |
| BB-024 | Search | Check-in masa lalu | Pencarian ditolak | Ditolak dengan pesan tanggal check-in tidak boleh di masa lalu | **PASS** |
| BB-025 | Search | Check-out <= check-in | Pencarian ditolak | Ditolak dengan pesan check-out harus sesudah check-in | **PASS** |
| BB-026 | Search | Tamu melebihi kapasitas tipe | Tipe kamar tidak ditawarkan | Pencarian 10 tamu tidak menawarkan tipe kamar berkapasitas 2–4 | **PASS** |
| BB-027 | Reservation | Booking periode tersedia | Booking code unik dan reservation tersimpan | Kode `MZR-20261201-...` tersimpan dengan alokasi unit otomatis | **PASS** |
| BB-028 | Reservation | Periode bertabrakan dengan pending aktif | Unit tidak tersedia | Reservasi overlap pada unit 301 ditolak server | **PASS** |
| BB-029 | Reservation | Pending sudah expired | Unit dapat dipertimbangkan tersedia setelah expiration aman | Lazy expiration mengubah status menjadi `expired` dan unit kembali tersedia (1) | **PASS** |
| BB-030 | Reservation | Check-out sama dengan check-in reservation lain | Tidak dianggap overlap jika tanggal batas tepat | Booking baru dengan `check_in == existing.check_out` berhasil dibuat | **PASS** |
| BB-031 | Reservation | Dua request bersamaan untuk satu unit | Maksimal satu request berhasil mengalokasikan unit tersebut | Uji 2 proses PHP paralel pada unit 301: `Worker1=REJECTED`, `Worker2=OK` (0 double booking) | **PASS** |
| BB-032 | Reservation | Harga master diubah setelah booking | Snapshot harga lama tetap | Perubahan `base_price` master tidak mengubah `price_per_night`/`total_price` transaksi lama | **PASS** |
| BB-033 | Reservation | Customer mengirim `total_price` manipulatif | Server menghitung ulang dan mengabaikan nilai browser | Input `total_price=1` diabaikan; server menyimpan Rp 3.700.000 (2 malam × Rp 1.850.000) | **PASS** |
| BB-034 | Reservation | Customer membatalkan status pending yang memenuhi aturan | Status cancelled dan kamar tidak diblokir | Status berubah menjadi `cancelled` dan unit kembali tersedia (1) | **PASS** |
| BB-035 | Reservation | Customer mengubah status menjadi confirmed | Ditolak oleh authorization/transition validation | Request POST customer ke `/admin/reservations/{id}/status` ditolak HTTP 403 | **PASS** |
| BB-036 | Reservation | Admin confirm pending | Status confirmed | Transisi `pending -> confirmed` berhasil | **PASS** |
| BB-037 | Check-in/out | Admin check-in confirmed | Status checked_in | Transisi `confirmed -> checked_in` berhasil | **PASS** |
| BB-038 | Check-in/out | Admin check-out checked_in | Status checked_out | Transisi `checked_in -> checked_out` berhasil | **PASS** |
| BB-039 | Payment | Customer membuat payment attempt | Payment row sesuai metode/amount tercatat | Record pembayaran tersimpan dengan nominal dihitung server | **PASS** |
| BB-040 | Payment | Kode referensi simulasi dikirim | Status `pending_verification` | Status pembayaran tercatat `pending_verification` | **PASS** |
| BB-041 | Payment | Admin verifikasi pembayaran valid | Status `paid`, verifier dan waktu tersimpan | Status menjadi `paid`, `verified_by=1`, `verified_at` tercatat | **PASS** |
| BB-042 | Payment | Admin menolak pembayaran | Status `rejected` dan alasan tersimpan | Status menjadi `rejected` dengan `admin_note` tersimpan | **PASS** |
| BB-043 | Payment | Customer mencoba mengubah status paid | Ditolak | POST customer ke `/admin/payments` ditolak HTTP 403 | **PASS** |
| BB-044 | Reports | Filter tanggal/status | Ringkasan sesuai query yang sama | Ringkasan dan tabel laporan memakai query tunggal `ReportService::getFilteredReport` | **PASS** |
| BB-045 | Reports | Pendapatan | Hanya status `paid` sesuai definisi laporan dihitung | Total pendapatan laporan sama persis dengan `SUM(amount) WHERE payment_status='paid'` | **PASS** |
| BB-046 | Reports | Ekspor CSV | Data CSV sesuai filter | `GET /admin/reports?export=csv` mengembalikan HTTP 200 `text/csv` sesuai filter | **PASS** |
| BB-047 | Reports | Cetak | Print stylesheet menyajikan konten relevan | `assets/css/print.css` sudah terpasang, menunggu verifikasi Print Preview di browser | **PENDING** |
| BB-048 | CSRF | POST mutasi tanpa/CSRF salah | Request ditolak | POST dengan `_csrf` tidak valid ditolak HTTP 403 | **PASS** |
| BB-049 | XSS | Input nama berisi tag/script | Ditampilkan escaped, tidak dieksekusi | `<script>alert(1)</script>` dirender sebagai `&lt;script&gt;alert(1)&lt;/script&gt;` | **PASS** |
| BB-050 | SQLi | Input `' OR 1=1 --` pada search/login | Query tetap terparameterisasi; autentikasi tidak bypass | Login gagal bypass, tetap di `/login` dengan pesan kredensial tidak valid | **PASS** |
| BB-051 | Responsive | 375px width | Navbar/offcanvas/form usable tanpa overflow horizontal | Menunggu verifikasi visual di Chrome DevTools (koneksi remote debugging belum aktif) | **PENDING** |
| BB-052 | Responsive | Tablet | Grid dan sidebar adaptif | Menunggu verifikasi visual di Chrome DevTools | **PENDING** |
| BB-053 | Interaction | Klik setiap action icon | Action sesuai icon catalog; tidak ada icon button inert | Menunggu verifikasi klik interaktif di browser | **PENDING** |
| BB-054 | UX states | Empty/loading/error/success | State benar sesuai response | Menunggu verifikasi visual seluruh state di browser | **PENDING** |
