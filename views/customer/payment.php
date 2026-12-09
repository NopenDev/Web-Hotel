<div class="row g-4">
  <div class="col-lg-7">
    <div class="mr-card p-4 mb-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h2 class="h4 mb-0">Pembayaran Simulasi</h2>
          <div class="small text-muted">Booking Code: <strong><?= e($reservation['booking_code']) ?></strong></div>
        </div>
        <?= reservation_status_badge($reservation['status']) ?>
      </div>

      <div class="alert alert-info border-0 small">
        <strong>Catatan Simulasi:</strong> Modul ini hanya untuk simulasi UAS. Jangan memasukkan nomor kartu kredit, CVV, PIN, atau kata sandi perbankan. Tidak ada transaksi bank sungguhan yang diproses.
      </div>

      <?php if ($hasPaid): ?>
        <div class="alert alert-success border-0">
          Pembayaran untuk reservasi ini sudah <strong>Terverifikasi / Lunas</strong>.
        </div>
      <?php elseif (!in_array($reservation['status'], ['pending', 'confirmed'], true)): ?>
        <div class="alert alert-warning border-0">
          Reservasi berstatus <strong><?= e($reservation['status']) ?></strong> tidak dapat menerima percobaan pembayaran baru.
        </div>
      <?php else: ?>
        <form method="post" action="<?= url('/customer/booking/' . urlencode($reservation['booking_code']) . '/payment') ?>" data-loading-submit>
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Nominal Tagihan (Ditetapkan Server)</label>
            <input type="text" class="form-control fw-bold" value="<?= format_rupiah($reservation['total_price']) ?>" readonly disabled>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold" for="pay_method">Metode Pembayaran Simulasi</label>
            <select id="pay_method" name="payment_method" class="form-select" required>
              <option value="bank_transfer_simulated">Transfer Bank (Simulasi)</option>
              <option value="cash_at_hotel">Tunai di Hotel (Simulasi)</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold" for="pay_ref">Kode Referensi Simulasi (Opsional — otomatis dibuat jika kosong)</label>
            <input type="text" id="pay_ref" name="reference_code" class="form-control" maxlength="100" placeholder="Contoh: SIM-TRF-001">
          </div>
          <div class="mb-4">
            <label class="form-label small fw-semibold" for="pay_note">Catatan Pelanggan (Opsional)</label>
            <textarea id="pay_note" name="customer_note" class="form-control" rows="2" maxlength="500" placeholder="Contoh: Simulasi pembayaran atas nama pemesan"></textarea>
          </div>
          <button type="submit" class="btn btn-mr-gold">
            <?= bi_icon('credit-card', 'me-2') ?>Kirim Pembayaran Simulasi
          </button>
          <a href="<?= url('/customer/reservations/' . (int)$reservation['id']) ?>" class="btn btn-mr-outline ms-2">Kembali</a>
        </form>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="mr-card p-4">
      <h3 class="h6 mb-3">Riwayat Percobaan Pembayaran</h3>
      <?php if (empty($payments)): ?>
        <p class="small text-muted mb-0">Belum ada percobaan pembayaran untuk booking ini.</p>
      <?php else: ?>
        <div class="d-grid gap-3">
          <?php foreach ($payments as $p): ?>
            <div class="p-3 rounded border">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-semibold small"><?= e($p['reference_code'] ?: '-') ?></span>
                <?= payment_status_badge($p['payment_status']) ?>
              </div>
              <div class="small text-muted"><?= payment_method_label($p['payment_method']) ?> &bull; <?= format_rupiah($p['amount']) ?></div>
              <div class="small text-muted mb-2"><?= format_datetime_id($p['created_at']) ?></div>
              <a href="<?= url('/customer/payments/' . (int)$p['id']) ?>" class="btn btn-mr-outline btn-sm">Lihat Detail</a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
