<?php
declare(strict_types=1);

require_once APP_PATH . '/models/CategoryRepository.php';

$title = 'Delete Category';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  flash_set('warn', 'Phương thức không hợp lệ.');
  redirect('index.php?page=categories/index');
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
  flash_set('warn', 'ID không hợp lệ.');
  redirect('index.php?page=categories/index');
}

$repo = new CategoryRepository();

try {
  $repo->delete($id);
  flash_set('success', 'Xóa thành công.');
} catch (Throwable $ex) {
  log_error($ex);
  flash_set('error', 'Có lỗi hệ thống. Vui lòng thử lại.');
}

redirect('index.php?page=categories/index');