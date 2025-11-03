<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';

/**
 * Returns a shared PDO connection using config/app.php settings.
 */
function db(): PDO {
  // config/app.php already defines pdo()
  return pdo();
}
