<?php
$today = date('Y-m-d');
?>
<div class="mr-card p-4 mb-4">
  <form method="get" action="<?= url('/customer/search') ?>" data-date-range class="row g-3 align-items-end">
    <div class="col-md-3">
      <label class="form-label small fw-semibold" for="cs_ci">Check-In</label>
      <input type="date" id="cs_ci" name="check_in" class="form-control" min="<?= $today ?>" value="<?= e($filters['check_in']) ?>" required>
    </div>
    <div class="col-md-3">
      <label class="form-label small fw-semibold" for="cs_co">Check-Out</label>
      <input type="date" id="cs_co" name="check_out" class="form-control" value="<?= e($filters['check_out']) ?>" required>
    </div>
    <div class="col-md-3">
      <label class="form-label small fw-semibold" for="cs_guests">Jumlah Tamu</label>
      <input type="number" id="cs_guests" name="guests" class="form-control" min="1" max="20" value="<?= (int)$filters['guests'] ?>" required>
    </div>
    <div class="col-md-3">
      <button type="submit" class="btn btn-mr-gold w-100 py-2"><?= bi_icon('search', 'me-2') ?>Cari Ketersediaan</button>
    </div>
  </form>
</div>

<?php if (!empty($dateErrors)): ?>
  <div class="alert alert-danger border-0">
    <ul class="mb-0">
      <?php foreach ($dateErrors as $err): ?>
        <li><?= e($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php elseif (empty($roomTypes)): ?>
  <div class="mr-empty">
    <div class="mr-empty-icon"><?= bi_icon('bed-double') ?></div>
    <h5>Tidak Ada Kamar Tersedia</h5>
    <p class="small text-muted mb-0">Coba pilih tanggal atau kapasitas tamu lain.</p>
  </div>
<?php else: ?>
  <div class="row g-4">
    <?php foreach ($roomTypes as $rt): ?>
      <div class="col-md-6 col-xl-4">
        <div class="mr-card mr-card-hover h-100 d-flex flex-column">
          <div class="mr-room-thumb-wrap">
            <img src="<?= room_image_url($rt['primary_image'] ?? null) ?>" alt="<?= e($rt['name']) ?>" class="mr-room-thumb" loading="lazy" decoding="async" width="640" height="400">
          </div>
          <div class="p-4 d-flex flex-column flex-grow-1">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
              <h3 class="h5 mb-0"><?= e($rt['name']) ?></h3>
              <?php if ($rt['available_units'] > 0): ?>
                <span class="badge-mr badge-mr-success"><?= (int)$rt['available_units'] ?> Tersedia</span>
              <?php else: ?>
                <span class="badge-mr badge-mr-danger">Penuh</span>
              <?php endif; ?>
            </div>
            <div class="small text-muted mb-2"><?= bi_icon('users', 'me-1') ?>Maks. <?= (int)$rt['max_guests'] ?> tamu</div>
            <p class="small text-muted flex-grow-1"><?= e(mb_strimwidth((string)($rt['description'] ?? ''), 0, 110, '...')) ?></p>
            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
              <div>
                <div class="fw-bold"><?= format_rupiah($rt['base_price']) ?></div>
                <div class="small text-muted">per malam</div>
              </div>
              <?php if ($rt['available_units'] > 0): ?>
                <a href="<?= url('/customer/book?' . http_build_query([
                    'room_type_id' => (int)$rt['id'],
                    'check_in'     => $filters['check_in'],
                    'check_out'    => $filters['check_out'],
                    'guests'       => (int)$filters['guests'],
                ])) ?>" class="btn btn-mr-gold btn-sm">Pilih Kamar</a>
              <?php else: ?>
                <button type="button" class="btn btn-secondary btn-sm" disabled>Penuh</button>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
