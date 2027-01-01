<?php
// Страница категории-хаба: таблица услуг с ценами «от». Каркас — дизайн позже.
// Общие услуги подмешиваются хелпером сайта: одна страница — вход из нескольких категорий.
$services = site_category_services($category['name'], $category['slug']);
?>
<section class="category">
  <h1><?= e($category['name']) ?></h1>
  <?php if (!empty($category['description'])): ?><p><?= e($category['description']) ?></p><?php endif; ?>
  <?php if ($services): ?>
  <table class="price-table">
    <thead><tr><th>Услуга</th><th>Цена</th></tr></thead>
    <tbody>
      <?php foreach ($services as $s): ?>
      <tr>
        <td><a href="<?= e($s['url']) ?>"><?= e($s['title']) ?></a></td>
        <td><?= e(site_price_label($s)) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</section>