<?php
declare(strict_types=1);

require_once APP_PATH . '/models/CategoryRepository.php';

$title = 'Create Category';

$repo = new CategoryRepository();

$errors = [];
$name = '';
$slug = '';
$status = '1';

$normalizeSlug = function(string $s): string {
  $s = strtolower(trim($s));
  // Không tự slugify mạnh tay để khỏi “bịa”, chỉ normalize lower + trim
  return $s;
};

$validate = function() use (&$errors, &$name, &$slug, &$status, $repo, $normalizeSlug): void {
  $name = trim($name);
  $slug = $normalizeSlug($slug);

  // status 0/1
  $status = ($status === '0') ? '0' : '1';

  // name 3–100
  $lenName = mb_strlen($name, 'UTF-8');
  if ($name === '') $errors['name'] = 'Vui lòng nhập name.';
  elseif ($lenName < 3 || $lenName > 100) $errors['name'] = 'Name phải từ 3 đến 100 ký tự.';

  // slug regex ^[a-z0-9-]{3,100}$
  if ($slug === '') $errors['slug'] = 'Vui lòng nhập slug.';
  elseif (!preg_match('/^[a-z0-9-]{3,100}$/', $slug)) $errors['slug'] = 'Slug chỉ gồm a-z, 0-9 và dấu gạch ngang (-), dài 3–100.';
  else {
    // unique slug
    if ($repo->existsSlug($slug, null)) $errors['slug'] = 'Slug đã tồn tại. Hãy chọn slug khác.';
  }
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = (string)($_POST['name'] ?? '');
  $slug = (string)($_POST['slug'] ?? '');
  $status = (string)($_POST['status'] ?? '1');

  try {
    $validate();

    if (!$errors) {
      $repo->create($name, $slug, (int)$status);
      flash_set('success', 'Tạo category thành công.');
      redirect('index.php?page=categories/index');
    } else {
      flash_set('warn', 'Vui lòng kiểm tra lại dữ liệu.');
    }
  } catch (Throwable $ex) {
    log_error($ex);
    flash_set('error', 'Có lỗi hệ thống. Vui lòng thử lại.');
  }
}
?>
<div class="card card--pad">
  <div class="badge">Create</div>
  <h1 class="h1" style="margin-top:10px">Thêm Category</h1>
  <p class="p">Validate chuẩn: name 3–100, slug regex + unique, status 0/1.</p>

  <div class="hr"></div>

  <form class="form" method="post">
    <div class="field">
      <div class="label">Name</div>
      <input class="input" name="name" value="<?= e($name) ?>" placeholder="VD: Áo thun" />
      <?php if (isset($errors['name'])): ?><div class="help" style="color:#b91c1c"><?= e($errors['name']) ?></div><?php endif; ?>
      <div class="help">Bắt buộc, 3–100 ký tự.</div>
    </div>

    <div class="field">
      <div class="label">Slug</div>
      <input class="input" name="slug" value="<?= e($slug) ?>" placeholder="VD: ao-thun" />
      <?php if (isset($errors['slug'])): ?><div class="help" style="color:#b91c1c"><?= e($errors['slug']) ?></div><?php endif; ?>
      <div class="help">Regex: <code>^[a-z0-9-]{3,100}$</code> và phải unique.</div>
    </div>

    <div class="field">
      <div class="label">Status</div>
      <select class="input select" name="status">
        <option value="1" <?= $status==='1'?'selected':'' ?>>ON</option>
        <option value="0" <?= $status==='0'?'selected':'' ?>>OFF</option>
      </select>
      <div class="help">Chỉ nhận 0 hoặc 1.</div>
    </div>

    <div class="actions">
      <button class="btn" type="submit">Save</button>
      <a class="btn btn--subtle" href="index.php?page=categories/index">Back</a>
    </div>
  </form>
</div>