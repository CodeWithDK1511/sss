// views/admin/flats.php
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();
require_role('ADMIN');

$title = 'Flats';
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <h2>Flats</h2>
  <form id="flat-form" class="form" style="margin-bottom:1rem;">
    <div class="form-field">
      <label>Building ID</label>
      <input name="building_id" type="number" min="1" required>
      <div class="help"></div>
    </div>
    <div class="form-field">
      <label>Flat Number</label>
      <input name="flat_number" type="text" required>
      <div class="help"></div>
    </div>
    <div class="form-field">
      <label>Floor</label>
      <input name="floor" type="number">
    </div>
    <div class="form-field">
      <label>Bedrooms</label>
      <input name="bedrooms" type="number">
    </div>
    <button class="button" type="submit">Add flat</button>
  </form>

  <div class="card">
    <h3 style="margin-top:0;">All flats</h3>
    <div class="form-field">
      <label>Filter by building</label>
      <input id="filter-building" type="number" min="0" placeholder="Building ID">
    </div>
    <table id="flats-table" border="1" cellpadding="6" cellspacing="0" width="100%">
      <thead>
        <tr><th>ID</th><th>Building</th><th>Flat #</th><th>Floor</th><th>Bedrooms</th></tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</div>
<script type="module">
import { apiFetch } from '/assets/js/core/http.js';
import { toast } from '/assets/js/core/ui.js';

async function load() {
  const b = document.getElementById('filter-building').value.trim();
  const url = b ? `/api/flats.php?building_id=${encodeURIComponent(b)}` : '/api/flats.php';
  const res = await apiFetch(url);
  const tbody = document.querySelector('#flats-table tbody');
  tbody.innerHTML = '';
  (res.items || []).forEach(f => {
    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${f.flat_id}</td><td>${f.building_name}</td><td>${f.flat_number}</td><td>${f.floor ?? ''}</td><td>${f.bedrooms ?? ''}</td>`;
    tbody.appendChild(tr);
  });
}

document.getElementById('filter-building').addEventListener('input', load);

document.getElementById('flat-form').addEventListener('submit', async e => {
  e.preventDefault();
  const fd = new FormData(e.currentTarget);
  const payload = Object.fromEntries(fd.entries());
  payload.action = 'create';
  try {
    await apiFetch('/api/flats.php', { method:'POST', body: payload });
    toast('Flat added');
    e.currentTarget.reset();
    load();
  } catch { toast('Failed to add'); }
});

load();
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
