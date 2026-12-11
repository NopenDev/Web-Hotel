# Matriks Hak Akses (RBAC), Terminologi Role & Alur Pengguna — MozaRela

## 1. Terminologi Konsisten (4 Role)

| Konsep | Istilah Antarmuka | Identifikasi Internal | Dashboard Tujuan |
|---|---|---|---|
| Pengunjung | Pengunjung | `guest` | Halaman Publik (`/`) |
| Pelanggan | Customer / Pelanggan | `customer` | `/customer` |
| Pekerja Hotel | Worker / Staf Hotel | `worker` | `/worker` |
| Administrator | Admin | `admin` | `/admin` |

## 2. Matriks Hak Akses (RBAC — Ditegakkan di Server)

| Modul / Aksi | Guest | Customer | Worker | Admin |
|---|---|---|---|---|
| Lihat Beranda, Katalog, Detail Kamar, Fasilitas, Tentang, Kontak | Ya | Ya | Ya | Ya |
| Cari Ketersediaan Kamar | Ya | Ya | Ya | Ya |
| Registrasi & Login | Ya | — | — | — |
| Buat Reservasi & Lihat Riwayat/Detail Pribadi | Tidak | Ya | Tidak | — |
| Pembayaran Simulasi & Batal Reservasi `pending` Pribadi | Tidak | Ya | Tidak | — |
| Dashboard Worker, Proses Check-In & Check-Out | Tidak | Tidak | Ya | Ya |
| Perbarui Status Operasional / Kebersihan Kamar | Tidak | Tidak | Ya | Ya |
| Laporkan Kerusakan / Kebersihan Kamar | Tidak | Tidak | Ya | Ya |
| Kelola Tipe Kamar, Harga, Unit, Fasilitas & Galeri | Tidak | Tidak | Tidak | Ya |
| Kelola Customer, Worker & Hak Akses Pengguna | Tidak | Tidak | Tidak | Ya |
| Verifikasi / Tolak / Refund Pembayaran | Tidak | Tidak | Tidak | Ya |
| Laporan Keuangan Lengkap, Ekspor CSV & Pengaturan Hotel | Tidak | Tidak | Tidak | Ya |

## 3. Ringkasan 8 Alur Pengguna (*End-to-End User Journeys*)
1. **Guest → Customer:** Beranda (`/`) → Katalog (`/rooms`) → Detail Kamar (`/rooms/{slug}`) → Pilih Tanggal → Login/Registrasi (konteks URL tujuan dipertahankan di `$_SESSION['_intended_url']`) → Dashboard Customer (`/customer`).
2. **Customer Reservasi:** Login → `/customer/search` → `/customer/book` (validasi server + alokasi unit `FOR UPDATE` + snapshot harga) → `/customer/booking/{code}/confirmation` → `/customer/booking/{code}/payment` (simulasi) → `/customer/reservations`.
3. **Customer Pembatalan:** `/customer/reservations/{id}` → cek status `pending` & kepemilikan `user_id` → konfirmasi modal → status `cancelled`, unit kembali tersedia.
4. **Worker Check-In:** Login (`/worker`) → `/worker/arrivals` → cari kode booking `confirmed` → proses Check-In → `reservations.status = 'checked_in'`, `rooms.operational_status = 'occupied'`, tercatat di `worker_activity_logs`.
5. **Worker Check-Out:** `/worker/departures` → pilih tamu `checked_in` → proses Check-Out → `reservations.status = 'checked_out'`, `rooms.operational_status = 'cleaning'`, tercatat di `worker_activity_logs`.
6. **Worker Lapor Masalah Kamar:** `/worker/rooms` → pilih unit & jenis (`cleaning`/`damage`/`inspection`) → simpan ke `room_issue_reports` → Admin meninjau & menyelesaikan di `/admin/workers`.
7. **Admin Kelola Worker:** `/admin/workers` → buat akun Worker (`password_hash()`) / nonaktifkan / pantau log aktivitas & laporan masalah.
8. **Admin Kelola Operasional:** `/admin` → CRUD kamar, fasilitas, galeri, reservasi, verifikasi pembayaran, manajemen user, laporan CSV/cetak, dan pengaturan hotel.
