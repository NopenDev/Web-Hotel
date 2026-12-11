<?php
$activeNav = $activeNav ?? '';
$role = (string)($currentUser['role'] ?? 'customer');
$isAdmin = ($role === 'admin');
$isWorker = ($role === 'worker');
$pageTitle = $pageTitle ?? (role_label($role) . ' — ' . $settings['hotel_name']);
$headerTitle = $headerTitle ?? 'Dashboard';

// Real DB notifications (never fake counts)
$notifications = [];
try {
    $pdoNotif = Database::getConnection();
    if ($isAdmin) {
        $pRes = (int)$pdoNotif->query("SELECT COUNT(*) FROM reservations WHERE status = 'pending'")->fetchColumn();
        $pPay = (int)$pdoNotif->query("SELECT COUNT(*) FROM payments WHERE payment_status = 'pending_verification'")->fetchColumn();
        if ($pRes > 0) {
            $notifications[] = ['label' => "{$pRes} reservasi menunggu konfirmasi", 'url' => url('/admin/reservations?status=pending')];
        }
        if ($pPay > 0) {
            $notifications[] = ['label' => "{$pPay} pembayaran menunggu verifikasi", 'url' => url('/admin/payments?status=pending_verification')];
        }
        $oIss = (int)$pdoNotif->query("SELECT COUNT(*) FROM room_issue_reports WHERE status IN ('open','in_progress')")->fetchColumn();
        if ($oIss > 0) {
            $notifications[] = ['label' => "{$oIss} laporan masalah kamar dari Worker", 'url' => url('/admin/workers')];
        }
    } elseif ($isWorker) {
        $arrC = (int)$pdoNotif->query("SELECT COUNT(*) FROM reservations WHERE status = 'confirmed'")->fetchColumn();
        $clnC = (int)$pdoNotif->query("SELECT COUNT(*) FROM rooms WHERE operational_status = 'cleaning'")->fetchColumn();
        if ($arrC > 0) {
            $notifications[] = ['label' => "{$arrC} tamu siap Check-In", 'url' => url('/worker/arrivals')];
        }
        if ($clnC > 0) {
            $notifications[] = ['label' => "{$clnC} kamar perlu dibersihkan", 'url' => url('/worker/rooms')];
        }
    } elseif ($currentUser) {
        $stN = $pdoNotif->prepare("SELECT booking_code, status, id FROM reservations WHERE user_id = :uid AND status IN ('pending','confirmed') ORDER BY updated_at DESC LIMIT 3");
        $stN->execute([':uid' => (int)$currentUser['id']]);
        foreach ($stN->fetchAll() as $nr) {
            $notifications[] = ['label' => "Booking {$nr['booking_code']} — status: {$nr['status']}", 'url' => url('/customer/reservations/' . (int)$nr['id'])];
        }
    }
} catch (Throwable) {
    $notifications = [];
}

