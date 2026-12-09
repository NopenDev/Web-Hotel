<?php
$hasAddress  = !empty(trim((string)($settings['address'] ?? '')));
$hasPhone    = !empty(trim((string)($settings['phone'] ?? '')));
$hasEmail    = !empty(trim((string)($settings['email'] ?? '')));
$hasWhatsapp = !empty(trim((string)($settings['whatsapp'] ?? '')));
$hasAny      = $hasAddress || $hasPhone || $hasEmail || $hasWhatsapp;
?>
<div class="container py-5">
  <div class="row align-items-end g-3 mb-5">
    <div class="col-lg-8">
      <div class="mr-eyebrow mb-2">Hubungi Kami</div>
      <h1 class="display-6 mb-2">Lokasi &amp; Kontak <?= e($settings['hotel_name']) ?></h1>
      <p class="text-muted mb-0">Informasi alamat dan saluran komunikasi resmi ditampilkan langsung dari pengaturan properti hotel.</p>
    </div>
    <div class="col-lg-4 text-lg-end">
      <a href="<?= url('/rooms') ?>" class="btn btn-mr-gold">
        <?= bi_icon('bed-double', 'me-2') ?>Cek Ketersediaan Kamar
      </a>
    </div>
  </div>

  <?php if (!$hasAny): ?>
    <div class="mr-empty">
      <div class="mr-empty-icon"><?= bi_icon('map-pin') ?></div>
      <h2 class="h5 mb-2">Kontak Resmi Belum Dikonfigurasi</h2>
      <p class="text-muted small mb-0" style="max-width: 520px; margin: 0 auto;">
        Administrator dapat mengisi alamat, nomor telepon, email, dan WhatsApp resmi melalui menu <strong>Admin &rarr; Pengaturan Hotel</strong>.
      </p>
    </div>
  <?php else: ?>
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-7">
        <div class="row g-3 h-100">
          <?php if ($hasAddress): ?>
            <div class="col-12">
              <div class="mr-card p-4 h-100">
                <div class="d-flex align-items-start gap-3">
                  <div class="mr-kpi-icon flex-shrink-0"><?= bi_icon('map-pin') ?></div>
                  <div>
                    <h2 class="h5 mb-1">Alamat Properti</h2>
                    <p class="text-muted mb-0"><?= nl2br(e($settings['address'])) ?></p>
                  </div>
                </div>
              </div>
            </div>
          <?php endif; ?>
          <?php if ($hasPhone): ?>
            <div class="col-md-6">
              <div class="mr-card p-4 h-100">
                <div class="mr-kpi-icon mb-3"><?= bi_icon('phone') ?></div>
                <h2 class="h6 mb-1">Telepon Resepsionis</h2>
                <a href="tel:<?= e($settings['phone']) ?>" class="fs-5 text-decoration-none fw-semibold"><?= e($settings['phone']) ?></a>
              </div>
            </div>
          <?php endif; ?>
          <?php if ($hasWhatsapp): ?>
            <div class="col-md-6">
              <div class="mr-card p-4 h-100">
                <div class="mr-kpi-icon mb-3"><?= bi_icon('phone') ?></div>
                <h2 class="h6 mb-1">WhatsApp</h2>
                <p class="fs-5 fw-semibold mb-0"><?= e($settings['whatsapp']) ?></p>
              </div>
            </div>
          <?php endif; ?>
          <?php if ($hasEmail): ?>
            <div class="col-12">
              <div class="mr-card p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                  <div class="mr-kpi-icon flex-shrink-0"><?= bi_icon('mail') ?></div>
                  <div>
                    <h2 class="h6 mb-1">Email Resmi</h2>
                    <a href="mailto:<?= e($settings['email']) ?>" class="fs-5 text-decoration-none fw-semibold"><?= e($settings['email']) ?></a>
                  </div>
                </div>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="mr-card overflow-hidden h-100 d-flex flex-column">
          <img src="<?= asset_url('img/uploads/fac_reception.jpg') ?>" alt="Meja Resepsionis <?= e($settings['hotel_name']) ?>" class="w-100" style="height: 240px; object-fit: cover;" loading="lazy" decoding="async">
          <div class="p-4 flex-grow-1 d-flex flex-column justify-content-between">
            <div>
              <h2 class="h5 mb-2">Layanan Resepsionis</h2>
              <p class="small text-muted mb-3">
                Check-In: <strong><?= !empty($settings['check_in_time']) ? e(substr((string)$settings['check_in_time'], 0, 5)) : '14:00' ?></strong> &bull;
                Check-Out: <strong><?= !empty($settings['check_out_time']) ? e(substr((string)$settings['check_out_time'], 0, 5)) : '12:00' ?></strong>
              </p>
            </div>
            <a href="<?= url('/rooms') ?>" class="btn btn-mr-navy w-100">Mulai Pemesanan Kamar</a>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>
