<?php
$today = date('Y-m-d');
$selectedId = (int)($old['room_type_id'] ?? 0);
$selectedType = null;
foreach ($roomTypes as $rt) {
    if ((int)$rt['id'] === $selectedId) {
        $selectedType = $rt;
        break;
    }
}
if (!$selectedType && !empty($roomTypes)) {
    $selectedType = $roomTypes[0];
    $selectedId = (int)$selectedType['id'];
}
?>
<div class="row g-4">
  <div class="col-lg-8">
    <div class="mr-card p-4">
      <h2 class="h4 mb-1">Formulir Reservasi Kamar</h2>
      <p class="small text-muted mb-4">Anda memilih <strong>tipe kamar</strong>; sistem akan mengalokasikan satu unit kamar aktif yang tersedia secara otomatis di server.</p>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger border-0 small">
          <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
              <li><?= e($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" action="<?= url('/customer/book') ?>" data-date-range data-loading-submit>
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="bk_rt">Tipe Kamar</label>
          <select id="bk_rt" name="room_type_id" class="form-select" required>
            <?php foreach ($roomTypes as $rt): ?>
              <option value="<?= (int)$rt['id'] ?>" <?= (int)$rt['id'] === $selectedId ? 'selected' : '' ?>>
                <?= e($rt['name']) ?> — <?= format_rupiah($rt['base_price']) ?>/malam (Maks. <?= (int)$rt['max_guests'] ?> tamu)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <label class="form-label small fw-semibold" for="bk_ci">Tanggal Check-In</label>
            <input type="date" id="bk_ci" name="check_in" class="form-control" min="<?= $today ?>" value="<?= e($old['check_in']) ?>" required>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold" for="bk_co">Tanggal Check-Out</label>
            <input type="date" id="bk_co" name="check_out" class="form-control" value="<?= e($old['check_out']) ?>" required>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold" for="bk_guests">Jumlah Tamu</label>
            <input type="number" id="bk_guests" name="guests" class="form-control" min="1" max="20" value="<?= (int)$old['guests'] ?>" required>
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label small fw-semibold" for="bk_req">Permintaan Khusus (Opsional)</label>
          <textarea id="bk_req" name="special_requests" class="form-control" rows="3" maxlength="1000" placeholder="Contoh: datang agak malam, butuh bantal tambahan..."><?= e($old['special_requests'] ?? '') ?></textarea>
        </div>

        <?php if ($selectedType): ?>
          <div data-price-per-night="<?= (float)$selectedType['base_price'] ?>"></div>
          <div class="p-3 rounded mb-4" style="background: var(--mr-ivory-100);">
            <div class="small text-muted">Estimasi Biaya (dihitung ulang &amp; dikunci oleh server):</div>
            <div class="fw-bold fs-5" data-price-preview>-</div>
          </div>
        <?php endif; ?>

        <div class="d-flex flex-wrap gap-2">
          <button type="submit" class="btn btn-mr-gold"><?= bi_icon('check-circle', 'me-2') ?>Konfirmasi &amp; Buat Reservasi</button>
          <a href="<?= url('/customer/search') ?>" class="btn btn-mr-outline">Kembali ke Pencarian</a>
        </div>
      </form>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="mr-card p-4">
      <h3 class="h6 mb-3">Ketentuan Pemesanan</h3>
      <ul class="small text-muted ps-3 d-grid gap-2 mb-0">
        <li>Unit kamar dialokasikan otomatis oleh sistem pada saat transaksi diproses.</li>
        <li>Harga per malam dikunci sebagai <em>snapshot</em> transaksi saat reservasi dibuat.</li>
        <li>Reservasi berstatus <strong>Menunggu Konfirmasi</strong> memiliki batas kedaluwarsa otomatis selama <?= (int)app_config('pending_expiry_minutes', 30) ?> menit.</li>
        <li>Pembayaran pada aplikasi ini bersifat <strong>simulasi</strong> (tanpa transaksi bank/kartu sungguhan).</li>
      </ul>
    </div>
  </div>
</div>
