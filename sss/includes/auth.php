<?php
declare(strict_types=1);

require_once __DIR__ . '/session.php';

/**
 * Returns the current user summary from session or null if guest.
 */
function current_user(): ?array {
  if (empty($_SESSION['user_id'])) return null;
  return [
    'user_id' => (int)$_SESSION['user_id'],
    'username' => (string)($_SESSION['username'] ?? ''),
    'role' => (string)($_SESSION['role'] ?? ''),
    'resident_id' => isset($_SESSION['resident_id']) ? (int)$_SESSION['resident_id'] : null,
  ];
}

function is_admin(): bool { return ($_SESSION['role'] ?? '') === 'ADMIN'; }
function is_supervisor(): bool { return ($_SESSION['role'] ?? '') === 'SUPERVISOR'; }
function is_resident(): bool { return ($_SESSION['role'] ?? '') === 'RESIDENT'; }

function role_in(string ...$roles): bool {
  $r = $_SESSION['role'] ?? '';
  return in_array($r, $roles, true);
}

/**
 * Redirects guests to /login if not authenticated.
 */
function require_login(): void {
  if (empty($_SESSION['user_id'])) {
    header('Location: /login');
    exit;
  }
}

/**
 * Ensures the current user has one of the given roles.
 */
function require_role(string ...$roles): void {
  if (!role_in(...$roles)) {
    http_response_code(403);
    echo '<!doctype html><meta charset="utf-8"><title>403</title><h1>Forbidden</h1>';
    exit;
  }
}

