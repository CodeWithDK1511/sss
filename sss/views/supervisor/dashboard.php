// views/supervisor/dashboard.php
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_login();
require_role('SUPERVISOR','ADMIN');

$title = 'Supervisor Dashboard';
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
  <h2>Supervisor operations</h2>
  <ul>
    <li><a href="/supervisor/visitors">Manage Visitors</a></li>
    <li><a href="/supervisor/checkin">Check-in</a></li>
    <li><a href="/supervisor/checkout">Check-out</a></li>
  </ul>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
