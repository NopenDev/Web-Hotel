<div class="container py-5">
  <div class="row g-4 g-lg-5 align-items-center mb-5">
    <div class="col-lg-6">
      <div class="mr-eyebrow mb-2">Tentang Properti</div>
      <h1 class="display-6 mb-3"><?= e($settings['hotel_name']) ?></h1>
      <p class="lead text-muted mb-3"><?= e($settings['tagline'] ?: 'Stay Elegant, Feel at Home.') ?></p>
      <p class="text-muted mb-4">
        <?= nl2br(e($settings['description'] ?: 'Profil lengkap hotel dapat diisi oleh administrator melalui halaman Pengaturan Hotel. MozaRela dirancang sebagai properti hotel butik yang mengutamakan kenyamanan, kejelasan reservasi, dan pelayanan terstruktur.')) ?>
      </p>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= url('/rooms') ?>" class="btn btn-mr-gold">Lihat Koleksi Kamar</a>
        <a href="<?= url('/facilities') ?>" class="btn btn-mr-outline">Jelajahi Fasilitas</a>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="row g-3">
        <div class="col-12">
          <img src="<?= hero_image_url() ?>" alt="Suasana Lobi <?= e($settings['hotel_name']) ?>" class="img-fluid rounded-4 shadow-sm w-100" style="height: 240px; object-fit: cover;" loading="lazy" decoding="async" width="800" height="450">
        </div>
        <div class="col-6">
          <img src="<?= asset_url('img/uploads/fac_pool.jpg') ?>" alt="Kolam Renang <?= e($settings['hotel_name']) ?>" class="img-fluid rounded-4 shadow-sm w-100" style="height: 160px; object-fit: cover;" loading="lazy" decoding="async" width="400" height="250">
        </div>
        <div class="col-6">
          <img src="<?= asset_url('img/uploads/fac_resto.jpg') ?>" alt="Restoran <?= e($settings['hotel_name']) ?>" class="img-fluid rounded-4 shadow-sm w-100" style="height: 160px; object-fit: cover;" loading="lazy" decoding="async" width="400" height="250">
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="mr-card p-4 h-100">
        <div class="mr-kpi-icon mb-3"><?= bi_icon('calendar-check') ?></div>
        <h2 class="h5">Jam Check-In &amp; Check-Out</h2>
        <p class="small text-muted mb-0">
          Check-In: <strong><?= !empty($settings['check_in_time']) ? e(substr((string)$settings['check_in_time'], 0, 5)) : 'Belum diatur admin' ?></strong><br>
          Check-Out: <strong><?= !empty($settings['check_out_time']) ? e(substr((string)$settings['check_out_time'], 0, 5)) : 'Belum diatur admin' ?></strong>
        </p>
      </div>
    </div>
    <div class="col-md-8">
      <div class="mr-card p-4 h-100">
        <div class="mr-kpi-icon mb-3"><?= bi_icon('shield') ?></div>
        <h2 class="h5">Kebijakan Reservasi &amp; Pembatalan</h2>
        <p class="small text-muted mb-0">
          <?= nl2br(e($settings['cancellation_policy'] ?: 'Kebijakan pembatalan resmi dapat dikonfigurasi oleh admin pada Pengaturan Hotel. Secara default sistem, pelanggan dapat membatalkan reservasi yang masih berstatus Menunggu Konfirmasi (pending).')) ?>
        </p>
      </div>
    </div>
  </div>
</div>
