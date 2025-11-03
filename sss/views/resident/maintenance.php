// views/resident/maintenance.php
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();
require_role('RESIDENT');

$title = 'Maintenance';
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <h2>Maintenance dues</h2>
  <div class="form-field">
    <label>Show only due</label>
    <select id="due">
      <option value="">All</option>
      <option value="1">Due</option>
      <option value="0">Paid</option>
    </select>
  </div>
  <table id="bill-table" border="1" cellpadding="6" cellspacing="0" width="100%">
    <thead><tr><th>ID</th><th>Flat</th><th>Month</th><th>Amount</th><th>Due</th><th>Paid</th><th>Payment date</th><th>Action</th></tr></thead>
    <tbody></tbody>
  </table>
</div>
<script type="module">
import { apiFetch } from '/assets/js/core/http.js';
import { toast } from '/assets/js/core/ui.js';

async function load() {
  const due = document.getElementById('due').value;
  const url = due === '' ? '/api/maintenance.php' : `/api/maintenance.php?due=${encodeURIComponent(due)}`;
  const res = await apiFetch(url);
  const tbody = document.querySelector('#bill-table tbody');
  tbody.innerHTML = '';
  (res.items || []).forEach(m => {
    const tr = document.createElement('tr');
    const action = +m.is_due ? `<button class="button success" data-id="${m.maintenance_id}">Mark paid</button>` : '';
    tr.innerHTML = `
      <td>${m.maintenance_id}</td>
      <td>${m.flat_number} (${m.building_name})</td>
      <td>${m.bill_month}</td>
      <td>${m.amount}</td>
      <td>${+m.is_due ? 'Yes' : 'No'}</td>
      <td>${m.paid_amount ?? ''}</td>
      <td>${m.payment_date ?? ''}</td>
      <td>${action}</td>`;
    tbody.appendChild(tr);
  });
}
document.getElementById('due').addEventListener('change', load);

document.querySelector('#bill-table').addEventListener('click', async e => {
  const b = e.target.closest('button[data-id]');
  if (!b) return;
  const paid = prompt('Enter paid amount:');
  if (!paid) return;
  const mode = prompt('Mode (CASH,UPI,CARD,NETBANKING):','UPI');
  try {
    await apiFetch('/api/maintenance.php', {
      method:'POST',
      body:{ action:'mark_paid', maintenance_id:+b.dataset.id, paid_amount:+paid, payment_mode:mode, reference_no:'' }
    });
    toast('Marked as paid');
    load();
  } catch (err) {
    toast(err?.data?.error || 'Failed');
  }
});
load();
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
