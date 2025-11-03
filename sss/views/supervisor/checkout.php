// views/supervisor/checkout.php
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();
require_role('SUPERVISOR','ADMIN');

$title = 'Check-out';
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <h2>Check-out visitor</h2>
  <form id="checkout-form">
    <div class="form-field">
      <label>Visit ID</label>
      <input name="visit_id" type="number" min="1" required>
      <div class="help"></div>
    </div>
    <button class="button" type="submit">Check-out</button>
  </form>
</div>
<script type="module">
import { apiFetch } from '/assets/js/core/http.js';
import { toast } from '/assets/js/core/ui.js';

document.getElementById('checkout-form').addEventListener('submit', async e => {
  e.preventDefault();
  const fd = new FormData(e.currentTarget);
  const payload = Object.fromEntries(fd.entries());
  try {
    await apiFetch('/api/checkout.php', { method:'POST', body: payload });
    toast('Checked out');
    e.currentTarget.reset();
  } catch (err) {
    toast(err?.data?.error || 'Check-out failed');
  }
});
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
