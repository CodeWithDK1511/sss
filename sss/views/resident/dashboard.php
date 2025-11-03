<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();
require_role('RESIDENT');

$title = 'Resident Dashboard';
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <h2>Welcome</h2>
  <p class="help">Review pending visitor requests and recent activity below.</p>

  <div class="card">
    <h3 style="margin-top:0;">Pending requests</h3>
    <table id="pending-table" border="1" cellpadding="6" cellspacing="0" width="100%">
      <thead><tr><th>Visit ID</th><th>Visitor</th><th>Type</th><th>Requested</th><th>Actions</th></tr></thead>
      <tbody></tbody>
    </table>
  </div>
</div>
<script type="module">
import { apiFetch } from '/assets/js/core/http.js';
import { toast } from '/assets/js/core/ui.js';

async function loadPending() {
  const res = await apiFetch('/api/visits.php');
  const tbody = document.querySelector('#pending-table tbody');
  tbody.innerHTML = '';
  (res.items || []).filter(v => v.request_status === 'PENDING').forEach(v => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${v.visit_id}</td>
      <td>${v.visitor_name}</td>
      <td>${v.visitor_type}</td>
      <td>${v.requested_at}</td>
      <td>
        <button class="button success" data-id="${v.visit_id}" data-decision="APPROVED">Approve</button>
        <button class="button danger" data-id="${v.visit_id}" data-decision="DENIED">Deny</button>
      </td>`;
    tbody.appendChild(tr);
  });
}
document.querySelector('#pending-table').addEventListener('click', async e => {
  const b = e.target.closest('button[data-decision]');
  if (!b) return;
  await apiFetch('/api/approvals.php', { method:'POST', body:{ visit_id:+b.dataset.id, decision:b.dataset.decision }});
  toast('Decision saved');
  loadPending();
});
loadPending();
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
