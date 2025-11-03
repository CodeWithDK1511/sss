<?php
require_once __DIR__ . '/auth.php';
$user = current_user();
?>
<nav class="topbar">
  <div class="brand"><a href="/" style="color:inherit;text-decoration:none;">SSS</a></div>
  <ul class="nav">
    <?php if ($user): ?>
      <?php if (is_admin()): ?>
        <li><a href="/admin">Admin</a></li>
      <?php elseif (is_supervisor()): ?>
        <li><a href="/supervisor">Supervisor</a></li>
      <?php else: ?>
        <li><a href="/resident">Resident</a></li>
      <?php endif; ?>
      <li><a href="/logout">Logout (<?= htmlspecialchars($user['username'] ?? 'user') ?>)</a></li>
    <?php else: ?>
      <li><a href="/">Home</a></li>
      <li><a href="/login">Login</a></li>
    <?php endif; ?>
  </ul>
</nav>
