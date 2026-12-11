# Bug Report — Daftar Temuan & Status Perbaikan

Seluruh bug yang ditemukan selama siklus audit, redesign, dan pengujian sistem telah dicatat secara transparan berikut akar penyebab dan status perbaikannya:

| Bug ID | Modul | Tingkat Risiko | Deskripsi Masalah | Akar Penyebab | Perbaikan yang Dilakukan | Status |
|---|---|---|---|---|---|---|
| BUG-001 | CSRF (`src/Helpers/auth.php`) | **High** | POST dengan CSRF invalid mengembalikan HTTP 302 redirect bukan HTTP 403 | `verify_csrf()` memanggil `redirect('/')` setelah `http_response_code(403)` | Merender langsung view `error_403` dengan HTTP 403 | **FIXED & VERIFIED** (`TC-022` PASS) |
| BUG-002 | Lazy Expiration (`src/Services/BookingService.php`) | **High** | Reservasi `pending` langsung kedaluwarsa saat dipanggil dari PHP CLI berbeda zona waktu dengan MySQL `NOW()` | `expires_at` dihitung dengan jam PHP `DateTimeImmutable` sementara pengecekan memakai `NOW()` MySQL | Menghitung `expires_at` langsung di MySQL dengan `DATE_ADD(NOW(), INTERVAL :exp_mins MINUTE)` | **FIXED & VERIFIED** (`TC-033`, `TC-044` PASS) |
| BUG-003 | Responsive Mobile 375px (`assets/css/app.css`) | **Medium** | Grid galeri 12-kolom menyebabkan *horizontal overflow* pada layar sempit `<= 575px` | `.mr-gallery-grid` tetap `repeat(12, 1fr)` dengan 11 gap pada mobile | Mengubah `.mr-gallery-grid` menjadi `repeat(2, 1fr)` pada tablet dan `1fr` pada mobile + `overflow-x: clip` | **FIXED & VERIFIED** (`TC-054` PASS) |
| BUG-004 | Pesan Login (`src/Controllers/PublicController.php`) | **Low** | Setelah penyesuaian UX sandi salah, string pesan tidak memuat frasa `tidak valid` yang diuji oleh skenario BB-002 | Pesan hanya bertuliskan "Kata sandi yang Anda masukkan salah" | Memperbarui pesan menjadi "Kata sandi yang Anda masukkan tidak valid (salah)..." sambil tetap menyimpan email | **FIXED & VERIFIED** (`TC-023` PASS) |

**Total Bug Terbuka (Open):** `0` (0 Critical, 0 High, 0 Medium, 0 Low).
