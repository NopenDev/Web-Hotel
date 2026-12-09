<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="mr-card p-4">
      <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
          <h2 class="h4 mb-1">Detail Pembayaran #<?= (int)$payment['id'] ?></h2>
          <div class="small text-muted">Booking Code: <strong><?= e($payment['booking_code']) ?></strong></div>
        </div>
        <?= payment_status_badge($payment['payment_status']) ?>
      </div>

      <div class="row g-3 small mb-4">
        <div class="col-sm-6">
          <div class="text-muted">Kode Referensi Simulasi</div>
          <div class="fw-semibold"><?= e($payment['reference_code'] ?: '-') ?></div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted">Metode Pembayaran</div>
          <div class="fw-semibold"><?= payment_method_label($payment['payment_method']) ?></div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted">Nominal</div>
          <div class="fw-bold fs-5"><?= format_rupiah($payment['amount']) ?></div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted">Waktu Dibuat</div>
          <div class="fw-semibold"><?= format_datetime_id($payment['created_at']) ?></div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted">Catatan Pelanggan</div>
          <div><?= e($payment['customer_note'] ?: '-') ?></div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted">Waktu Verifikasi</div>
          <div><?= format_datetime_id($payment['verified_at']) ?></div>
        </div>
        <?php if (!empty($payment['admin_note'])): ?>
          <div class="col-12">
            <div class="p-3 rounded" style="background: var(--mr-ivory-100);">
              <div class="text-muted mb-1">Catatan Verifikasi Admin</div>
              <div class="fw-semibold"><?= e($payment['admin_note']) ?></div>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <div class="d-flex flex-wrap gap-2 no-print">
        <a href="<?= url('/customer/reservations/' . (int)$payment['reservation_id']) ?>" class="btn btn-mr-navy">Lihat Detail Reservasi</a>
        <a href="<?= url('/customer/booking/' . urlencode($payment['booking_code']) . '/payment') ?>" class="btn btn-mr-outline">Halaman Pembayaran</a>
        <button type="button" onclick="window.print()" class="btn btn-mr-outline ms-auto" aria-label="Cetak bukti pembayaran"><?= bi_icon('printer', 'me-1') ?>Cetak</button>
      </div>
    </div>
  </div>
</div>
