# Application Architecture — MozaRela

## Layering

```text
Browser (HTML/CSS/JS + Bootstrap 5)
        |
        v
PHP Page / Action Controller
        |
        +--> Middleware: session, authentication, role, CSRF
        |
        +--> Services: Availability, Reservation, Payment, Reporting
        |
        +--> Repositories / PDO queries
        |
        v
MySQL / InnoDB (db_mozarela)
```

## Suggested directory structure for implementation

```text
mozarela/
├── index.php
├── rooms.php
├── room-detail.php
├── login.php
├── register.php
├── logout.php
├── customer/
│   ├── index.php
│   ├── search.php
│   ├── booking-create.php
│   ├── booking-confirmation.php
│   ├── payment.php
│   ├── payment-detail.php
│   ├── reservations.php
│   ├── reservation-detail.php
│   └── profile.php
├── admin/
│   ├── index.php
│   ├── room-types/
│   ├── rooms/
│   ├── amenities/
│   ├── hotel-facilities/
│   ├── gallery/
│   ├── reservations/
│   ├── payments/
│   ├── customers/
│   ├── users/
│   ├── reports/
│   └── settings/
├── app/
│   ├── config/
│   ├── database/
│   ├── middleware/
│   ├── helpers/
│   ├── services/
│   ├── repositories/
│   └── views/
├── assets/
│   ├── css/
│   ├── js/
│   ├── images/
│   └── icons/
├── database/
│   ├── schema.sql
│   └── create_admin_cli.php
└── docs/
```

## Design principle

PHP Native modular architecture: page controllers should coordinate request/response, services hold business rules, repositories hold parameterized queries, and view partials render UI. Keep the architecture understandable for a beginner and suitable for a UAS demonstration; avoid an unnecessarily elaborate framework or service container.

## Reservation transaction pseudocode

1. Validate customer session and CSRF.
2. Validate room type, dates, guest capacity, and configurable booking policy.
3. Begin DB transaction.
4. Expire eligible stale pending reservations with a safe update.
5. Select one active physical room for the selected type whose active reservations do not overlap, using deterministic ordering and `FOR UPDATE` on the room row.
6. If none found, rollback and return availability conflict.
7. Read current base price from room type inside the transaction; calculate nights and total server-side.
8. Insert reservation with allocated room ID, price snapshot, pending status, and expires_at.
9. Commit.
10. Return booking code.

This is a design outline. Antigravity must implement and test exact locking/query behavior for the selected MySQL/MariaDB version, including concurrent requests.
