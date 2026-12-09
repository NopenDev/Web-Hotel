<?php
$errorField = $errorField ?? '';
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
      <div class="mr-card overflow-hidden">
        <div class="row g-0">
          <div class="col-md-5 d-none d-md-block position-relative" style="background: var(--mr-navy-900); min-height: 460px;">
            <img src="<?= hero_image_url() ?>" alt="Suasana <?= e($settings['hotel_name']) ?>" class="w-100 h-100" style="object-fit: cover; opacity: 0.55;">
            <div class="position-absolute inset-0 top-0 start-0 w-100 h-100 p-4 d-flex flex-column justify-content-between text-white" style="background: linear-gradient(180deg, rgba(23,43,69,0.25) 0%, rgba(23,43,69,0.88) 100%);">
              <div>
                <span class="badge rounded-pill px-3 py-2" style="background: rgba(197,154,82,0.22); color: #F5DEB3; font-weight: 600;">
                  <?= e($settings['hotel_name']) ?>
                </span>
              </div>
              <div>
                <h2 class="h4 text-white mb-2"><?= e($settings['tagline'] ?: 'Stay Elegant, Feel at Home.') ?></h2>
                <p class="small text-white-50 mb-0">Masuk untuk mengelola reservasi kamar, melihat riwayat pembayaran simulasi, atau mengakses panel pengelola hotel.</p>
              </div>
            </div>
          </div>

          <div class="col-md-7 p-4 p-lg-5">
            <div class="mb-4">
              <img src="<?= asset_url('brand/logo-mark.svg') ?>" alt="<?= e($settings['hotel_name']) ?>" height="38" class="mb-3 d-md-none">
              <div class="mr-eyebrow mb-1">Akses Akun</div>
              <h1 class="h3 mb-1">Masuk ke <?= e($settings['hotel_name']) ?></h1>
              <p class="small text-muted mb-0">Gunakan email dan kata sandi akun Anda.</p>
            </div>

            <form method="post" action="<?= url('/login') ?>" data-loading-submit novalidate>
              <?= csrf_field() ?>
              <div class="mb-3">
                <label class="form-label small fw-semibold" for="login_email">Alamat Email</label>
                <input
                  type="email"
                  id="login_email"
                  name="email"
                  class="form-control <?= $errorField === 'email' ? 'is-invalid' : '' ?>"
                  value="<?= e($old['email'] ?? '') ?>"
                  placeholder="nama@email.com"
                  <?= $errorField === 'password' ? '' : 'autofocus' ?>
                  required
                >
                <?php if ($errorField === 'email'): ?>
                  <div class="invalid-feedback">Periksa kembali alamat email Anda.</div>
                <?php endif; ?>
              </div>

              <div class="mb-4">
                <label class="form-label small fw-semibold" for="login_password">Kata Sandi</label>
                <div class="input-group">
                  <input
                    type="password"
                    id="login_password"
                    name="password"
                    class="form-control <?= $errorField === 'password' ? 'is-invalid' : '' ?>"
                    placeholder="Masukkan kata sandi"
                    <?= $errorField === 'password' ? 'autofocus' : '' ?>
                    required
                  >
                  <button class="btn btn-mr-outline" type="button" data-toggle-password="login_password" aria-label="Tampilkan atau sembunyikan kata sandi">
                    <i class="bi bi-eye" aria-hidden="true"></i>
                  </button>
                  <?php if ($errorField === 'password'): ?>
                    <div class="invalid-feedback">Kata sandi salah. Silakan ketik ulang kata sandi yang benar.</div>
                  <?php endif; ?>
                </div>
              </div>

              <button type="submit" class="btn btn-mr-gold w-100 py-2">
                <?= bi_icon('user', 'me-2') ?>Masuk
              </button>
            </form>

            <div class="text-center mt-4 small text-muted">
              Belum punya akun pelanggan? <a href="<?= url('/register') ?>" class="fw-semibold">Daftar sekarang</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
