<div class="row g-4">
  <div class="col-lg-7">
    <div class="mr-card p-4">
      <h2 class="h5 mb-1">Pengaturan Profil Hotel</h2>
      <p class="small text-muted mb-4">Isi data resmi hotel di sini. Kolom kontak yang dibiarkan kosong tidak akan ditampilkan sebagai informasi palsu di halaman publik.</p>

      <form method="post" action="<?= url('/admin/settings') ?>" data-loading-submit>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="update_hotel">
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label small fw-semibold" for="hs_name">Nama Hotel</label>
            <input type="text" id="hs_name" name="hotel_name" class="form-control" maxlength="140" value="<?= e($settings['hotel_name'] ?? 'MozaRela') ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold" for="hs_tag">Tagline</label>
            <input type="text" id="hs_tag" name="tagline" class="form-control" maxlength="180" value="<?= e($settings['tagline'] ?? '') ?>">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="hs_desc">Deskripsi Hotel</label>
          <textarea id="hs_desc" name="description" class="form-control" rows="3"><?= e($settings['description'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="hs_addr">Alamat Resmi</label>
          <textarea id="hs_addr" name="address" class="form-control" rows="2" maxlength="500" placeholder="Kosongkan bila belum ada alamat resmi"><?= e($settings['address'] ?? '') ?></textarea>
        </div>
        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <label class="form-label small fw-semibold" for="hs_phone">Telepon</label>
            <input type="text" id="hs_phone" name="phone" class="form-control" maxlength="40" value="<?= e($settings['phone'] ?? '') ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold" for="hs_email">Email Resmi</label>
            <input type="email" id="hs_email" name="email" class="form-control" maxlength="191" value="<?= e($settings['email'] ?? '') ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold" for="hs_wa">WhatsApp</label>
            <input type="text" id="hs_wa" name="whatsapp" class="form-control" maxlength="40" value="<?= e($settings['whatsapp'] ?? '') ?>">
          </div>
        </div>
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label small fw-semibold" for="hs_ci">Jam Check-In</label>
            <input type="time" id="hs_ci" name="check_in_time" class="form-control" value="<?= e(!empty($settings['check_in_time']) ? substr((string)$settings['check_in_time'], 0, 5) : '') ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold" for="hs_co">Jam Check-Out</label>
            <input type="time" id="hs_co" name="check_out_time" class="form-control" value="<?= e(!empty($settings['check_out_time']) ? substr((string)$settings['check_out_time'], 0, 5) : '') ?>">
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label small fw-semibold" for="hs_pol">Kebijakan Pembatalan</label>
          <textarea id="hs_pol" name="cancellation_policy" class="form-control" rows="3"><?= e($settings['cancellation_policy'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-mr-gold">Simpan Pengaturan Hotel</button>
      </form>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="mr-card p-4">
      <h2 class="h5 mb-3">Akun Administrator Saat Ini</h2>
      <form method="post" action="<?= url('/admin/settings') ?>" data-loading-submit>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="update_admin_account">
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="adm_name">Nama Admin</label>
          <input type="text" id="adm_name" name="full_name" class="form-control" value="<?= e($currentUser['full_name']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="adm_phone">Telepon</label>
          <input type="text" id="adm_phone" name="phone" class="form-control" value="<?= e($currentUser['phone'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="adm_pw">Kata Sandi Baru (Kosongkan jika tidak diubah)</label>
          <input type="password" id="adm_pw" name="new_password" class="form-control" minlength="8">
        </div>
        <button type="submit" class="btn btn-mr-navy">Perbarui Akun Admin</button>
      </form>
    </div>
  </div>
</div>
