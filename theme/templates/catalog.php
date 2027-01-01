<?php // Каталог /uslugi/: карточки категорий в стиле макета. ?>
<section class="section">
  <div class="wrap">
    <div class="section__head">
      <h1 class="section__title">Услуги мастера в Минске</h1>
      <a class="section__all" href="/price/">Цены →</a>
    </div>
    <div class="svc-grid">
      <?php foreach ($cats as $c): $cnt = count(site_category_services($c['name'], $c['slug'])); ?>
      <a class="svc-card" href="/<?= e($c['slug']) ?>/">
        <span class="svc-card__ico"><?= renderServiceIcon($c['slug']) ?></span>
        <span class="svc-card__name"><?= e($c['name']) ?></span>
        <span class="svc-card__desc"><?= e($c['description']) ?></span>
        <span class="svc-card__price"><?= (int)$cnt ?> <?= e(plural($cnt, 'услуга', 'услуги', 'услуг')) ?> →</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>