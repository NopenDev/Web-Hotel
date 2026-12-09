<?php
$today = date('Y-m-d');
?>
<div class="container py-4">
  <div class="mb-4">
    <div class="text-uppercase small fw-bold" style="color: var(--mr-gold-600); letter-spacing: .1em;">Katalog Akomodasi</div>
    <h1 class="h2 mb-1">Pilihan Tipe Kamar</h1>
    <p class="text-muted mb-0">Filter berdasarkan tanggal menginap, kapasitas tamu, atau batas harga per malam.</p>
  </div>

  <!-- Filter Bar -->
  <div class="mr-card p-4 mb-4">
    <form method="get" action="<?= url('/rooms') ?>" data-date-range class="row g-3 align-items-end">
      <div class="col-sm-6 col-lg-2">
        <label class="form-label small fw-semibold" for="f_ci">Check-In</label>
        <input type="date" id="f_ci" name="check_in" class="form-control" min="<?= $today ?>" value="<?= e($filters['check_in']) ?>">
      </div>
      <div class="col-sm-6 col-lg-2">
        <label class="form-label small fw-semibold" for="f_co">Check-Out</label>
        <input type="date" id="f_co" name="check_out" class="form-control" value="<?= e($filters['check_out']) ?>">
      </div>
      <div class="col-sm-4 col-lg-2">
        <label class="form-label small fw-semibold" for="f_guests">Tamu</label>
        <input type="number" id="f_guests" name="guests" class="form-control" min="1" max="20" value="<?= (int)$filters['guests'] ?>">
      </div>
      <div class="col-sm-4 col-lg-2">
        <label class="form-label small fw-semibold" for="f_max">Maks. Harga (Rp)</label>
        <input type="number" id="f_max" name="max_price" class="form-control" min="0" step="50000" placeholder="Semua" value="<?= e($filters['max_price']) ?>">
      </div>
      <div class="col-sm-4 col-lg-2">
        <label class="form-label small fw-semibold" for="f_q">Kata Kunci</label>
        <input type="text" id="f_q" name="q" class="form-control" placeholder="Deluxe, Suite..." value="<?= e($filters['q']) ?>">
      </div>
      <div class="col-lg-2 d-flex gap-2">
        <button type="submit" class="btn btn-mr-gold flex-grow-1"><?= bi_icon('search', 'me-1') ?>Cari</button>
        <a href="<?= url('/rooms') ?>" class="btn btn-mr-outline btn-icon" title="Reset filter" aria-label="Reset filter"><?= bi_icon('refresh') ?></a>
      </div>
    </form>
  </div>

  <?php if (!empty($dateErrors)): ?>
    <div class="alert alert-danger border-0 shadow-sm">
      <strong>Validasi Tanggal:</strong>
      <ul class="mb-0 mt-1">
        <?php foreach ($dateErrors as $err): ?>
          <li><?= e($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php elseif (empty($roomTypes)): ?>
    <div class="mr-empty">
      <div class="mr-empty-icon"><?= bi_icon('search') ?></div>
      <h5 class="mb-1">Tidak Ada Tipe Kamar yang Sesuai</h5>
      <p class="text-muted small mb-3">Coba ubah rentang tanggal, kurangi jumlah tamu, atau perluas batas harga pencarian Anda.</p>
      <a href="<?= url('/rooms') ?>" class="btn btn-mr-outline btn-sm">Tampilkan Semua Kamar</a>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($roomTypes as $rt): ?>
        <?php
        $queryStr = http_build_query(array_filter([
            'check_in'  => $filters['check_in'],
            'check_out' => $filters['check_out'],
            'guests'    => $filters['guests'],
        ]));
        $detailUrl = url('/rooms/' . urlencode($rt['slug'])) . ($queryStr ? '?' . $queryStr : '');
        ?>
        <div class="col-md-6 col-lg-4">
          <article class="mr-card mr-card-hover h-100 d-flex flex-column">
            <div class="mr-room-thumb-wrap">
              <img src="<?= room_image_url($rt['primary_image'] ?? null) ?>" alt="<?= e($rt['name']) ?>" class="mr-room-thumb" loading="lazy" decoding="async" width="640" height="400">
            </div>
            <div class="p-4 d-flex flex-column flex-grow-1">
              <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <h2 class="h5 mb-0"><?= e($rt['name']) ?></h2>
                <?php if ($rt['available_units'] > 0): ?>
                  <span class="badge-mr badge-mr-success"><?= (int)$rt['available_units'] ?> Unit Tersedia</span>
                <?php else: ?>
                  <span class="badge-mr badge-mr-danger">Penuh</span>
                <?php endif; ?>
              </div>
              <div class="small text-muted mb-2"><?= bi_icon('users', 'me-1') ?>Kapasitas maks. <?= (int)$rt['max_guests'] ?> tamu</div>
              <p class="small text-muted flex-grow-1"><?= e(mb_strimwidth((string)($rt['description'] ?? ''), 0, 120, '...')) ?></p>
              <?php if (!empty($rt['amenities'])): ?>
                <div class="d-flex flex-wrap gap-1 mb-3">
                  <?php foreach (array_slice($rt['amenities'], 0, 4) as $am): ?>
                    <span class="badge bg-light text-dark border fw-normal small"><?= e($am['name']) ?></span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
              <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                <div>
                  <div class="fw-bold" style="color: var(--mr-navy-900);"><?= format_rupiah($rt['base_price']) ?></div>
                  <div class="small text-muted">per malam</div>
                </div>
                <a href="<?= $detailUrl ?>" class="btn btn-mr-navy btn-sm">Lihat Detail</a>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
