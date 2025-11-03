// views/resident/visitor_requests.php
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();
require_role('RESIDENT');

$title = 'Visitor Requests';
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <h2>Visitor requests</h2>
  <table id="reqs" border="1" cellpadding="6" cellspacing="0" width="100%">
    <thead><tr><th>ID</th><th>Visitor</th><th>Type</th><th>Status</th><th>Requested</th><th>Action</th></tr></thead>
    <tbody></tbody>
  </table>
</div>
<script type="module">
import { apiFetch } from '/assets/js/core/http.js';
import { toast } from '/assets/js/core/ui.js';

async function load() {
  const res = await apiFetch('/api/visits.php');
  const tbody = document.querySelector('#reqs tbody');
  tbody.innerHTML = '';
  (res.items || []).forEach(v => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${v.visit_id}</td>
      <td>${v.visitor_name}</td>
      <td>${v.visitor_type}</td>
      <td>${v.request_status}</td>
      <td>${v.requested_at}</td>
      <td>
        ${v.request_status==='PENDING'
          ? `<button class="button success" data-id="${v.visit_id}" data-d="APPROVED">Approve</button>
             <button class="button danger" data-id="${v.visit_id}" data-d="DENIED">Deny</button>`
          : ''
        }
      </td>`;
    tbody.appendChild(tr);
  });
}
document.querySelector('#reqs').addEventListener('click', async e => {
  const b = e.target.closest('button[data-d]');
  if (!b) return;
  await apiFetch('/api/approvals.php', { method:'POST', body:{ visit_id:+b.dataset.id, decision:b.dataset.d }});
  toast('Updated');
  load();
});
load();
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
