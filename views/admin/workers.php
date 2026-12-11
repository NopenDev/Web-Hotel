<div class="row g-4 mb-4">
  <div class="col-lg-4">
    <div class="mr-card p-4 h-100">
      <h2 class="h5 mb-3">Tambah Akun Worker / Staf Hotel</h2>
      <form method="post" action="<?= url('/admin/workers') ?>" data-loading-submit>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create_worker">
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="wk_name">Nama Lengkap Worker</label>
          <input type="text" id="wk_name" name="full_name" class="form-control" maxlength="120" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="wk_email">Email</label>
          <input type="email" id="wk_email" name="email" class="form-control" maxlength="191" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="wk_phone">Telepon</label>
          <input type="text" id="wk_phone" name="phone" class="form-control" maxlength="32">
        </div>
        <div class="mb-4">
          <label class="form-label small fw-semibold" for="wk_pass">Kata Sandi Awal (min. 8 karakter)</label>
          <input type="password" id="wk_pass" name="password" class="form-control" minlength="8" required>
        </div>
        <button type="submit" class="btn btn-mr-gold w-100"><?= bi_icon('plus', 'me-1') ?>Buat Akun Worker</button>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="mr-card p-4 h-100">
      <h2 class="h5 mb-3">Daftar Worker / Staf Hotel</h2>
      <?php if (empty($workers)): ?>
        <div class="mr-empty">
          <div class="mr-empty-icon"><?= bi_icon('users') ?></div>
          <h3 class="h6">Belum Ada Akun Worker</h3>
          <p class="small text-muted mb-0">Tambahkan akun Worker di sebelah kiri untuk menangani Check-In, Check-Out, dan operasional kamar.</p>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table mr-table mb-0">
            <thead>
              <tr>
                <th>Nama &amp; Email</th>
                <th>Telepon</th>
                <th>Status</th>
                <th>Login Terakhir</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($workers as $w): ?>
                <tr>
                  <td>
                    <div class="fw-semibold"><?= e($w['full_name']) ?></div>
                    <div class="small text-muted"><?= e($w['email']) ?></div>
                  </td>
                  <td class="small"><?= e($w['phone'] ?: '-') ?></td>
                  <td><?= room_status_badge($w['account_status']) ?></td>
                  <td class="small"><?= format_datetime_id($w['last_login_at']) ?></td>
                  <td class="text-end">
                    <form method="post" action="<?= url('/admin/workers') ?>" class="d-inline" data-confirm="Ubah status aktif akun worker ini?">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="toggle_worker_status">
                      <input type="hidden" name="id" value="<?= (int)$w['id'] ?>">
                      <button type="submit" class="btn btn-mr-outline btn-sm">
                        <?= $w['account_status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>
                      </button>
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

<!-- Room Issue Reports from Workers -->
<div class="mr-card p-4 mb-4">
  <h2 class="h5 mb-3">Laporan Masalah &amp; Kebersihan Kamar dari Worker</h2>
  <?php if (empty($issues)): ?>
    <p class="small text-muted mb-0">Belum ada laporan masalah kamar.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table mr-table mb-0">
        <thead>
          <tr>
            <th>Kamar</th>
            <th>Jenis &amp; Deskripsi</th>
            <th>Pelapor</th>
            <th>Status</th>
            <th>Tindak Lanjut Admin</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($issues as $iss): ?>
            <tr>
              <td class="fw-bold">Kamar <?= e($iss['room_number']) ?></td>
              <td class="small">
                <span class="badge bg-light text-dark border text-uppercase mb-1"><?= e($iss['issue_type']) ?></span>
                <div><?= e($iss['description']) ?></div>
              </td>
              <td class="small"><?= e($iss['reporter_name']) ?><div class="text-muted"><?= format_datetime_id($iss['created_at']) ?></div></td>
              <td><?= issue_status_badge($iss['status']) ?></td>
              <td style="min-width: 260px;">
                <form method="post" action="<?= url('/admin/workers') ?>" class="d-flex gap-1">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="update_issue">
                  <input type="hidden" name="issue_id" value="<?= (int)$iss['id'] ?>">
                  <select name="status" class="form-select form-select-sm">
                    <option value="open" <?= $iss['status'] === 'open' ? 'selected' : '' ?>>Open</option>
                    <option value="in_progress" <?= $iss['status'] === 'in_progress' ? 'selected' : '' ?>>Ditangani</option>
                    <option value="resolved" <?= $iss['status'] === 'resolved' ? 'selected' : '' ?>>Selesai</option>
                  </select>
                  <input type="text" name="admin_note" class="form-control form-control-sm" value="<?= e($iss['admin_note'] ?? '') ?>" placeholder="Catatan">
                  <button type="submit" class="btn btn-mr-navy btn-sm">Simpan</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<!-- Audit Activity Logs -->
<div class="mr-card p-4">
  <h2 class="h5 mb-3">Log Aktivitas Operasional Terbaru</h2>
  <?php if (empty($logs)): ?>
    <p class="small text-muted mb-0">Belum ada log aktivitas operasional.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table mr-table mb-0">
        <thead>
          <tr>
            <th>Waktu</th>
            <th>Petugas</th>
            <th>Aksi</th>
            <th>Keterangan</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($logs as $l): ?>
            <tr>
              <td class="small text-nowrap"><?= format_datetime_id($l['created_at']) ?></td>
              <td class="fw-semibold small"><?= e($l['actor_name']) ?></td>
              <td><span class="badge bg-light text-dark border small"><?= e($l['action_type']) ?></span></td>
              <td class="small"><?= e($l['description']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
