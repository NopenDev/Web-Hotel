# System Diagrams — MozaRela

## 1. Use Case Diagram

```mermaid
flowchart LR
 Visitor[Pengunjung]
 Customer[Pelanggan]
 Admin[Administrator]
 subgraph App[MozaRela Hotel System]
  UC1([Lihat informasi hotel])
  UC2([Cari kamar tersedia])
  UC3([Registrasi dan login])
  UC4([Buat reservasi])
  UC5([Kelola reservasi sendiri])
  UC6([Pembayaran simulasi])
  UC7([Kelola kamar dan tipe])
  UC8([Kelola pelanggan/pengguna])
  UC9([Proses reservasi])
  UC10([Verifikasi pembayaran])
  UC11([Lihat laporan])
  UC12([Kelola profil hotel])
 end
 Visitor --> UC1
 Visitor --> UC2
 Visitor --> UC3
 Customer --> UC1
 Customer --> UC2
 Customer --> UC4
 Customer --> UC5
 Customer --> UC6
 Admin --> UC7
 Admin --> UC8
 Admin --> UC9
 Admin --> UC10
 Admin --> UC11
 Admin --> UC12
```

## 2. Activity — Reservasi

```mermaid
flowchart TD
 A([Mulai]) --> B[Customer mengisi tanggal dan jumlah tamu]
 B --> C[Validasi input server]
 C --> D{Valid?}
 D -- Tidak --> E[Tampilkan pesan validasi] --> B
 D -- Ya --> F[Ambil tipe kamar dan unit]
 F --> G{Ada unit yang tidak overlap?}
 G -- Tidak --> H[Tampilkan kamar tidak tersedia] --> B
 G -- Ya --> I[Mulai transaction dan lock unit]
 I --> J[Hitung ulang availability]
 J --> K{Masih tersedia?}
 K -- Tidak --> L[Rollback] --> H
 K -- Ya --> M[Hitung total dan snapshot harga]
 M --> N[Insert reservation pending]
 N --> O[Commit]
 O --> P[Tampilkan kode booking]
 P --> Q([Selesai])
```

## 3. Activity — Login

```mermaid
flowchart TD
 A([Mulai]) --> B[Masukkan email dan password]
 B --> C[Validasi format]
 C --> D[Ambil user aktif berdasarkan email]
 D --> E{Password cocok?}
 E -- Tidak --> F[Pesan kredensial tidak valid] --> B
 E -- Ya --> G[Regenerate session ID]
 G --> H[Set user ID dan role di session]
 H --> I{Role}
 I -- admin --> J[Dashboard admin]
 I -- customer --> K[Dashboard pelanggan]
 J --> L([Selesai])
 K --> L
```

## 4. Flowchart system overview

```mermaid
flowchart TD
 A([Mulai]) --> B[Beranda publik]
 B --> C{Aktor}
 C -- Pengunjung --> D[Lihat kamar dan fasilitas]
 C -- Customer --> E[Autentikasi customer]
 C -- Admin --> F[Autentikasi admin]
 D --> G[Search availability]
 G --> E
 E --> H[Customer booking dan payment]
 F --> I[Admin mengelola data dan transaksi]
 H --> J[(MySQL)]
 I --> J
 J --> K[Laporan dan status]
 K --> L([Selesai])
```

## 5. Entity Relationship Diagram

Lihat `07_DATABASE/erd.md` untuk ERD lengkap dan `schema.sql` untuk sumber definisi tabel.
