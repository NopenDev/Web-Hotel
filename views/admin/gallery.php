<div class="row g-4">
  <div class="col-lg-4">
    <div class="mr-card p-4">
      <h2 class="h5 mb-3">Unggah Foto Kamar</h2>
      <form method="post" action="<?= url('/admin/gallery') ?>" enctype="multipart/form-data" data-loading-submit>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="upload">
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="gal_rt">Tipe Kamar</label>
          <select id="gal_rt" name="room_type_id" class="form-select" required>
            <?php foreach ($roomTypes as $rt): ?>
              <option value="<?= (int)$rt['id'] ?>"><?= e($rt['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="gal_file">File Gambar (JPG/PNG/WEBP, maks. 2MB)</label>
          <input type="file" id="gal_file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="gal_alt">Teks Alternatif (Alt Text)</label>
          <input type="text" id="gal_alt" name="alt_text" class="form-control" maxlength="180" placeholder="Contoh: Interior Deluxe Room">
        </div>
        <div class="row g-2 mb-4">
          <div class="col-6">
            <label class="form-label small fw-semibold" for="gal_ord">Urutan</label>
            <input type="number" id="gal_ord" name="sort_order" class="form-control" min="0" value="0">
          </div>
          <div class="col-6 d-flex align-items-end">
            <div class="form-check mb-2">
              <input class="form-check-input" type="checkbox" id="gal_prim" name="is_primary" value="1">
              <label class="form-check-label small" for="gal_prim">Gambar Utama</label>
            </div>
          </div>
        </div>
        <button type="submit" class="btn btn-mr-gold w-100"><?= bi_icon('image', 'me-2') ?>Unggah Foto</button>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="mr-card p-4">
      <h2 class="h5 mb-3">Galeri Foto Kamar</h2>
      <?php if (empty($images)): ?>
        <div class="mr-empty">
          <div class="mr-empty-icon"><?= bi_icon('image') ?></div>
          <h6>Belum Ada Foto Diunggah</h6>
          <p class="small text-muted mb-0">Kamar tanpa foto resmi akan menampilkan ilustrasi placeholder yang aman.</p>
        </div>
      <?php else: ?>
        <div class="row g-3">
          <?php foreach ($images as $img): ?>
            <div class="col-sm-6 col-md-4">
              <div class="border rounded overflow-hidden h-100 d-flex flex-column">
                <img src="<?= room_image_url($img['image_path']) ?>" alt="<?= e($img['alt_text'] ?: $img['room_type_name']) ?>" style="height: 150px; width: 100%; object-fit: cover;">
                <div class="p-3 d-flex flex-column flex-grow-1">
                  <div class="fw-semibold small"><?= e($img['room_type_name']) ?></div>
                  <div class="small text-muted mb-2"><?= e($img['alt_text'] ?: 'Tanpa alt text') ?></div>
                  <div class="mt-auto d-flex justify-content-between align-items-center">
                    <?php if ((int)$img['is_primary'] === 1): ?>
                      <span class="badge-mr badge-mr-success">Utama</span>
                    <?php else: ?>
                      <form method="post" action="<?= url('/admin/gallery') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="set_primary">
                        <input type="hidden" name="id" value="<?= (int)$img['id'] ?>">
                        <button type="submit" class="btn btn-mr-outline btn-sm">Jadikan Utama</button>
                      </form>
                    <?php endif; ?>
                    <form method="post" action="<?= url('/admin/gallery') ?>" data-confirm="Hapus foto ini secara permanen?">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= (int)$img['id'] ?>">
                      <button type="submit" class="btn btn-outline-danger btn-icon btn-sm" title="Hapus foto" aria-label="Hapus foto"><?= bi_icon('trash') ?></button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
