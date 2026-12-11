<div class="mr-card p-4 mb-4">
  <form method="get" action="<?= url('/worker/arrivals') ?>" class="row g-2 align-items-end">
    <div class="col-md-8">
      <label class="form-label small fw-semibold" for="wa_q">Cari Kode Booking, Nama Tamu, atau Nomor Kamar</label>
      <input type="text" id="wa_q" name="q" class="form-control" value="<?= e($q) ?>" placeholder="MZR-..., nama pelanggan, atau 101">
    </div>
    <div class="col-md-4 d-flex gap-2">
      <button type="submit" class="btn btn-mr-navy flex-grow-1"><?= bi_icon('search', 'me-1') ?>Cari Kedatangan</button>
      <a href="<?= url('/worker/arrivals') ?>" class="btn btn-mr-outline btn-icon" aria-label="Reset pencarian"><?= bi_icon('refresh') ?></a>
    </div>
  </form>
</div>

<div class="mr-card p-4">
  <h2 class="h5 mb-3">Reservasi Siap Check-In (Status Dikonfirmasi)</h2>
  <?php if (empty($arrivals)): ?>
    <div class="mr-empty">
      <div class="mr-empty-icon"><?= bi_icon('calendar-check') ?></div>
      <h3 class="h6">Tidak Ada Kedatangan Menunggu</h3>
      <p class="small text-muted mb-0">Hanya reservasi berstatus Dikonfirmasi yang dapat diproses Check-In oleh Worker.</p>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table mr-table mb-0">
        <thead>
          <tr>
            <th>Kode Booking</th>
            <th>Pelanggan</th>
            <th>Unit Kamar</th>
            <th>Check-In / Out</th>
            <th>Pembayaran</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($arrivals as $r): ?>
            <tr>
              <td class="fw-semibold"><?= e($r['booking_code']) ?></td>
              <td>
                <div><?= e($r['customer_name']) ?></div>
                <div class="small text-muted"><?= e($r['customer_phone'] ?: '-') ?></div>
              </td>
              <td><?= e($r['room_type_name']) ?> <span class="badge-mr badge-mr-navy">Unit <?= e($r['room_number']) ?></span></td>
              <td class="small"><?= format_date_id($r['check_in']) ?> &ndash; <?= format_date_id($r['check_out']) ?></td>
              <td><?= payment_status_badge($r['latest_payment_status'] ?: 'unpaid') ?></td>
              <td class="text-end">
                <form method="post" action="<?= url('/worker/arrivals/' . (int)$r['id'] . '/check-in') ?>" data-confirm="Konfirmasi Check-In untuk tamu <?= e($r['customer_name']) ?> (Kamar <?= e($r['room_number']) ?>)?">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-mr-gold btn-sm"><?= bi_icon('calendar-check', 'me-1') ?>Proses Check-In</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
