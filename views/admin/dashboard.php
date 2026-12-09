<!-- Quick Action Bar for Hotel Staff / Admin -->
<div class="mr-card p-3 p-md-4 mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <h2 class="h5 mb-0">Aksi Cepat Petugas Hotel</h2>
      <div class="small text-muted">Pintasan tugas harian resepsionis &amp; pengelola properti.</div>
    </div>
    <a href="<?= url('/admin/settings') ?>" class="btn btn-mr-outline btn-sm">
      <?= bi_icon('settings', 'me-1') ?>Edit Identitas Hotel
    </a>
  </div>
  <div class="row g-2">
    <div class="col-sm-6 col-lg-3">
      <a href="<?= url('/admin/reservations?status=pending') ?>" class="btn btn-mr-gold w-100 d-flex align-items-center justify-content-between">
        <span><?= bi_icon('clipboard-check', 'me-2') ?>Konfirmasi Booking</span>
        <span class="badge bg-dark bg-opacity-25 text-white"><?= (int)$stats['pending_reservations'] ?></span>
      </a>
    </div>
    <div class="col-sm-6 col-lg-3">
      <a href="<?= url('/admin/payments?status=pending_verification') ?>" class="btn btn-mr-navy w-100 d-flex align-items-center justify-content-between">
        <span><?= bi_icon('credit-card', 'me-2') ?>Verifikasi Bayar</span>
        <span class="badge bg-light text-dark"><?= (int)$stats['pending_payments'] ?></span>
      </a>
    </div>
    <div class="col-sm-6 col-lg-3">
      <a href="<?= url('/admin/reservations?status=confirmed') ?>" class="btn btn-mr-outline w-100 d-flex align-items-center justify-content-between">
        <span><?= bi_icon('calendar-check', 'me-2') ?>Siap Check-In</span>
        <span class="badge bg-secondary-subtle text-dark"><?= (int)($stats['status_counts']['confirmed'] ?? 0) ?></span>
      </a>
    </div>
    <div class="col-sm-6 col-lg-3">
      <a href="<?= url('/admin/rooms') ?>" class="btn btn-mr-outline w-100 d-flex align-items-center justify-content-between">
        <span><?= bi_icon('bed-double', 'me-2') ?>Status Unit Kamar</span>
        <span class="badge bg-secondary-subtle text-dark"><?= (int)$stats['active_rooms'] ?>/<?= (int)$stats['total_rooms'] ?></span>
      </a>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="mr-kpi-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small text-muted">Pendapatan Terverifikasi</span>
        <span class="mr-kpi-icon"><?= bi_icon('credit-card') ?></span>
      </div>
      <div class="mr-kpi-value"><?= format_rupiah($stats['total_paid_revenue']) ?></div>
      <div class="small text-muted mt-1">Hanya status pembayaran Lunas</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="mr-kpi-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small text-muted">Menunggu Konfirmasi</span>
        <span class="mr-kpi-icon"><?= bi_icon('clipboard-check') ?></span>
      </div>
      <div class="mr-kpi-value"><?= (int)$stats['pending_reservations'] ?></div>
      <div class="small text-muted mt-1"><?= (int)$stats['pending_payments'] ?> pembayaran tunggu verifikasi</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="mr-kpi-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small text-muted">Unit Kamar Aktif</span>
        <span class="mr-kpi-icon"><?= bi_icon('bed-double') ?></span>
      </div>
      <div class="mr-kpi-value"><?= (int)$stats['active_rooms'] ?> <span class="fs-6 fw-normal text-muted">/ <?= (int)$stats['total_rooms'] ?></span></div>
      <div class="small text-muted mt-1"><?= (int)$stats['checked_in_now'] ?> unit sedang Check-In</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="mr-kpi-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small text-muted">Total Pelanggan</span>
        <span class="mr-kpi-icon"><?= bi_icon('users') ?></span>
      </div>
      <div class="mr-kpi-value"><?= (int)$stats['total_customers'] ?></div>
      <div class="small text-muted mt-1"><?= (int)$stats['total_reservations'] ?> total reservasi tercatat</div>
    </div>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-lg-6">
    <div class="mr-card p-4 h-100">
      <h2 class="h5 mb-3">Distribusi Status Reservasi</h2>
      <?php
      $allStatuses = ['pending','confirmed','checked_in','checked_out','cancelled','rejected','expired'];
      $totalR = max(1, (int)$stats['total_reservations']);
      ?>
      <div class="d-grid gap-3">
        <?php foreach ($allStatuses as $st): ?>
          <?php $cnt = (int)($stats['status_counts'][$st] ?? 0); $pct = round(($cnt / $totalR) * 100); ?>
          <div>
            <div class="d-flex justify-content-between small mb-1">
              <span><?= reservation_status_badge($st) ?></span>
              <span class="fw-semibold"><?= $cnt ?> (<?= $pct ?>%)</span>
            </div>
            <div class="mr-bar-track">
              <div class="mr-bar-fill" style="width: <?= $pct ?>%;"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="mr-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Tren Reservasi (6 Bulan Terakhir)</h2>
        <a href="<?= url('/admin/reports') ?>" class="btn btn-mr-outline btn-sm">Buka Laporan</a>
      </div>
      <?php if (empty($stats['monthly_trend'])): ?>
        <div class="mr-empty py-4">
          <p class="small text-muted mb-0">Belum ada data reservasi untuk ditampilkan pada tren bulanan.</p>
        </div>
      <?php else: ?>
        <?php
        $maxB = 1;
        foreach ($stats['monthly_trend'] as $mt) {
            $maxB = max($maxB, (int)$mt['total_bookings']);
        }
        ?>
        <div class="d-grid gap-3">
          <?php foreach ($stats['monthly_trend'] as $mt): ?>
            <?php $w = round(((int)$mt['total_bookings'] / $maxB) * 100); ?>
            <div>
              <div class="d-flex justify-content-between small mb-1">
                <span class="fw-semibold"><?= e($mt['ym']) ?></span>
                <span><?= (int)$mt['total_bookings'] ?> reservasi</span>
              </div>
              <div class="mr-bar-track">
                <div class="mr-bar-fill" style="width: <?= $w ?>%; background: var(--mr-navy-900);"></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="mr-card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h5 mb-0">Reservasi Terbaru</h2>
    <a href="<?= url('/admin/reservations') ?>" class="btn btn-mr-outline btn-sm">Kelola Semua</a>
  </div>
  <?php if (empty($stats['recent_reservations'])): ?>
    <p class="small text-muted mb-0">Belum ada reservasi yang masuk.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table mr-table mb-0">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Pelanggan</th>
            <th>Kamar</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th>Bayar</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($stats['recent_reservations'] as $r): ?>
            <tr>
              <td class="fw-semibold"><?= e($r['booking_code']) ?></td>
              <td><?= e($r['customer_name']) ?></td>
              <td class="small"><?= e($r['room_type_name']) ?> (<?= e($r['room_number']) ?>)</td>
              <td class="small"><?= format_date_id($r['check_in']) ?> &ndash; <?= format_date_id($r['check_out']) ?></td>
              <td class="fw-semibold"><?= format_rupiah($r['total_price']) ?></td>
              <td><?= reservation_status_badge($r['status']) ?></td>
              <td><?= payment_status_badge($r['latest_payment_status'] ?: 'unpaid') ?></td>
              <td class="text-end">
                <a href="<?= url('/admin/reservations/' . (int)$r['id']) ?>" class="btn btn-mr-outline btn-icon btn-sm" title="Proses reservasi" aria-label="Proses reservasi <?= e($r['booking_code']) ?>">
                  <?= bi_icon('eye') ?>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
