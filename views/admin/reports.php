<div class="print-only mb-3">
  <h2>Laporan Reservasi &amp; Pendapatan — <?= e($settings['hotel_name']) ?></h2>
  <p class="small">Dicetak pada: <?= format_datetime_id(date('Y-m-d H:i:s')) ?></p>
</div>

<div class="mr-card p-4 mb-4 no-print">
  <form method="get" action="<?= url('/admin/reports') ?>" class="row g-3 align-items-end">
    <div class="col-sm-6 col-lg-2">
      <label class="form-label small fw-semibold" for="rep_from">Check-In Dari</label>
      <input type="date" id="rep_from" name="date_from" class="form-control" value="<?= e($filters['date_from']) ?>">
    </div>
    <div class="col-sm-6 col-lg-2">
      <label class="form-label small fw-semibold" for="rep_to">Check-In Sampai</label>
      <input type="date" id="rep_to" name="date_to" class="form-control" value="<?= e($filters['date_to']) ?>">
    </div>
    <div class="col-sm-6 col-lg-3">
      <label class="form-label small fw-semibold" for="rep_rt">Tipe Kamar</label>
      <select id="rep_rt" name="room_type_id" class="form-select">
        <option value="">Semua Tipe Kamar</option>
        <?php foreach ($roomTypes as $rt): ?>
          <option value="<?= (int)$rt['id'] ?>" <?= (int)$filters['room_type_id'] === (int)$rt['id'] ? 'selected' : '' ?>><?= e($rt['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-sm-6 col-lg-2">
      <label class="form-label small fw-semibold" for="rep_st">Status</label>
      <select id="rep_st" name="status" class="form-select">
        <option value="">Semua Status</option>
        <?php foreach (['pending','confirmed','checked_in','checked_out','cancelled','rejected','expired'] as $st): ?>
          <option value="<?= $st ?>" <?= $filters['status'] === $st ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $st)) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-lg-3 d-flex gap-2">
      <button type="submit" class="btn btn-mr-navy flex-grow-1"><?= bi_icon('filter', 'me-1') ?>Terapkan</button>
      <a href="<?= url('/admin/reports') ?>" class="btn btn-mr-outline btn-icon" title="Reset" aria-label="Reset filter"><?= bi_icon('refresh') ?></a>
    </div>
  </form>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="mr-kpi-card">
      <div class="small text-muted">Total Reservasi (Sesuai Filter)</div>
      <div class="mr-kpi-value"><?= (int)$report['summary']['total_bookings'] ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="mr-kpi-card">
      <div class="small text-muted">Reservasi Dikonfirmasi / Aktif / Selesai</div>
      <div class="mr-kpi-value"><?= (int)$report['summary']['confirmed_or_active'] ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="mr-kpi-card">
      <div class="small text-muted">Total Pendapatan Terverifikasi (Paid)</div>
      <div class="mr-kpi-value"><?= format_rupiah($report['summary']['total_paid_revenue']) ?></div>
    </div>
  </div>
</div>

<div class="mr-card p-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <h2 class="h5 mb-0">Rincian Transaksi</h2>
    <div class="d-flex gap-2">
      <a href="<?= url('/admin/reports?' . http_build_query(array_merge($filters, ['export' => 'csv']))) ?>" class="btn btn-mr-gold btn-sm">
        <?= bi_icon('download', 'me-1') ?>Ekspor CSV
      </a>
      <button type="button" onclick="window.print()" class="btn btn-mr-outline btn-sm" aria-label="Cetak laporan">
        <?= bi_icon('printer', 'me-1') ?>Cetak
      </button>
    </div>
  </div>

  <?php if (empty($report['rows'])): ?>
    <div class="mr-empty">
      <h6>Tidak Ada Data Sesuai Filter</h6>
      <p class="small text-muted mb-0">Ubah rentang tanggal atau status untuk melihat laporan.</p>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table mr-table mb-0">
        <thead>
          <tr>
            <th>Kode Booking</th>
            <th>Pelanggan</th>
            <th>Tipe / Unit</th>
            <th>Check-In / Out</th>
            <th>Status</th>
            <th>Total Tagihan</th>
            <th>Dibayar (Paid)</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($report['rows'] as $row): ?>
            <tr>
              <td class="fw-semibold"><?= e($row['booking_code']) ?></td>
              <td><?= e($row['customer_name']) ?></td>
              <td class="small"><?= e($row['room_type_name']) ?> (<?= e($row['room_number']) ?>)</td>
              <td class="small"><?= format_date_id($row['check_in']) ?> &ndash; <?= format_date_id($row['check_out']) ?></td>
              <td><?= reservation_status_badge($row['status']) ?></td>
              <td><?= format_rupiah($row['total_price']) ?></td>
              <td class="fw-semibold"><?= format_rupiah($row['paid_amount']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
