<?php
$nights = (int)(new DateTimeImmutable($reservation['check_in']))->diff(new DateTimeImmutable($reservation['check_out']))->days;
?>
<div class="row g-4">
  <div class="col-lg-7">
    <div class="mr-card p-4 mb-4">
      <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
          <div class="small text-muted">Kode Booking</div>
          <h2 class="h3 mb-1"><?= e($reservation['booking_code']) ?></h2>
          <div class="small text-muted">Dibuat: <?= format_datetime_id($reservation['created_at']) ?></div>
        </div>
        <?= reservation_status_badge($reservation['status']) ?>
      </div>

      <div class="row g-3 small mb-4">
        <div class="col-sm-6">
          <div class="text-muted">Pelanggan</div>
          <div class="fw-semibold"><?= e($reservation['customer_name']) ?></div>
          <div class="text-muted"><?= e($reservation['customer_email']) ?></div>
          <?php if (!empty($reservation['customer_phone'])): ?>
            <div class="text-muted"><?= e($reservation['customer_phone']) ?></div>
          <?php endif; ?>
        </div>
        <div class="col-sm-6">
          <div class="text-muted">Kamar Teralokasi</div>
          <div class="fw-semibold"><?= e($reservation['room_type_name']) ?></div>
          <div>Unit <?= e($reservation['room_number']) ?> <?= $reservation['floor_label'] ? '(' . e($reservation['floor_label']) . ')' : '' ?></div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted">Tanggal Menginap</div>
          <div class="fw-semibold"><?= format_date_id($reservation['check_in']) ?> &ndash; <?= format_date_id($reservation['check_out']) ?> (<?= $nights ?> malam)</div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted">Jumlah Tamu</div>
          <div class="fw-semibold"><?= (int)$reservation['guest_count'] ?> orang</div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted">Snapshot Harga / Malam</div>
          <div class="fw-semibold"><?= format_rupiah($reservation['price_per_night']) ?></div>
        </div>
        <div class="col-sm-6">
          <div class="text-muted">Total Reservasi</div>
          <div class="fw-bold fs-5"><?= format_rupiah($reservation['total_price']) ?></div>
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
              <strong>Catatan Penolakan/Pembatalan:</strong> <?= e($reservation['cancellation_reason']) ?>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <!-- Status Transition Actions -->
      <div class="border-top pt-3 no-print">
        <h3 class="h6 mb-3">Aksi Status Reservasi</h3>
        <?php if ($reservation['status'] === 'pending'): ?>
          <div class="d-flex flex-wrap gap-2 mb-3">
            <form method="post" action="<?= url('/admin/reservations/' . (int)$reservation['id'] . '/status') ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="target_status" value="confirmed">
              <button type="submit" class="btn btn-mr-gold"><?= bi_icon('check-circle', 'me-1') ?>Konfirmasi Reservasi</button>
            </form>
          </div>
          <form method="post" action="<?= url('/admin/reservations/' . (int)$reservation['id'] . '/status') ?>" class="row g-2 align-items-end">
            <?= csrf_field() ?>
            <input type="hidden" name="target_status" value="rejected">
            <div class="col-sm-8">
              <label class="form-label small fw-semibold" for="rej_reason">Alasan Penolakan</label>
              <input type="text" id="rej_reason" name="reason" class="form-control form-control-sm" placeholder="Wajib diisi jika menolak" required>
            </div>
            <div class="col-sm-4">
              <button type="submit" class="btn btn-outline-danger btn-sm w-100"><?= bi_icon('x-circle', 'me-1') ?>Tolak Reservasi</button>
            </div>
          </form>
        <?php elseif ($reservation['status'] === 'confirmed'): ?>
          <div class="d-flex flex-wrap gap-2 mb-3">
            <form method="post" action="<?= url('/admin/reservations/' . (int)$reservation['id'] . '/status') ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="target_status" value="checked_in">
              <button type="submit" class="btn btn-mr-navy"><?= bi_icon('calendar-check', 'me-1') ?>Tandai Check-In</button>
            </form>
          </div>
          <form method="post" action="<?= url('/admin/reservations/' . (int)$reservation['id'] . '/status') ?>" class="row g-2 align-items-end" data-confirm="Batalkan reservasi yang sudah dikonfirmasi ini?">
            <?= csrf_field() ?>
            <input type="hidden" name="target_status" value="cancelled">
            <div class="col-sm-8">
              <label class="form-label small fw-semibold" for="adm_cancel">Alasan Pembatalan Admin</label>
              <input type="text" id="adm_cancel" name="reason" class="form-control form-control-sm" placeholder="Alasan pembatalan sesuai kebijakan" required>
            </div>
            <div class="col-sm-4">
              <button type="submit" class="btn btn-outline-danger btn-sm w-100"><?= bi_icon('x-circle', 'me-1') ?>Batalkan</button>
            </div>
          </form>
        <?php elseif ($reservation['status'] === 'checked_in'): ?>
          <form method="post" action="<?= url('/admin/reservations/' . (int)$reservation['id'] . '/status') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="target_status" value="checked_out">
            <button type="submit" class="btn btn-mr-navy"><?= bi_icon('calendar-x', 'me-1') ?>Tandai Check-Out (Selesai)</button>
          </form>
        <?php else: ?>
          <p class="small text-muted mb-0">Reservasi berada pada status akhir (<strong><?= e($reservation['status']) ?></strong>) dan tidak dapat diubah lagi.</p>
        <?php endif; ?>
      </div>
    </div>
    <a href="<?= url('/admin/reservations') ?>" class="btn btn-mr-outline no-print">Kembali ke Daftar Reservasi</a>
  </div>

  <div class="col-lg-5">
    <div class="mr-card p-4">
      <h3 class="h6 mb-3">Percobaan Pembayaran Terkait</h3>
      <?php if (empty($payments)): ?>
        <p class="small text-muted mb-0">Belum ada pembayaran yang diajukan pelanggan.</p>
      <?php else: ?>
        <div class="d-grid gap-3">
          <?php foreach ($payments as $p): ?>
            <div class="p-3 rounded border">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-semibold small"><?= e($p['reference_code'] ?: '-') ?></span>
                <?= payment_status_badge($p['payment_status']) ?>
              </div>
              <div class="small text-muted"><?= payment_method_label($p['payment_method']) ?> &bull; <?= format_rupiah($p['amount']) ?></div>
              <?php if (!empty($p['customer_note'])): ?>
                <div class="small mt-1">Catatan tamu: <?= e($p['customer_note']) ?></div>
              <?php endif; ?>
              <?php if (!empty($p['admin_note'])): ?>
                <div class="small text-muted mt-1">Catatan admin: <?= e($p['admin_note']) ?></div>
              <?php endif; ?>
              <div class="mt-2">
                <a href="<?= url('/admin/payments') ?>" class="btn btn-mr-outline btn-sm">Buka Verifikasi Pembayaran</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
