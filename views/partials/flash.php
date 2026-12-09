<?php
$flashes = pull_flashes();
if (!empty($flashes)):
?>
<div class="mb-3 no-print" aria-live="polite">
  <?php foreach ($flashes as $f): ?>
    <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show shadow-sm border-0" role="alert">
      <?= e($f['message']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pesan"></button>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
