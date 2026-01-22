<?php
declare(strict_types=1);

// ====== Bootstrap ======
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');

require_once APP_PATH . '/lib/helpers.php';

// ====== Simple Router (?page=...) ======
// Ví dụ:
//   /public/index.php?page=home
//   /public/index.php?page=categories/index   (giai đoạn 2-3 sẽ làm)
$page = (string)($_GET['page'] ?? 'home');
$page = trim($page);

// Chặn path traversal kiểu ../
if ($page === '' || strpos($page, '..') !== false) {
  $page = '404';
}

$viewFile = APP_PATH . '/views/pages/' . $page . '.php';
if (!is_file($viewFile)) {
  $viewFile = APP_PATH . '/views/pages/404.php';
}

$title = 'Lab 11 - Topic 1 (Categories)';

ob_start();
require $viewFile;
$content = ob_get_clean();

require APP_PATH . '/views/layouts/layout.php';