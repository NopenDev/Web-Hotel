<div class="mr-card p-4 mb-4">
  <form method="get" action="<?= url('/customer/reservations') ?>" class="row g-3 align-items-end">
    <div class="col-md-5">
      <label class="form-label small fw-semibold" for="cr_q">Cari Kode Booking</label>
      <input type="text" id="cr_q" name="q" class="form-control" placeholder="MZR-..." value="<?= e($filters['q']) ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label small fw-semibold" for="cr_st">Status Reservasi</label>
      <select id="cr_st" name="status" class="form-select">
        <option value="">Semua Status</option>
        <?php foreach (['pending','confirmed','checked_in','checked_out','cancelled','rejected','expired'] as $st): ?>
          <option value="<?= $st ?>" <?= $filters['status'] === $st ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $st)) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
      <button type="submit" class="btn btn-mr-navy flex-grow-1"><?= bi_icon('filter', 'me-1') ?>Filter</button>
      <a href="<?= url('/customer/reservations') ?>" class="btn btn-mr-outline btn-icon" title="Reset" aria-label="Reset filter"><?= bi_icon('refresh') ?></a>
    </div>
  </form>
</div>

<div class="mr-card p-4">
  <?php if (empty($reservations)): ?>
    <div class="mr-empty">
      <div class="mr-empty-icon"><?= bi_icon('clipboard-check') ?></div>
      <h5>Tidak Ada Data Reservasi</h5>
      <p class="small text-muted mb-3">Belum ada reservasi yang sesuai dengan filter Anda.</p>
      <a href="<?= url('/customer/search') ?>" class="btn btn-mr-gold btn-sm">Cari Kamar</a>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table mr-table mb-0">
        <thead>
          <tr>
            <th>Kode Booking</th>
            <th>Kamar</th>
            <th>Tanggal Menginap</th>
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
              <td><?= e($r['room_type_name']) ?> <span class="text-muted small">(Unit <?= e($r['room_number']) ?>)</span></td>
              <td class="small"><?= format_date_id($r['check_in']) ?> &ndash; <?= format_date_id($r['check_out']) ?></td>
              <td class="fw-semibold"><?= format_rupiah($r['total_price']) ?></td>
              <td><?= reservation_status_badge($r['status']) ?></td>
              <td><?= payment_status_badge($r['latest_payment_status'] ?: 'unpaid') ?></td>
              <td class="text-end text-nowrap">
                <a href="<?= url('/customer/reservations/' . (int)$r['id']) ?>" class="btn btn-mr-outline btn-icon btn-sm" title="Lihat detail" aria-label="Lihat detail <?= e($r['booking_code']) ?>">
                  <?= bi_icon('eye') ?>
                </a>
                <?php if (in_array($r['status'], ['pending', 'confirmed'], true) && $r['latest_payment_status'] !== 'paid'): ?>
                  <a href="<?= url('/customer/booking/' . urlencode($r['booking_code']) . '/payment') ?>" class="btn btn-mr-gold btn-icon btn-sm" title="Bayar simulasi" aria-label="Bayar <?= e($r['booking_code']) ?>">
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
