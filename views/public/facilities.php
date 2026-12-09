<div class="container py-5">
  <div class="row align-items-end g-3 mb-5">
    <div class="col-lg-8">
      <div class="mr-eyebrow mb-2">Layanan &amp; Kenyamanan Properti</div>
      <h1 class="display-6 mb-2">Fasilitas <?= e($settings['hotel_name']) ?></h1>
      <p class="text-muted mb-0">
        Nikmati beragam fasilitas pendukung untuk kebutuhan istirahat, bersantap, maupun agenda bisnis dan pertemuan Anda di <?= e($settings['hotel_name']) ?>.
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
    <div class="row g-4">
      <?php foreach ($facilities as $fac): ?>
        <?php
        $facImg = (!empty($fac['image_path']) && file_exists(dirname(__DIR__, 2) . '/' . ltrim((string)$fac['image_path'], '/')))
            ? url((string)$fac['image_path'])
            : hero_image_url();
        ?>
        <div class="col-md-6 col-lg-4">
          <article class="mr-card mr-card-hover h-100 d-flex flex-column overflow-hidden">
            <div class="mr-room-thumb-wrap">
              <img src="<?= $facImg ?>" alt="<?= e($fac['name']) ?> — <?= e($settings['hotel_name']) ?>" class="mr-room-thumb" loading="lazy" decoding="async" width="640" height="400">
            </div>
            <div class="p-4 d-flex flex-column flex-grow-1">
              <div class="d-flex align-items-center gap-2 mb-2">
                <span class="mr-kpi-icon" style="width: 36px; height: 36px; font-size: 1rem;">
                  <?= bi_icon((string)($fac['icon_key'] ?? 'sparkles')) ?>
                </span>
                <h2 class="h5 mb-0"><?= e($fac['name']) ?></h2>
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
