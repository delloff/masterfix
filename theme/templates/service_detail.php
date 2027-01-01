<?php // Страница услуги. Каркас: дизайн и форма заявки позже. ?>
<article class="service">
  <h1><?= e($service['title']) ?></h1>
  <?php if ((float)($service['price_from'] ?? 0) > 0): ?>
  <p class="price">Цена: от <?= e(rtrim(rtrim(number_format((float)$service['price_from'], 2, '.', ''), '0'), '.')) ?> р.<?= !empty($service['unit']) ? ' / ' . e($service['unit']) : '' ?></p>
  <?php endif; ?>
  <div class="content"><?= $service['content'] ?></div>
  <!-- Форма заявки с Telegram-уведомлением появится следующим этапом -->
</article>