<?php // Страница услуги. Каркас: дизайн и форма заявки позже. ?>
<article class="service">
  <h1><?= e($service['title']) ?></h1>
  <?php if ((float)($service['price_from'] ?? 0) > 0): ?>
  <p class="price">Цена: <?= e(site_price_label($service)) ?></p>
  <?php endif; ?>
  <div class="content"><?= $service['content'] ?></div>
  <!-- Форма заявки с Telegram-уведомлением появится следующим этапом -->
</article>