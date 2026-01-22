<?php
declare(strict_types=1);
http_response_code(404);
?>
<section class="hero">
  <div class="card">
    <div class="badge badge--warn">404</div>
    <h1 class="h1">Không tìm thấy trang</h1>
    <p class="p">Route bạn gọi không tồn tại trong giai đoạn 1.</p>
    <div class="actions">
      <a class="btn" href="index.php?page=home">Về trang chủ</a>
    </div>
  </div>
</section>