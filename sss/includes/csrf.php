<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
    return (string)$_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool {
    if (!$token || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function require_post_csrf(): void {
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    if (!in_array($method, ['POST','PUT','PATCH','DELETE'], true)) {
        http_response_code(405);
        echo 'Method Not Allowed';
        exit;
    }
    $header = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $token = $header ?: ($_POST['csrf_token'] ?? '');
    if (!verify_csrf($token)) {
        http_response_code(419);
        echo 'Invalid CSRF token';
        exit;
    }
}
