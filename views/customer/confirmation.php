<?php
$nights = (int)(new DateTimeImmutable($reservation['check_in']))->diff(new DateTimeImmutable($reservation['check_out']))->days;
?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="mr-card p-4 p-md-5">
      <div class="text-center mb-4">
        <div class="mr-kpi-icon mx-auto mb-3 text-success" style="width: 58px; height: 58px; font-size: 1.7rem;">
          <?= bi_icon('check-circle') ?>
        </div>
        <h2 class="h3 mb-1">Reservasi Berhasil Dibuat</h2>
        <p class="text-muted small mb-2">Simpan kode booking di bawah ini sebagai bukti pemesanan Anda.</p>
        <div class="display-6 font-display fw-bold" style="color: var(--mr-navy-900);"><?= e($reservation['booking_code']) ?></div>
        <div class="mt-2"><?= reservation_status_badge($reservation['status']) ?></div>
      </div>

      <div class="p-4 rounded mb-4" style="background: var(--mr-ivory-100);">
        <div class="row g-3 small">
          <div class="col-sm-6">
            <div class="text-muted">Tipe Kamar</div>
            <div class="fw-semibold"><?= e($reservation['room_type_name']) ?></div>
          </div>
          <div class="col-sm-6">
            <div class="text-muted">Unit Kamar Teralokasi</div>
            <div class="fw-semibold">Kamar <?= e($reservation['room_number']) ?> <?= $reservation['floor_label'] ? '(' . e($reservation['floor_label']) . ')' : '' ?></div>
          </div>
          <div class="col-sm-6">
            <div class="text-muted">Check-In &ndash; Check-Out</div>
            <div class="fw-semibold"><?= format_date_id($reservation['check_in']) ?> &ndash; <?= format_date_id($reservation['check_out']) ?> (<?= $nights ?> malam)</div>
          </div>
          <div class="col-sm-6">
            <div class="text-muted">Jumlah Tamu</div>
            <div class="fw-semibold"><?= (int)$reservation['guest_count'] ?> orang</div>
          </div>
          <div class="col-sm-6">
            <div class="text-muted">Tarif Snapshot / Malam</div>
            <div class="fw-semibold"><?= format_rupiah($reservation['price_per_night']) ?></div>
          </div>
          <div class="col-sm-6">
            <div class="text-muted">Total Pembayaran</div>
            <div class="fw-bold fs-5" style="color: var(--mr-navy-900);"><?= format_rupiah($reservation['total_price']) ?></div>
          </div>
          <?php if ($reservation['status'] === 'pending' && $reservation['expires_at']): ?>
            <div class="col-12">
              <div class="text-warning fw-semibold">Batas waktu reservasi pending: <?= format_datetime_id($reservation['expires_at']) ?></div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="d-flex flex-wrap justify-content-between gap-2 no-print">
        <div class="d-flex flex-wrap gap-2">
          <a href="<?= url('/customer/booking/' . urlencode($reservation['booking_code']) . '/payment') ?>" class="btn btn-mr-gold">
            <?= bi_icon('credit-card', 'me-2') ?>Lanjut ke Pembayaran Simulasi
          </a>
          <a href="<?= url('/customer/reservations/' . (int)$reservation['id']) ?>" class="btn btn-mr-navy">
            <?= bi_icon('eye', 'me-2') ?>Detail Reservasi
          </a>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-mr-outline" aria-label="Cetak bukti konfirmasi">
          <?= bi_icon('printer', 'me-1') ?>Cetak
        </button>
      </div>
    </div>
  </div>
</div>
