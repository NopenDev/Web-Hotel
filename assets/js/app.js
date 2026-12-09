(function () {
  'use strict';

  // Sync check-out minimum date to be at least +1 day after check-in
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

  // Live price preview (UX only; server always recomputes)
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

  // Loading feedback on submit buttons to prevent double clicks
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

  // Destructive confirmation dialog via data-confirm
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var msg = form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  // Password visibility toggle (eye icon)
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
})();
