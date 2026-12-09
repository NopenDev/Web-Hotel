<?php $editing = $editRoomType ?? null; ?>
<div class="row g-4">
  <div class="col-lg-4">
    <div class="mr-card p-4">
      <h2 class="h5 mb-3"><?= $editing ? 'Edit Tipe Kamar' : 'Tambah Tipe Kamar' ?></h2>
      <form method="post" action="<?= url('/admin/room-types') ?>" data-loading-submit>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
        <?php if ($editing): ?>
          <input type="hidden" name="id" value="<?= (int)$editing['id'] ?>">
        <?php endif; ?>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="rt_name">Nama Tipe Kamar</label>
          <input type="text" id="rt_name" name="name" class="form-control" maxlength="120" value="<?= e($editing['name'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="rt_slug">Slug URL (Opsional)</label>
          <input type="text" id="rt_slug" name="slug" class="form-control" maxlength="160" value="<?= e($editing['slug'] ?? '') ?>" placeholder="otomatis-dari-nama">
        </div>
        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label small fw-semibold" for="rt_guests">Maks. Tamu</label>
            <input type="number" id="rt_guests" name="max_guests" class="form-control" min="1" max="20" value="<?= e($editing['max_guests'] ?? 2) ?>" required>
          </div>
          <div class="col-6">
            <label class="form-label small fw-semibold" for="rt_price">Harga / Malam</label>
            <input type="number" id="rt_price" name="base_price" class="form-control" min="0" step="1000" value="<?= e($editing ? (int)$editing['base_price'] : 500000) ?>" required>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="rt_status">Status</label>
          <select id="rt_status" name="status" class="form-select">
            <option value="active" <?= ($editing['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif</option>
            <option value="inactive" <?= ($editing['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Nonaktif (Arsip)</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="rt_desc">Deskripsi</label>
          <textarea id="rt_desc" name="description" class="form-control" rows="3"><?= e($editing['description'] ?? '') ?></textarea>
        </div>
        <div class="mb-4">
          <label class="form-label small fw-semibold">Fasilitas Kamar (Amenities)</label>
          <div class="d-flex flex-wrap gap-2">
            <?php foreach ($allAmenities as $am): ?>
              <?php $checked = in_array((int)$am['id'], $editAmenityIds ?? [], true); ?>
              <label class="form-check form-check-inline small border rounded px-2 py-1 m-0">
                <input class="form-check-input" type="checkbox" name="amenity_ids[]" value="<?= (int)$am['id'] ?>" <?= $checked ? 'checked' : '' ?>>
                <span class="form-check-label"><?= e($am['name']) ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-mr-gold flex-grow-1"><?= bi_icon('plus', 'me-1') ?><?= $editing ? 'Simpan Perubahan' : 'Tambah Tipe' ?></button>
          <?php if ($editing): ?>
            <a href="<?= url('/admin/room-types') ?>" class="btn btn-mr-outline">Batal</a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="mr-card p-4">
      <h2 class="h5 mb-3">Daftar Tipe Kamar</h2>
      <?php if (empty($roomTypes)): ?>
        <p class="small text-muted mb-0">Belum ada tipe kamar.</p>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table mr-table mb-0">
            <thead>
              <tr>
                <th>Tipe Kamar</th>
                <th>Kapasitas</th>
                <th>Harga / Malam</th>
                <th>Unit</th>
                <th>Status</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($roomTypes as $rt): ?>
                <tr>
                  <td>
                    <div class="fw-semibold"><?= e($rt['name']) ?></div>
                    <div class="small text-muted">/rooms/<?= e($rt['slug']) ?></div>
                  </td>
                  <td><?= (int)$rt['max_guests'] ?> tamu</td>
                  <td class="fw-semibold"><?= format_rupiah($rt['base_price']) ?></td>
                  <td><?= (int)$rt['unit_count'] ?> unit</td>
                  <td><?= room_status_badge($rt['status']) ?></td>
                  <td class="text-end text-nowrap">
                    <a href="<?= url('/admin/room-types?edit=' . (int)$rt['id']) ?>" class="btn btn-mr-outline btn-icon btn-sm" title="Edit" aria-label="Edit <?= e($rt['name']) ?>"><?= bi_icon('pencil') ?></a>
                    <form method="post" action="<?= url('/admin/room-types') ?>" class="d-inline" data-confirm="Hapus atau arsipkan tipe kamar ini?">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= (int)$rt['id'] ?>">
                      <button type="submit" class="btn btn-outline-danger btn-icon btn-sm" title="Hapus / Arsipkan" aria-label="Hapus <?= e($rt['name']) ?>"><?= bi_icon('trash') ?></button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
