<div class="mr-card p-4 mb-4">
  <form method="get" action="<?= url('/admin/reservations') ?>" class="row g-3 align-items-end">
    <div class="col-md-5">
      <label class="form-label small fw-semibold" for="ar_q">Cari Kode Booking / Pelanggan</label>
      <input type="text" id="ar_q" name="q" class="form-control" value="<?= e($filters['q']) ?>" placeholder="MZR-... atau nama pelanggan">
    </div>
    <div class="col-md-4">
      <label class="form-label small fw-semibold" for="ar_st">Status</label>
      <select id="ar_st" name="status" class="form-select">
        <option value="">Semua Status</option>
        <?php foreach (['pending','confirmed','checked_in','checked_out','cancelled','rejected','expired'] as $st): ?>
          <option value="<?= $st ?>" <?= $filters['status'] === $st ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $st)) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
      <button type="submit" class="btn btn-mr-navy flex-grow-1"><?= bi_icon('filter', 'me-1') ?>Filter</button>
      <a href="<?= url('/admin/reservations') ?>" class="btn btn-mr-outline btn-icon" title="Reset" aria-label="Reset filter"><?= bi_icon('refresh') ?></a>
    </div>
  </form>
</div>

<div class="mr-card p-4">
  <?php if (empty($reservations)): ?>
    <div class="mr-empty">
      <div class="mr-empty-icon"><?= bi_icon('clipboard-check') ?></div>
      <h6>Tidak Ada Data Reservasi</h6>
      <p class="small text-muted mb-0">Belum ada reservasi yang sesuai dengan kriteria pencarian.</p>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table mr-table mb-0">
        <thead>
          <tr>
            <th>Kode Booking</th>
            <th>Pelanggan</th>
            <th>Kamar</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th>Pembayaran</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($reservations as $r): ?>
            <tr>
              <td class="fw-semibold"><?= e($r['booking_code']) ?></td>
              <td>
                <div><?= e($r['customer_name']) ?></div>
                <div class="small text-muted"><?= e($r['customer_email']) ?></div>
              </td>
              <td class="small"><?= e($r['room_type_name']) ?> <br><span class="text-muted">Unit <?= e($r['room_number']) ?></span></td>
              <td class="small"><?= format_date_id($r['check_in']) ?> &ndash; <?= format_date_id($r['check_out']) ?></td>
              <td class="fw-semibold"><?= format_rupiah($r['total_price']) ?></td>
              <td><?= reservation_status_badge($r['status']) ?></td>
              <td><?= payment_status_badge($r['latest_payment_status'] ?: 'unpaid') ?></td>
              <td class="text-end">
                <a href="<?= url('/admin/reservations/' . (int)$r['id']) ?>" class="btn btn-mr-navy btn-sm">
                  <?= bi_icon('eye', 'me-1') ?>Proses
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
