// views/admin/residents.php
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();
require_role('ADMIN');

$title = 'Residents';
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <h2>Residents</h2>
  <form id="resident-form" class="form" style="margin-bottom:1rem;">
    <div class="form-field">
      <label>First name</label>
      <input name="first_name" type="text" required>
      <div class="help"></div>
    </div>
    <div class="form-field">
      <label>Last name</label>
      <input name="last_name" type="text">
    </div>
    <div class="form-field">
      <label>Phone</label>
      <input name="phone" type="text" required>
      <div class="help"></div>
    </div>
    <div class="form-field">
      <label>Email</label>
      <input name="email" type="email">
    </div>
    <div class="form-field">
      <label>Attach to flat (optional)</label>
      <input name="flat_id" type="number" min="1">
    </div>
    <button class="button" type="submit">Add resident</button>
  </form>

  <div class="card">
    <h3 style="margin-top:0;">Search residents</h3>
    <input id="res-q" type="text" placeholder="Search name/phone/email" style="width:100%; max-width:360px;">
    <table id="residents-table" border="1" cellpadding="6" cellspacing="0" width="100%" style="margin-top:.75rem;">
      <thead>
        <tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Flat</th><th>Building</th></tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</div>
<script type="module">
import { apiFetch } from '/assets/js/core/http.js';
import { toast } from '/assets/js/core/ui.js';

async function load() {
  const q = document.getElementById('res-q').value.trim();
  const url = q ? `/api/residents.php?q=${encodeURIComponent(q)}` : '/api/residents.php';
  const res = await apiFetch(url);
  const tbody = document.querySelector('#residents-table tbody');
  tbody.innerHTML = '';
  (res.items || []).forEach(r => {
    const name = [r.first_name, r.last_name].filter(Boolean).join(' ');
    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${r.resident_id}</td><td>${name}</td><td>${r.phone ?? ''}</td><td>${r.email ?? ''}</td><td>${r.flat_number ?? ''}</td><td>${r.building_name ?? ''}</td>`;
    tbody.appendChild(tr);
  });
}
document.getElementById('res-q').addEventListener('input', load);

document.getElementById('resident-form').addEventListener('submit', async e => {
  e.preventDefault();
  const fd = new FormData(e.currentTarget);
  const payload = Object.fromEntries(fd.entries());
  try {
    await apiFetch('/api/residents.php', { method:'POST', body: payload });
    toast('Resident added');
    e.currentTarget.reset();
    load();
  } catch { toast('Failed to add'); }
});

load();
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
