# Sitemap — MozaRela

```text
MozaRela
├── Public
│   ├── Beranda /
│   ├── Kamar /rooms
│   │   └── Detail Kamar /rooms/{slug}
│   ├── Tentang /about
│   ├── Fasilitas /facilities
│   ├── Kontak /contact
│   ├── Login /login
│   └── Registrasi /register
├── Customer [authentication + customer role — 9 halaman]
│   ├── Dashboard /customer
│   ├── Cari Kamar /customer/search
│   ├── Form Reservasi /customer/book
│   ├── Konfirmasi /customer/booking/{code}/confirmation
│   ├── Pembayaran /customer/booking/{code}/payment
│   ├── Detail Pembayaran /customer/payments/{id}
│   ├── Riwayat Reservasi /customer/reservations
│   ├── Detail Reservasi /customer/reservations/{id}
│   └── Profil /customer/profile
├── Worker / Staf Hotel [authentication + worker role — 5 halaman]
│   ├── Dashboard Operasional /worker
│   ├── Manajemen Kedatangan (Check-In) /worker/arrivals
│   ├── Manajemen Kepulangan (Check-Out) /worker/departures
│   ├── Operasional Kamar & Lapor Masalah /worker/rooms
│   └── Profil Staf /worker/profile
└── Admin [authentication + admin role — 13 halaman]
    ├── Dashboard /admin
    ├── Tipe Kamar /admin/room-types
    ├── Unit Kamar /admin/rooms
    ├── Fasilitas /admin/amenities
    ├── Galeri /admin/gallery
    ├── Reservasi /admin/reservations
    │   └── Detail Reservasi /admin/reservations/{id}
    ├── Verifikasi Pembayaran /admin/payments
    ├── Pelanggan /admin/customers
    ├── Manajemen Worker & Laporan Operasional /admin/workers
    ├── Pengguna & Hak Akses /admin/users
    ├── Laporan /admin/reports
    └── Pengaturan /admin/settings
```

Total cakupan antarmuka: **35 halaman/rute UI** (8 Publik + 9 Customer + 5 Worker + 13 Admin). Public pages are open. Customer routes require role `customer`. Worker routes require role `worker`. Admin routes require role `admin`. UI hiding is not a security boundary; every route and mutation is authorized server-side via `require_role()`.
