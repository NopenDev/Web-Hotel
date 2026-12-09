<?php
$today = date('Y-m-d');
$defaultCi = $filters['check_in'] ?: $today;
$defaultCo = $filters['check_out'] ?: date('Y-m-d', strtotime('+1 day'));
$defaultGuests = max(1, min((int)$roomType['max_guests'], (int)($filters['guests'] ?: 1)));
$ciTime = !empty($settings['check_in_time']) ? substr((string)$settings['check_in_time'], 0, 5) : '14:00';
$coTime = !empty($settings['check_out_time']) ? substr((string)$settings['check_out_time'], 0, 5) : '12:00';
?>
<div class="container py-4">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="<?= url('/') ?>">Beranda</a></li>
      <li class="breadcrumb-item"><a href="<?= url('/rooms') ?>">Kamar</a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= e($roomType['name']) ?></li>
    </ol>
  </nav>

  <div class="row g-4">
    <div class="col-lg-8">
      <!-- Interactive Photo Gallery -->
      <div class="mr-card overflow-hidden mb-4">
        <?php $mainImg = $images[0]['image_path'] ?? null; ?>
        <img id="roomMainPhoto" src="<?= room_image_url($mainImg) ?>" alt="<?= e($images[0]['alt_text'] ?? $roomType['name']) ?>" class="w-100" style="max-height: 460px; object-fit: cover;" fetchpriority="high" decoding="async" width="1200" height="675">
        <?php if (count($images) > 1): ?>
          <div class="p-3 d-flex gap-2 overflow-auto" style="background: var(--mr-ivory-100);">
            <?php foreach ($images as $idx => $img): ?>
              <button
                type="button"
                class="mr-thumb-btn <?= $idx === 0 ? 'active' : '' ?>"
                data-gallery-thumb="<?= room_image_url($img['image_path']) ?>"
                data-gallery-alt="<?= e($img['alt_text'] ?? $roomType['name']) ?>"
                aria-label="Pilih foto <?= $idx + 1 ?> dari <?= e($roomType['name']) ?>"
              >
                <img src="<?= room_image_url($img['image_path']) ?>" alt="<?= e($img['alt_text'] ?? $roomType['name']) ?>" loading="lazy">
              </button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Room Details & Amenities -->
      <div class="mr-card p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <div class="mr-eyebrow mb-1">Detail Tipe Kamar</div>
            <h1 class="h2 mb-0"><?= e($roomType['name']) ?></h1>
          </div>
          <span class="badge-mr badge-mr-navy"><?= bi_icon('users') ?>Maks. <?= (int)$roomType['max_guests'] ?> Tamu</span>
        </div>
        <p class="text-muted mb-4"><?= nl2br(e($roomType['description'] ?: 'Deskripsi lengkap kamar belum ditambahkan oleh pengelola.')) ?></p>

        <h2 class="h5 mb-3">Fasilitas Kamar (Amenities)</h2>
        <?php if (empty($amenities)): ?>
          <p class="small text-muted mb-0">Belum ada daftar fasilitas kamar yang terhubung.</p>
        <?php else: ?>
          <div class="row g-2 mb-4">
            <?php foreach ($amenities as $am): ?>
              <div class="col-6 col-md-4">
                <div class="p-2 px-3 rounded small d-flex align-items-center gap-2" style="background: var(--mr-ivory-100);">
                  <?= bi_icon((string)($am['icon_key'] ?? 'sparkles')) ?>
                  <span><?= e($am['name']) ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <!-- Hotel Policies -->
        <div class="pt-3 border-top">
          <h2 class="h6 mb-2">Informasi Menginap &amp; Kebijakan</h2>
          <div class="row g-3 small text-muted">
            <div class="col-sm-6">
              <strong>Check-In / Check-Out:</strong> <?= e($ciTime) ?> / <?= e($coTime) ?>
            </div>
            <div class="col-sm-6">
              <strong>Pembatalan:</strong> <?= e($settings['cancellation_policy'] ?: 'Gratis selama status masih pending.') ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="mr-card p-4 sticky-top" style="top: 92px;">
        <div class="small text-muted">Tarif per malam</div>
        <div class="h3 font-display mb-3" style="color: var(--mr-navy-900);"><?= format_rupiah($roomType['base_price']) ?></div>

        <?php if ($availableUnits !== null): ?>
          <div class="mb-3">
            <?php if ($availableUnits > 0): ?>
              <span class="badge-mr badge-mr-success"><?= bi_icon('check-circle') ?><?= (int)$availableUnits ?> unit tersedia pada tanggal dipilih</span>
            <?php else: ?>
              <span class="badge-mr badge-mr-danger"><?= bi_icon('x-circle') ?>Tidak ada unit tersedia pada tanggal dipilih</span>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <form method="get" action="<?= url('/customer/book') ?>" data-date-range>
          <input type="hidden" name="room_type_id" value="<?= (int)$roomType['id'] ?>">
          <div data-price-per-night="<?= (float)$roomType['base_price'] ?>"></div>
          <div class="mb-3">
            <label class="form-label small fw-semibold" for="det_ci">Check-In</label>
            <input type="date" id="det_ci" name="check_in" class="form-control" min="<?= $today ?>" value="<?= e($defaultCi) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold" for="det_co">Check-Out</label>
            <input type="date" id="det_co" name="check_out" class="form-control" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" value="<?= e($defaultCo) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold" for="det_guests">Jumlah Tamu</label>
            <select id="det_guests" name="guests" class="form-select">
              <?php for ($g = 1; $g <= (int)$roomType['max_guests']; $g++): ?>
                <option value="<?= $g ?>" <?= $g === $defaultGuests ? 'selected' : '' ?>><?= $g ?> Tamu</option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="p-3 rounded mb-3 small" style="background: var(--mr-ivory-100);">
            <div class="text-muted mb-1">Estimasi Total (divalidasi ulang di server):</div>
            <div class="fw-bold" data-price-preview>-</div>
          </div>
          <?php if ($currentUser && $currentUser['role'] === 'customer'): ?>
            <button type="submit" class="btn btn-mr-gold w-100 py-2">
              <?= bi_icon('clipboard-check', 'me-2') ?>Lanjutkan Reservasi
            </button>
          <?php elseif ($currentUser && $currentUser['role'] === 'admin'): ?>
            <a href="<?= url('/admin/room-types') ?>" class="btn btn-mr-navy w-100 py-2">Kelola Tipe Kamar di Admin</a>
          <?php else: ?>
            <button type="submit" class="btn btn-mr-gold w-100 py-2">
              <?= bi_icon('clipboard-check', 'me-2') ?>Masuk &amp; Pesan Kamar
            </button>
            <div class="small text-muted text-center mt-2">Anda akan diminta masuk sebagai pelanggan untuk menyelesaikan reservasi.</div>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>
</div>