$navLinks = $isAdmin ? [
    'Utama' => [
        ['key' => 'admin-dashboard', 'label' => 'Dashboard', 'icon' => 'house', 'url' => url('/admin')],
        ['key' => 'admin-reservations', 'label' => 'Reservasi', 'icon' => 'clipboard-check', 'url' => url('/admin/reservations')],
        ['key' => 'admin-payments', 'label' => 'Verifikasi Bayar', 'icon' => 'credit-card', 'url' => url('/admin/payments')],
    ],
    'Inventori Hotel' => [
        ['key' => 'admin-room-types', 'label' => 'Tipe Kamar', 'icon' => 'bed-double', 'url' => url('/admin/room-types')],
        ['key' => 'admin-rooms', 'label' => 'Unit Kamar', 'icon' => 'building', 'url' => url('/admin/rooms')],
        ['key' => 'admin-amenities', 'label' => 'Fasilitas & Amenities', 'icon' => 'sparkles', 'url' => url('/admin/amenities')],
        ['key' => 'admin-gallery', 'label' => 'Galeri Foto', 'icon' => 'image', 'url' => url('/admin/gallery')],
    ],
    'Pengguna & Laporan' => [
        ['key' => 'admin-customers', 'label' => 'Customer / Pelanggan', 'icon' => 'users', 'url' => url('/admin/customers')],
        ['key' => 'admin-workers', 'label' => 'Worker & Operasional', 'icon' => 'clipboard-check', 'url' => url('/admin/workers')],
        ['key' => 'admin-users', 'label' => 'Pengguna & Hak Akses', 'icon' => 'shield', 'url' => url('/admin/users')],
        ['key' => 'admin-reports', 'label' => 'Laporan & Statistik', 'icon' => 'chart', 'url' => url('/admin/reports')],
        ['key' => 'admin-settings', 'label' => 'Pengaturan Hotel', 'icon' => 'settings', 'url' => url('/admin/settings')],
    ],
] : ($isWorker ? [
    'Operasional Worker' => [
        ['key' => 'worker-dashboard', 'label' => 'Dashboard Worker', 'icon' => 'house', 'url' => url('/worker')],
        ['key' => 'worker-arrivals', 'label' => 'Kedatangan (Check-In)', 'icon' => 'calendar-check', 'url' => url('/worker/arrivals')],
        ['key' => 'worker-departures', 'label' => 'Kepulangan (Check-Out)', 'icon' => 'calendar-x', 'url' => url('/worker/departures')],
        ['key' => 'worker-rooms', 'label' => 'Operasional Kamar', 'icon' => 'bed-double', 'url' => url('/worker/rooms')],
        ['key' => 'worker-profile', 'label' => 'Profil Staf', 'icon' => 'user', 'url' => url('/worker/profile')],
    ],
] : [
    'Menu Customer' => [
        ['key' => 'customer-dashboard', 'label' => 'Dashboard Customer', 'icon' => 'house', 'url' => url('/customer')],
        ['key' => 'customer-search', 'label' => 'Cari & Pesan Kamar', 'icon' => 'search', 'url' => url('/customer/search')],
        ['key' => 'customer-reservations', 'label' => 'Riwayat Reservasi', 'icon' => 'clipboard-check', 'url' => url('/customer/reservations')],
        ['key' => 'customer-profile', 'label' => 'Profil & Pengaturan', 'icon' => 'user', 'url' => url('/customer/profile')],
    ],
]);

$renderSidebarNav = function () use ($navLinks, $activeNav, $settings) {
    ob_start();
    ?>
    <div class="mr-sidebar-brand d-flex align-items-center justify-content-between">
      <a href="<?= url('/') ?>" class="d-flex align-items-center gap-2 text-decoration-none text-white">
        <img src="<?= asset_url('brand/logo-mark.svg') ?>" alt="<?= e($settings['hotel_name']) ?>" height="32">
        <span class="font-display fs-5 fw-semibold"><?= e($settings['hotel_name']) ?></span>
      </a>
    </div>
    <nav class="flex-grow-1" aria-label="Menu Sidebar">
      <?php foreach ($navLinks as $section => $items): ?>
        <div class="mr-sidebar-section"><?= e($section) ?></div>
        <ul class="nav flex-column">
          <?php foreach ($items as $item): ?>
            <li class="nav-item">
              <a class="nav-link <?= $activeNav === $item['key'] ? 'active' : '' ?>" href="<?= $item['url'] ?>">
                <?= bi_icon($item['icon']) ?>
                <span><?= e($item['label']) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endforeach; ?>
    </nav>
    <div class="pt-3 mt-3 border-top border-light border-opacity-10">
      <a href="<?= url('/') ?>" class="nav-link mb-1">
        <?= bi_icon('house') ?><span>Lihat Situs Publik</span>
      </a>
      <form method="post" action="<?= url('/logout') ?>">
        <?= csrf_field() ?>
        <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent text-danger-emphasis" aria-label="Keluar dari sesi">
          <?= bi_icon('logout') ?><span>Keluar</span>
        </button>
      </form>
    </div>
    <?php
    return ob_get_clean();
};
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($pageTitle) ?></title>
  <link rel="icon" type="image/svg+xml" href="<?= asset_url('brand/favicon.svg') ?>">
  <link rel="stylesheet" href="<?= asset_url('vendor/bootstrap/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('vendor/bootstrap-icons/font/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/tokens.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/app.css') ?>">
  <link rel="stylesheet" href="<?= asset_url('css/print.css') ?>">
