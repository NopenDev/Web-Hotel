<div class="row g-4">
  <!-- Room Amenities -->
  <div class="col-lg-6">
    <div class="mr-card p-4 mb-4">
      <h2 class="h5 mb-3">Tambah Fasilitas Kamar (Amenity)</h2>
      <form method="post" action="<?= url('/admin/amenities') ?>" class="row g-2" data-loading-submit>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create_amenity">
        <div class="col-sm-5">
          <input type="text" name="name" class="form-control" placeholder="Nama (mis. Balkon)" maxlength="100" required>
        </div>
        <div class="col-sm-3">
          <input type="text" name="icon_key" class="form-control" placeholder="Icon (wifi, tv)" maxlength="80">
        </div>
        <div class="col-sm-4">
          <button type="submit" class="btn btn-mr-gold w-100"><?= bi_icon('plus', 'me-1') ?>Tambah</button>
        </div>
        <div class="col-12">
          <input type="text" name="description" class="form-control form-control-sm" placeholder="Deskripsi singkat (opsional)" maxlength="255">
        </div>
      </form>
    </div>

    <div class="mr-card p-4">
      <h3 class="h6 mb-3">Daftar Amenities Kamar</h3>
      <div class="table-responsive">
        <table class="table mr-table mb-0">
          <thead>
            <tr>
              <th>Amenity</th>
              <th>Deskripsi</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($amenities as $am): ?>
              <tr>
                <td class="fw-semibold"><?= bi_icon((string)($am['icon_key'] ?? 'sparkles'), 'me-2') ?><?= e($am['name']) ?></td>
                <td class="small text-muted"><?= e($am['description'] ?: '-') ?></td>
                <td class="text-end">
                  <form method="post" action="<?= url('/admin/amenities') ?>" class="d-inline" data-confirm="Hapus amenity ini?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete_amenity">
                    <input type="hidden" name="id" value="<?= (int)$am['id'] ?>">
                    <button type="submit" class="btn btn-outline-danger btn-icon btn-sm" title="Hapus" aria-label="Hapus amenity <?= e($am['name']) ?>"><?= bi_icon('trash') ?></button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Hotel Facilities -->
  <div class="col-lg-6">
    <div class="mr-card p-4 mb-4">
      <h2 class="h5 mb-3">Tambah Fasilitas Umum Hotel</h2>
      <form method="post" action="<?= url('/admin/amenities') ?>" enctype="multipart/form-data" class="row g-2" data-loading-submit>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create_facility">
        <div class="col-sm-5">
          <input type="text" name="name" class="form-control" placeholder="Nama fasilitas" maxlength="120" required>
        </div>
        <div class="col-sm-3">
          <input type="text" name="icon_key" class="form-control" placeholder="Icon (coffee)" maxlength="80">
        </div>
        <div class="col-sm-4">
          <button type="submit" class="btn btn-mr-navy w-100"><?= bi_icon('plus', 'me-1') ?>Tambah</button>
        </div>
        <div class="col-12">
          <input type="text" name="description" class="form-control form-control-sm" placeholder="Deskripsi fasilitas hotel" maxlength="500">
        </div>
        <div class="col-12">
          <label class="form-label small text-muted mb-1">Foto Fasilitas (Opsional — JPG/PNG/WEBP, maks. 2MB)</label>
          <input type="file" name="image" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
        </div>
      </form>
    </div>

    <div class="mr-card p-4">
      <h3 class="h6 mb-3">Daftar Fasilitas Umum Hotel</h3>
      <div class="table-responsive">
        <table class="table mr-table mb-0">
          <thead>
            <tr>
              <th>Foto</th>
              <th>Fasilitas</th>
              <th>Status</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($facilities as $f): ?>
              <?php
              $fImg = (!empty($f['image_path']) && file_exists(dirname(__DIR__, 2) . '/' . ltrim((string)$f['image_path'], '/')))
                  ? url((string)$f['image_path'])
                  : asset_url('img/placeholders/room-placeholder.svg');
              ?>
              <tr>
                <td>
                  <img src="<?= $fImg ?>" alt="<?= e($f['name']) ?>" class="rounded border" style="width: 64px; height: 42px; object-fit: cover;">
                </td>
                <td>
                  <div class="fw-semibold"><?= bi_icon((string)($f['icon_key'] ?? 'sparkles'), 'me-2') ?><?= e($f['name']) ?></div>
                  <div class="small text-muted"><?= e($f['description'] ?: '-') ?></div>
                </td>
                <td><?= room_status_badge($f['status']) ?></td>
                <td class="text-end text-nowrap">
                  <form method="post" action="<?= url('/admin/amenities') ?>" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="toggle_facility">
                    <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                    <button type="submit" class="btn btn-mr-outline btn-icon btn-sm" title="Aktif/Nonaktifkan" aria-label="Toggle status <?= e($f['name']) ?>"><?= bi_icon('refresh') ?></button>
                  </form>
                  <form method="post" action="<?= url('/admin/amenities') ?>" class="d-inline" data-confirm="Hapus fasilitas umum ini?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete_facility">
                    <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                    <button type="submit" class="btn btn-outline-danger btn-icon btn-sm" title="Hapus" aria-label="Hapus fasilitas <?= e($f['name']) ?>"><?= bi_icon('trash') ?></button>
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
