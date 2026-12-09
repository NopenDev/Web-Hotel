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
├── Customer [authentication + customer role]
│   ├── Dashboard /customer
│   ├── Cari Kamar /customer/search
│   ├── Form Reservasi /customer/book
│   ├── Konfirmasi /customer/booking/{code}/confirmation
│   ├── Pembayaran /customer/booking/{code}/payment
│   ├── Detail Pembayaran /customer/payments/{id}
│   ├── Riwayat Reservasi /customer/reservations
│   ├── Detail Reservasi /customer/reservations/{id}
│   └── Profil /customer/profile
└── Admin [authentication + admin role]
    ├── Dashboard /admin
    ├── Tipe Kamar /admin/room-types
    ├── Unit Kamar /admin/rooms
    ├── Fasilitas /admin/amenities
    ├── Galeri /admin/gallery
    ├── Reservasi /admin/reservations
    │   └── Detail Reservasi /admin/reservations/{id}
    ├── Verifikasi Pembayaran /admin/payments
    ├── Pelanggan /admin/customers
    ├── Pengguna /admin/users
    ├── Laporan /admin/reports
    └── Pengaturan /admin/settings
```

Public pages are open. Customer routes require role `customer`. Admin routes require role `admin`. UI hiding is not a security boundary; every route and mutation must be authorized server-side.
