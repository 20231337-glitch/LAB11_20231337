<?php
declare(strict_types=1);
?>
<section class="hero">
  <div class="card">
    <div class="badge">Giai đoạn 1</div>
    <h1 class="h1">Nền móng đã sẵn sàng ✅</h1>
    <p class="p">
      Bạn đang chạy skeleton MVC mini với router <code>?page=...</code>, layout GU, helper flash/toast.
      Giai đoạn 2 sẽ tạo <strong>database.sql</strong> + <strong>test_db.php</strong>.
    </p>

    <div class="grid">
      <div class="mini">
        <div class="mini__k">Router</div>
        <div class="mini__v"><code>public/index.php?page=home</code></div>
      </div>
      <div class="mini">
        <div class="mini__k">View</div>
        <div class="mini__v"><code>app/views/pages/*.php</code></div>
      </div>
      <div class="mini">
        <div class="mini__k">Layout</div>
        <div class="mini__v"><code>app/views/layouts/layout.php</code></div>
      </div>
      <div class="mini">
        <div class="mini__k">Helpers</div>
        <div class="mini__v"><code>app/lib/helpers.php</code></div>
      </div>
    </div>

    <div class="actions">
      <a class="btn" href="index.php?page=home">Reload</a>
      <a class="btn btn--ghost" href="index.php?page=404">Test 404</a>
    </div>

    <div class="note">
      <strong>Mẹo chụp ảnh nộp bài:</strong> chụp màn hình trang này để chứng minh project chạy được (trước khi làm CRUD).
    </div>
  </div>
</section>