<?php

/**
 * Reusable modal component
 * Usage: include this file and pass $modal_id, $modal_title, $modal_body
 */
$modal_id = $modal_id ?? 'modal';
$modal_title = $modal_title ?? 'Modal';
$modal_body = $modal_body ?? '';
?>
<div id="<?= htmlspecialchars($modal_id) ?>" class="modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
  <div class="card" style="max-width:600px; width:90%; margin:auto; position:relative;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
      <h3 style="margin:0;"><?= htmlspecialchars($modal_title) ?></h3>
      <button class="button secondary" type="button" onclick="document.getElementById('<?= htmlspecialchars($modal_id) ?>').style.display='none'">
        Close
      </button>
    </div>
    <div class="modal-body">
      <?= $modal_body ?>
    </div>
  </div>
</div>
