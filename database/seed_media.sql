-- Optional sample identity, room images, and facility photos for MozaRela Hotel
-- Import AFTER database/schema.sql if you want the full demo visuals immediately.
USE db_mozarela;

UPDATE hotel_settings SET
  hotel_name = 'MozaRela Hotel',
  tagline = 'Stay Elegant, Feel at Home.',
  description = 'MozaRela Hotel adalah hotel butik modern bernuansa warm minimalist yang menghadirkan kenyamanan istirahat, ruang pertemuan fungsional, serta layanan resepsionis ramah dengan sistem reservasi daring real-time.',
  address = 'Jl. Harmoni Raya No. 88, Pusat Kota (Contoh Alamat — Edit di Pengaturan Hotel)',
  phone = '(021) 555-0188',
  email = 'reservasi@mozarela.example',
  whatsapp = '0812-0000-8899',
  check_in_time = '14:00:00',
  check_out_time = '12:00:00',
  cancellation_policy = 'Pembatalan gratis oleh pelanggan dapat dilakukan selama status reservasi masih Menunggu Konfirmasi (pending). Pembatalan setelah reservasi dikonfirmasi mengikuti kebijakan resepsionis hotel.'
WHERE id = 1;

INSERT IGNORE INTO room_images (room_type_id, image_path, alt_text, sort_order, is_primary) VALUES
(1, 'assets/img/uploads/room_deluxe_primary.jpg', 'Interior Deluxe Room MozaRela bergaya warm minimalist dengan tempat tidur king dan pencahayaan hangat', 0, 1),
(1, 'assets/img/uploads/room_detail_bed.jpg', 'Detail tempat tidur linen katun dan lampu nakas hangat', 1, 0),
(1, 'assets/img/uploads/room_detail_bath.jpg', 'Kamar mandi modern dengan meja batu alam dan perlengkapan mandi', 2, 0),
(2, 'assets/img/uploads/room_executive_primary.jpg', 'Interior Executive Room MozaRela dengan meja kerja kayu, jendela lebar, dan aksen navy elegan', 0, 1),
(2, 'assets/img/uploads/room_detail_bed.jpg', 'Sudut istirahat Executive Room dengan pencahayaan pagi lembut', 1, 0),
(2, 'assets/img/uploads/room_detail_bath.jpg', 'Kamar mandi luas Executive Room dengan bathtub dan cermin backlit', 2, 0),
(3, 'assets/img/uploads/room_family_suite_primary.jpg', 'Interior Family Suite MozaRela dengan ruang santai luas, sofa linen hangat, dan area tidur tenang', 0, 1),
(3, 'assets/img/uploads/room_detail_bed.jpg', 'Detail linen premium Family Suite', 1, 0),
(3, 'assets/img/uploads/room_detail_bath.jpg', 'Kamar mandi keluarga dengan soaking tub dan handuk katun lembut', 2, 0);

INSERT INTO hotel_facilities (id, name, description, icon_key, image_path, display_order, status) VALUES
(1, 'Area Bersantai & Lounge', 'Ruang santai bernuansa hangat dengan sofa linen nyaman dan sudut baca untuk menikmati kopi atau teh.', 'coffee', 'assets/img/uploads/fac_lounge.jpg', 3, 'active'),
(2, 'Area Parkir Luas', 'Area parkir tertata rapi di halaman depan hotel dengan akses mudah dan pengawasan keamanan 24 jam.', 'car-front', 'assets/img/uploads/fac_parking.jpg', 5, 'active'),
(3, 'Ruang Pertemuan & Ballroom', 'Ruang rapat dan aula serbaguna representatif lengkap dengan pencahayaan hangat untuk agenda bisnis maupun acara keluarga.', 'people', 'assets/img/uploads/fac_meeting.jpg', 4, 'active'),
(4, 'Restoran & Sarapan Pagi', 'Ruang makan elegan yang menyajikan sarapan pagi hangat serta menu pilihan nusantara dan internasional.', 'coffee', 'assets/img/uploads/fac_resto.jpg', 2, 'active'),
(5, 'Resepsionis 24 Jam & Business Corner', 'Meja resepsionis siap melayani 24 jam beserta sudut kerja tenang dan Wi-Fi berkecepatan tinggi.', 'shield', 'assets/img/uploads/fac_reception.jpg', 6, 'active'),
(6, 'Kolam Renang Outdoor', 'Kolam renang terbuka yang bersih dengan dek batu alam dan kursi santai untuk relaksasi tamu hotel.', 'droplet', 'assets/img/uploads/fac_pool.jpg', 1, 'active')
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  description = VALUES(description),
  icon_key = VALUES(icon_key),
  image_path = VALUES(image_path),
  display_order = VALUES(display_order),
  status = VALUES(status);
