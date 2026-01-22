<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=utf-8');

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');

require_once APP_PATH . '/config/db.php';

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

$kw = trim((string)($_GET['q'] ?? ''));
$rows = [];
$error = null;

try {
  $pdo = db();

  if ($kw !== '') {
    // Prepared statement chống SQLi
    $sql = "SELECT id, name, slug, status, created_at
            FROM categories
            WHERE name LIKE :kw OR slug LIKE :kw
            ORDER BY id DESC
            LIMIT 50";
    $st = $pdo->prepare($sql);
    $st->execute([':kw' => '%' . $kw . '%']);
    $rows = $st->fetchAll();
  } else {
    $st = $pdo->query("SELECT id, name, slug, status, created_at FROM categories ORDER BY id DESC LIMIT 50");
    $rows = $st->fetchAll();
  }
} catch (Throwable $ex) {
  $error = $ex->getMessage();
}

?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Test DB - Lab 11 Topic 1</title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;margin:18px;background:#f3f4f6}
    .card{background:#fff;border:1px solid #e5e7eb;border-radius:14px;box-shadow:0 10px 30px rgba(15,23,42,.08);padding:14px}
    .row{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
    input{padding:10px 12px;border-radius:12px;border:1px solid #e5e7eb;min-width:260px}
    button,a{padding:10px 12px;border-radius:12px;border:1px solid #e5e7eb;background:#fff;cursor:pointer;text-decoration:none;color:#0f172a}
    button{background:#2563eb;color:#fff;border-color:rgba(37,99,235,.35)}
    table{width:100%;border-collapse:collapse;margin-top:12px;overflow:hidden;border-radius:12px}
    th,td{border-bottom:1px solid #e5e7eb;padding:10px;text-align:left}
    th{background:#f8fafc}
    .muted{color:#64748b}
    .badge{display:inline-block;padding:2px 8px;border-radius:999px;font-size:12px}
    .on{background:rgba(16,185,129,.12);color:#065f46;border:1px solid rgba(16,185,129,.25)}
    .off{background:rgba(245,158,11,.12);color:#92400e;border:1px solid rgba(245,158,11,.25)}
    code{background:#0b1220;color:#e5e7eb;padding:2px 6px;border-radius:8px}
  </style>
</head>
<body>
  <div class="card">
    <h2 style="margin:0 0 8px">✅ Test DB (PDO) — Lab 11 Topic 1</h2>
    <div class="muted">DB: <code><?= e(DB_NAME) ?></code> • Bảng: <code>categories</code></div>

    <div style="height:10px"></div>

    <form class="row" method="get">
      <input name="q" value="<?= e($kw) ?>" placeholder="Search name hoặc slug..." />
      <button type="submit">Search</button>
      <a href="test_db.php">Reset</a>
      <a href="index.php?page=home">Về Home</a>
    </form>

    <?php if ($error): ?>
      <div style="margin-top:12px;padding:10px;border-radius:12px;border:1px solid rgba(239,68,68,.25);background:rgba(239,68,68,.08);color:#991b1b">
        Lỗi kết nối/truy vấn: <?= e($error) ?>
        <div class="muted" style="margin-top:6px">Hãy import <code>database.sql</code> vào phpMyAdmin trước.</div>
      </div>
    <?php endif; ?>

    <table>
      <thead>
        <tr>
          <th style="width:70px">ID</th>
          <th>Name</th>
          <th>Slug</th>
          <th style="width:110px">Status</th>
          <th style="width:200px">Created</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="5" class="muted">Không có dữ liệu.</td></tr>
        <?php else: foreach ($rows as $r): ?>
          <tr>
            <td><?= (int)$r['id'] ?></td>
            <td><?= e((string)$r['name']) ?></td>
            <td><?= e((string)$r['slug']) ?></td>
            <td>
              <?php if ((int)$r['status'] === 1): ?>
                <span class="badge on">ON</span>
              <?php else: ?>
                <span class="badge off">OFF</span>
              <?php endif; ?>
            </td>
            <td class="muted"><?= e((string)$r['created_at']) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>

    <div class="muted" style="margin-top:12px">
      Ghi chú: Search dùng <strong>prepared statement</strong> để chống SQL Injection.
    </div>
  </div>
</body>
</html>