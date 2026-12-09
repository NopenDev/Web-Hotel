<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h2 class="h4 mb-1">Halo, <?= e($currentUser['full_name']) ?></h2>
    <p class="text-muted small mb-0">Kelola reservasi kamar, pembayaran simulasi, dan profil akun Anda di sini.</p>
  </div>
  <a href="<?= url('/customer/search') ?>" class="btn btn-mr-gold">
    <?= bi_icon('plus', 'me-2') ?>Buat Reservasi Baru
  </a>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="mr-kpi-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small text-muted">Total Reservasi</span>
        <span class="mr-kpi-icon"><?= bi_icon('clipboard-check') ?></span>
      </div>
      <div class="mr-kpi-value"><?= (int)$stats['total'] ?></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="mr-kpi-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small text-muted">Menunggu</span>
        <span class="mr-kpi-icon"><?= bi_icon('calendar') ?></span>
      </div>
      <div class="mr-kpi-value"><?= (int)$stats['pending'] ?></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="mr-kpi-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small text-muted">Aktif / Dikonfirmasi</span>
        <span class="mr-kpi-icon"><?= bi_icon('check-circle') ?></span>
      </div>
      <div class="mr-kpi-value"><?= (int)$stats['active'] ?></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="mr-kpi-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small text-muted">Selesai</span>
        <span class="mr-kpi-icon"><?= bi_icon('bed-double') ?></span>
      </div>
      <div class="mr-kpi-value"><?= (int)$stats['completed'] ?></div>
    </div>
  </div>
</div>

<div class="mr-card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="h5 mb-0">Reservasi Terbaru Anda</h3>
    <a href="<?= url('/customer/reservations') ?>" class="btn btn-mr-outline btn-sm">Lihat Semua</a>
  </div>
  <?php if (empty($recentReservations)): ?>
    <div class="mr-empty">
      <div class="mr-empty-icon"><?= bi_icon('calendar') ?></div>
      <h5 class="mb-1">Belum Ada Reservasi</h5>
      <p class="text-muted small mb-3">Mulai cari kamar yang tersedia untuk rencana menginap Anda.</p>
      <a href="<?= url('/customer/search') ?>" class="btn btn-mr-gold btn-sm">Cari Kamar Sekarang</a>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table mr-table mb-0">
        <thead>
          <tr>
            <th>Kode Booking</th>
            <th>Tipe Kamar</th>
            <th>Check-In / Out</th>
            <th>Total</th>
            <th>Status</th>
            <th>Pembayaran</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentReservations as $r): ?>
            <tr>
              <td class="fw-semibold"><?= e($r['booking_code']) ?></td>
              <td><?= e($r['room_type_name']) ?> <span class="text-muted small">(Unit <?= e($r['room_number']) ?>)</span></td>
              <td class="small"><?= format_date_id($r['check_in']) ?> &ndash; <?= format_date_id($r['check_out']) ?></td>
              <td class="fw-semibold"><?= format_rupiah($r['total_price']) ?></td>
              <td><?= reservation_status_badge($r['status']) ?></td>
              <td><?= payment_status_badge($r['latest_payment_status'] ?: 'unpaid') ?></td>
              <td class="text-end text-nowrap">
                <a href="<?= url('/customer/reservations/' . (int)$r['id']) ?>" class="btn btn-mr-outline btn-icon btn-sm" title="Lihat detail" aria-label="Lihat detail reservasi <?= e($r['booking_code']) ?>">
                  <?= bi_icon('eye') ?>
                </a>
                <?php if (in_array($r['status'], ['pending', 'confirmed'], true) && $r['latest_payment_status'] !== 'paid'): ?>
                  <a href="<?= url('/customer/booking/' . urlencode($r['booking_code']) . '/payment') ?>" class="btn btn-mr-gold btn-icon btn-sm" title="Pembayaran simulasi" aria-label="Bayar reservasi <?= e($r['booking_code']) ?>">
                    <?= bi_icon('credit-card') ?>
                  </a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
