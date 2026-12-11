<div class="row g-4">
  <div class="col-lg-4">
    <div class="mr-card p-4">
      <h2 class="h5 mb-3">Tambah Pengguna Baru</h2>
      <form method="post" action="<?= url('/admin/users') ?>" data-loading-submit>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create">
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="u_name">Nama Lengkap</label>
          <input type="text" id="u_name" name="full_name" class="form-control" maxlength="120" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="u_email">Email</label>
          <input type="email" id="u_email" name="email" class="form-control" maxlength="191" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="u_phone">Telepon</label>
          <input type="text" id="u_phone" name="phone" class="form-control" maxlength="32">
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="u_role">Peran (Role)</label>
          <select id="u_role" name="role" class="form-select">
            <option value="customer">Customer / Pelanggan</option>
            <option value="worker">Worker / Staf Hotel</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div class="mb-4">
          <label class="form-label small fw-semibold" for="u_pass">Kata Sandi Awal (min. 8 karakter)</label>
          <input type="password" id="u_pass" name="password" class="form-control" minlength="8" required>
        </div>
        <button type="submit" class="btn btn-mr-gold w-100"><?= bi_icon('plus', 'me-1') ?>Buat Pengguna</button>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="mr-card p-4">
      <h2 class="h5 mb-3">Manajemen Pengguna &amp; Hak Akses</h2>
      <div class="table-responsive">
        <table class="table mr-table mb-0">
          <thead>
            <tr>
              <th>Nama &amp; Email</th>
              <th>Role</th>
              <th>Status</th>
              <th>Login Terakhir</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $u): ?>
              <?php $isSelf = ((int)$u['id'] === (int)$currentUser['id']); ?>
              <tr>
                <td>
                  <div class="fw-semibold"><?= e($u['full_name']) ?> <?= $isSelf ? '<span class="badge bg-secondary ms-1">Anda</span>' : '' ?></div>
                  <div class="small text-muted"><?= e($u['email']) ?></div>
                </td>
                <td><span class="badge-mr <?= $u['role'] === 'admin' ? 'badge-mr-navy' : ($u['role'] === 'worker' ? 'badge-mr-warning' : 'badge-mr-info') ?>"><?= e(role_label((string)$u['role'])) ?></span></td>
                <td><?= room_status_badge($u['account_status']) ?></td>
                <td class="small"><?= format_datetime_id($u['last_login_at']) ?></td>
                <td class="text-end text-nowrap">
                  <?php if (!$isSelf): ?>
                    <form method="post" action="<?= url('/admin/users') ?>" class="d-inline-flex align-items-center gap-1">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="set_role">
                      <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                      <select name="role" class="form-select form-select-sm" style="width:auto;" aria-label="Pilih role">
                        <option value="customer" <?= $u['role'] === 'customer' ? 'selected' : '' ?>>Customer</option>
                        <option value="worker" <?= $u['role'] === 'worker' ? 'selected' : '' ?>>Worker</option>
                        <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                      </select>
                      <button type="submit" class="btn btn-mr-outline btn-sm">Set</button>
                    </form>
                    <form method="post" action="<?= url('/admin/users') ?>" class="d-inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="toggle_status">
                      <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                      <button type="submit" class="btn btn-outline-danger btn-sm">
                        <?= $u['account_status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>
                      </button>
                    </form>
                  <?php else: ?>
                    <span class="small text-muted">Terproteksi</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
