<div class="row g-4">
  <div class="col-lg-8">
    <div class="mr-card p-4 mb-4">
      <h2 class="h5 mb-1">Status Operasional &amp; Kebersihan Kamar</h2>
      <p class="small text-muted mb-3">Status operasional (kebersihan/okupansi) dipisahkan dari status kelayakan reservasi master yang dikelola Admin.</p>
      <div class="table-responsive">
        <table class="table mr-table mb-0">
          <thead>
            <tr>
              <th>Kamar</th>
              <th>Tipe</th>
              <th>Status Operasional</th>
              <th>Perbarui Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rooms as $rm): ?>
              <tr>
                <td class="fw-bold"><?= e($rm['room_number']) ?> <div class="small fw-normal text-muted"><?= e($rm['floor_label'] ?: '-') ?></div></td>
                <td class="small"><?= e($rm['room_type_name']) ?></td>
                <td><?= operational_status_badge((string)($rm['operational_status'] ?? 'available')) ?></td>
                <td style="min-width: 240px;">
                  <form method="post" action="<?= url('/worker/rooms/status') ?>" class="d-flex gap-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="room_id" value="<?= (int)$rm['id'] ?>">
                    <select name="operational_status" class="form-select form-select-sm" aria-label="Status operasional kamar <?= e($rm['room_number']) ?>">
                      <?php foreach (['available' => 'Available (Siap)', 'occupied' => 'Occupied (Terisi)', 'cleaning' => 'Cleaning (Dibersihkan)', 'maintenance' => 'Maintenance', 'reserved' => 'Reserved'] as $k => $lbl): ?>
                        <option value="<?= $k ?>" <?= ($rm['operational_status'] ?? 'available') === $k ? 'selected' : '' ?>><?= $lbl ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-mr-navy btn-sm">Simpan</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="mr-card p-4 mb-4">
      <h2 class="h5 mb-3">Laporkan Masalah / Kebersihan Kamar</h2>
      <form method="post" action="<?= url('/worker/issues') ?>" data-loading-submit>
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="iss_rm">Unit Kamar</label>
          <select id="iss_rm" name="room_id" class="form-select" required>
            <?php foreach ($rooms as $rm): ?>
              <option value="<?= (int)$rm['id'] ?>">Kamar <?= e($rm['room_number']) ?> — <?= e($rm['room_type_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="iss_type">Jenis Laporan</label>
          <select id="iss_type" name="issue_type" class="form-select" required>
            <option value="cleaning">Perlu Pembersihan Mendalam</option>
            <option value="damage">Kerusakan Fasilitas / Perawatan</option>
            <option value="inspection">Perlu Inspeksi Admin</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="iss_desc">Deskripsi Masalah</label>
          <textarea id="iss_desc" name="description" class="form-control" rows="3" maxlength="500" placeholder="Jelaskan kondisi kamar atau kerusakan yang ditemukan..." required></textarea>
        </div>
        <button type="submit" class="btn btn-mr-gold w-100">Kirim Laporan ke Admin</button>
      </form>
    </div>

    <div class="mr-card p-4">
      <h3 class="h6 mb-3">Laporan Masalah Terbaru</h3>
      <?php if (empty($issues)): ?>
        <p class="small text-muted mb-0">Belum ada laporan masalah kamar.</p>
      <?php else: ?>
        <div class="d-grid gap-2">
          <?php foreach ($issues as $i): ?>
            <div class="p-2 px-3 rounded border small">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-semibold">Kamar <?= e($i['room_number']) ?> (<?= e($i['issue_type']) ?>)</span>
                <?= issue_status_badge($i['status']) ?>
              </div>
              <div class="text-muted"><?= e($i['description']) ?></div>
              <?php if (!empty($i['admin_note'])): ?>
                <div class="mt-1 text-success">Catatan Admin: <?= e($i['admin_note']) ?></div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
