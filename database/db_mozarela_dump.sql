/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: db_mozarela
-- ------------------------------------------------------
-- Server version	10.11.16-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `db_mozarela`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `db_mozarela` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `db_mozarela`;

--
-- Table structure for table `amenities`
--

DROP TABLE IF EXISTS `amenities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `amenities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `icon_key` varchar(80) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_amenities_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `amenities`
--

LOCK TABLES `amenities` WRITE;
/*!40000 ALTER TABLE `amenities` DISABLE KEYS */;
INSERT INTO `amenities` VALUES
(1,'Wi-Fi','wifi','Fasilitas internet nirkabel.','2026-12-01 17:49:25'),
(2,'AC','snowflake','Pendingin ruangan.','2026-12-01 17:49:25'),
(3,'Televisi','tv','Televisi di dalam kamar.','2026-12-01 17:49:25'),
(4,'Air panas','droplet','Fasilitas air panas.','2026-12-01 17:49:25'),
(5,'Sarapan','coffee','Sarapan sesuai ketentuan hotel.','2026-12-01 17:49:25'),
(6,'Pemandangan kota','building','Kamar dengan pemandangan kota.','2026-12-01 17:49:25');
/*!40000 ALTER TABLE `amenities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotel_facilities`
--

DROP TABLE IF EXISTS `hotel_facilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `hotel_facilities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `description` varchar(500) DEFAULT NULL,
  `icon_key` varchar(80) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `display_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_hotel_facilities_status_order` (`status`,`display_order`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotel_facilities`
--

LOCK TABLES `hotel_facilities` WRITE;
/*!40000 ALTER TABLE `hotel_facilities` DISABLE KEYS */;
INSERT INTO `hotel_facilities` VALUES
(1,'Area Bersantai & Lounge','Ruang santai bernuansa hangat dengan sofa linen nyaman dan sudut baca untuk menikmati kopi atau teh.','coffee','assets/img/uploads/fac_lounge.jpg',3,'active','2026-12-01 17:49:25','2026-12-07 18:13:32'),
(2,'Area Parkir Luas','Area parkir tertata rapi di halaman depan hotel dengan akses mudah dan pengawasan keamanan 24 jam.','car-front','assets/img/uploads/fac_parking.jpg',5,'active','2026-12-01 17:49:25','2026-12-07 18:13:32'),
(3,'Ruang Pertemuan & Ballroom','Ruang rapat dan aula serbaguna representatif lengkap dengan pencahayaan hangat untuk agenda bisnis maupun acara keluarga.','people','assets/img/uploads/fac_meeting.jpg',4,'active','2026-12-01 17:49:25','2026-12-07 18:13:32'),
(4,'Restoran & Sarapan Pagi','Ruang makan elegan yang menyajikan sarapan pagi hangat serta menu pilihan nusantara dan internasional.','coffee','assets/img/uploads/fac_resto.jpg',2,'active','2026-12-07 17:59:59','2026-12-07 18:13:32'),
(5,'Resepsionis 24 Jam & Business Corner','Meja resepsionis siap melayani 24 jam beserta sudut kerja tenang dan Wi-Fi berkecepatan tinggi.','shield','assets/img/uploads/fac_reception.jpg',6,'active','2026-12-07 17:59:59','2026-12-07 18:13:32'),
(6,'Kolam Renang Outdoor','Kolam renang terbuka yang bersih dengan dek batu alam dan kursi santai untuk relaksasi tamu hotel.','droplet','assets/img/uploads/fac_pool.jpg',1,'active','2026-12-07 17:59:59','2026-12-07 18:13:32');
/*!40000 ALTER TABLE `hotel_facilities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotel_settings`
--

DROP TABLE IF EXISTS `hotel_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `hotel_settings` (
  `id` tinyint(3) unsigned NOT NULL,
  `hotel_name` varchar(140) NOT NULL DEFAULT 'MozaRela',
  `tagline` varchar(180) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `whatsapp` varchar(40) DEFAULT NULL,
  `check_in_time` time DEFAULT NULL,
  `check_out_time` time DEFAULT NULL,
  `cancellation_policy` text DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_hotel_settings_updater` (`updated_by`),
  CONSTRAINT `fk_hotel_settings_updater` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `chk_hotel_settings_singleton` CHECK (`id` = 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotel_settings`
--

LOCK TABLES `hotel_settings` WRITE;
/*!40000 ALTER TABLE `hotel_settings` DISABLE KEYS */;
INSERT INTO `hotel_settings` VALUES
(1,'MozaRela Hotel','Stay Elegant, Feel at Home.','MozaRela Hotel adalah hotel butik modern bernuansa warm minimalist yang menghadirkan kenyamanan istirahat, ruang pertemuan fungsional, serta layanan resepsionis ramah dengan sistem reservasi daring real-time. (Data contoh — dapat diubah kapan saja melalui Admin -> Pengaturan Hotel).','Jl. Harmoni Raya No. 88, Pusat Kota (Contoh Alamat — Edit di Pengaturan Hotel)','(021) 555-0188','reservasi@mozarela.example','0812-0000-8899','14:00:00','12:00:00','Pembatalan gratis oleh pelanggan dapat dilakukan selama status reservasi masih Menunggu Konfirmasi (pending). Pembatalan setelah reservasi dikonfirmasi mengikuti kebijakan resepsionis hotel.',1,'2026-12-07 17:59:59');
/*!40000 ALTER TABLE `hotel_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `reservation_id` bigint(20) unsigned NOT NULL,
  `payment_method` enum('cash_at_hotel','bank_transfer_simulated') NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_status` enum('unpaid','pending_verification','paid','rejected','refunded') NOT NULL DEFAULT 'unpaid',
  `reference_code` varchar(100) DEFAULT NULL,
  `customer_note` varchar(500) DEFAULT NULL,
  `admin_note` varchar(500) DEFAULT NULL,
  `verified_by` bigint(20) unsigned DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_payments_reference_code` (`reference_code`),
  KEY `idx_payments_reservation_created` (`reservation_id`,`created_at`),
  KEY `idx_payments_status_created` (`payment_status`,`created_at`),
  KEY `idx_payments_verified_by` (`verified_by`),
  CONSTRAINT `fk_payments_reservation` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_payments_verifier` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `chk_payments_amount` CHECK (`amount` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES
(2,5,'bank_transfer_simulated',3700000.00,'paid','SIM-QA-1796123125','Uji simulasi transfer','Terverifikasi oleh QA',1,'2026-12-01 18:05:26','2026-12-01 18:05:25','2026-12-01 18:05:26'),
(3,8,'bank_transfer_simulated',850000.00,'rejected','SIM-REJ-1796123126',NULL,'Nominal referensi tidak cocok',1,'2026-12-01 18:05:26','2026-12-01 18:05:26','2026-12-01 18:05:26'),
(4,10,'bank_transfer_simulated',3700000.00,'paid','SIM-QA-1796786823','Uji simulasi transfer','Terverifikasi oleh QA',1,'2026-12-09 10:27:04','2026-12-09 10:27:03','2026-12-09 10:27:04'),
(5,13,'bank_transfer_simulated',850000.00,'rejected','SIM-REJ-1796786824',NULL,'Nominal referensi tidak cocok',1,'2026-12-09 10:27:04','2026-12-09 10:27:04','2026-12-09 10:27:04'),
(6,15,'bank_transfer_simulated',3700000.00,'paid','SIM-QA-1796786865','Uji simulasi transfer','Terverifikasi oleh QA',1,'2026-12-09 10:27:46','2026-12-09 10:27:45','2026-12-09 10:27:46'),
(7,18,'bank_transfer_simulated',850000.00,'rejected','SIM-REJ-1796786866',NULL,'Nominal referensi tidak cocok',1,'2026-12-09 10:27:46','2026-12-09 10:27:46','2026-12-09 10:27:46'),
(8,19,'cash_at_hotel',2500000.00,'paid','SIM-CSH-20261210102526-8510',NULL,'Pembayaran simulasi diverifikasi oleh admin.',1,'2026-12-10 10:26:21','2026-12-10 10:25:26','2026-12-10 10:26:21');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(24) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `room_id` bigint(20) unsigned NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `guest_count` tinyint(3) unsigned NOT NULL,
  `price_per_night` decimal(12,2) NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `status` enum('pending','confirmed','checked_in','checked_out','cancelled','rejected','expired') NOT NULL DEFAULT 'pending',
  `expires_at` datetime DEFAULT NULL,
  `special_requests` text DEFAULT NULL,
  `cancellation_reason` varchar(500) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_reservations_booking_code` (`booking_code`),
  KEY `idx_reservations_user_created` (`user_id`,`created_at`),
  KEY `idx_reservations_room_dates_status` (`room_id`,`check_in`,`check_out`,`status`),
  KEY `idx_reservations_status_checkin` (`status`,`check_in`),
  KEY `idx_reservations_expires` (`status`,`expires_at`),
  CONSTRAINT `fk_reservations_room` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_reservations_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `chk_reservations_dates` CHECK (`check_out` > `check_in`),
  CONSTRAINT `chk_reservations_guests` CHECK (`guest_count` > 0),
  CONSTRAINT `chk_reservations_price` CHECK (`price_per_night` >= 0 and `total_price` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

LOCK TABLES `reservations` WRITE;
/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
INSERT INTO `reservations` VALUES
(5,'MZR-20261201-7E1CF7',4,5,'2026-12-11','2026-12-13',2,1850000.00,3700000.00,'checked_out','2026-12-01 18:35:24','Uji booking',NULL,'2026-12-01 18:05:24','2026-12-01 18:05:26'),
(6,'MZR-20261201-194F2C',4,5,'2026-12-13','2026-12-15',2,1850000.00,3700000.00,'expired','2026-12-01 18:00:24',NULL,NULL,'2026-12-01 18:05:24','2026-12-01 18:05:24'),
(7,'MZR-20261201-CF1AD7',4,5,'2026-12-21','2026-12-22',2,1850000.00,1850000.00,'cancelled','2026-12-01 18:35:26',NULL,'Berubah rencana','2026-12-01 18:05:26','2026-12-01 18:05:26'),
(8,'MZR-20261201-4A4E3C',4,1,'2026-12-21','2026-12-22',1,850000.00,850000.00,'expired','2026-12-01 18:35:26',NULL,NULL,'2026-12-01 18:05:26','2026-12-01 18:35:38'),
(9,'MZR-20261201-3ED622',4,5,'2027-01-10','2027-01-12',2,1850000.00,3700000.00,'expired','2026-12-01 18:35:27',NULL,NULL,'2026-12-01 18:05:27','2026-12-01 18:35:38'),
(10,'MZR-20261209-90231C',6,5,'2026-12-19','2026-12-21',2,1850000.00,3700000.00,'checked_out','2026-12-09 10:57:02','Uji booking',NULL,'2026-12-09 10:27:02','2026-12-09 10:27:04'),
(11,'MZR-20261209-2DF244',6,5,'2026-12-21','2026-12-23',2,1850000.00,3700000.00,'expired','2026-12-09 10:22:02',NULL,NULL,'2026-12-09 10:27:02','2026-12-09 10:27:02'),
(12,'MZR-20261209-F91E35',6,5,'2026-12-29','2026-12-30',2,1850000.00,1850000.00,'cancelled','2026-12-09 10:57:04',NULL,'Berubah rencana','2026-12-09 10:27:04','2026-12-09 10:27:04'),
(13,'MZR-20261209-FCB04B',6,1,'2026-12-29','2026-12-30',1,850000.00,850000.00,'expired','2026-12-09 10:57:04',NULL,NULL,'2026-12-09 10:27:04','2026-12-10 08:22:00'),
(14,'MZR-20261209-2BDCC0',6,5,'2027-01-18','2027-01-20',2,1850000.00,3700000.00,'expired','2026-12-09 10:57:05',NULL,NULL,'2026-12-09 10:27:05','2026-12-10 08:22:00'),
(15,'MZR-20261209-94F33E',8,5,'2026-12-19','2026-12-21',2,1850000.00,3700000.00,'checked_out','2026-12-09 10:57:44','Uji booking',NULL,'2026-12-09 10:27:44','2026-12-09 10:27:46'),
(16,'MZR-20261209-897FB3',8,5,'2026-12-21','2026-12-23',2,1850000.00,3700000.00,'expired','2026-12-09 10:22:44',NULL,NULL,'2026-12-09 10:27:44','2026-12-09 10:27:44'),
(17,'MZR-20261209-9071F9',8,5,'2026-12-29','2026-12-30',2,1850000.00,1850000.00,'cancelled','2026-12-09 10:57:46',NULL,'Berubah rencana','2026-12-09 10:27:46','2026-12-09 10:27:46'),
(18,'MZR-20261209-5829E5',8,2,'2026-12-29','2026-12-30',1,850000.00,850000.00,'expired','2026-12-09 10:57:46',NULL,NULL,'2026-12-09 10:27:46','2026-12-10 08:22:00'),
(19,'MZR-20261210-B83431',10,3,'2026-12-10','2026-12-12',2,1250000.00,2500000.00,'checked_in','2026-12-10 10:55:13','butuh selimut tambahan',NULL,'2026-12-10 10:25:13','2026-12-10 10:26:03');
/*!40000 ALTER TABLE `reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `room_images`
--

DROP TABLE IF EXISTS `room_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `room_images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `room_type_id` bigint(20) unsigned NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `alt_text` varchar(180) DEFAULT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `uploaded_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_room_images_type_order` (`room_type_id`,`sort_order`),
  KEY `fk_room_images_uploader` (`uploaded_by`),
  CONSTRAINT `fk_room_images_type` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_room_images_uploader` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_images`
--

LOCK TABLES `room_images` WRITE;
/*!40000 ALTER TABLE `room_images` DISABLE KEYS */;
INSERT INTO `room_images` VALUES
(2,1,'assets/img/uploads/room_deluxe_primary.jpg','Interior Deluxe Room MozaRela bergaya warm minimalist dengan tempat tidur king dan pencahayaan hangat',0,1,1,'2026-12-07 17:10:48'),
(3,2,'assets/img/uploads/room_executive_primary.jpg','Interior Executive Room MozaRela dengan meja kerja kayu, jendela lebar, dan aksen navy elegan',0,1,1,'2026-12-07 17:10:48'),
(4,3,'assets/img/uploads/room_family_suite_primary.jpg','Interior Family Suite MozaRela dengan ruang santai luas, sofa linen hangat, dan area tidur tenang',0,1,1,'2026-12-07 17:10:48'),
(5,1,'assets/img/uploads/room_detail_bed.jpg','Detail tempat tidur linen katun dan lampu nakas hangat',1,0,1,'2026-12-09 09:54:38'),
(6,1,'assets/img/uploads/room_detail_bath.jpg','Kamar mandi modern dengan meja batu alam dan perlengkapan mandi',2,0,1,'2026-12-09 09:54:38'),
(7,2,'assets/img/uploads/room_detail_bed.jpg','Sudut istirahat Executive Room dengan pencahayaan pagi lembut',1,0,1,'2026-12-09 09:54:38'),
(8,2,'assets/img/uploads/room_detail_bath.jpg','Kamar mandi luas Executive Room dengan bathtub dan cermin backlit',2,0,1,'2026-12-09 09:54:38'),
(9,3,'assets/img/uploads/room_detail_bed.jpg','Detail linen premium Family Suite',1,0,1,'2026-12-09 09:54:38'),
(10,3,'assets/img/uploads/room_detail_bath.jpg','Kamar mandi keluarga dengan soaking tub dan handuk katun lembut',2,0,1,'2026-12-09 09:54:38');
/*!40000 ALTER TABLE `room_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `room_issue_reports`
--

DROP TABLE IF EXISTS `room_issue_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `room_issue_reports` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `room_id` bigint(20) unsigned NOT NULL,
  `reported_by` bigint(20) unsigned NOT NULL,
  `issue_type` enum('cleaning','damage','inspection') NOT NULL DEFAULT 'inspection',
  `description` varchar(500) NOT NULL,
  `status` enum('open','in_progress','resolved') NOT NULL DEFAULT 'open',
  `admin_note` varchar(500) DEFAULT NULL,
  `resolved_by` bigint(20) unsigned DEFAULT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_rir_room_status` (`room_id`,`status`),
  KEY `idx_rir_reporter` (`reported_by`),
  KEY `fk_rir_resolver` (`resolved_by`),
  CONSTRAINT `fk_rir_reporter` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_rir_resolver` FOREIGN KEY (`resolved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_rir_room` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_issue_reports`
--

LOCK TABLES `room_issue_reports` WRITE;
/*!40000 ALTER TABLE `room_issue_reports` DISABLE KEYS */;
/*!40000 ALTER TABLE `room_issue_reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `room_type_amenities`
--

DROP TABLE IF EXISTS `room_type_amenities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `room_type_amenities` (
  `room_type_id` bigint(20) unsigned NOT NULL,
  `amenity_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`room_type_id`,`amenity_id`),
  KEY `idx_rta_amenity` (`amenity_id`),
  CONSTRAINT `fk_rta_amenity` FOREIGN KEY (`amenity_id`) REFERENCES `amenities` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_rta_room_type` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_type_amenities`
--

LOCK TABLES `room_type_amenities` WRITE;
/*!40000 ALTER TABLE `room_type_amenities` DISABLE KEYS */;
INSERT INTO `room_type_amenities` VALUES
(1,1),
(1,2),
(1,3),
(1,4),
(2,1),
(2,2),
(2,3),
(2,4),
(2,5),
(3,1),
(3,2),
(3,3),
(3,4),
(3,5),
(3,6);
/*!40000 ALTER TABLE `room_type_amenities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `room_types`
--

DROP TABLE IF EXISTS `room_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `room_types` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(160) NOT NULL,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `max_guests` tinyint(3) unsigned NOT NULL,
  `base_price` decimal(12,2) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_room_types_slug` (`slug`),
  KEY `idx_room_types_status_price` (`status`,`base_price`),
  CONSTRAINT `chk_room_types_max_guests` CHECK (`max_guests` > 0),
  CONSTRAINT `chk_room_types_base_price` CHECK (`base_price` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_types`
--

LOCK TABLES `room_types` WRITE;
/*!40000 ALTER TABLE `room_types` DISABLE KEYS */;
INSERT INTO `room_types` VALUES
(1,'deluxe-room','Deluxe Room','Kamar bergaya warm minimalist dengan tempat tidur king berlapis linen katun lembut, pencahayaan hangat, dan suasana tenang untuk istirahat berkualitas.',2,850000.00,'active','2026-12-01 17:49:25','2026-12-07 17:10:48'),
(2,'executive-room','Executive Room','Ruang lebih lapang yang memadukan area istirahat elegan dengan meja kerja kayu fungsional dan jendela besar bercahaya alami — ideal untuk perjalanan bisnis maupun santai.',2,1250000.00,'active','2026-12-01 17:49:25','2026-12-07 17:10:48'),
(3,'family-suite','Family Suite','Suite luas dengan area ruang keluarga terpisah, sofa linen hangat, dan tata ruang lega untuk kenyamanan menginap bersama keluarga hingga 4 tamu.',4,1850000.00,'active','2026-12-01 17:49:25','2026-12-11 10:29:45');
/*!40000 ALTER TABLE `room_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `rooms` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `room_number` varchar(30) NOT NULL,
  `room_type_id` bigint(20) unsigned NOT NULL,
  `floor_label` varchar(30) DEFAULT NULL,
  `status` enum('active','maintenance','inactive') NOT NULL DEFAULT 'active',
  `operational_status` enum('available','occupied','cleaning','maintenance','reserved') NOT NULL DEFAULT 'available',
  `notes` varchar(500) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_rooms_room_number` (`room_number`),
  KEY `idx_rooms_type_status` (`room_type_id`,`status`),
  CONSTRAINT `fk_rooms_room_type` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rooms`
--

LOCK TABLES `rooms` WRITE;
/*!40000 ALTER TABLE `rooms` DISABLE KEYS */;
INSERT INTO `rooms` VALUES
(1,'101',1,'Lantai 1','active','available',NULL,'2026-12-01 17:49:25','2026-12-11 10:29:49'),
(2,'102',1,'Lantai 1','active','available',NULL,'2026-12-01 17:49:25','2026-12-11 10:29:32'),
(3,'201',2,'Lantai 2','active','available',NULL,'2026-12-01 17:49:25','2026-12-01 17:49:25'),
(4,'202',2,'Lantai 2','active','available',NULL,'2026-12-01 17:49:25','2026-12-01 17:49:25'),
(5,'301',3,'Lantai 3','active','available',NULL,'2026-12-01 17:49:25','2026-12-11 10:29:49');
/*!40000 ALTER TABLE `rooms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(191) NOT NULL,
  `phone` varchar(32) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','worker','customer') NOT NULL DEFAULT 'customer',
  `account_status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role_status` (`role`,`account_status`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Admin MozaRela','admin@mozarela.com',NULL,'$2y$12$LjmqKOsmTtftR/x/Sd8dZ.ZeBqkUjbvx7DyjpkeC3uClnvqPXrQfK','admin','active','2026-12-11 10:29:47','2026-12-01 18:03:44','2026-12-11 10:29:47'),
(4,'Pelanggan Uji A','cust_a_1796123122@test.local','08129999999','$2y$12$254yk3UR14/hVs.1rBJPVOqbx5ptCGavWPGPAuY8ajoIQttVirMn2','customer','active','2026-12-01 18:05:24','2026-12-01 18:05:22','2026-12-01 18:05:27'),
(5,'Pelanggan Uji B','cust_b_1796123124@test.local',NULL,'$2y$12$F7ASxYYlFdg.HomNRyXW6u3E7DTBE/yeBmo3DUn0alV/CQVBqGFO2','customer','active','2026-12-01 18:05:25','2026-12-01 18:05:25','2026-12-01 18:05:25'),
(6,'Pelanggan Uji A','cust_a_1796786820@test.local','08129999999','$2y$12$ekExXGjWsoeDFdxR9cquxu5/uk3nVx5deR4G4SvSZPz8UzwQYxHt2','customer','active','2026-12-09 10:27:02','2026-12-09 10:27:01','2026-12-09 10:27:04'),
(7,'Pelanggan Uji B','cust_b_1796786822@test.local',NULL,'$2y$12$knV6egExaVi2qzrvsfHXtuf8Pt7kDeE8W0RexIMpynSZWjv6q8ami','customer','active','2026-12-09 10:27:03','2026-12-09 10:27:03','2026-12-09 10:27:03'),
(8,'Pelanggan Uji A','cust_a_1796786862@test.local','08129999999','$2y$12$oBCCsv.Ls3IDZ9TCWH7mTuV3Dk7bC7CV9pEDh.128c7ZdeUT1O1Ay','customer','active','2026-12-09 10:27:44','2026-12-09 10:27:43','2026-12-09 10:27:46'),
(9,'Pelanggan Uji B','cust_b_1796786864@test.local',NULL,'$2y$12$txzxM1lWcdzmAZ/XdaMY5eargsBOey/f4dgl2A1863070/zXeolYe','customer','active','2026-12-09 10:27:45','2026-12-09 10:27:44','2026-12-09 10:27:45'),
(10,'Hary Maulana','hary@gmail.com','012345678912','$2y$12$yiFbNxVpNrxkvpGdJETN3.nuOH8G9a0CKmcoc1ouE5OVsqnvRRCgm','customer','active','2026-12-10 10:26:44','2026-12-10 10:24:16','2026-12-10 10:26:44');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `worker_activity_logs`
--

DROP TABLE IF EXISTS `worker_activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `worker_activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `action_type` varchar(60) NOT NULL,
  `target_type` varchar(40) NOT NULL,
  `target_id` bigint(20) unsigned NOT NULL,
  `description` varchar(500) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_wal_user_created` (`user_id`,`created_at`),
  KEY `idx_wal_target` (`target_type`,`target_id`),
  CONSTRAINT `fk_wal_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `worker_activity_logs`
--

LOCK TABLES `worker_activity_logs` WRITE;
/*!40000 ALTER TABLE `worker_activity_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `worker_activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'db_mozarela'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-11 11:09:38
