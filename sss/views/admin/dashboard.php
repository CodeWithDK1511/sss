// views/admin/dashboard.php
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();
require_role('ADMIN');

$title = 'Admin Dashboard';
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <h2>Admin overview</h2>
  <p class="help">Use the links to manage buildings, flats, and residents.</p>
  <ul>
    <li><a href="/admin/buildings">Manage Buildings</a></li>
    <li><a href="/admin/flats">Manage Flats</a></li>
    <li><a href="/admin/residents">Manage Residents</a></li>
  </ul>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
