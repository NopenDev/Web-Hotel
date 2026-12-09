(function () {
  'use strict';

  // 1. Sync check-out minimum date to be at least +1 day after check-in
  document.querySelectorAll('[data-date-range]').forEach(function (form) {
    var ci = form.querySelector('input[name="check_in"]');
    var co = form.querySelector('input[name="check_out"]');
    if (!ci || !co) return;

    function syncDates() {
      if (!ci.value) return;
      var d = new Date(ci.value + 'T00:00:00');
      d.setDate(d.getDate() + 1);
      var nextDay = d.toISOString().slice(0, 10);
      co.min = nextDay;
      if (co.value && co.value <= ci.value) {
        co.value = nextDay;
      }
      updatePricePreview(form);
    }

    ci.addEventListener('change', syncDates);
    co.addEventListener('change', function () { updatePricePreview(form); });
    syncDates();
  });

  // 2. Live price preview (UX only; server always recomputes)
  function updatePricePreview(form) {
    var priceEl = form.querySelector('[data-price-per-night]');
    var previewEl = form.querySelector('[data-price-preview]');
    if (!priceEl || !previewEl) return;
    var rate = parseFloat(priceEl.getAttribute('data-price-per-night') || '0');
    var ci = form.querySelector('input[name="check_in"]');
    var co = form.querySelector('input[name="check_out"]');
    if (!ci || !co || !ci.value || !co.value) return;

    var d1 = new Date(ci.value + 'T00:00:00');
    var d2 = new Date(co.value + 'T00:00:00');
    var diff = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
    if (diff > 0) {
      var total = diff * rate;
      previewEl.textContent = diff + ' malam × Rp ' + rate.toLocaleString('id-ID') + ' = Rp ' + total.toLocaleString('id-ID');
    } else {
      previewEl.textContent = 'Pilih tanggal check-out setelah check-in.';
    }
  }

  // 3. Loading feedback on submit buttons to prevent double clicks
  document.querySelectorAll('form[data-loading-submit]').forEach(function (form) {
    form.addEventListener('submit', function () {
      var btn = form.querySelector('button[type="submit"]');
      if (btn && !btn.disabled) {
        btn.setAttribute('data-original-text', btn.innerHTML);
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
      }
    });
  });

  // 4. Styled Bootstrap 5 Confirmation Modal for destructive forms (fallback to window.confirm)
  var confirmModalEl = document.getElementById('mrConfirmModal');
  var pendingForm = null;
  var confirmModal = (confirmModalEl && window.bootstrap) ? new window.bootstrap.Modal(confirmModalEl) : null;
  var confirmMsgEl = document.getElementById('mrConfirmModalBody');
  var confirmOkBtn = document.getElementById('mrConfirmModalOk');

  if (confirmOkBtn && confirmModal) {
    confirmOkBtn.addEventListener('click', function () {
      if (pendingForm) {
        var f = pendingForm;
        pendingForm = null;
        f.setAttribute('data-confirmed', '1');
        confirmModal.hide();
        f.submit();
      }
    });
  }

  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (form.getAttribute('data-confirmed') === '1') return;
      var msg = form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
      if (confirmModal && confirmMsgEl) {
        e.preventDefault();
        pendingForm = form;
        confirmMsgEl.textContent = msg;
        confirmModal.show();
      } else if (!window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  // 5. Password visibility toggle (eye icon)
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var targetId = btn.getAttribute('data-toggle-password');
      var input = document.getElementById(targetId);
      var icon = btn.querySelector('i');
      if (!input) return;
      if (input.type === 'password') {
        input.type = 'text';
        if (icon) { icon.classList.remove('bi-eye'); icon.classList.add('bi-eye-slash'); }
      } else {
        input.type = 'password';
        if (icon) { icon.classList.remove('bi-eye-slash'); icon.classList.add('bi-eye'); }
      }
    });
  });

  // 6. Room Detail interactive thumbnail switcher
  var mainPhoto = document.getElementById('roomMainPhoto');
  if (mainPhoto) {
    document.querySelectorAll('[data-gallery-thumb]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var src = btn.getAttribute('data-gallery-thumb');
        var alt = btn.getAttribute('data-gallery-alt') || mainPhoto.alt;
        if (src) {
          mainPhoto.src = src;
          mainPhoto.alt = alt;
          document.querySelectorAll('[data-gallery-thumb]').forEach(function (b) { b.classList.remove('active'); });
          btn.classList.add('active');
        }
      });
    });
  }

  // 7. Editorial Photo Gallery Lightbox Modal
  var lightboxEl = document.getElementById('mrLightboxModal');
  var lightboxImg = document.getElementById('mrLightboxImg');
  var lightboxCaption = document.getElementById('mrLightboxCaption');
  var lightboxModal = (lightboxEl && window.bootstrap) ? new window.bootstrap.Modal(lightboxEl) : null;

  if (lightboxModal && lightboxImg) {
    document.querySelectorAll('[data-lightbox-src]').forEach(function (trigger) {
      trigger.addEventListener('click', function () {
        lightboxImg.src = trigger.getAttribute('data-lightbox-src') || '';
        lightboxImg.alt = trigger.getAttribute('data-lightbox-caption') || 'Foto MozaRela Hotel';
        if (lightboxCaption) {
          lightboxCaption.textContent = trigger.getAttribute('data-lightbox-caption') || '';
        }
        lightboxModal.show();
      });
    });
  }
})();
