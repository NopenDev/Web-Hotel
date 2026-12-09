<?php
$today = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime('+1 day'));
$ciTime = !empty($settings['check_in_time']) ? substr((string)$settings['check_in_time'], 0, 5) : '14:00';
$coTime = !empty($settings['check_out_time']) ? substr((string)$settings['check_out_time'], 0, 5) : '12:00';
?>
<section class="mr-hero">
  <img src="<?= hero_image_url() ?>" alt="Lobi <?= e($settings['hotel_name']) ?>" class="mr-hero-bg" fetchpriority="high" decoding="async" width="1600" height="900">
  <div class="mr-hero-overlay" aria-hidden="true"></div>
  <div class="container mr-hero-inner">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <div class="mr-hero-eyebrow mb-3">Boutique Hospitality &bull; <?= e($settings['hotel_name']) ?></div>
        <h1 class="mb-3"><?= e($settings['tagline'] ?: 'Stay Elegant, Feel at Home.') ?></h1>
        <p class="lead text-white mb-4" style="max-width: 580px; opacity: 0.92;">
          <?= e($settings['description'] ?: 'Ruang singgah bernuansa warm minimalist yang tenang, terkurasi, dan terhubung langsung dengan sistem pemesanan kamar real-time tanpa perantara.') ?>
        </p>
        <div class="d-flex flex-wrap gap-2">
          <a href="<?= url('/rooms') ?>" class="btn btn-mr-gold px-4 py-2">
            <?= bi_icon('bed-double', 'me-2') ?>Jelajahi Koleksi Kamar
          </a>
          <a href="<?= url('/facilities') ?>" class="btn btn-outline-light px-4 py-2">
            <?= bi_icon('sparkles', 'me-2') ?>Fasilitas &amp; Meeting
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="container">
  <!-- Floating Availability Search Dock -->
  <div class="mr-search-dock">
    <form method="get" action="<?= url('/rooms') ?>" data-date-range class="row g-3 align-items-end">
      <div class="col-md-3">
        <label class="form-label small fw-semibold text-muted" for="home_ci"><?= bi_icon('calendar', 'me-1') ?>Tanggal Check-In</label>
        <input type="date" id="home_ci" name="check_in" class="form-control" min="<?= $today ?>" value="<?= $today ?>" required>
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold text-muted" for="home_co"><?= bi_icon('calendar', 'me-1') ?>Tanggal Check-Out</label>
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
          <?= bi_icon('search', 'me-2') ?>Cek Ketersediaan
        </button>
      </div>
    </form>
  </div>

  <!-- Hotel Highlights Strip (inspired by full-service Indonesian hotel sites) -->
  <section class="pt-5 pb-3">
    <div class="row g-3 text-center">
      <div class="col-6 col-md-3">
        <div class="mr-card p-3 h-100">
          <div class="fw-bold fs-4 font-display" style="color: var(--mr-navy-900);"><?= count($featuredRooms) ?>+ Tipe</div>
          <div class="small text-muted">Pilihan Kamar Terkurasi</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="mr-card p-3 h-100">
          <div class="fw-bold fs-4 font-display" style="color: var(--mr-navy-900);"><?= e($ciTime) ?> / <?= e($coTime) ?></div>
          <div class="small text-muted">Jam Check-In &amp; Check-Out</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="mr-card p-3 h-100">
          <div class="fw-bold fs-4 font-display" style="color: var(--mr-navy-900);">24 Jam</div>
          <div class="small text-muted">Resepsionis &amp; Keamanan</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="mr-card p-3 h-100">
          <div class="fw-bold fs-4 font-display" style="color: var(--mr-navy-900);">Real-Time</div>
          <div class="small text-muted">Konfirmasi Booking Langsung</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Editorial Story & Core Advantages -->
  <section class="py-5">
    <div class="row align-items-center g-4 g-lg-5">
      <div class="col-lg-5">
        <div class="mr-eyebrow mb-2">Ketenangan Dalam Setiap Detail</div>
        <h2 class="display-6 mb-3">Pengalaman Menginap yang Hangat dan Terukur</h2>
        <p class="text-muted mb-4">
          Dirancang dengan pendekatan <em>quiet luxury</em>, <?= e($settings['hotel_name']) ?> memadukan pencahayaan alami, material kayu hangat, ruang pertemuan representatif, serta proses reservasi daring yang transparan.
        </p>
        <div class="d-flex flex-wrap gap-2">
          <a href="<?= url('/about') ?>" class="btn btn-mr-navy">Profil Hotel</a>
          <a href="<?= url('/contact') ?>" class="btn btn-mr-outline">Lokasi &amp; Kontak</a>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="row g-3">
          <div class="col-sm-4">
            <div class="mr-card p-4 h-100">
              <div class="mr-kpi-icon mb-3"><?= bi_icon('calendar-check') ?></div>
              <h3 class="h6 mb-1">Alokasi Otomatis</h3>
              <p class="small text-muted mb-0">Unit kamar aktif dialokasikan langsung oleh server tanpa risiko bentrok jadwal.</p>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="mr-card p-4 h-100">
              <div class="mr-kpi-icon mb-3"><?= bi_icon('shield') ?></div>
              <h3 class="h6 mb-1">Tarif Terkunci</h3>
              <p class="small text-muted mb-0">Harga per malam dikunci sebagai <em>snapshot</em> sejak reservasi dibuat.</p>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="mr-card p-4 h-100">
              <div class="mr-kpi-icon mb-3"><?= bi_icon('credit-card') ?></div>
              <h3 class="h6 mb-1">Verifikasi Jelas</h3>
              <p class="small text-muted mb-0">Riwayat reservasi dan status pembayaran simulasi terpantau transparan.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Featured Room Types -->
  <section class="py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
      <div>
        <div class="mr-eyebrow mb-1">Koleksi Akomodasi</div>
        <h2 class="h2 mb-0">Tipe Kamar Pilihan</h2>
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
                <p class="text-muted small mb-3 flex-grow-1"><?= e(mb_strimwidth((string)($rt['description'] ?? ''), 0, 120, '...')) ?></p>
                <?php if (!empty($rt['amenities'])): ?>
                  <div class="d-flex flex-wrap gap-1 mb-3">
                    <?php foreach (array_slice($rt['amenities'], 0, 4) as $am): ?>
                      <span class="badge bg-light text-dark border fw-normal small"><?= bi_icon((string)($am['icon_key'] ?? 'sparkles'), 'me-1') ?><?= e($am['name']) ?></span>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                  <div>
                    <div class="small text-muted">Mulai dari</div>
                    <div class="fw-bold" style="color: var(--mr-navy-900);"><?= format_rupiah($rt['base_price']) ?> <span class="small fw-normal text-muted">/ malam</span></div>
                  </div>
                  <a href="<?= url('/rooms/' . urlencode($rt['slug'])) ?>" class="btn btn-mr-navy btn-sm px-3">Detail &amp; Pesan</a>
                </div>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- Hotel Facilities & MICE Showcase -->
  <section class="py-5">
    <div class="mr-panel p-4 p-lg-5">
      <div class="row align-items-center g-4">
        <div class="col-lg-4">
          <div class="mr-eyebrow mb-2">Fasilitas &amp; Ruang Pertemuan</div>
          <h2 class="h3 mb-3">Kenyamanan Lengkap Untuk Bisnis &amp; Keluarga</h2>
          <p class="text-muted small mb-4">Seluruh fasilitas umum, restoran sarapan, hingga ruang pertemuan dikelola langsung oleh administrator properti.</p>
          <a href="<?= url('/facilities') ?>" class="btn btn-mr-navy btn-sm">Lihat Semua Fasilitas</a>
        </div>
        <div class="col-lg-8">
          <div class="row g-3">
            <?php foreach ($facilities as $fac): ?>
              <?php
              $facImg = (!empty($fac['image_path']) && file_exists(dirname(__DIR__, 2) . '/' . ltrim((string)$fac['image_path'], '/')))
                  ? url((string)$fac['image_path'])
                  : hero_image_url();
              ?>
              <div class="col-sm-6 col-md-4">
                <div class="mr-card mr-card-hover h-100 overflow-hidden d-flex flex-column">
                  <div class="mr-room-thumb-wrap" style="aspect-ratio: 16/9;">
                    <img src="<?= $facImg ?>" alt="<?= e($fac['name']) ?>" class="mr-room-thumb" loading="lazy" decoding="async" width="480" height="270">
                  </div>
                  <div class="p-3 flex-grow-1">
                    <h3 class="h6 mb-1"><?= bi_icon((string)($fac['icon_key'] ?? 'sparkles'), 'me-1 text-warning') ?><?= e($fac['name']) ?></h3>
                    <p class="small text-muted mb-0"><?= e(mb_strimwidth((string)($fac['description'] ?? ''), 0, 85, '...')) ?></p>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
            <?php if (empty($facilities)): ?>
              <div class="col-12"><p class="text-muted small mb-0">Belum ada fasilitas hotel yang dipublikasikan.</p></div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ & Direct Booking CTA -->
  <section class="py-4">
    <div class="row g-4 align-items-start mb-5">
      <div class="col-lg-4">
        <div class="mr-eyebrow mb-2">Informasi Penting</div>
        <h2 class="h3 mb-2">Pertanyaan Umum</h2>
        <p class="small text-muted mb-0">Ringkasan alur pemesanan, jadwal check-in/check-out, serta kebijakan pembatalan di <?= e($settings['hotel_name']) ?>.</p>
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
                Pilih tanggal check-in, check-out, dan jumlah tamu melalui bilah pencarian, pilih tipe kamar yang tersedia, lalu masuk sebagai pelanggan untuk menyelesaikan reservasi dan menerima kode booking unik.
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

    <div class="mr-card p-4 p-lg-5 text-white border-0" style="background: linear-gradient(120deg, var(--mr-navy-900) 0%, #243F60 100%);">
      <div class="row align-items-center g-3">
        <div class="col-lg-8">
          <div class="mr-hero-eyebrow mb-1">Reservasi Langsung</div>
          <h2 class="h3 text-white mb-1">Siap Merencanakan Kunjungan Anda?</h2>
          <p class="small text-white-50 mb-0">Cek ketersediaan kamar sekarang atau hubungi meja resepsionis kami untuk informasi lebih lanjut.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
          <a href="<?= url('/rooms') ?>" class="btn btn-mr-gold px-4 py-2 me-2">Cari Kamar</a>
          <a href="<?= url('/contact') ?>" class="btn btn-outline-light px-4 py-2">Hubungi Kami</a>
        </div>
      </div>
    </div>
  </section>
</div>
