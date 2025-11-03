<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';

header('Content-Type: application/json');
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function json_response($data, int $status = 200): void {
  http_response_code($status);
  echo json_encode($data, JSON_UNESCAPED_UNICODE);
  exit;
}
function require_post_csrf(): void {
  if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    json_response(['error' => 'Method Not Allowed'], 405);
  }
  $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
  if (!$sent || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $sent)) {
    json_response(['error' => 'Invalid CSRF token'], 419);
  }
}
function body_json(): array {
  $raw = file_get_contents('php://input') ?: '';
  $data = json_decode($raw, true);
  return is_array($data) ? $data : [];
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? ($_POST['action'] ?? (body_json()['action'] ?? ''));

if ($method === 'GET' && $action === 'me') {
  $user = [
    'user_id' => $_SESSION['user_id'] ?? null,
    'role' => $_SESSION['role'] ?? null,
    'resident_id' => $_SESSION['resident_id'] ?? null,
    'username' => $_SESSION['username'] ?? null,
  ];
  json_response(['user' => $user]);
}

if ($method === 'POST' && $action === 'login') {
  // CSRF not required for login to allow first request after page load
  $data = body_json();
  $username = trim((string)($data['username'] ?? ''));
  $password = (string)($data['password'] ?? '');

  if ($username === '' || $password === '') {
    json_response(['error' => 'Username and password required'], 422);
  }

  $stmt = pdo()->prepare('SELECT user_id, username, password_hash, role, resident_id, is_active FROM users WHERE username = ? LIMIT 1');
  $stmt->execute([$username]);
  $row = $stmt->fetch();
  if (!$row || !(bool)$row['is_active'] || !password_verify($password, $row['password_hash'])) {
    json_response(['error' => 'Invalid credentials'], 401);
  }

  $_SESSION['user_id'] = (int)$row['user_id'];
  $_SESSION['username'] = $row['username'];
  $_SESSION['role'] = $row['role'];
  $_SESSION['resident_id'] = $row['resident_id'] ? (int)$row['resident_id'] : null;
  pdo()->prepare('UPDATE users SET last_login = NOW() WHERE user_id = ?')->execute([$_SESSION['user_id']]);

  json_response(['ok' => true, 'role' => $_SESSION['role'], 'resident_id' => $_SESSION['resident_id']]);
}

if ($method === 'POST' && $action === 'logout') {
  require_post_csrf();
  $_SESSION = [];
  if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
  }
  session_destroy();
  json_response(['ok' => true]);
}

json_response(['error' => 'Not Found'], 404);
