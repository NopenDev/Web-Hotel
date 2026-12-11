# Test Results — Ringkasan Hasil Pengujian Aktual

- **Tanggal Eksekusi Final:** 2026-12-11 (WIB)
- **Skrip Otomatis (CLI):** `php tests/full_system_qa.php --admin-email=<email_admin> --admin-pass=<password_admin>`
- **Cakupan Sistem:** 12 Tabel InnoDB (`db_mozarela`), 4 Role RBAC (`guest`, `customer`, `worker`, `admin`), 35 Halaman/Rute UI.

## 1. Metrik Ringkasan

| Metrik | Nilai |
|---|---:|
| **Total Skenario Terinventarisasi** | **82** |
| **Total PASS** | **80** (`72/72` otomatis `full_system_qa.php` + `6` viewport responsif + `1` Edge + `1` clean SQL import & lint) |
| **Total FAIL** | **0** |
| **Total BLOCKED** | **1** (`CP-FF`: Mozilla Firefox tidak terpasang di lingkungan uji) |
| **Total NOT TESTED** | **1** (`GUI-MANUAL`: Klik interaktif manual penuh seluruh ikon/modal di browser GUI) |
| **Persentase Eksekusi (Dijalankan / Total)** | **97,6%** (80 / 82) |
| **Tingkat Keberhasilan dari Skenario Dieksekusi (PASS / Dijalankan)** | **100,0%** (80 / 80) |

## 2. Rincian Hasil per Kelompok

| Kelompok | Kode Skenario | Status | Bukti |
|---|---|---|---|
| Public Pages, SEO (dynamic `priceRange`, Host whitelist) & Routing | `TC-001` s/d `TC-011` | **11 PASS** | Output CLI `full_system_qa.php`, `TC-058-desktop-1366.png` |
| Keamanan `.htaccess` & Aset Lokal | `TC-012` s/d `TC-013` | **2 PASS** | HTTP 403 pada `/config/`, `/src/`, `/database/`, `/views/`; 19/19 aset ada |
| Pencarian & Validasi Input | `TC-014` s/d `TC-017` | **4 PASS** | Output CLI `full_system_qa.php` |
| Auth, Register, CSRF, SQLi, XSS, RBAC & Anti-Enumerasi Login | `TC-018` s/d `TC-028` | **11 PASS** | Output CLI `full_system_qa.php`, `TC-007-login-edge.png` |
| Reservasi, Snapshot Atomik, Expiration, IDOR & Konkurensi | `TC-029` s/d `TC-036` | **8 PASS** | `TC-036`: `W1=OK, W2=REJECTED` (0 double booking) |
| Pembayaran Simulasi & State Machine | `TC-037` s/d `TC-044` | **8 PASS** | Output CLI `full_system_qa.php` |
| Admin CRUD, Upload, Laporan CSV, Safeguard & DB Integrity | `TC-045` s/d `TC-053` | **9 PASS** | 0 orphan record; Revenue Rp 17.300.000 == `SUM(paid)` DB |
| Multi-Role RBAC (4 Role) & E2E Operasional Worker | `TC-054` s/d `TC-068` | **15 PASS** | Check-in/Check-out, kebersihan kamar, lapor masalah, `worker_activity_logs` |
| Remediasi Audit Teknis (Cleaning, Double-Paid, Occupied Guard, CSV Injection) | `TC-069` s/d `TC-072` | **4 PASS** | `TC-069`: `avail=0`; `TC-070`: `v2=REJECTED`; `TC-071`: ditolak; `TC-072`: `'=SUM(1,2)` |
| Responsivitas 6 Viewport (`375px`–`1920px`) | `RV-01` s/d `RV-06` | **6 PASS** | `docs/testing/screenshots/TC-054` s/d `TC-059` |
| Kompatibilitas Microsoft Edge | `CP-EDGE` | **1 PASS** | `docs/testing/screenshots/TC-060-edge-compat-1366.png` |
| Kompatibilitas Mozilla Firefox | `CP-FF` | **BLOCKED** | Firefox tidak terpasang di Windows host |
| Clean SQL Import (12 Tabel) & Sintaks PHP/JS | `DB-CLEAN` | **1 PASS** | 12 tabel InnoDB; PHP lint 60/60 file (0 error); `node --check` exit 0 |
| Uji Klik Interaktif Manual Browser GUI | `GUI-MANUAL` | **NOT TESTED** | Menunggu verifikasi klik manual langsung oleh mahasiswa di browser |

## 3. Risiko Tersisa
1. Browser Mozilla Firefox belum diuji karena tidak terpasang di mesin pengujian (`BLOCKED`).
2. Interaksi GUI klik langsung oleh manusia untuk seluruh ikon & modal di browser aktif (`GUI-MANUAL`) disarankan dilakukan mahasiswa saat simulasi presentasi UAS.
