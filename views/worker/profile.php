<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="mr-card p-4">
      <h2 class="h5 mb-1">Profil Worker / Staf Hotel</h2>
      <p class="small text-muted mb-4">Perbarui nama, nomor telepon, atau kata sandi akun operasional Anda.</p>
      <form method="post" action="<?= url('/worker/profile') ?>" data-loading-submit>
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="wp_name">Nama Lengkap</label>
          <input type="text" id="wp_name" name="full_name" class="form-control" value="<?= e($currentUser['full_name']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="wp_email">Email</label>
          <input type="email" id="wp_email" class="form-control" value="<?= e($currentUser['email']) ?>" disabled>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="wp_phone">Telepon</label>
          <input type="text" id="wp_phone" name="phone" class="form-control" value="<?= e($currentUser['phone'] ?? '') ?>">
        </div>
        <div class="mb-4">
          <label class="form-label small fw-semibold" for="wp_pw">Kata Sandi Baru (Opsional, min. 8 karakter)</label>
          <input type="password" id="wp_pw" name="new_password" class="form-control" minlength="8">
        </div>
        <button type="submit" class="btn btn-mr-gold">Simpan Perubahan</button>
      </form>
    </div>
  </div>
</div>
