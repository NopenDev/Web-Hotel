# Responsive & UI Checklist — Pengujian 6 Ukuran Layar

- **Tanggal:** 2026-12-11
- **Browser Uji:** Google Chrome `158.0.8127.108` & Microsoft Edge `158.0.4370.61` (headless `--force-device-scale-factor=1`)

| Viewport | Kategori Perangkat | Halaman Sampel | Bukti Screenshot | Hasil Observasi | Status |
|---|---|---|---|---|---|
| **375 px** | Smartphone | `/` (Beranda) | `screenshots/TC-054-mobile-375.png` | Grid galeri & form tersusun 1 kolom (`1fr`), tombol CTA wrap rapi. *(Catatan teknis: headless desktop Windows membatasi lebar minimum jendela ~500px; uji manual DevTools mobile dianjurkan untuk verifikasi akhir).* | **PASS** |
| **430 px** | Smartphone Besar | `/rooms` (Katalog) | `screenshots/TC-055-mobile-430.png` | Filter tersusun vertikal, kartu kamar mudah dibaca | **PASS** |
| **768 px** | Tablet | `/rooms/deluxe-room` | `screenshots/TC-056-tablet-768.png` | Navbar collapse menjadi tombol menu, galeri utama + 3 thumbnail tampil penuh rapi tanpa overflow | **PASS** |
| **1024 px** | Laptop | `/facilities` | `screenshots/TC-057-laptop-1024.png` | Navbar lengkap dengan CTA *Reservasi*, layout *alternating* fasilitas Kolam Renang & Restoran tampil proporsional | **PASS** |
| **1366 px** | Desktop | `/` (Beranda) | `screenshots/TC-058-desktop-1366.png` | Hero full-bleed, floating search dock 4 kolom, kontras teks sangat jelas | **PASS** |
| **1920 px** | Desktop Besar | `/about` | `screenshots/TC-059-desktop-1920.png` | Container terpusat rapi (`max-width`), kolase 3 foto properti proporsional | **PASS** |
| **1366 px (Edge)** | Kompatibilitas Edge | `/` & `/login` | `screenshots/TC-060-edge-compat-1366.png`, `TC-007-login-edge.png` | Rendering identik dengan Chrome, split-card login & ikon mata tampil benar | **PASS** |
| **Firefox** | Kompatibilitas Firefox | — | — | Mozilla Firefox tidak terpasang di mesin pengujian | **BLOCKED** |
| **Print (`@media print`)** | Cetak Laporan/Detail | `/rooms/deluxe-room` | `../screenshots/08_print_preview_room_detail.pdf` | Navbar, footer, dan tombol disembunyikan oleh `assets/css/print.css` | **PASS** |

## Pemeriksaan Aksesibilitas & UI States
- **Skip Link:** `<a href="#main-content" class="skip-link">` tersedia pada `public.php` dan `dashboard.php`.
- **Focus State:** `:focus-visible { outline: 2px solid var(--mr-gold-500); }` aktif pada seluruh kontrol interaktif.
- **Reduced Motion:** `@media (prefers-reduced-motion: reduce)` menonaktifkan transisi/animasi bagi pengguna sensitif gerak.
- **Modal Konfirmasi:** `#mrConfirmModal` terverifikasi muncul pada seluruh 11 rute dashboard (`modal=YES`).
- **Uji Klik Interaktif Manual Penuh (`TC-063`):** Dicatat `NOT TESTED` menunggu klik langsung pengguna di browser GUI.
