<?php
$featuredFacs = array_slice($facilities, 0, 2);
$otherFacs = array_slice($facilities, 2);
?>
<div class="container py-5">
  <div class="row align-items-end g-3 mb-5">
    <div class="col-lg-8">
      <div class="mr-eyebrow mb-2">Layanan &amp; Kenyamanan Properti</div>
      <h1 class="display-6 mb-2">Fasilitas <?= e($settings['hotel_name']) ?></h1>
      <p class="text-muted mb-0">
        Setiap ruang dirancang untuk menunjang waktu istirahat, bersantap, maupun agenda bisnis dan pertemuan Anda dengan tenang.
      </p>
    </div>
    <div class="col-lg-4 text-lg-end">
      <a href="<?= url('/rooms') ?>" class="btn btn-mr-gold">
        <?= bi_icon('bed-double', 'me-2') ?>Lihat Kamar Tersedia
      </a>
    </div>
  </div>

  <?php if (empty($facilities)): ?>
    <div class="mr-empty">
      <div class="mr-empty-icon"><?= bi_icon('sparkles') ?></div>
      <h2 class="h5">Belum Ada Fasilitas Aktif</h2>
      <p class="small text-muted mb-0">Administrator belum menambahkan fasilitas hotel.</p>
    </div>
  <?php else: ?>
    <!-- Flagship Alternating Editorial Showcases -->
    <div class="d-grid gap-4 mb-5">
      <?php foreach ($featuredFacs as $idx => $fac): ?>
        <?php
        $facImg = (!empty($fac['image_path']) && file_exists(dirname(__DIR__, 2) . '/' . ltrim((string)$fac['image_path'], '/')))
            ? url((string)$fac['image_path'])
            : hero_image_url();
        $reverse = ($idx % 2 === 1);
        ?>
        <article class="mr-card overflow-hidden">
          <div class="row g-0 align-items-center <?= $reverse ? 'flex-lg-row-reverse' : '' ?>">
            <div class="col-lg-7">
              <img src="<?= $facImg ?>" alt="<?= e($fac['name']) ?>" class="w-100 h-100" style="min-height: 290px; max-height: 380px; object-fit: cover;" loading="lazy" decoding="async" width="900" height="540">
            </div>
            <div class="col-lg-5 p-4 p-lg-5">
              <div class="mr-kpi-icon mb-3"><?= bi_icon((string)($fac['icon_key'] ?? 'sparkles')) ?></div>
              <div class="mr-eyebrow mb-1">Fasilitas Unggulan</div>
              <h2 class="h3 mb-3"><?= e($fac['name']) ?></h2>
              <p class="text-muted mb-4"><?= e($fac['description'] ?: 'Informasi detail fasilitas tersedia di meja resepsionis.') ?></p>
              <a href="<?= url('/rooms') ?>" class="btn btn-mr-outline btn-sm">Pesan Kamar &amp; Nikmati Fasilitas</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <!-- Remaining Facilities Grid -->
    <?php if (!empty($otherFacs)): ?>
      <div class="mb-3">
        <div class="mr-eyebrow mb-1">Fasilitas Pendukung</div>
        <h2 class="h4 mb-0">Layanan Lainnya di Properti</h2>
      </div>
      <div class="row g-4">
        <?php foreach ($otherFacs as $fac): ?>
          <?php
          $facImg = (!empty($fac['image_path']) && file_exists(dirname(__DIR__, 2) . '/' . ltrim((string)$fac['image_path'], '/')))
              ? url((string)$fac['image_path'])
              : hero_image_url();
          ?>
          <div class="col-md-6">
            <article class="mr-card mr-card-hover h-100 d-flex flex-column overflow-hidden">
              <div class="mr-room-thumb-wrap">
                <img src="<?= $facImg ?>" alt="<?= e($fac['name']) ?> — <?= e($settings['hotel_name']) ?>" class="mr-room-thumb" loading="lazy" decoding="async" width="640" height="400">
              </div>
              <div class="p-4 d-flex flex-column flex-grow-1">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <span class="mr-kpi-icon" style="width: 36px; height: 36px; font-size: 1rem;">
                    <?= bi_icon((string)($fac['icon_key'] ?? 'sparkles')) ?>
                  </span>
                  <h3 class="h5 mb-0"><?= e($fac['name']) ?></h3>
                </div>
                <p class="small text-muted mb-0 flex-grow-1">
                  <?= e($fac['description'] ?: 'Informasi detail fasilitas tersedia di meja resepsionis.') ?>
                </p>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>

  <div class="mr-panel p-4 p-lg-5 mt-5">
    <div class="row align-items-center g-3">
      <div class="col-lg-8">
        <h2 class="h4 mb-1">Butuh Informasi Ruang Pertemuan atau Acara Khusus?</h2>
        <p class="small text-muted mb-0">Hubungi tim resepsionis kami untuk penjadwalan ruang pertemuan, paket sarapan, atau kebutuhan menginap rombongan.</p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="<?= url('/contact') ?>" class="btn btn-mr-navy px-4">Hubungi Resepsionis</a>
      </div>
    </div>
  </div>
</div>
