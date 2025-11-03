// views/supervisor/visitors.php
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();
require_role('SUPERVISOR','ADMIN');

$title = 'Visitors';
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <h2>Visitors</h2>
  <div class="form-field">
    <label>Search</label>
    <input id="v-q" type="text" placeholder="Name or phone">
  </div>
  <div class="form-field">
    <label>Type</label>
    <select id="v-type">
      <option value="">All</option>
      <option value="NORMAL">Normal</option>
      <option value="REGULAR">Regular</option>
      <option value="VENDOR">Vendor</option>
    </select>
  </div>
  <table id="visitors-table" border="1" cellpadding="6" cellspacing="0" width="100%">
    <thead>
      <tr><th>ID</th><th>Name</th><th>Phone</th><th>Type</th><th>Blocked</th><th>Actions</th></tr>
    </thead>
    <tbody></tbody>
  </table>

  <hr/>
  <h3 style="margin-top:1rem;">Add visitor</h3>
  <form id="visitor-form">
    <div class="form-field">
      <label>Full name</label>
      <input name="full_name" required>
      <div class="help"></div>
    </div>
    <div class="form-field">
      <label>Phone</label>
      <input name="phone">
    </div>
    <div class="form-field">
      <label>Type</label>
      <select name="visitor_type">
        <option value="NORMAL">Normal</option>
        <option value="REGULAR">Regular</option>
        <option value="VENDOR">Vendor</option>
      </select>
    </div>
    <div class="form-field">
      <label>Security code (for regular/vendor)</label>
      <input name="security_code">
    </div>
    <button class="button" type="submit">Create</button>
  </form>
</div>
<script type="module">
import { apiFetch } from '/assets/js/core/http.js';
import { toast } from '/assets/js/core/ui.js';

async function load() {
  const q = document.getElementById('v-q').value.trim();
  const t = document.getElementById('v-type').value;
  const url = `/api/visitors.php?q=${encodeURIComponent(q)}&type=${encodeURIComponent(t)}`;
  const res = await apiFetch(url);
  const tbody = document.querySelector('#visitors-table tbody');
  tbody.innerHTML = '';
  (res.items || []).forEach(v => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${v.visitor_id}</td>
      <td>${v.full_name}</td>
      <td>${v.phone ?? ''}</td>
      <td>${v.visitor_type}</td>
      <td>${+v.is_blocked ? 'Yes' : 'No'}</td>
      <td>
        <button class="button ${+v.is_blocked?'success':'danger'}" data-id="${v.visitor_id}" data-act="${+v.is_blocked?'unblock':'block'}">
          ${+v.is_blocked?'Unblock':'Block'}
        </button>
      </td>`;
    tbody.appendChild(tr);
  });
}
document.getElementById('v-q').addEventListener('input', load);
document.getElementById('v-type').addEventListener('change', load);
document.querySelector('#visitors-table').addEventListener('click', async e => {
  const b = e.target.closest('button[data-act]');
  if (!b) return;
  await apiFetch('/api/visitors.php', { method:'POST', body:{ action:b.dataset.act, visitor_id:+b.dataset.id }});
  load();
});

document.getElementById('visitor-form').addEventListener('submit', async e => {
  e.preventDefault();
  const fd = new FormData(e.currentTarget);
  const payload = Object.fromEntries(fd.entries());
  payload.action = 'create';
  await apiFetch('/api/visitors.php', { method:'POST', body: payload });
  toast('Visitor added');
  e.currentTarget.reset();
  load();
});

load();
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
