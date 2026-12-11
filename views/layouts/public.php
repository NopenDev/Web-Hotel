<?php
$activeNav = $activeNav ?? '';
$hotelName = $settings['hotel_name'] ?: 'MozaRela';
$pageTitle = $pageTitle ?? ($hotelName . ' — Sistem Pemesanan Hotel');
$metaDescription = $metaDescription ?? ($settings['description'] ?: 'Pesan kamar hotel butik MozaRela secara langsung dengan pengecekan ketersediaan real-time, tarif transparan, dan layanan hangat.');
$canonicalPath = $canonicalPath ?? (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$baseUrl = rtrim((string)app_config('base_url', '/mozarela'), '/');
if ($baseUrl !== '' && str_starts_with($canonicalPath, $baseUrl)) {
    $canonicalPath = substr($canonicalPath, strlen($baseUrl)) ?: '/';
}
$canonicalUrl = absolute_url($canonicalPath);
$metaRobots = $metaRobots ?? 'index, follow';
$ogType = $ogType ?? 'website';
$defaultOgImg = file_exists(dirname(__DIR__, 2) . '/assets/img/hero-lobby.jpg')
    ? absolute_url('/assets/img/hero-lobby.jpg')
    : absolute_url('/assets/img/placeholders/hotel-hero-placeholder.svg');
$ogImage = $ogImage ?? $defaultOgImg;
$jsonLdBlocks = $jsonLdBlocks ?? [];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e(mb_strimwidth(trim(preg_replace('/\s+/', ' ', (string)$metaDescription)), 0, 160, '...')) ?>">
  <meta name="robots" content="<?= e($metaRobots) ?>">
  <link rel="canonical" href="<?= e($canonicalUrl) ?>">

  <!-- Open Graph & Social Preview -->
  <meta property="og:site_name" content="<?= e($hotelName) ?>">
  <meta property="og:locale" content="id_ID">
  <meta property="og:type" content="<?= e($ogType) ?>">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e(mb_strimwidth(trim(preg_replace('/\s+/', ' ', (string)$metaDescription)), 0, 160, '...')) ?>">
  <meta property="og:url" content="<?= e($canonicalUrl) ?>">
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($pageTitle) ?>">
  <meta name="twitter:description" content="<?= e(mb_strimwidth(trim(preg_replace('/\s+/', ' ', (string)$metaDescription)), 0, 160, '...')) ?>">
  <meta name="twitter:image" content="<?= e($ogImage) ?>">

  <link rel="icon" type="image/svg+xml" href="<?= asset_url('brand/favicon.svg') ?>">
  <link rel="stylesheet" href="<?= asset_url('vendor/bootstrap/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('vendor/bootstrap-icons/font/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/tokens.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/app.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/print.css') ?>">

  <?php foreach ($jsonLdBlocks as $ld): ?>
  <script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
  <?php endforeach; ?>
</head>
<body>
  <a href="#main-content" class="skip-link">Langsung ke konten utama</a>
  <nav class="navbar navbar-expand-lg mr-navbar sticky-top no-print" aria-label="Navigasi Utama">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="<?= url('/') ?>">
        <img src="<?= asset_url('brand/logo-horizontal.svg') ?>" alt="<?= e($settings['hotel_name']) ?>" height="34">
      </a>
      <button class="navbar-toggler btn-icon" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Buka menu navigasi">
        <?= bi_icon('menu', 'fs-4') ?>
      </button>
      <div class="collapse navbar-collapse" id="publicNavbar">
        <ul class="navbar-nav mx-auto gap-lg-1 my-2 my-lg-0">
          <li class="nav-item">
            <a class="nav-link <?= $activeNav === 'home' ? 'active' : '' ?>" href="<?= url('/') ?>"><?= bi_icon('house', 'me-1') ?>Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeNav === 'rooms' ? 'active' : '' ?>" href="<?= url('/rooms') ?>"><?= bi_icon('bed-double', 'me-1') ?>Kamar</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeNav === 'facilities' ? 'active' : '' ?>" href="<?= url('/facilities') ?>"><?= bi_icon('sparkles', 'me-1') ?>Fasilitas</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeNav === 'about' ? 'active' : '' ?>" href="<?= url('/about') ?>">Tentang</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeNav === 'contact' ? 'active' : '' ?>" href="<?= url('/contact') ?>"><?= bi_icon('map-pin', 'me-1') ?>Kontak</a>
          </li>
        </ul>
        <div class="d-flex flex-wrap align-items-center gap-2">
          <?php if ($currentUser): ?>
            <?php $dashUrl = url(role_dashboard_path((string)$currentUser['role'])); ?>
            <a href="<?= $dashUrl ?>" class="btn btn-mr-outline btn-sm">
              <?= bi_icon('user', 'me-1') ?><?= e($currentUser['full_name']) ?> (<?= e(role_label((string)$currentUser['role'])) ?>)
            </a>
            <?php if ($currentUser['role'] === 'customer'): ?>
              <a href="<?= url('/customer/search') ?>" class="btn btn-mr-gold btn-sm">Reservasi</a>
            <?php endif; ?>
            <form method="post" action="<?= url('/logout') ?>" class="d-inline">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-mr-outline btn-sm btn-icon" title="Keluar" aria-label="Keluar dari akun">
                <?= bi_icon('logout') ?>
              </button>
            </form>
          <?php else: ?>
            <a href="<?= url('/login') ?>" class="btn btn-mr-outline btn-sm">Masuk</a>
            <a href="<?= url('/rooms') ?>" class="btn btn-mr-gold btn-sm">Reservasi</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>

  <main id="main-content" tabindex="-1">
    <?php if (empty($hideContainerFlash)): ?>
      <div class="container pt-3">
        <?php require dirname(__DIR__) . '/partials/flash.php'; ?>
      </div>
    <?php endif; ?>
    <?= $content ?>
  </main>

  <footer class="mr-footer no-print">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-5">
          <div class="d-flex align-items-center gap-2 mb-3">
            <img src="<?= asset_url('brand/logo-mark.svg') ?>" alt="<?= e($settings['hotel_name']) ?>" height="36">
            <span class="fs-4 font-display text-white fw-semibold"><?= e($settings['hotel_name']) ?></span>
          </div>
          <p class="small mb-2"><?= e($settings['tagline'] ?: 'Stay Elegant, Feel at Home.') ?></p>
          <p class="small text-white-50 mb-0">
            Sistem Informasi Pemesanan Hotel berbasis web (PHP 8 Native, MySQL InnoDB, Bootstrap 5).
          </p>
        </div>
        <div class="col-6 col-lg-3">
          <h6 class="text-white text-uppercase small fw-bold mb-3">Navigasi</h6>
          <ul class="list-unstyled small d-grid gap-2">
            <li><a href="<?= url('/') ?>">Beranda</a></li>
            <li><a href="<?= url('/rooms') ?>">Katalog Kamar</a></li>
            <li><a href="<?= url('/facilities') ?>">Fasilitas Hotel</a></li>
            <li><a href="<?= url('/about') ?>">Tentang Hotel</a></li>
            <li><a href="<?= url('/contact') ?>">Lokasi &amp; Kontak</a></li>
          </ul>
        </div>
        <div class="col-6 col-lg-4">
          <h6 class="text-white text-uppercase small fw-bold mb-3">Informasi Kontak</h6>
          <ul class="list-unstyled small d-grid gap-2">
            <?php if (!empty($settings['address'])): ?>
              <li><?= bi_icon('map-pin', 'me-2') ?><?= e($settings['address']) ?></li>
            <?php endif; ?>
            <?php if (!empty($settings['phone'])): ?>
              <li><?= bi_icon('phone', 'me-2') ?><a href="tel:<?= e($settings['phone']) ?>"><?= e($settings['phone']) ?></a></li>
            <?php endif; ?>
            <?php if (!empty($settings['email'])): ?>
              <li><?= bi_icon('mail', 'me-2') ?><a href="mailto:<?= e($settings['email']) ?>"><?= e($settings['email']) ?></a></li>
            <?php endif; ?>
            <?php if (empty($settings['address']) && empty($settings['phone']) && empty($settings['email'])): ?>
              <li class="text-white-50">Detail kontak resmi belum diatur oleh administrator hotel.</li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
      <hr class="border-light opacity-25 my-4">
      <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center small text-white-50 gap-2">
        <span>&copy; <?= date('Y') ?> <?= e($settings['hotel_name']) ?>. Proyek UAS Pemrograman Web.</span>
        <span>Pembayaran pada sistem ini bersifat simulasi.</span>
      </div>
    </div>
  </footer>

  <!-- Editorial Photo Gallery Lightbox Modal -->
  <div class="modal fade" id="mrLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content bg-dark border-0 overflow-hidden">
        <div class="position-relative">
          <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal" aria-label="Tutup pratinjau foto"></button>
          <img id="mrLightboxImg" src="" alt="" class="w-100" style="max-height: 78vh; object-fit: contain; background: #191816;">
        </div>
        <div class="px-4 py-3 text-white-50 small" id="mrLightboxCaption"></div>
      </div>
    </div>
  </div>

  <script src="<?= asset_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= asset_url('js/app.js') ?>"></script>
</body>
</html>
