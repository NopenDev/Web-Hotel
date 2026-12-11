# Requirements Specification — MozaRela

## 1. Konteks

Proyek mengambil Tema 7 UAS Pemrograman Web: Sistem Informasi Pemesanan Hotel. Berdasarkan lembar tugas, aplikasi ditujukan untuk menampilkan kamar, reservasi, data pelanggan, dan informasi pembayaran. Aplikasi dibangun dengan HTML, CSS, JavaScript, PHP 8, MySQL, dan Bootstrap 5 serta dijalankan dengan XAMPP.

MozaRela adalah nama/identitas hotel fiktif yang dipakai untuk proyek akademik. Detail operasional hotel belum ditentukan dan harus diisi sebagai konfigurasi, bukan dikarang sebagai fakta.

## 2. Analisis masalah (hipotesis kebutuhan)

Dalam skenario hotel kecil/satu properti, informasi kamar, ketersediaan tanggal, reservasi, data tamu, dan status pembayaran dapat tersebar pada catatan atau komunikasi yang berbeda. Hal ini dapat menyulitkan pencarian reservasi, pengecekan ketersediaan, dan rekap operasional. Ini adalah rumusan masalah untuk konteks proyek; bukan klaim hasil survei terhadap hotel nyata.

### Masalah yang ditangani

1. Informasi tipe kamar, fasilitas, kapasitas, dan harga perlu ditampilkan secara konsisten.
2. Calon pelanggan perlu memeriksa kamar berdasarkan tanggal dan jumlah tamu.
3. Sistem perlu menghindari dua reservasi aktif pada unit kamar yang sama dalam periode bertabrakan.
4. Data pelanggan, reservasi, dan pembayaran perlu saling terhubung.
5. Administrator memerlukan pengelolaan master kamar, pemrosesan reservasi, verifikasi pembayaran simulasi, dan laporan.

### Tujuan

- Merancang dan membangun sistem informasi pemesanan hotel berbasis web.
- Memfasilitasi pencarian tipe kamar berdasarkan tanggal dan kapasitas.
- Mencatat reservasi pelanggan secara terstruktur.
- Menyediakan pengelolaan kamar, pelanggan, reservasi, dan pembayaran simulasi bagi admin.
- Menyajikan laporan operasional dari data MySQL.
- Menguji fungsi aplikasi dengan Black Box Testing.

### Manfaat

- Pengunjung memperoleh informasi kamar sebelum mendaftar.
- Pelanggan dapat membuat dan memantau reservasi.
- Admin dapat mengelola data dan memeriksa transaksi dalam satu aplikasi.
- Mahasiswa menerapkan HTML, CSS, JavaScript, PHP, MySQL, Bootstrap, perancangan sistem, dan pengujian.

## 3. Target pengguna (4 Role RBAC)

| Aktor | Role Internal | Deskripsi | Tujuan utama |
|---|---|---|---|
| Pengunjung | `guest` | Pengguna belum login | Melihat hotel/kamar, fasilitas, dan mencari ketersediaan |
| Customer / Pelanggan | `customer` | Pengguna terdaftar yang memesan kamar | Membuat, membayar (simulasi), memantau, dan membatalkan reservasi sendiri |
| Worker / Staf Hotel | `worker` | Pengguna internal operasional hotel | Menangani check-in, check-out, status kebersihan/operasional kamar, dan pelaporan masalah kamar |
| Administrator | `admin` | Pengelola penuh sistem hotel | Mengelola kamar, fasilitas, galeri, pelanggan, worker, pengguna, reservasi, verifikasi pembayaran, laporan, dan pengaturan |

## 4. Kebutuhan fungsional

