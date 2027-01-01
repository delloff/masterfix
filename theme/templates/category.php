<?php
// Категория-хаб в стиле макета: компактный hero + таблица цен + контент.
$services = site_category_services($category['name'], $category['slug']);
$order_category = site_chip_label($category['slug']);
$catContent = trim((string)($category['content'] ?? ''));

// Хлебные крошки для поисковиков (Schema.org)
$bcLd = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Главная', 'item' => 'https://' . SITE_DOMAIN . '/'],
    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Услуги', 'item' => 'https://' . SITE_DOMAIN . '/uslugi/'],
    ['@type' => 'ListItem', 'position' => 3, 'name' => $category['name']],
]];
?>
<div class="wrap">
  <nav class="breadcrumbs" aria-label="Хлебные крошки">
    <a href="/">Главная</a><span><a href="/uslugi/">Услуги</a></span><span><?= e($category['name']) ?></span>
  </nav>
</div>

<section class="hero hero--compact">
  <div class="wrap hero__inner">
    <div class="hero__content">
      <h1 class="hero__title"><?= e($category['name']) ?> в Минске</h1>
      <?php if (!empty($category['description'])): ?><p class="hero__sub"><?= e($category['description']) ?></p><?php endif; ?>
      <button class="btn btn--accent hero__cta" type="button" data-modal-open data-category="<?= e($order_category) ?>">Вызвать мастера →</button>
      <div class="hero__chips">
        <span class="hero__chip">
          <svg viewBox="0 0 24 24"><path d="M9 2h6M12 8v5l3 2M12 22a8 8 0 100-16 8 8 0 000 16z" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round"/></svg>
          Приезд за 45 мин
        </span>
        <span class="hero__chip">
          <svg viewBox="0 0 24 24"><path d="M12 2l8 3v6c0 5-3.5 8.5-8 11-4.5-2.5-8-6-8-11V5z" fill="none" stroke="#F97316" stroke-width="2"/><path d="M8.5 12l2.5 2.5 4.5-4.5" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round"/></svg>
          Гарантия 1 год
        </span>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section__head">
      <h2 class="section__title">Цены на услуги</h2>
      <a class="section__all" href="/price/">Все цены →</a>
    </div>
    <p class="section__note">Цены «от» — точную стоимость мастер называет до начала работ, после осмотра.</p>
    <div class="panel">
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
      <div class="price-note">Выезд по Минску. Оплата после проверки работы.</div>
    </div>
    <?php if ($catContent !== ''): ?><div class="content"><?= $catContent ?></div><?php endif; ?>
  </div>
</section>

<script type="application/ld+json"><?= json_encode($bcLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>