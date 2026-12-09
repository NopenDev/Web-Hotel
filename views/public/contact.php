<?php
$hasAddress  = !empty(trim((string)($settings['address'] ?? '')));
$hasPhone    = !empty(trim((string)($settings['phone'] ?? '')));
$hasEmail    = !empty(trim((string)($settings['email'] ?? '')));
$hasWhatsapp = !empty(trim((string)($settings['whatsapp'] ?? '')));
$hasAny      = $hasAddress || $hasPhone || $hasEmail || $hasWhatsapp;
?>
<div class="container py-5">
  <div class="mb-4">
    <div class="text-uppercase small fw-bold" style="color: var(--mr-gold-600); letter-spacing: .12em;">Hubungi Kami</div>
    <h1 class="h2 mb-2">Lokasi &amp; Kontak <?= e($settings['hotel_name']) ?></h1>
    <p class="text-muted">Informasi lokasi dan saluran komunikasi resmi ditampilkan berdasarkan data yang dikonfigurasi oleh admin hotel.</p>
  </div>

  <?php if (!$hasAny): ?>
    <div class="mr-empty">
      <div class="mr-empty-icon"><?= bi_icon('map-pin') ?></div>
      <h5 class="mb-2">Kontak Resmi Belum Dikonfigurasi</h5>
      <p class="text-muted small mb-0" style="max-width: 520px; margin: 0 auto;">
        Sesuai aturan proyek, alamat, nomor telepon, email, dan WhatsApp tidak dikarang. Administrator dapat mengisi informasi resmi melalui menu <strong>Admin &rarr; Pengaturan Hotel</strong>.
      </p>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php if ($hasAddress): ?>
        <div class="col-md-6">
          <div class="mr-card p-4 h-100">
            <div class="mr-kpi-icon mb-3"><?= bi_icon('map-pin') ?></div>
            <h2 class="h5 mb-2">Alamat Properti</h2>
            <p class="text-muted mb-0"><?= nl2br(e($settings['address'])) ?></p>
          </div>
        </div>
      <?php endif; ?>
      <?php if ($hasPhone): ?>
        <div class="col-md-6">
          <div class="mr-card p-4 h-100">
            <div class="mr-kpi-icon mb-3"><?= bi_icon('phone') ?></div>
            <h2 class="h5 mb-2">Telepon</h2>
            <a href="tel:<?= e($settings['phone']) ?>" class="fs-5 text-decoration-none fw-semibold"><?= e($settings['phone']) ?></a>
          </div>
        </div>
      <?php endif; ?>
      <?php if ($hasEmail): ?>
        <div class="col-md-6">
          <div class="mr-card p-4 h-100">
            <div class="mr-kpi-icon mb-3"><?= bi_icon('mail') ?></div>
            <h2 class="h5 mb-2">Email</h2>
            <a href="mailto:<?= e($settings['email']) ?>" class="fs-5 text-decoration-none fw-semibold"><?= e($settings['email']) ?></a>
          </div>
        </div>
      <?php endif; ?>
      <?php if ($hasWhatsapp): ?>
        <div class="col-md-6">
          <div class="mr-card p-4 h-100">
            <div class="mr-kpi-icon mb-3"><?= bi_icon('phone') ?></div>
            <h2 class="h5 mb-2">WhatsApp</h2>
            <p class="fs-5 fw-semibold mb-0"><?= e($settings['whatsapp']) ?></p>
          </div>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>
