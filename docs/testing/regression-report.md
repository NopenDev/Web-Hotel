# Regression Report — Pengujian Ulang Pasca Redesign & Perbaikan Bug

- **Tanggal Regression Run:** 2026-12-11 (WIB)
- **Trigger Perubahan:** Redesign Modern Boutique Earthy Palette, penambahan 12 foto lokal, galeri editorial + lightbox, thumbnail interaktif detail kamar, modal konfirmasi Bootstrap 5, peningkatan aksesibilitas (`skip-link`, `:focus-visible`, `prefers-reduced-motion`), serta perbaikan BUG-001 s/d BUG-004.

| Area Regresi | Skenario Terkait | Hasil Sebelum Perbaikan | Hasil Pasca Perbaikan | Status |
|---|---|---|---|---|
| Login, Logout & CSRF | TC-018, TC-022, TC-023, TC-026, TC-040, TC-052 | BUG-001 (CSRF 302), BUG-004 (pesan login) | Seluruhnya PASS (CSRF 403, email preserved, logout POST) | **PASS** |
| Pencarian & Validasi Tanggal | TC-014 s/d TC-017 | PASS | PASS tanpa regresi | **PASS** |
| Reservasi, Lazy Expiration & Konkurensi | TC-029 s/d TC-036 | BUG-002 (selisih timezone expiration) | Seluruhnya PASS termasuk 2 proses paralel (`W1=OK`, `W2=REJECTED`) | **PASS** |
| Pembayaran Simulasi & Verifikasi Admin | TC-037 s/d TC-042, TC-044 | PASS | PASS tanpa regresi | **PASS** |
| CRUD Master Admin & Upload Galeri | TC-045 s/d TC-049, TC-051 | PASS | PASS (termasuk arsip aman `inactive` & tolak `.php`) | **PASS** |
| Laporan, Pendapatan Paid & Ekspor CSV | TC-050 | PASS | PASS (`SUM(paid)` sinkron & CSV HTTP 200) | **PASS** |
| Hak Akses, IDOR & Proteksi `.htaccess` | TC-012, TC-027, TC-035, TC-038, TC-039 | PASS | PASS (seluruh akses ilegal ditolak 403/404) | **PASS** |
| Navigasi & Responsivitas | TC-001 s/d TC-011, TC-054 s/d TC-060 | BUG-003 (overflow galeri 375px) | Seluruh rute HTTP 200 bersih & responsif | **PASS** |

**Kesimpulan Regresi:** Tidak ditemukan regresi pada modul backend, database, maupun antarmuka setelah seluruh perubahan diterapkan (`53/53` kasus otomatis PASS).
