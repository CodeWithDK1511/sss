// views/layouts/base.php
<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

// $title optional; $view or $slot optional
$title = $title ?? 'SSS';

include __DIR__ . '/../../includes/header.php';

if (isset($slot)) {
  echo $slot;
} elseif (isset($view) && is_string($view) && is_file($view)) {
  include $view;
} else {
  echo '<div class="card">No content.</div>';
}

include __DIR__ . '/../../includes/footer.php';
