-- MozaRela initial schema
-- Target: MySQL 8.x / compatible MariaDB bundled by the selected XAMPP release.
-- Safe setup: no DROP DATABASE/TABLE statements are used.
CREATE DATABASE IF NOT EXISTS db_mozarela
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_mozarela;

CREATE TABLE IF NOT EXISTS users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(191) NOT NULL,
  phone VARCHAR(32) NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','worker','customer') NOT NULL DEFAULT 'customer',
  account_status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  last_login_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),
  KEY idx_users_role_status (role, account_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS room_types (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug VARCHAR(160) NOT NULL,
  name VARCHAR(120) NOT NULL,
  description TEXT NULL,
  max_guests TINYINT UNSIGNED NOT NULL,
  base_price DECIMAL(12,2) NOT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_room_types_slug (slug),
  KEY idx_room_types_status_price (status, base_price),
  CONSTRAINT chk_room_types_max_guests CHECK (max_guests > 0),
  CONSTRAINT chk_room_types_base_price CHECK (base_price >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS rooms (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  room_number VARCHAR(30) NOT NULL,
  room_type_id BIGINT UNSIGNED NOT NULL,
  floor_label VARCHAR(30) NULL,
  status ENUM('active','maintenance','inactive') NOT NULL DEFAULT 'active',
  operational_status ENUM('available','occupied','cleaning','maintenance','reserved') NOT NULL DEFAULT 'available',
  notes VARCHAR(500) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_rooms_room_number (room_number),
  KEY idx_rooms_type_status (room_type_id, status),
  CONSTRAINT fk_rooms_room_type FOREIGN KEY (room_type_id) REFERENCES room_types(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS room_images (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  room_type_id BIGINT UNSIGNED NOT NULL,
  image_path VARCHAR(255) NOT NULL,
  alt_text VARCHAR(180) NULL,
  sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  is_primary TINYINT(1) NOT NULL DEFAULT 0,
  uploaded_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_room_images_type_order (room_type_id, sort_order),
  CONSTRAINT fk_room_images_type FOREIGN KEY (room_type_id) REFERENCES room_types(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_room_images_uploader FOREIGN KEY (uploaded_by) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS amenities (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  icon_key VARCHAR(80) NULL,
  description VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_amenities_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS room_type_amenities (
  room_type_id BIGINT UNSIGNED NOT NULL,
  amenity_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (room_type_id, amenity_id),
  KEY idx_rta_amenity (amenity_id),
  CONSTRAINT fk_rta_room_type FOREIGN KEY (room_type_id) REFERENCES room_types(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_rta_amenity FOREIGN KEY (amenity_id) REFERENCES amenities(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS hotel_facilities (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  description VARCHAR(500) NULL,
  icon_key VARCHAR(80) NULL,
  image_path VARCHAR(255) NULL,
  display_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_hotel_facilities_status_order (status, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reservations (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  booking_code VARCHAR(24) NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  room_id BIGINT UNSIGNED NOT NULL,
  check_in DATE NOT NULL,
  check_out DATE NOT NULL,
  guest_count TINYINT UNSIGNED NOT NULL,
  price_per_night DECIMAL(12,2) NOT NULL,
  total_price DECIMAL(12,2) NOT NULL,
  status ENUM('pending','confirmed','checked_in','checked_out','cancelled','rejected','expired') NOT NULL DEFAULT 'pending',
  expires_at DATETIME NULL,
  special_requests TEXT NULL,
  cancellation_reason VARCHAR(500) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_reservations_booking_code (booking_code),
  KEY idx_reservations_user_created (user_id, created_at),
  KEY idx_reservations_room_dates_status (room_id, check_in, check_out, status),
  KEY idx_reservations_status_checkin (status, check_in),
  KEY idx_reservations_expires (status, expires_at),
  CONSTRAINT fk_reservations_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_reservations_room FOREIGN KEY (room_id) REFERENCES rooms(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_reservations_dates CHECK (check_out > check_in),
  CONSTRAINT chk_reservations_guests CHECK (guest_count > 0),
  CONSTRAINT chk_reservations_price CHECK (price_per_night >= 0 AND total_price >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payments (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  reservation_id BIGINT UNSIGNED NOT NULL,
  payment_method ENUM('cash_at_hotel','bank_transfer_simulated') NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  payment_status ENUM('unpaid','pending_verification','paid','rejected','refunded') NOT NULL DEFAULT 'unpaid',
  reference_code VARCHAR(100) NULL,
  customer_note VARCHAR(500) NULL,
  admin_note VARCHAR(500) NULL,
  verified_by BIGINT UNSIGNED NULL,
  verified_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_payments_reference_code (reference_code),
  KEY idx_payments_reservation_created (reservation_id, created_at),
  KEY idx_payments_status_created (payment_status, created_at),
  KEY idx_payments_verified_by (verified_by),
  CONSTRAINT fk_payments_reservation FOREIGN KEY (reservation_id) REFERENCES reservations(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_payments_verifier FOREIGN KEY (verified_by) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT chk_payments_amount CHECK (amount >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS hotel_settings (
  id TINYINT UNSIGNED NOT NULL,
  hotel_name VARCHAR(140) NOT NULL DEFAULT 'MozaRela',
  tagline VARCHAR(180) NULL,
  description TEXT NULL,
  address VARCHAR(500) NULL,
  phone VARCHAR(40) NULL,
  email VARCHAR(191) NULL,
  whatsapp VARCHAR(40) NULL,
  check_in_time TIME NULL,
  check_out_time TIME NULL,
  cancellation_policy TEXT NULL,
  updated_by BIGINT UNSIGNED NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT chk_hotel_settings_singleton CHECK (id = 1),
  CONSTRAINT fk_hotel_settings_updater FOREIGN KEY (updated_by) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO hotel_settings (id, hotel_name, tagline)
VALUES (1, 'MozaRela', 'Stay Elegant, Feel at Home.');

INSERT IGNORE INTO room_types (id, slug, name, description, max_guests, base_price, status) VALUES
(1, 'deluxe-room', 'Deluxe Room', 'Contoh data tipe kamar. Ganti deskripsi dan harga sesuai kebutuhan proyek.', 2, 850000.00, 'active'),
(2, 'executive-room', 'Executive Room', 'Contoh data tipe kamar. Ganti deskripsi dan harga sesuai kebutuhan proyek.', 2, 1250000.00, 'active'),
(3, 'family-suite', 'Family Suite', 'Contoh data tipe kamar. Ganti deskripsi dan harga sesuai kebutuhan proyek.', 4, 1850000.00, 'active');

INSERT IGNORE INTO rooms (id, room_number, room_type_id, floor_label, status) VALUES
(1, '101', 1, 'Lantai 1', 'active'),
(2, '102', 1, 'Lantai 1', 'active'),
(3, '201', 2, 'Lantai 2', 'active'),
(4, '202', 2, 'Lantai 2', 'active'),
(5, '301', 3, 'Lantai 3', 'active');

INSERT IGNORE INTO amenities (id, name, icon_key, description) VALUES
(1, 'Wi-Fi', 'wifi', 'Fasilitas internet nirkabel.'),
(2, 'AC', 'snowflake', 'Pendingin ruangan.'),
(3, 'Televisi', 'tv', 'Televisi di dalam kamar.'),
(4, 'Air panas', 'droplet', 'Fasilitas air panas.'),
(5, 'Sarapan', 'coffee', 'Sarapan sesuai ketentuan hotel.'),
(6, 'Pemandangan kota', 'building', 'Kamar dengan pemandangan kota.');

INSERT IGNORE INTO hotel_facilities (id, name, description, icon_key, display_order, status) VALUES
(1, 'Area bersantai', 'Contoh fasilitas hotel; sesuaikan dengan fasilitas aktual.', 'coffee', 1, 'active'),
(2, 'Area parkir', 'Contoh fasilitas hotel; sesuaikan dengan fasilitas aktual.', 'car-front', 2, 'active'),
(3, 'Ruang pertemuan', 'Contoh fasilitas hotel; sesuaikan dengan fasilitas aktual.', 'people', 3, 'active');

INSERT IGNORE INTO room_type_amenities (room_type_id, amenity_id) VALUES
(1,1),(1,2),(1,3),(1,4),
(2,1),(2,2),(2,3),(2,4),(2,5),
(3,1),(3,2),(3,3),(3,4),(3,5),(3,6);

CREATE TABLE IF NOT EXISTS worker_activity_logs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  action_type VARCHAR(60) NOT NULL,
  target_type VARCHAR(40) NOT NULL,
  target_id BIGINT UNSIGNED NOT NULL,
  description VARCHAR(500) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_wal_user_created (user_id, created_at),
  KEY idx_wal_target (target_type, target_id),
  CONSTRAINT fk_wal_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS room_issue_reports (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  room_id BIGINT UNSIGNED NOT NULL,
  reported_by BIGINT UNSIGNED NOT NULL,
  issue_type ENUM('cleaning','damage','inspection') NOT NULL DEFAULT 'inspection',
  description VARCHAR(500) NOT NULL,
  status ENUM('open','in_progress','resolved') NOT NULL DEFAULT 'open',
  admin_note VARCHAR(500) NULL,
  resolved_by BIGINT UNSIGNED NULL,
  resolved_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_rir_room_status (room_id, status),
  KEY idx_rir_reporter (reported_by),
  CONSTRAINT fk_rir_room FOREIGN KEY (room_id) REFERENCES rooms(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_rir_reporter FOREIGN KEY (reported_by) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_rir_resolver FOREIGN KEY (resolved_by) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
