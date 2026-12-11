# Test Results — Ringkasan Hasil Pengujian Aktual

- **Tanggal Eksekusi Final:** 2026-12-11 (WIB)
- **Skrip Otomatis:** `php tests/full_system_qa.php --admin-email=admin@mozarela.com --admin-pass=12345678`

## 1. Metrik Ringkasan

| Metrik | Nilai |
|---|---:|
| **Total Skenario Terinventarisasi** | **78** |
| **Total PASS** | **76** (`68/68` otomatis `full_system_qa.php` termasuk 15 Multi-Role & E2E Worker + `6` viewport responsif + `1` Edge + `1` clean SQL import) |
| **Total FAIL** | **0** |
| **Total BLOCKED** | **1** (`TC-FF`: Mozilla Firefox tidak terpasang di lingkungan uji) |
| **Total NOT TESTED** | **1** (`TC-GUI`: Klik interaktif manual penuh di browser GUI) |
| **Persentase Eksekusi (Dijalankan / Total)** | **97,4%** (76 / 78) |
| **Tingkat Keberhasilan dari Skenario Dieksekusi (PASS / Dijalankan)** | **100,0%** (76 / 76) |

## 2. Rincian Hasil per Kelompok

| Kelompok | Skenario | Status | Bukti |
|---|---|---|---|
| Public Pages, SEO & Routing | TC-001 s/d TC-011 | **11 PASS** | Output CLI `full_system_qa.php`, `TC-058-desktop-1366.png` |
| Keamanan `.htaccess` & Aset Lokal | TC-012 s/d TC-013 | **2 PASS** | HTTP 403 pada `/config/`, `/src/`, `/database/`, `/views/`; 19/19 aset ada |
| Pencarian & Validasi Input | TC-014 s/d TC-017 | **4 PASS** | Output CLI `full_system_qa.php` |
| Auth, Register, CSRF, SQLi, XSS, RBAC | TC-018 s/d TC-028 | **11 PASS** | Output CLI `full_system_qa.php`, `TC-007-login-edge.png` |
| Reservasi, Snapshot, Expiration, IDOR & Konkurensi | TC-029 s/d TC-036 | **8 PASS** | `TC-036`: `W1=OK:22, W2=REJECTED` (0 double booking) |
| Pembayaran Simulasi & State Machine | TC-037 s/d TC-044 | **8 PASS** | Output CLI `full_system_qa.php` |
| Admin CRUD, Upload, Laporan CSV, Safeguard & DB | TC-045 s/d TC-053 | **9 PASS** | 0 orphan record; Revenue Rp 17.300.000 == `SUM(paid)` DB |
| Responsivitas 6 Viewport (`375px`–`1920px`) | TC-054 s/d TC-059 | **6 PASS** | `docs/testing/screenshots/TC-054` s/d `TC-059` |
| Kompatibilitas Microsoft Edge | TC-060 | **1 PASS** | `docs/testing/screenshots/TC-060-edge-compat-1366.png` |
| Kompatibilitas Mozilla Firefox | TC-061 | **BLOCKED** | Firefox tidak terpasang di Windows host |
| Clean SQL Import & Sintaks PHP/JS | TC-062 | **1 PASS** | 10 tabel tercipta di `db_mozarela_qa_tmp`; PHP lint 0 error; `node --check` exit 0 |
| Uji Klik Interaktif Manual Browser GUI | TC-063 | **NOT TESTED** | Menunggu verifikasi klik manual langsung oleh mahasiswa di browser |

## 3. Risiko Tersisa
1. Browser Mozilla Firefox belum diuji karena tidak terpasang di mesin pengujian (`BLOCKED`).
2. Interaksi GUI klik langsung oleh manusia untuk seluruh ikon & modal di browser aktif (`TC-063`) disarankan dilakukan mahasiswa saat simulasi presentasi UAS.
