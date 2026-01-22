<?php
declare(strict_types=1);
$flash = flash_get();
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= e($title ?? 'Lab 11') ?></title>
  <link rel="stylesheet" href="assets/css/app.css" />
</head>
<body>
  <header class="topbar">
    <div class="container topbar__inner">
      <div class="brand">
        <div class="brand__dot"></div>
        <div class="brand__text">
          <div class="brand__title">Lab 11</div>
          <div class="brand__sub">Topic 1 — Categories (Giai đoạn 1)</div>
        </div>
      </div>

      <nav class="nav">
        <a class="nav__link" href="index.php?page=home">Trang chủ</a>
        <a class="nav__link" href="index.php?page=categories/index">Categories</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <?= $content ?>
  </main>

  <?php if ($flash): ?>
    <div class="toast toast--<?= e($flash['type']) ?>" id="toast">
      <div class="toast__msg"><?= e($flash['msg']) ?></div>
      <button class="toast__btn" type="button" onclick="window.__toastClose()">×</button>
    </div>
  <?php endif; ?>

  <footer class="footer">
    <div class="container footer__inner">
      <span>© <?= date('Y') ?> — PHP MVC mini • GU style</span>
      <span class="muted">Prepared cho Lab 11</span>
    </div>
  </footer>

  <script src="assets/js/app.js"></script>
</body>
</html>