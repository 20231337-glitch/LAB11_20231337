<?php
declare(strict_types=1);

require_once APP_PATH . '/models/CategoryRepository.php';

$title = 'Categories';
$kw = trim((string)($_GET['q'] ?? ''));

$repo = new CategoryRepository();
$rows = $repo->search($kw);
?>
<div class="card card--pad">
  <div class="badge">Topic 1</div>
  <h1 class="h1" style="margin-top:10px">Categories</h1>
  <p class="p">List + Search (PDO prepared). CRUD sẽ thao tác qua form Create/Edit/Delete.</p>

  <div class="toolbar">
    <form class="search" method="get" action="index.php">
      <input type="hidden" name="page" value="categories/index" />
      <input class="input" name="q" value="<?= e($kw) ?>" placeholder="Tìm theo name hoặc slug..." />
      <button class="btn" type="submit">Search</button>
      <a class="btn btn--subtle" href="index.php?page=categories/index">Reset</a>
    </form>
    <a class="btn" href="index.php?page=categories/create">+ Thêm mới</a>
  </div>

  <table class="table">
    <thead>
      <tr>
        <th style="width:70px">ID</th>
        <th>Name</th>
        <th>Slug</th>
        <th style="width:110px">Status</th>
        <th style="width:220px">Created</th>
        <th style="width:220px">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="6" class="muted">Không có dữ liệu.</td></tr>
      <?php else: foreach ($rows as $r): ?>
        <tr>
          <td><?= (int)$r['id'] ?></td>
          <td><?= e((string)$r['name']) ?></td>
          <td><?= e((string)$r['slug']) ?></td>
          <td>
            <?php if ((int)$r['status'] === 1): ?>
              <span class="badge2 badge2--on">ON</span>
            <?php else: ?>
              <span class="badge2 badge2--off">OFF</span>
            <?php endif; ?>
          </td>
          <td class="muted"><?= e((string)$r['created_at']) ?></td>
          <td>
            <div class="actions">
              <a class="btn btn--subtle" href="index.php?page=categories/edit&id=<?= (int)$r['id'] ?>">Edit</a>

              <form method="post" action="index.php?page=categories/delete" onsubmit="return confirm('Xóa category này?');" style="display:inline">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                <button class="btn btn--danger" type="submit">Delete</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>

  <div class="help" style="margin-top:12px">
    Ghi chú: Validate + slug unique sẽ hoàn thiện ở Giai đoạn 4.
  </div>
</div>