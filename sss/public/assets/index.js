<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
$routes = require __DIR__ . '/../config/routes.php';

session_start();

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$baseUri = rtrim($scriptDir, '/');
$assetBase = $baseUri === '' ? '' : $baseUri;
$path = '/' . ltrim(substr($uri, strlen($baseUri)), '/');
$path = rtrim($path, '/');
if ($path === '') { $path = '/'; }

function render_placeholder(string $title, string $message, string $assetBase): void {
  http_response_code(200);
  ?>
  <!doctype html>
  <html lang="en">
  <head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES) ?>">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars($assetBase) ?>/assets/css/styles.css">
  </head>
  <body data-route="<?= htmlspecialchars($title) ?>">
    <nav class="topbar">
      <div class="brand">SSS</div>
      <ul class="nav">
        <li><a href="<?= htmlspecialchars($assetBase) ?>/">Home</a></li>
        <li><a href="<?= htmlspecialchars($assetBase) ?>/login">Login</a></li>
      </ul>
    </nav>
    <main class="container">
      <h1><?= htmlspecialchars($title) ?></h1>
      <p><?= htmlspecialchars($message) ?></p>
    </main>
    <script type="module" src="<?= htmlspecialchars($assetBase) ?>/assets/js/core/app.js"></script>
  </body>
  </html>
  <?php
}

if (isset($routes[$path])) {
  $target = $routes[$path];
  if (is_callable($target)) {
    echo $target();
    exit;
  }
  $file = realpath(__DIR__ . '/../' . ltrim($target, '/'));
  if ($file && str_starts_with($file, realpath(__DIR__ . '/..'))) {
    if (is_file($file)) {
      include $file;
      exit;
    }
  }
  render_placeholder('Not Found', 'The requested page is not available yet.', $assetBase);
  exit;
}

http_response_code(404);
render_placeholder('404', 'Page not found.', $assetBase);
