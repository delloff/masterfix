<?php // Цены: таблица «от» на каждую категорию. Каркас. ?>
<section class="prices">
  <h1>Цены</h1>
  <?php foreach ($groups as $g): ?>
  <h2><a href="/<?= e($g['cat']['slug']) ?>/"><?= e($g['cat']['name']) ?></a></h2>
  <table class="price-table">
    <thead><tr><th>Услуга</th><th>Цена</th></tr></thead>
    <tbody>
      <?php foreach ($g['services'] as $s): ?>
      <tr>
        <td><a href="<?= e($s['url']) ?>"><?= e($s['title']) ?></a></td>
        <td><?= e(site_price_label($s)) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endforeach; ?>
</section>