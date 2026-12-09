# User Flows — MozaRela

## 1. Public search to booking

```mermaid
flowchart TD
 A[Pengunjung membuka MozaRela] --> B[Masukkan check-in, check-out, jumlah tamu]
 B --> C{Input valid?}
 C -- Tidak --> D[Tampilkan error pada field]
 D --> B
 C -- Ya --> E[Query tipe kamar dan hitung ketersediaan unit]
 E --> F{Ada tipe kamar tersedia?}
 F -- Tidak --> G[Empty state + ubah tanggal/filter]
 G --> B
 F -- Ya --> H[Pilih tipe kamar]
 H --> I{Sudah login?}
 I -- Belum --> J[Login atau registrasi]
 J --> K[Validasi akun]
 I -- Sudah --> L[Form reservasi]
 K --> L
 L --> M[Server hitung ulang tanggal, kapasitas, harga, dan inventory]
 M --> N{Valid dan unit tersedia?}
 N -- Tidak --> O[Transaksi dibatalkan + tampilkan alasan]
 O --> E
 N -- Ya --> P[Lock unit + insert reservation dalam transaction]
 P --> Q[Booking code + confirmation]
 Q --> R[Payment simulation]
```

## 2. Payment verification

```mermaid
flowchart TD
 A[Customer membuka pembayaran] --> B[Pilih cash atau transfer simulasi]
 B --> C[Server membuat payment attempt]
 C --> D[Status unpaid/pending_verification]
 D --> E[Admin membuka antrean verifikasi]
 E --> F{Data simulasi valid?}
 F -- Ya --> G[Admin set paid + verified_by + verified_at]
 F -- Tidak --> H[Admin set rejected + reason]
 G --> I[Customer melihat status paid]
 H --> J[Customer melihat rejected dan dapat mengikuti instruksi berikutnya]
```

## 3. Admin reservation operation

```mermaid
flowchart TD
 A[Admin membuka daftar reservasi] --> B[Filter/cari kode booking]
 B --> C[Admin melihat detail]
 C --> D{Status saat ini}
 D -- pending --> E[Confirm atau reject]
 D -- confirmed --> F[Check-in ketika syarat terpenuhi]
 F --> G[checked_in]
 G --> H[Check-out]
 H --> I[checked_out]
 D -- lainnya --> J[Aksi dibatasi sesuai transition map]
```

## 4. Cancellation rule placeholder

Kebijakan final pembatalan belum ditentukan. Implementasi harus mempunyai konfigurasi yang eksplisit (contoh: hanya pending yang dapat dibatalkan customer) dan menampilkan kebijakan sebelum konfirmasi. Jangan menjanjikan refund atau tenggat tertentu tanpa persetujuan pemilik proyek.
