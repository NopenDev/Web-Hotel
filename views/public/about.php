<div class="container py-5">
  <div class="row g-4 align-items-center mb-5">
    <div class="col-lg-6">
      <div class="text-uppercase small fw-bold mb-2" style="color: var(--mr-gold-600); letter-spacing: .12em;">Tentang Properti</div>
      <h1 class="h1 mb-3"><?= e($settings['hotel_name']) ?></h1>
      <p class="lead text-muted mb-3"><?= e($settings['tagline'] ?: 'Stay Elegant, Feel at Home.') ?></p>
      <p class="text-muted">
        <?= nl2br(e($settings['description'] ?: 'Profil lengkap hotel dapat diisi oleh administrator melalui halaman Pengaturan Hotel. MozaRela dirancang sebagai properti hotel tunggal yang mengutamakan kenyamanan, kejelasan reservasi, dan pelayanan terstruktur.')) ?>
      </p>
    </div>
    <div class="col-lg-6">
      <div class="mr-card p-2">
        <img src="<?= hero_image_url() ?>" alt="Suasana Properti <?= e($settings['hotel_name']) ?>" class="img-fluid rounded-3 w-100" style="aspect-ratio: 16/10; object-fit: cover;" loading="lazy" decoding="async" width="800" height="500">
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="mr-card p-4 h-100">
        <div class="mr-kpi-icon mb-3"><?= bi_icon('calendar-check') ?></div>
        <h3 class="h5">Jam Check-In &amp; Check-Out</h3>
        <p class="small text-muted mb-0">
          Check-In: <strong><?= !empty($settings['check_in_time']) ? e(substr((string)$settings['check_in_time'], 0, 5)) : 'Belum diatur admin' ?></strong><br>
          Check-Out: <strong><?= !empty($settings['check_out_time']) ? e(substr((string)$settings['check_out_time'], 0, 5)) : 'Belum diatur admin' ?></strong>
        </p>
      </div>
    </div>
    <div class="col-md-8">
      <div class="mr-card p-4 h-100">
        <div class="mr-kpi-icon mb-3"><?= bi_icon('shield') ?></div>
        <h3 class="h5">Kebijakan Reservasi &amp; Pembatalan</h3>
        <p class="small text-muted mb-0">
          <?= nl2br(e($settings['cancellation_policy'] ?: 'Kebijakan pembatalan resmi dapat dikonfigurasi oleh admin pada Pengaturan Hotel. Secara default sistem, pelanggan dapat membatalkan reservasi yang masih berstatus Menunggu Konfirmasi (pending).')) ?>
        </p>
      </div>
    </div>
  </div>
</div>
