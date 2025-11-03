<?php
declare(strict_types=1);

// Set session cookie parameters BEFORE starting session
if (PHP_VERSION_ID >= 70300) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
} else {
    // Fallback for PHP < 7.3
    session_set_cookie_params(0, '/', '', false, true);
}

// NOW start the session
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/**
 * Regenerate session ID to prevent fixation (call after login)
 */
function session_harden(): void {
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
}
