-- Safe Additive Migration: Multi-Role System (Guest, Customer, Worker, Admin)
-- Non-destructive: preserves all existing users, rooms, reservations, and payments.
USE db_mozarela;

-- 1. Extend users.role to support 'worker' alongside 'admin' and 'customer'
ALTER TABLE users
  MODIFY COLUMN role ENUM('admin','worker','customer') NOT NULL DEFAULT 'customer';

-- 2. Add operational_status to rooms (separate from reservation eligibility status)
ALTER TABLE rooms
  ADD COLUMN IF NOT EXISTS operational_status ENUM('available','occupied','cleaning','maintenance','reserved')
  NOT NULL DEFAULT 'available' AFTER status;

-- 3. Audit log table for worker & operational actions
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

-- 4. Room operational issue reports (cleaning / damage / inspection)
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
