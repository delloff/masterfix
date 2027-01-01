<?php // Страница категории услуг. Каркас: дизайн позже. ?>
<section class="category">
  <h1><?= e($category['name']) ?></h1>
  <?php if (!empty($category['description'])): ?><p><?= e($category['description']) ?></p><?php endif; ?>
  <?php if (!empty($services)): ?>
  <table class="price-table">
    <thead><tr><th>Услуга</th><th>Цена</th></tr></thead>
    <tbody>
      <?php foreach ($services as $s): ?>
      <tr>
        <td><a href="/<?= e($category['slug']) ?>/<?= e($s['slug']) ?>"><?= e($s['title']) ?></a></td>
        <td><?php if ((float)($s['price_from'] ?? 0) > 0): ?>от <?= e(rtrim(rtrim(number_format((float)$s['price_from'], 2, '.', ''), '0'), '.')) ?> р.<?= !empty($s['unit']) ? ' / ' . e($s['unit']) : '' ?><?php else: ?>по запросу<?php endif; ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</section>