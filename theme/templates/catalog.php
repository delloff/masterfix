<?php // Каталог: карточки категорий. Каркас — дизайн позже. ?>
<section class="catalog">
  <h1>Услуги</h1>
  <div class="cat-grid">
    <?php foreach ($cats as $c): ?>
    <a class="cat-card" href="/<?= e($c['slug']) ?>/">
      <span class="cat-icon"><?= e($c['icon']) ?></span>
      <h2><?= e($c['name']) ?></h2>
      <p><?= e($c['description']) ?></p>
    </a>
    <?php endforeach; ?>
  </div>
</section>