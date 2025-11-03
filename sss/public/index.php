<?php
declare(strict_types=1);

// Load config first (contains DB setup)
require_once __DIR__ . '/../config/app.php';

// Start session via includes/session.php (which now handles params correctly)
require_once __DIR__ . '/../includes/session.php';

// Load routing
$routes = require __DIR__ . '/../config/routes.php';

// Parse URI and strip /sss/public prefix
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$uri = preg_replace('#^/sss/public#', '', $uri);
$uri = '/' . trim($uri, '/');
if ($uri === '') $uri = '/';

// Error rendering helper
function render_error(string $code, string $message): void {
    http_response_code((int)$code);
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <title><?= htmlspecialchars($code) ?> Error</title>
        <link rel="stylesheet" href="/sss/public/assets/css/styles.css">
    </head>
    <body>
        <div class="container">
            <div class="card">
                <h2><?= htmlspecialchars($code) ?></h2>
                <p><?= htmlspecialchars($message) ?></p>
                <a href="/sss/public/" class="button">Go to Home</a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Route handling
if (isset($routes[$uri])) {
    $target = $routes[$uri];
    
    // If route is a callback
    if (is_callable($target)) {
        echo $target();
        exit;
    }
    
    // If route points to a file
    $file = realpath(__DIR__ . '/../' . ltrim($target, '/'));
    if ($file && is_file($file)) {
        // Security: ensure file is within project root
        $projectRoot = realpath(__DIR__ . '/..');
        if ($projectRoot && strpos($file, $projectRoot) === 0) {
            include $file;
            exit;
        }
    }
    
    render_error('500', 'Route configured but file not accessible');
}

// Default 404
render_error('404', 'Page not found');
