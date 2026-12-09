<div class="mr-card p-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="h5 mb-0">Daftar Pelanggan</h2>
    <form method="get" action="<?= url('/admin/customers') ?>" class="d-flex gap-2">
      <input type="text" name="q" class="form-control form-control-sm" value="<?= e($q) ?>" placeholder="Cari nama / email...">
      <button type="submit" class="btn btn-mr-navy btn-sm"><?= bi_icon('search') ?></button>
    </form>
  </div>

  <?php if (empty($customers)): ?>
    <div class="mr-empty">
      <div class="mr-empty-icon"><?= bi_icon('users') ?></div>
      <h6>Belum Ada Data Pelanggan</h6>
      <p class="small text-muted mb-0">Pelanggan yang mendaftar melalui halaman registrasi akan tampil di sini.</p>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table mr-table mb-0">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Total Booking</th>
            <th>Status Akun</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($customers as $c): ?>
            <tr>
              <td class="fw-semibold"><?= e($c['full_name']) ?></td>
              <td><?= e($c['email']) ?></td>
              <td class="small"><?= e($c['phone'] ?: '-') ?></td>
              <td><?= (int)$c['booking_count'] ?> reservasi</td>
              <td><?= room_status_badge($c['account_status']) ?></td>
              <td class="text-end">
                <form method="post" action="<?= url('/admin/customers') ?>" class="d-inline" data-confirm="Ubah status aktif akun pelanggan ini?">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="toggle_status">
                  <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                  <button type="submit" class="btn btn-mr-outline btn-sm">
                    <?= $c['account_status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>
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
