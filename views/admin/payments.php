<div class="mr-card p-4 mb-4">
  <form method="get" action="<?= url('/admin/payments') ?>" class="row g-3 align-items-end">
    <div class="col-md-5">
      <label class="form-label small fw-semibold" for="ap_q">Cari Kode Booking / Referensi</label>
      <input type="text" id="ap_q" name="q" class="form-control" value="<?= e($filters['q']) ?>" placeholder="MZR-... atau SIM-...">
    </div>
    <div class="col-md-4">
      <label class="form-label small fw-semibold" for="ap_st">Status Pembayaran</label>
      <select id="ap_st" name="status" class="form-select">
        <option value="">Semua Status</option>
        <?php foreach (['pending_verification','paid','rejected','refunded','unpaid'] as $st): ?>
          <option value="<?= $st ?>" <?= $filters['status'] === $st ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $st)) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
      <button type="submit" class="btn btn-mr-navy flex-grow-1"><?= bi_icon('filter', 'me-1') ?>Filter</button>
      <a href="<?= url('/admin/payments') ?>" class="btn btn-mr-outline btn-icon" title="Reset" aria-label="Reset filter"><?= bi_icon('refresh') ?></a>
    </div>
  </form>
</div>

<div class="mr-card p-4">
  <?php if (empty($payments)): ?>
    <div class="mr-empty">
      <div class="mr-empty-icon"><?= bi_icon('credit-card') ?></div>
      <h6>Tidak Ada Data Pembayaran</h6>
      <p class="small text-muted mb-0">Belum ada transaksi pembayaran yang sesuai filter.</p>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table mr-table mb-0">
        <thead>
          <tr>
            <th>Referensi / Booking</th>
            <th>Pelanggan</th>
            <th>Metode</th>
            <th>Nominal</th>
            <th>Status</th>
            <th>Aksi Verifikasi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($payments as $p): ?>
            <tr>
              <td>
                <div class="fw-semibold"><?= e($p['reference_code'] ?: '-') ?></div>
                <div class="small text-muted">
                  <a href="<?= url('/admin/reservations/' . (int)$p['reservation_id']) ?>"><?= e($p['booking_code']) ?></a>
                </div>
              </td>
              <td>
                <div><?= e($p['customer_name']) ?></div>
                <div class="small text-muted"><?= format_datetime_id($p['created_at']) ?></div>
              </td>
              <td class="small"><?= payment_method_label($p['payment_method']) ?></td>
              <td class="fw-semibold"><?= format_rupiah($p['amount']) ?></td>
              <td>
                <?= payment_status_badge($p['payment_status']) ?>
                <?php if (!empty($p['admin_note'])): ?>
                  <div class="small text-muted mt-1"><?= e($p['admin_note']) ?></div>
                <?php endif; ?>
              </td>
              <td style="min-width: 240px;">
                <?php if (in_array($p['payment_status'], ['unpaid', 'pending_verification'], true)): ?>
                  <form method="post" action="<?= url('/admin/payments') ?>" class="d-grid gap-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="payment_id" value="<?= (int)$p['id'] ?>">
                    <input type="text" name="admin_note" class="form-control form-control-sm" placeholder="Catatan admin (wajib jika tolak)">
                    <div class="d-flex gap-2">
                      <button type="submit" name="action" value="approve" class="btn btn-success btn-sm flex-grow-1"><?= bi_icon('check-circle', 'me-1') ?>Verifikasi</button>
                      <button type="submit" name="action" value="reject" class="btn btn-outline-danger btn-sm flex-grow-1"><?= bi_icon('x-circle', 'me-1') ?>Tolak</button>
                    </div>
                  </form>
                <?php elseif ($p['payment_status'] === 'paid'): ?>
                  <form method="post" action="<?= url('/admin/payments') ?>" class="d-flex gap-1" data-confirm="Tandai pembayaran ini sebagai Refunded?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="payment_id" value="<?= (int)$p['id'] ?>">
                    <input type="text" name="admin_note" class="form-control form-control-sm" placeholder="Alasan refund" required>
                    <button type="submit" name="action" value="refund" class="btn btn-outline-secondary btn-sm text-nowrap">Refund</button>
                  </form>
                <?php else: ?>
                  <span class="small text-muted">Selesai diproses</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
