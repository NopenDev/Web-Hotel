<div class="row g-4">
  <div class="col-lg-6">
    <div class="mr-card p-4 h-100">
      <h2 class="h5 mb-3">Informasi Profil</h2>
      <form method="post" action="<?= url('/customer/profile') ?>" data-loading-submit>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="update_profile">
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="prof_name">Nama Lengkap</label>
          <input type="text" id="prof_name" name="full_name" class="form-control" value="<?= e($currentUser['full_name']) ?>" maxlength="120" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="prof_email">Email</label>
          <input type="email" id="prof_email" class="form-control" value="<?= e($currentUser['email']) ?>" disabled>
          <div class="form-text">Email akun digunakan sebagai identitas login.</div>
        </div>
        <div class="mb-4">
          <label class="form-label small fw-semibold" for="prof_phone">Nomor Telepon</label>
          <input type="text" id="prof_phone" name="phone" class="form-control" value="<?= e($currentUser['phone'] ?? '') ?>" maxlength="32">
        </div>
        <button type="submit" class="btn btn-mr-gold">Simpan Perubahan</button>
      </form>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="mr-card p-4 h-100">
      <h2 class="h5 mb-3">Ubah Kata Sandi</h2>
      <form method="post" action="<?= url('/customer/profile') ?>" data-loading-submit>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="change_password">
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="pw_cur">Kata Sandi Saat Ini</label>
          <input type="password" id="pw_cur" name="current_password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="pw_new">Kata Sandi Baru (min. 8 karakter)</label>
          <input type="password" id="pw_new" name="new_password" class="form-control" minlength="8" required>
        </div>
        <div class="mb-4">
          <label class="form-label small fw-semibold" for="pw_conf">Konfirmasi Kata Sandi Baru</label>
          <input type="password" id="pw_conf" name="confirm_password" class="form-control" minlength="8" required>
        </div>
        <button type="submit" class="btn btn-mr-navy">Perbarui Kata Sandi</button>
      </form>
    </div>
  </div>
</div>
