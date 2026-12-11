<div class="mr-card p-4 mb-4">
  <form method="get" action="<?= url('/worker/departures') ?>" class="row g-2 align-items-end">
    <div class="col-md-8">
      <label class="form-label small fw-semibold" for="wd_q">Cari Tamu Menginap (Kode Booking / Nama / Kamar)</label>
      <input type="text" id="wd_q" name="q" class="form-control" value="<?= e($q) ?>" placeholder="MZR-..., nama pelanggan, atau 101">
    </div>
    <div class="col-md-4 d-flex gap-2">
      <button type="submit" class="btn btn-mr-navy flex-grow-1"><?= bi_icon('search', 'me-1') ?>Cari Kepulangan</button>
      <a href="<?= url('/worker/departures') ?>" class="btn btn-mr-outline btn-icon" aria-label="Reset pencarian"><?= bi_icon('refresh') ?></a>
    </div>
  </form>
</div>

<div class="mr-card p-4">
  <h2 class="h5 mb-3">Daftar Tamu Aktif (Siap Check-Out)</h2>
  <?php if (empty($departures)): ?>
    <div class="mr-empty">
      <div class="mr-empty-icon"><?= bi_icon('calendar-x') ?></div>
      <h3 class="h6">Tidak Ada Tamu Sedang Check-In</h3>
      <p class="small text-muted mb-0">Setelah Check-Out diproses, status operasional kamar otomatis berubah menjadi Perlu Dibersihkan.</p>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table mr-table mb-0">
        <thead>
          <tr>
            <th>Kode Booking</th>
            <th>Pelanggan</th>
            <th>Unit Kamar</th>
            <th>Jadwal Check-Out</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($departures as $r): ?>
            <tr>
              <td class="fw-semibold"><?= e($r['booking_code']) ?></td>
              <td>
                <div><?= e($r['customer_name']) ?></div>
                <div class="small text-muted"><?= e($r['customer_phone'] ?: '-') ?></div>
              </td>
              <td><?= e($r['room_type_name']) ?> <span class="badge-mr badge-mr-navy">Unit <?= e($r['room_number']) ?></span></td>
              <td class="small"><?= format_date_id($r['check_out']) ?></td>
              <td class="text-end">
                <form method="post" action="<?= url('/worker/departures/' . (int)$r['id'] . '/check-out') ?>" data-confirm="Proses Check-Out untuk <?= e($r['customer_name']) ?>? Kamar <?= e($r['room_number']) ?> akan ditandai Perlu Dibersihkan.">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-mr-navy btn-sm"><?= bi_icon('calendar-x', 'me-1') ?>Proses Check-Out</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
