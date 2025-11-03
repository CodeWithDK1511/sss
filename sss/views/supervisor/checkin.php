// views/supervisor/checkin.php
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();
require_role('SUPERVISOR','ADMIN');

$title = 'Check-in';
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <h2>Check-in visitor</h2>
  <form id="checkin-form">
    <div class="form-field">
      <label>Visit ID</label>
      <input name="visit_id" type="number" min="1" required>
      <div class="help"></div>
    </div>
    <div class="form-field">
      <label>Security code (if required)</label>
      <input name="security_code" type="text">
    </div>
    <button class="button" type="submit">Check-in</button>
  </form>
</div>
<script type="module">
import { apiFetch } from '/assets/js/core/http.js';
import { toast } from '/assets/js/core/ui.js';

document.getElementById('checkin-form').addEventListener('submit', async e => {
  e.preventDefault();
  const fd = new FormData(e.currentTarget);
  const payload = Object.fromEntries(fd.entries());
  try {
    await apiFetch('/api/checkin.php', { method:'POST', body: payload });
    toast('Checked in');
    e.currentTarget.reset();
  } catch (err) {
    toast(err?.data?.error || 'Check-in failed');
  }
});
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
