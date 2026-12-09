<?php
$nights = (int)(new DateTimeImmutable($reservation['check_in']))->diff(new DateTimeImmutable($reservation['check_out']))->days;
?>
<div class="row g-4">
  <div class="col-lg-8">
    <div class="mr-card p-4 mb-4">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
        <div>
          <div class="small text-muted">Kode Booking</div>
          <h2 class="h3 mb-1"><?= e($reservation['booking_code']) ?></h2>
          <div class="small text-muted">Dibuat pada <?= format_datetime_id($reservation['created_at']) ?></div>
        </div>
        <div><?= reservation_status_badge($reservation['status']) ?></div>
      </div>

      <div class="row g-3 small mb-4">
        <div class="col-sm-6">
          <div class="text-muted">Tipe Kamar</div>
          <div class="fw-semibold"><?= e($reservation['room_type_name']) ?></div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted">Unit Kamar</div>
          <div class="fw-semibold">Kamar <?= e($reservation['room_number']) ?> <?= $reservation['floor_label'] ? '(' . e($reservation['floor_label']) . ')' : '' ?></div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted">Check-In</div>
          <div class="fw-semibold"><?= format_date_id($reservation['check_in']) ?></div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted">Check-Out</div>
          <div class="fw-semibold"><?= format_date_id($reservation['check_out']) ?> (<?= $nights ?> malam)</div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted">Jumlah Tamu</div>
          <div class="fw-semibold"><?= (int)$reservation['guest_count'] ?> orang</div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted">Tarif Snapshot / Malam</div>
          <div class="fw-semibold"><?= format_rupiah($reservation['price_per_night']) ?></div>
        </div>
        <div class="col-12">
          <div class="p-3 rounded d-flex justify-content-between align-items-center" style="background: var(--mr-ivory-100);">
            <span class="fw-semibold">Total Biaya Reservasi</span>
            <span class="fs-5 fw-bold" style="color: var(--mr-navy-900);"><?= format_rupiah($reservation['total_price']) ?></span>
          </div>
        </div>
        <?php if (!empty($reservation['special_requests'])): ?>
          <div class="col-12">
            <div class="text-muted">Permintaan Khusus</div>
            <div><?= nl2br(e($reservation['special_requests'])) ?></div>
          </div>
        <?php endif; ?>
        <?php if (!empty($reservation['cancellation_reason'])): ?>
          <div class="col-12">
            <div class="alert alert-secondary border-0 mb-0">
              <strong>Catatan Pembatalan / Penolakan:</strong> <?= e($reservation['cancellation_reason']) ?>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <div class="d-flex flex-wrap gap-2 no-print">
        <?php if (in_array($reservation['status'], ['pending', 'confirmed'], true)): ?>
          <a href="<?= url('/customer/booking/' . urlencode($reservation['booking_code']) . '/payment') ?>" class="btn btn-mr-gold">
            <?= bi_icon('credit-card', 'me-2') ?>Pembayaran Simulasi
          </a>
        <?php endif; ?>
        <a href="<?= url('/customer/reservations') ?>" class="btn btn-mr-outline">Kembali ke Riwayat</a>
        <button type="button" onclick="window.print()" class="btn btn-mr-outline ms-auto" aria-label="Cetak detail reservasi"><?= bi_icon('printer', 'me-1') ?>Cetak</button>
      </div>
    </div>

    <?php if ($reservation['status'] === 'pending'): ?>
      <div class="mr-card p-4 border-danger border-opacity-25 no-print">
        <h3 class="h6 text-danger mb-2">Batalkan Reservasi</h3>
        <p class="small text-muted mb-3">Reservasi yang masih berstatus <strong>Menunggu Konfirmasi (pending)</strong> dapat dibatalkan oleh pelanggan.</p>
        <form method="post" action="<?= url('/customer/reservations/' . (int)$reservation['id'] . '/cancel') ?>" data-confirm="Yakin ingin membatalkan reservasi ini?">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label small fw-semibold" for="cancel_reason">Alasan Pembatalan</label>
            <input type="text" id="cancel_reason" name="reason" class="form-control" maxlength="500" placeholder="Contoh: Perubahan rencana perjalanan" required>
          </div>
          <button type="submit" class="btn btn-outline-danger btn-sm">
            <?= bi_icon('x-circle', 'me-1') ?>Batalkan Reservasi
          </button>
        </form>
      </div>
    <?php endif; ?>
  </div>

  <div class="col-lg-4">
    <div class="mr-card p-4">
      <h3 class="h6 mb-3">Riwayat Pembayaran</h3>
      <?php if (empty($payments)): ?>
        <p class="small text-muted mb-0">Belum ada pembayaran yang tercatat untuk reservasi ini.</p>
      <?php else: ?>
        <div class="d-grid gap-3">
          <?php foreach ($payments as $p): ?>
            <div class="p-3 rounded border">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-semibold small"><?= e($p['reference_code'] ?: '-') ?></span>
                <?= payment_status_badge($p['payment_status']) ?>
              </div>
              <div class="small text-muted"><?= payment_method_label($p['payment_method']) ?></div>
              <div class="small fw-semibold mb-2"><?= format_rupiah($p['amount']) ?></div>
              <a href="<?= url('/customer/payments/' . (int)$p['id']) ?>" class="btn btn-mr-outline btn-sm">Detail Pembayaran</a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