</head>
<body>
  <a href="#main-content" class="skip-link">Langsung ke konten utama</a>
  <div class="mr-dash-wrapper">
    <!-- Desktop Sidebar -->
    <aside class="mr-sidebar d-none d-lg-flex no-print">
      <?= $renderSidebarNav() ?>
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start bg-dark text-white d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel" style="background: var(--mr-navy-900) !important; max-width: 280px;">
      <div class="offcanvas-header border-bottom border-light border-opacity-10">
        <span class="offcanvas-title font-display fs-5" id="mobileSidebarLabel"><?= e($settings['hotel_name']) ?></span>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup sidebar"></button>
      </div>
      <div class="offcanvas-body d-flex flex-column p-3">
        <?= $renderSidebarNav() ?>
      </div>
    </div>

    <div class="mr-dash-main">
      <header class="mr-topbar no-print">
        <div class="d-flex align-items-center gap-2">
          <button class="btn btn-mr-outline btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Buka menu navigasi">
            <?= bi_icon('menu', 'fs-5') ?>
          </button>
          <h1 class="h5 mb-0 font-display"><?= e($headerTitle) ?></h1>
        </div>
        <div class="d-flex align-items-center gap-2">
          <!-- Notifications dropdown -->
          <div class="dropdown">
            <button class="btn btn-mr-outline btn-icon position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifikasi aktivitas">
              <?= bi_icon('bell') ?>
              <?php if (count($notifications) > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                  <?= count($notifications) ?>
                </span>
              <?php endif; ?>
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="min-width: 280px;">
              <div class="px-2 py-1 small fw-bold text-uppercase text-muted">Aktivitas Terbaru</div>
              <hr class="my-1">
              <?php if (empty($notifications)): ?>
                <div class="px-2 py-3 small text-muted text-center">Tidak ada notifikasi tertunda.</div>
              <?php else: ?>
                <?php foreach ($notifications as $n): ?>
                  <a class="dropdown-item small rounded py-2" href="<?= $n['url'] ?>"><?= e($n['label']) ?></a>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>

          <!-- Profile dropdown -->
          <div class="dropdown">
            <button class="btn btn-mr-outline d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun pengguna">
              <?= bi_icon('user') ?>
              <span class="d-none d-sm-inline small fw-semibold"><?= e($currentUser['full_name'] ?? 'Pengguna') ?></span>
              <?= bi_icon('chevron-down', 'small') ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
              <li class="px-3 py-2 small">
                <div class="fw-semibold"><?= e($currentUser['full_name'] ?? '') ?></div>
                <div class="text-muted"><?= e(role_label($role)) ?> &bull; <?= e($currentUser['email'] ?? '') ?></div>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item small" href="<?= $isAdmin ? url('/admin/settings') : ($isWorker ? url('/worker/profile') : url('/customer/profile')) ?>">
                  <?= bi_icon('settings', 'me-2') ?>Pengaturan Akun
                </a>
              </li>
              <li>
                <form method="post" action="<?= url('/logout') ?>">
                  <?= csrf_field() ?>
                  <button type="submit" class="dropdown-item small text-danger">
                    <?= bi_icon('logout', 'me-2') ?>Keluar
                  </button>
                </form>
              </li>
            </ul>
          </div>
        </div>
      </header>

      <main id="main-content" class="mr-dash-content" tabindex="-1">
        <?php require dirname(__DIR__) . '/partials/flash.php'; ?>
        <?= $content ?>
      </main>
    </div>
  </div>

  <!-- Global Confirmation Modal for Destructive Actions -->
  <div class="modal fade" id="mrConfirmModal" tabindex="-1" aria-labelledby="mrConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow">
        <div class="modal-header border-bottom">
          <h2 class="modal-title h6 fw-bold mb-0" id="mrConfirmModalLabel">Konfirmasi Tindakan</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body small text-muted" id="mrConfirmModalBody">
          Apakah Anda yakin ingin melanjutkan tindakan ini?
        </div>
        <div class="modal-footer border-top">
          <button type="button" class="btn btn-mr-outline btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-danger btn-sm" id="mrConfirmModalOk">Ya, Lanjutkan</button>
        </div>
      </div>
    </div>
  </div>

  <script src="<?= asset_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= asset_url('js/app.js') ?>"></script>
</body>
</html>
