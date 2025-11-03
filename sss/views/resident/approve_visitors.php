// views/resident/approve_visitors.php
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();
require_role('RESIDENT');

$title = 'Approve Visitors';
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <h2>Approve/Deny by Visit ID</h2>
  <form id="approve-form">
    <div class="form-field">
      <label>Visit ID</label>
      <input name="visit_id" type="number" min="1" required>
      <div class="help"></div>
    </div>
    <div class="form-field">
      <label>Decision</label>
      <select name="decision">
        <option value="APPROVED">Approve</option>
        <option value="DENIED">Deny</option>
      </select>
    </div>
    <button class="button" type="submit">Submit</button>
  </form>
</div>
<script type="module">
import { apiFetch } from '/assets/js/core/http.js';
import { toast } from '/assets/js/core/ui.js';

document.getElementById('approve-form').addEventListener('submit', async e => {
  e.preventDefault();
  const fd = new FormData(e.currentTarget);
  const payload = Object.fromEntries(fd.entries());
  await apiFetch('/api/approvals.php', { method:'POST', body: payload });
  toast('Decision recorded');
  e.currentTarget.reset();
});
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
