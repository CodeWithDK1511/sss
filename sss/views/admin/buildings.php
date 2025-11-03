// views/admin/buildings.php
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();
require_role('ADMIN');

$title = 'Buildings';
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <h2>Buildings</h2>
  <form id="building-form" class="form" style="margin-bottom:1rem;">
    <div class="form-field">
      <label>Name</label>
      <input name="name" type="text" required>
      <div class="help"></div>
    </div>
    <div class="form-field">
      <label>Address line 1</label>
      <input name="address_line1" type="text">
    </div>
    <div class="form-field">
      <label>City</label>
      <input name="city" type="text">
    </div>
    <div class="form-field">
      <label>Total floors</label>
      <input name="total_floors" type="number" min="0">
    </div>
    <button class="button" type="submit">Add building</button>
  </form>

  <div class="card">
    <h3 style="margin-top:0;">All buildings</h3>
    <table id="buildings-table" border="1" cellpadding="6" cellspacing="0" width="100%">
      <thead>
        <tr><th>ID</th><th>Name</th><th>City</th><th>Floors</th><th>Actions</th></tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</div>
<script type="module">
import { apiFetch } from '/assets/js/core/http.js';
import { toast } from '/assets/js/core/ui.js';

async function load() {
  const res = await apiFetch('/api/buildings.php');
  const tbody = document.querySelector('#buildings-table tbody');
  tbody.innerHTML = '';
  (res.items || []).forEach(b => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${b.building_id}</td>
      <td>${b.name ?? ''}</td>
      <td>${b.city ?? ''}</td>
      <td>${b.total_floors ?? ''}</td>
      <td>
        <button class="button secondary" data-id="${b.building_id}" data-act="edit">Edit</button>
        <button class="button danger" data-id="${b.building_id}" data-act="del">Delete</button>
      </td>`;
    tbody.appendChild(tr);
  });
}

document.getElementById('building-form').addEventListener('submit', async e => {
  e.preventDefault();
  const fd = new FormData(e.currentTarget);
  const payload = Object.fromEntries(fd.entries());
  payload.action = 'create';
  try {
    await apiFetch('/api/buildings.php', { method:'POST', body: payload });
    toast('Building added');
    e.currentTarget.reset();
    load();
  } catch { toast('Failed to add'); }
});

document.querySelector('#buildings-table').addEventListener('click', async e => {
  const btn = e.target.closest('button[data-act]');
  if (!btn) return;
  const id = +btn.dataset.id;
  const act = btn.dataset.act;
  if (act === 'del' && confirm('Delete building?')) {
    await apiFetch('/api/buildings.php', { method:'POST', body:{ action:'delete', building_id:id }});
    toast('Deleted');
    load();
  }
});

load();
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
