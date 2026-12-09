# Implementation Plan & Audit Log — MozaRela

## Lingkungan Terverifikasi
- Direktori aplikasi: `d:\aplikasi\xampp\htdocs\mozarela\`
- URL lokal XAMPP: `http://localhost/mozarela/`
- PHP CLI/Apache: `PHP 8.5.12`
- Database: `MariaDB 10.11.16` (`db_mozarela`, engine InnoDB, charset `utf8mb4_unicode_ci`)
- Dependensi frontend lokal (offline-ready): Bootstrap 5.3.3 & Bootstrap Icons 1.11.3 di `assets/vendor/`

## Keputusan Konfigurasi Aman
- Kontak/alamat/kebijakan hotel dibiarkan kosong di `hotel_settings` agar tidak mengarang data operasional; dapat diubah dari `/admin/settings`.
- Durasi kedaluwarsa reservasi `pending`: 30 menit (`config/app.php` -> `pending_expiry_minutes`), dihitung menggunakan `DATE_ADD(NOW(), INTERVAL :exp_mins MINUTE)` di MySQL agar konsisten dengan `NOW()` pada *lazy expiration*.
- Pajak/service charge: tidak diterapkan (`Rp 0`) sesuai default aman.
- Jumlah kamar per booking: 1 unit kamar aktif per reservasi.

## Risiko & Catatan
- 5 kasus uji visual/browser (`BB-047`, `BB-051`–`BB-054`) masih berstatus **PENDING** karena Chrome remote debugging belum aktif saat QA otomatis dijalankan.
- Mahasiswa perlu mengisi identitas makalah (`[Nama]`, `[NIM]`, `[Kelas]`, `[Dosen]`, `[Universitas]`) di `docs/MAKALAH_UAS_MOZARELA.md` dan melampirkan screenshot dari browser.
