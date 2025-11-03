<?php
declare(strict_types=1);

/**
 * Log rotation utility for SSS.
 * Usage (CLI): php logs/rotate.php
 * - Rotates logs/app.log to logs/app-YYYYMMDD-HHMMSS.log(.gz)
 * - Compresses rotated logs if zlib available
 * - Purges old files by max age and caps total folder size
 */

if (php_sapi_name() !== 'cli') {
  http_response_code(403);
  echo "Forbidden";
  exit;
}

$root = realpath(__DIR__ . '/..') ?: __DIR__ . '/..';
$logDir = realpath(__DIR__) ?: __DIR__;
$mainLog = $logDir . DIRECTORY_SEPARATOR . 'app.log';

// Settings (tune as needed)
$maxBytes = 5 * 1024 * 1024;        // 5 MB: rotate when >= this
$retainDays = 14;                    // Purge files older than 14 days
$capFolderBytes = 100 * 1024 * 1024; // 100 MB: cap total logs
$compress = function_exists('gzencode'); // Compress rotated files if zlib exists

// Ensure directory exists
if (!is_dir($logDir)) {
  mkdir($logDir, 0775, true);
}

// Touch main log if missing
if (!file_exists($mainLog)) {
  touch($mainLog);
  chmod($mainLog, 0664);
}

/**
 * Rotate if size over threshold.
 */
function rotate(string $path, string $dir, bool $doCompress): ?string {
  clearstatcache(true, $path);
  if (!file_exists($path)) return null;
  $size = filesize($path);
  if ($size === false || $size < $GLOBALS['maxBytes']) {
    return null;
  }
  $ts = date('Ymd-His');
  $rotated = $dir . DIRECTORY_SEPARATOR . "app-$ts.log";
  if (!rename($path, $rotated)) {
    // Fallback: copy+truncate
    copy($path, $rotated);
    $fh = fopen($path, 'w'); if ($fh) fclose($fh);
  }
  // Recreate fresh main log
  touch($path);
  chmod($path, 0664);

  if ($doCompress) {
    $gz = $rotated . '.gz';
    $data = file_get_contents($rotated);
    if ($data !== false) {
      $gzdata = gzencode($data, 6);
      if ($gzdata !== false) {
        file_put_contents($gz, $gzdata);
        unlink($rotated);
        return $gz;
      }
    }
  }
  return $rotated;
}

/**
 * Purge old files by age and cap folder size.
 */
function purge(string $dir, int $retainDays, int $capBytes): void {
  $files = glob($dir . DIRECTORY_SEPARATOR . 'app-*.log*') ?: [];
  // Remove by age
  $now = time();
  foreach ($files as $f) {
    $mtime = filemtime($f) ?: $now;
    if ($now - $mtime > ($retainDays * 86400)) {
      @unlink($f);
    }
  }
  // Re-scan after age purge
  $files = glob($dir . DIRECTORY_SEPARATOR . 'app-*.log*') ?: [];
  // Cap total size: sort oldest first and delete until under cap
  $sizes = [];
  $total = 0;
  foreach ($files as $f) {
    $s = filesize($f) ?: 0;
    $sizes[$f] = $s;
    $total += $s;
  }
  if ($total > $capBytes) {
    // Sort by mtime ascending (oldest first)
    usort($files, fn($a,$b) => (filemtime($a) ?: 0) <=> (filemtime($b) ?: 0));
    foreach ($files as $f) {
      @unlink($f);
      $total -= ($sizes[$f] ?? 0);
      if ($total <= $capBytes) break;
    }
  }
}

// Do work
$rotatedFile = rotate($mainLog, $logDir, $compress);
purge($logDir, $retainDays, $capFolderBytes);

echo "[OK] Rotation done. " . ($rotatedFile ? "Rotated to: $rotatedFile" : "No rotation needed.") . PHP_EOL;
