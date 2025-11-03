<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';

function e(?string $v): string {
  return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path, int $status = 302): void {
  header('Location: ' . $path, true, $status);
  exit;
}

function base_url(string $path = ''): string {
  $base = defined('BASE_URL') ? BASE_URL : '';
  $p = '/' . ltrim($path, '/');
  return rtrim($base, '/') . $p;
}

function asset(string $path): string {
  // Assets live under /assets in public
  return base_url('/assets/' . ltrim($path, '/'));
}

function json_response($data, int $status = 200): void {
  http_response_code($status);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($data, JSON_UNESCAPED_UNICODE);
  exit;
}

/**
 * Very simple view renderer that extracts $data and includes a PHP file.
 * Usage: render(__DIR__.'/../views/resident/dashboard.php', ['title'=>'...']);
 */
function render(string $file, array $data = []): void {
  if (!is_file($file)) {
    http_response_code(404);
    echo 'View not found';
    exit;
  }
  extract($data, EXTR_OVERWRITE);
  include $file;
}
