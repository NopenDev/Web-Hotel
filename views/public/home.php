<?php
$today = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime('+1 day'));
$ciTime = !empty($settings['check_in_time']) ? substr((string)$settings['check_in_time'], 0, 5) : '14:00';
$coTime = !empty($settings['check_out_time']) ? substr((string)$settings['check_out_time'], 0, 5) : '12:00';

// Curated editorial gallery using real local hotel photos (no repetition)
$galleryPhotos = [
    ['src' => hero_image_url(), 'caption' => 'Lobi Utama — Pencahayaan Alami & Suasana Tenang', 'span' => 'mr-gal-span-6'],
    ['src' => asset_url('img/uploads/fac_pool.jpg'), 'caption' => 'Kolam Renang Outdoor — Dek Batu Alam', 'span' => 'mr-gal-span-6'],
    ['src' => asset_url('img/uploads/room_deluxe_primary.jpg'), 'caption' => 'Deluxe Room — Linen Katun & Kayu Hangat', 'span' => 'mr-gal-span-4'],
    ['src' => asset_url('img/uploads/room_detail_bath.jpg'), 'caption' => 'Kamar Mandi Butik — Batu Travertine & Bathtub', 'span' => 'mr-gal-span-4'],
    ['src' => asset_url('img/uploads/fac_resto.jpg'), 'caption' => 'Restoran & Ruang Sarapan Pagi', 'span' => 'mr-gal-span-4'],
    ['src' => asset_url('img/uploads/room_detail_bed.jpg'), 'caption' => 'Detail Tempat Tidur & Pencahayaan Pagi', 'span' => 'mr-gal-span-3'],
    ['src' => asset_url('img/uploads/fac_lounge.jpg'), 'caption' => 'Area Lounge & Sudut Baca', 'span' => 'mr-gal-span-3'],
    ['src' => asset_url('img/uploads/fac_meeting.jpg'), 'caption' => 'Ruang Pertemuan & Ballroom', 'span' => 'mr-gal-span-3'],
    ['src' => asset_url('img/uploads/fac_parking.jpg'), 'caption' => 'Fasad Hotel & Area Parkir Luas', 'span' => 'mr-gal-span-3'],
];
?>
<!-- 1. Hero Section -->
<section class="mr-hero">
  <img src="<?= hero_image_url() ?>" alt="Lobi <?= e($settings['hotel_name']) ?>" class="mr-hero-bg" fetchpriority="high" decoding="async" width="1600" height="900">
  <div class="mr-hero-overlay" aria-hidden="true"></div>
  <div class="container mr-hero-inner">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <div class="mr-hero-eyebrow mb-3">Modern Boutique Hotel &bull; <?= e($settings['hotel_name']) ?></div>
        <h1 class="mb-3"><?= e($settings['tagline'] ?: 'Stay Elegant, Feel at Home.') ?></h1>
        <p class="lead mb-4" style="max-width: 560px; color: rgba(250, 247, 242, 0.92);">
          <?= e($settings['description'] ?: 'Pengalaman menginap bernuansa hangat, tenang, dan terkurasi dengan pengecekan ketersediaan kamar langsung secara real-time.') ?>
        </p>
        <div class="d-flex flex-wrap gap-2">
          <a href="<?= url('/rooms') ?>" class="btn btn-mr-gold px-4 py-2">
            <?= bi_icon('bed-double', 'me-2') ?>Jelajahi Kamar
          </a>
          <a href="<?= $currentUser && $currentUser['role'] === 'customer' ? url('/customer/search') : url('/rooms') ?>" class="btn btn-outline-light px-4 py-2">
            <?= bi_icon('calendar-check', 'me-2') ?>Reservasi Sekarang
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="container">
  <!-- 2. Floating Room Availability Search -->
  <div class="mr-search-dock">
    <form method="get" action="<?= url('/rooms') ?>" data-date-range class="row g-3 align-items-end">
      <div class="col-md-3">
        <label class="form-label small fw-semibold text-muted" for="home_ci"><?= bi_icon('calendar', 'me-1') ?>Check-In</label>
        <input type="date" id="home_ci" name="check_in" class="form-control" min="<?= $today ?>" value="<?= $today ?>" required>
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold text-muted" for="home_co"><?= bi_icon('calendar', 'me-1') ?>Check-Out</label>
        <input type="date" id="home_co" name="check_out" class="form-control" min="<?= $tomorrow ?>" value="<?= $tomorrow ?>" required>
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold text-muted" for="home_guests"><?= bi_icon('users', 'me-1') ?>Jumlah Tamu</label>
        <select id="home_guests" name="guests" class="form-select">
          <?php for ($g = 1; $g <= 6; $g++): ?>
            <option value="<?= $g ?>"><?= $g ?> Tamu</option>
          <?php endfor; ?>
        </select>
      </div>
      <div class="col-md-3">
        <button type="submit" class="btn btn-mr-gold w-100 py-2">
          <?= bi_icon('search', 'me-2') ?>Cari Kamar
        </button>
      </div>
    </form>
  </div>

  <!-- 3. Tentang Hotel (Photo-Driven Story) -->
  <section class="py-5 mt-3">
    <div class="row align-items-center g-4 g-lg-5">
      <div class="col-lg-6">
        <div class="row g-3">
          <div class="col-7">
            <img src="<?= asset_url('img/uploads/fac_lounge.jpg') ?>" alt="Interior Lounge <?= e($settings['hotel_name']) ?>" class="img-fluid rounded-4 shadow-sm w-100" style="height: 320px; object-fit: cover;" loading="lazy" decoding="async" width="600" height="400">
          </div>
          <div class="col-5 d-flex flex-column gap-3">
            <img src="<?= asset_url('img/uploads/room_detail_bed.jpg') ?>" alt="Detail Kamar <?= e($settings['hotel_name']) ?>" class="img-fluid rounded-4 shadow-sm w-100" style="height: 152px; object-fit: cover;" loading="lazy" decoding="async" width="400" height="250">
            <div class="mr-panel p-3 flex-grow-1 d-flex flex-column justify-content-center">
              <div class="small text-muted">Jam Layanan</div>
              <div class="fw-bold font-display fs-5" style="color: var(--mr-navy-900);"><?= e($ciTime) ?> &ndash; <?= e($coTime) ?></div>
              <div class="small text-muted">Check-In / Check-Out</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="mr-eyebrow mb-2">Tentang <?= e($settings['hotel_name']) ?></div>
        <h2 class="display-6 mb-3">Kenyamanan Butik yang Hangat, Tenang, dan Terpercaya</h2>
        <p class="text-muted mb-4">
          <?= e($settings['description'] ?: 'Dirancang dengan pendekatan Modern Boutique Hotel, setiap ruang memadukan material kayu alami, pencahayaan lembut, serta pelayanan resepsionis yang ramah dan responsif.') ?>
        </p>
        <div class="row g-3 mb-4 small">
          <div class="col-sm-6 d-flex align-items-start gap-2">
            <span class="mr-kpi-icon flex-shrink-0" style="width: 36px; height: 36px; font-size: 1rem;"><?= bi_icon('calendar-check') ?></span>
            <div>
              <div class="fw-semibold">Ketersediaan Real-Time</div>
              <div class="text-muted">Alokasi unit kamar otomatis tanpa jadwal bentrok.</div>
            </div>
          </div>
          <div class="col-sm-6 d-flex align-items-start gap-2">
            <span class="mr-kpi-icon flex-shrink-0" style="width: 36px; height: 36px; font-size: 1rem;"><?= bi_icon('shield') ?></span>
            <div>
              <div class="fw-semibold">Tarif Transparan</div>
              <div class="text-muted">Harga per malam terkunci sejak reservasi dibuat.</div>
            </div>
          </div>
        </div>
        <a href="<?= url('/about') ?>" class="btn btn-mr-navy">Tentang Kami</a>
      </div>
    </div>
  </section>

  <!-- 4. Kamar Unggulan -->
  <section class="py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
      <div>
        <div class="mr-eyebrow mb-1">Pilihan Akomodasi</div>
        <h2 class="h2 mb-0">Kamar Unggulan</h2>
      </div>
      <a href="<?= url('/rooms') ?>" class="btn btn-mr-outline btn-sm">Lihat Semua Kamar</a>
    </div>

    <?php if (empty($featuredRooms)): ?>
      <div class="mr-empty">
        <div class="mr-empty-icon"><?= bi_icon('bed-double') ?></div>
        <h3 class="h5 mb-1">Belum Ada Tipe Kamar Aktif</h3>
        <p class="text-muted small mb-0">Administrator belum menambahkan tipe kamar aktif ke sistem.</p>
      </div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($featuredRooms as $rt): ?>
          <div class="col-md-6 col-lg-4">
            <article class="mr-card mr-card-hover h-100 d-flex flex-column">
              <div class="mr-room-thumb-wrap">
                <img src="<?= room_image_url($rt['primary_image'] ?? null) ?>" alt="<?= e($rt['name']) ?>" class="mr-room-thumb" loading="lazy" decoding="async" width="640" height="400">
              </div>
              <div class="p-4 d-flex flex-column flex-grow-1">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                  <h3 class="h5 mb-0"><?= e($rt['name']) ?></h3>
                  <span class="badge-mr badge-mr-navy"><?= bi_icon('users') ?>Maks. <?= (int)$rt['max_guests'] ?></span>
                </div>
                <p class="text-muted small mb-3 flex-grow-1"><?= e(mb_strimwidth((string)($rt['description'] ?? ''), 0, 115, '...')) ?></p>
                <?php if (!empty($rt['amenities'])): ?>
                  <div class="d-flex flex-wrap gap-1 mb-3">
                    <?php foreach (array_slice($rt['amenities'], 0, 4) as $am): ?>
                      <span class="badge fw-normal small" style="background: var(--mr-ivory-100); color: var(--mr-slate-900);"><?= bi_icon((string)($am['icon_key'] ?? 'sparkles'), 'me-1') ?><?= e($am['name']) ?></span>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
                <div class="pt-3 border-top">
                  <div class="d-flex justify-content-between align-items-baseline mb-3">
                    <span class="small text-muted">Tarif per malam</span>
                    <span class="fw-bold fs-5" style="color: var(--mr-navy-900);"><?= format_rupiah($rt['base_price']) ?></span>
                  </div>
                  <div class="d-flex gap-2">
                    <a href="<?= url('/rooms/' . urlencode($rt['slug'])) ?>" class="btn btn-mr-outline btn-sm flex-grow-1">Lihat Detail</a>
                    <a href="<?= url('/customer/book?room_type_id=' . (int)$rt['id'] . '&check_in=' . $today . '&check_out=' . $tomorrow . '&guests=1') ?>" class="btn btn-mr-gold btn-sm flex-grow-1">Reservasi</a>
                  </div>
                </div>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- 5. Galeri Foto Editorial / Masonry -->
  <section class="py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
      <div>
        <div class="mr-eyebrow mb-1">Galeri Properti</div>
        <h2 class="h2 mb-0">Suasana &amp; Ruang <?= e($settings['hotel_name']) ?></h2>
      </div>
      <span class="small text-muted">Klik foto untuk memperbesar</span>
    </div>

    <div class="mr-gallery-grid">
      <?php foreach ($galleryPhotos as $gp): ?>
        <button type="button" class="mr-gallery-item <?= e($gp['span']) ?>" data-lightbox-src="<?= e($gp['src']) ?>" data-lightbox-caption="<?= e($gp['caption']) ?>" aria-label="Perbesar foto <?= e($gp['caption']) ?>">
          <img src="<?= e($gp['src']) ?>" alt="<?= e($gp['caption']) ?>" loading="lazy" decoding="async">
          <div class="mr-gallery-caption"><?= e($gp['caption']) ?></div>
        </button>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 6. Fasilitas Unggulan -->
  <section class="py-5">
    <div class="mr-panel p-4 p-lg-5">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
          <div class="mr-eyebrow mb-1">Fasilitas Properti</div>
          <h2 class="h2 mb-0">Layanan Lengkap Untuk Setiap Kunjungan</h2>
        </div>
        <a href="<?= url('/facilities') ?>" class="btn btn-mr-navy btn-sm">Lihat Semua Fasilitas</a>
      </div>
      <div class="row g-3">
        <?php foreach ($facilities as $fac): ?>
          <?php
          $facImg = (!empty($fac['image_path']) && file_exists(dirname(__DIR__, 2) . '/' . ltrim((string)$fac['image_path'], '/')))
              ? url((string)$fac['image_path'])
              : hero_image_url();
          ?>
          <div class="col-sm-6 col-lg-4">
            <div class="mr-card mr-card-hover h-100 overflow-hidden d-flex flex-column">
              <div class="mr-room-thumb-wrap" style="aspect-ratio: 16/10;">
                <img src="<?= $facImg ?>" alt="<?= e($fac['name']) ?>" class="mr-room-thumb" loading="lazy" decoding="async" width="480" height="300">
              </div>
              <div class="p-3 flex-grow-1">
                <h3 class="h6 mb-1"><?= bi_icon((string)($fac['icon_key'] ?? 'sparkles'), 'me-2') ?><?= e($fac['name']) ?></h3>
                <p class="small text-muted mb-0"><?= e(mb_strimwidth((string)($fac['description'] ?? ''), 0, 100, '...')) ?></p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 7. FAQ & Call to Action -->
  <section class="py-4">
    <div class="row g-4 align-items-start mb-5">
      <div class="col-lg-4">
        <div class="mr-eyebrow mb-2">Informasi Penting</div>
        <h2 class="h3 mb-2">Pertanyaan Umum</h2>
        <p class="small text-muted mb-0">Panduan singkat pemesanan kamar, jam check-in/check-out, serta ketentuan pembatalan.</p>
      </div>
      <div class="col-lg-8">
        <div class="accordion mr-accordion" id="homeFaq">
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
                Bagaimana cara memesan kamar di <?= e($settings['hotel_name']) ?>?
              </button>
            </h3>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#homeFaq">
              <div class="accordion-body small text-muted">
                Pilih tanggal check-in, check-out, dan jumlah tamu pada kolom pencarian, pilih tipe kamar yang tersedia, lalu masuk sebagai pelanggan untuk menyelesaikan reservasi dan mendapatkan kode booking unik.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                Kapan jam check-in dan check-out?
              </button>
            </h3>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#homeFaq">
              <div class="accordion-body small text-muted">
                Jam Check-In: <strong><?= e($ciTime) ?></strong> &bull; Jam Check-Out: <strong><?= e($coTime) ?></strong>.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                Bagaimana kebijakan pembatalan reservasi?
              </button>
            </h3>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#homeFaq">
              <div class="accordion-body small text-muted">
                <?= e($settings['cancellation_policy'] ?: 'Pelanggan dapat membatalkan reservasi yang masih berstatus Menunggu Konfirmasi (pending) langsung melalui halaman Detail Reservasi.') ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="mr-card p-4 p-lg-5 border-0 text-white" style="background: var(--mr-navy-900);">
      <div class="row align-items-center g-3">
        <div class="col-lg-8">
          <div class="mr-hero-eyebrow mb-2">Reservasi Langsung</div>
          <h2 class="h3 text-white mb-2">Siap Menikmati Waktu Istirahat di <?= e($settings['hotel_name']) ?>?</h2>
          <p class="small mb-0" style="color: rgba(250, 247, 242, 0.78);">Temukan tipe kamar sesuai kebutuhan Anda dan dapatkan konfirmasi kode booking langsung dari sistem.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
          <a href="<?= url('/rooms') ?>" class="btn btn-mr-gold px-4 py-2 me-2">Pesan Kamar</a>
          <a href="<?= url('/contact') ?>" class="btn btn-outline-light px-4 py-2">Kontak</a>
        </div>
      </div>
    </div>
  </section>
</div>
