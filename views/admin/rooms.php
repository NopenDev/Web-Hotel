<?php $editing = $editRoom ?? null; ?>
<div class="row g-4">
  <div class="col-lg-4">
    <div class="mr-card p-4">
      <h2 class="h5 mb-3"><?= $editing ? 'Edit Unit Kamar' : 'Tambah Unit Kamar' ?></h2>
      <form method="post" action="<?= url('/admin/rooms') ?>" data-loading-submit>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
        <?php if ($editing): ?>
          <input type="hidden" name="id" value="<?= (int)$editing['id'] ?>">
        <?php endif; ?>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="rm_num">Nomor Kamar (Unik)</label>
          <input type="text" id="rm_num" name="room_number" class="form-control" maxlength="30" value="<?= e($editing['room_number'] ?? '') ?>" placeholder="Contoh: 103" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="rm_type">Tipe Kamar</label>
          <select id="rm_type" name="room_type_id" class="form-select" required>
            <?php foreach ($roomTypes as $rt): ?>
              <option value="<?= (int)$rt['id'] ?>" <?= (int)($editing['room_type_id'] ?? 0) === (int)$rt['id'] ? 'selected' : '' ?>>
                <?= e($rt['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="rm_floor">Label Lantai</label>
          <input type="text" id="rm_floor" name="floor_label" class="form-control" maxlength="30" value="<?= e($editing['floor_label'] ?? '') ?>" placeholder="Contoh: Lantai 1">
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="rm_status">Status Operasional</label>
          <select id="rm_status" name="status" class="form-select">
            <option value="active" <?= ($editing['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif (Bisa Dipesan)</option>
            <option value="maintenance" <?= ($editing['status'] ?? '') === 'maintenance' ? 'selected' : '' ?>>Perawatan (Maintenance)</option>
            <option value="inactive" <?= ($editing['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
          </select>
        </div>
        <div class="mb-4">
          <label class="form-label small fw-semibold" for="rm_notes">Catatan</label>
          <textarea id="rm_notes" name="notes" class="form-control" rows="2" maxlength="500"><?= e($editing['notes'] ?? '') ?></textarea>
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-mr-gold flex-grow-1"><?= bi_icon('plus', 'me-1') ?><?= $editing ? 'Simpan' : 'Tambah Unit' ?></button>
          <?php if ($editing): ?>
            <a href="<?= url('/admin/rooms') ?>" class="btn btn-mr-outline">Batal</a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="mr-card p-4">
      <h2 class="h5 mb-3">Daftar Unit Kamar Fisik</h2>
      <div class="table-responsive">
        <table class="table mr-table mb-0">
          <thead>
            <tr>
              <th>No. Kamar</th>
              <th>Tipe Kamar</th>
              <th>Lantai</th>
              <th>Status</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rooms as $rm): ?>
              <tr>
                <td class="fw-bold"><?= e($rm['room_number']) ?></td>
                <td><?= e($rm['room_type_name']) ?></td>
                <td class="small"><?= e($rm['floor_label'] ?: '-') ?></td>
                <td><?= room_status_badge($rm['status']) ?></td>
                <td class="text-end text-nowrap">
                  <a href="<?= url('/admin/rooms?edit=' . (int)$rm['id']) ?>" class="btn btn-mr-outline btn-icon btn-sm" title="Edit unit" aria-label="Edit unit <?= e($rm['room_number']) ?>"><?= bi_icon('pencil') ?></a>
                  <form method="post" action="<?= url('/admin/rooms') ?>" class="d-inline" data-confirm="Nonaktifkan/hapus unit kamar <?= e($rm['room_number']) ?>?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$rm['id'] ?>">
                    <button type="submit" class="btn btn-outline-danger btn-icon btn-sm" title="Hapus/Nonaktifkan" aria-label="Hapus unit <?= e($rm['room_number']) ?>"><?= bi_icon('trash') ?></button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