| ID | Kebutuhan |
|---|---|
| FR-01 | Sistem menampilkan informasi publik hotel dari pengaturan. |
| FR-02 | Sistem menampilkan katalog tipe kamar aktif. |
| FR-03 | Sistem menampilkan detail tipe kamar, kapasitas, harga, fasilitas, dan foto. |
| FR-04 | Pengunjung dapat mencari ketersediaan berdasarkan check-in, check-out, dan jumlah tamu. |
| FR-05 | Pengunjung dapat mendaftar sebagai customer. |
| FR-06 | Customer dan admin dapat login dan logout. |
| FR-07 | Customer dapat melihat dan memperbarui profil sendiri. |
| FR-08 | Customer dapat membuat reservasi setelah validasi tanggal, kapasitas, dan ketersediaan. |
| FR-09 | Sistem mengalokasikan unit kamar yang tersedia di backend. |
| FR-10 | Sistem menghasilkan kode booking unik dan menyimpan snapshot harga. |
| FR-11 | Customer dapat melihat riwayat/detail reservasi miliknya. |
| FR-12 | Customer dapat membatalkan reservasi sesuai aturan status/kebijakan. |
| FR-13 | Customer dapat membuat percobaan pembayaran simulasi. |
| FR-14 | Customer dapat melihat status pembayaran. |
| FR-15 | Admin dapat mengelola tipe kamar dan unit kamar. |
| FR-16 | Admin dapat mengelola fasilitas dan galeri foto tipe kamar. |
| FR-17 | Admin dapat melihat dan mengelola akun pelanggan/pengguna sesuai kewenangan. |
| FR-18 | Admin dapat mengonfirmasi/menolak reservasi dan mengelola check-in/check-out. |
| FR-19 | Admin dapat memverifikasi atau menolak pembayaran simulasi. |
| FR-20 | Admin dapat mengelola profil/informasi hotel. |
| FR-21 | Admin dapat mencari dan memfilter data. |
| FR-22 | Admin dapat melihat laporan reservasi dan pendapatan dari pembayaran berstatus paid. |
| FR-23 | Admin dapat mencetak laporan dan/atau mengekspor CSV (dengan sanitasi formula injection). |
| FR-24 | Worker dapat melihat dashboard operasional harian, memproses check-in/check-out, memperbarui status kebersihan/operasional kamar, serta mengirim laporan kerusakan/inspeksi kamar. |
| FR-25 | Admin dapat membuat/mengelola akun Worker, menindaklanjuti laporan masalah kamar, dan melihat log aktivitas operasional (`worker_activity_logs`). |

## 5. Kebutuhan nonfungsional

- **Keamanan:** password hash, prepared statements, CSRF, output escaping, session protection, role-based authorization, ownership check.
- **Integritas:** foreign key, unique booking code, validasi status, transaksi database saat alokasi kamar.
- **Usability:** label jelas, feedback aksi, form validasi, konsistensi komponen, desain Bahasa Indonesia.
- **Responsiveness:** dapat digunakan pada desktop, tablet, dan mobile.
- **Maintainability:** PHP modular, pemisahan config/helper/service/view, nama variabel konsisten.
- **Compatibility:** target PHP 8 dan MySQL/MariaDB yang tersedia pada XAMPP; versi aktual harus dicatat di README.
- **Availability:** pengembangan lokal melalui XAMPP; penggunaan produksi memerlukan hardening dan konfigurasi hosting terpisah.
- **Performance:** pagination untuk tabel, query berindeks, dan pemuatan gambar yang dioptimalkan.

## 6. Kebutuhan perangkat

### Perangkat keras (rekomendasi proyek)

- Komputer/laptop yang dapat menjalankan VS Code dan XAMPP.
- RAM 4 GB minimum sebagai target praktis; 8 GB direkomendasikan.
- Ruang penyimpanan untuk XAMPP, source code, dan foto demo.
- Browser modern.

Angka di atas merupakan rekomendasi praktis proyek, bukan angka yang tercantum sebagai ketentuan wajib pada soal.

### Perangkat lunak

- Visual Studio Code.
- XAMPP yang menyediakan Apache, PHP 8, dan MySQL/MariaDB.
- Browser modern.
- Git opsional untuk version control.

## 7. Hak akses (4 Role)

| Fitur | Pengunjung (`guest`) | Customer (`customer`) | Worker (`worker`) | Admin (`admin`) |
|---|:---:|:---:|:---:|:---:|
| Melihat beranda/kamar/fasilitas | ✓ | ✓ | ✓ | ✓ |
| Cari ketersediaan | ✓ | ✓ | ✓ | ✓ |
| Registrasi | ✓ | — | — | — |
| Login/logout | — | ✓ | ✓ | ✓ |
| Membuat reservasi | — | ✓ | — | — |
| Melihat reservasi | — | Milik sendiri | Operasional kedatangan/kepulangan | Semua |
| Membatalkan reservasi | — | Sesuai aturan, milik sendiri | — | Dengan aturan admin |
| Proses Check-In & Check-Out | — | — | ✓ | ✓ |
| Update status kebersihan & lapor masalah kamar | — | — | ✓ | ✓ |
| Mengelola kamar/master data & harga | — | — | — | ✓ |
| Mengelola Worker & pengguna | — | — | — | ✓ |
| Verifikasi pembayaran | — | — | — | ✓ |
| Laporan keuangan & pengaturan sistem | — | — | — | ✓ |

## 8. Asumsi dan hal yang perlu dikonfirmasi

- MozaRela hanya satu hotel.
- Tidak ada integrasi payment gateway.
- Admin awal dibuat lewat CLI/seed aman, bukan registrasi publik.
- Kebijakan pembatalan, lama pending, pajak/biaya tambahan, waktu check-in/out, alamat, dan kontak belum ditetapkan. Jadikan configurable dan jangan menampilkan nilai final palsu.
- Versi tepat XAMPP/PHP/MySQL akan ditetapkan saat implementasi.
