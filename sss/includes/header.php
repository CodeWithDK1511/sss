<?php
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/helpers.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES) ?>">
  <title><?= isset($title) ? htmlspecialchars($title) . ' • ' : '' ?>SSS</title>
  <base href="/sss/public/">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/nav.php'; ?>
  <main class="container">
