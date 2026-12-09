<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
      <div class="mr-card p-4 p-md-5">
        <div class="text-center mb-4">
          <img src="<?= asset_url('brand/logo-mark.svg') ?>" alt="<?= e($settings['hotel_name']) ?>" height="44" class="mb-3">
          <h1 class="h3 mb-1">Registrasi Pelanggan</h1>
          <p class="small text-muted mb-0">Buat akun pelanggan untuk memesan kamar dan memantau status reservasi.</p>
        </div>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger border-0 small">
            <ul class="mb-0 ps-3">
              <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="post" action="<?= url('/register') ?>" data-loading-submit>
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label small fw-semibold" for="reg_name">Nama Lengkap</label>
            <input type="text" id="reg_name" name="full_name" class="form-control" value="<?= e($old['full_name'] ?? '') ?>" maxlength="120" required>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold" for="reg_email">Alamat Email</label>
              <input type="email" id="reg_email" name="email" class="form-control" value="<?= e($old['email'] ?? '') ?>" maxlength="191" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold" for="reg_phone">Nomor Telepon (Opsional)</label>
              <input type="text" id="reg_phone" name="phone" class="form-control" value="<?= e($old['phone'] ?? '') ?>" maxlength="32">
            </div>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label small fw-semibold" for="reg_pass">Kata Sandi (min. 8 karakter)</label>
              <div class="input-group">
                <input type="password" id="reg_pass" name="password" class="form-control" minlength="8" required>
                <button class="btn btn-mr-outline" type="button" data-toggle-password="reg_pass" aria-label="Tampilkan kata sandi">
                  <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold" for="reg_pass2">Konfirmasi Kata Sandi</label>
              <div class="input-group">
                <input type="password" id="reg_pass2" name="password_confirm" class="form-control" minlength="8" required>
                <button class="btn btn-mr-outline" type="button" data-toggle-password="reg_pass2" aria-label="Tampilkan konfirmasi kata sandi">
                  <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
              </div>
            </div>
          </div>
          <button type="submit" class="btn btn-mr-gold w-100 py-2">Daftar Akun Pelanggan</button>
        </form>

        <div class="text-center mt-4 small text-muted">
          Sudah memiliki akun? <a href="<?= url('/login') ?>" class="fw-semibold">Masuk di sini</a>
        </div>
      </div>
    </div>
  </div>
</div>
