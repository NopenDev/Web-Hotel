<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h2 class="h4 mb-1">Halo, <?= e($currentUser['full_name']) ?> <span class="badge-mr badge-mr-info ms-1">Worker / Staf Hotel</span></h2>
    <p class="text-muted small mb-0">Ringkasan operasional kedatangan tamu, kepulangan, status kebersihan kamar, dan laporan hari ini.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= url('/worker/arrivals') ?>" class="btn btn-mr-gold btn-sm"><?= bi_icon('calendar-check', 'me-1') ?>Proses Check-In</a>
    <a href="<?= url('/worker/departures') ?>" class="btn btn-mr-navy btn-sm"><?= bi_icon('calendar-x', 'me-1') ?>Proses Check-Out</a>
    <a href="<?= url('/worker/rooms') ?>" class="btn btn-mr-outline btn-sm"><?= bi_icon('bed-double', 'me-1') ?>Operasional Kamar</a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="mr-kpi-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small text-muted">Siap Check-In</span>
        <span class="mr-kpi-icon"><?= bi_icon('calendar-check') ?></span>
      </div>
      <div class="mr-kpi-value"><?= (int)$data['arrivals_count'] ?></div>
      <div class="small text-muted mt-1">Reservasi berstatus Dikonfirmasi</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="mr-kpi-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small text-muted">Sedang Menginap</span>
        <span class="mr-kpi-icon"><?= bi_icon('calendar-x') ?></span>
      </div>
      <div class="mr-kpi-value"><?= (int)$data['departures_count'] ?></div>
      <div class="small text-muted mt-1">Tamu siap proses Check-Out</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="mr-kpi-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small text-muted">Perlu Dibersihkan</span>
        <span class="mr-kpi-icon"><?= bi_icon('sparkles') ?></span>
      </div>
      <div class="mr-kpi-value"><?= (int)$data['cleaning_rooms'] ?></div>
      <div class="small text-muted mt-1">Status operasional Cleaning</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="mr-kpi-card">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small text-muted">Laporan Aktif</span>
        <span class="mr-kpi-icon"><?= bi_icon('clipboard-check') ?></span>
      </div>
      <div class="mr-kpi-value"><?= (int)$data['open_issues'] ?></div>
      <div class="small text-muted mt-1">Kerusakan / inspeksi kamar</div>
    </div>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-lg-7">
    <div class="mr-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="h5 mb-0">Daftar Kedatangan (Siap Check-In)</h3>
        <a href="<?= url('/worker/arrivals') ?>" class="btn btn-mr-outline btn-sm">Semua Kedatangan</a>
      </div>
      <?php if (empty($data['today_arrivals'])): ?>
        <p class="small text-muted mb-0">Tidak ada tamu menunggu proses Check-In saat ini.</p>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table mr-table mb-0">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Kamar</th>
                <th>Check-In</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($data['today_arrivals'] as $r): ?>
                <tr>
                  <td class="fw-semibold"><?= e($r['booking_code']) ?></td>
                  <td><?= e($r['customer_name']) ?></td>
                  <td class="small"><?= e($r['room_type_name']) ?> (<?= e($r['room_number']) ?>)</td>
                  <td class="small"><?= format_date_id($r['check_in']) ?></td>
                  <td class="text-end">
                    <form method="post" action="<?= url('/worker/arrivals/' . (int)$r['id'] . '/check-in') ?>" data-confirm="Proses Check-In untuk booking <?= e($r['booking_code']) ?>?">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-mr-gold btn-sm">Check-In</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="mr-card p-4 h-100">
      <h3 class="h5 mb-3">Log Aktivitas Operasional Terbaru</h3>
      <?php if (empty($data['recent_logs'])): ?>
        <p class="small text-muted mb-0">Belum ada aktivitas operasional tercatat.</p>
      <?php else: ?>
        <div class="d-grid gap-2">
          <?php foreach ($data['recent_logs'] as $log): ?>
            <div class="p-2 px-3 rounded border small" style="background: var(--mr-ivory-50);">
              <div class="d-flex justify-content-between">
                <span class="fw-semibold"><?= e($log['actor_name']) ?></span>
                <span class="text-muted"><?= format_datetime_id($log['created_at']) ?></span>
              </div>
              <div class="text-muted"><?= e($log['description']) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
