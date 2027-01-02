<?php
// Главная — строго по макетам (моб. Вложение 1, десктоп Вложение 2).

// Порядок карточек строго по макету, не зависит от сортировки в админке
$popularOrder = ['uslugi-santehnika', 'uslugi-elektrika', 'sborka-mebeli', 'master-na-chas'];
$popular = [];
foreach ($popularOrder as $pSlug) {
    foreach ($cats as $c) {
        if ($c['slug'] === $pSlug) { $popular[] = $c; break; }
    }
}

// Временные цены «от» из макета — пока реальные не заполнены в админке.
// Как только у услуг появится price_from > 0, карточка сама покажет минимум из БД.
$fallbackPrice = ['uslugi-santehnika' => 35, 'uslugi-elektrika' => 30, 'sborka-mebeli' => 40, 'master-na-chas' => 25];

// Фото мастера: ищем master.png или master.webp в theme/assets/images/
// (нужен файл с ПРОЗРАЧНЫМ фоном, чтобы мастер стоял на градиенте, как в макете)
$masterFile = is_file(ROOT_DIR . '/theme/assets/images/master.png')
    ? 'master.png'
    : (is_file(ROOT_DIR . '/theme/assets/images/master.webp') ? 'master.webp' : '');
$hasMaster = $masterFile !== '';
?>
<section class="hero">
  <div class="wrap hero__inner">
    <div class="hero__content">
      <span class="hero__badge"><b>★</b> Срочный выезд по Минску</span>
      <h1 class="hero__title">Мастер на час<br>за 45 минут</h1>
      <p class="hero__sub">Сантехника, электрика, сборка мебели с гарантией 1 год</p>

      <!-- Мобильный CTA: открывает модалку -->
      <button class="btn btn--accent hero__cta" type="button" data-modal-open>Вызвать мастера →</button>

      <!-- Десктоп: встроенная форма (по Вложению 2) -->
      <form class="hero__form js-order-form" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="category" value="">
        <input type="hidden" name="service" value="">
        <input type="hidden" name="source" value="">
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <span class="field__box">
          <svg viewBox="0 0 24 24"><path d="M6.6 10.8c1.5 3 3.6 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/></svg>
          <input type="tel" name="phone" data-phone-mask inputmode="tel" placeholder="+375 (__) ___-__-__" autocomplete="tel">
        </span>
        <button class="btn btn--accent" type="submit">Вызвать мастера →</button>
        <p class="form-error" data-form-error hidden></p>
      </form>

      <div class="hero__chips">
        <span class="hero__chip">
          <svg viewBox="0 0 24 24"><path d="M9 2h6M12 8v5l3 2M12 22a8 8 0 100-16 8 8 0 000 16z" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round"/></svg>
          Приезд за 45 мин
        </span>
        <span class="hero__chip">
          <svg viewBox="0 0 24 24"><path d="M12 2l8 3v6c0 5-3.5 8.5-8 11-4.5-2.5-8-6-8-11V5z" fill="none" stroke="#F97316" stroke-width="2"/><path d="M8.5 12l2.5 2.5 4.5-4.5" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round"/></svg>
          Гарантия 1 год
        </span>
        <span class="hero__chip hero__chip--desktop">
          <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2" fill="none" stroke="#F97316" stroke-width="2"/><path d="M2 10h20" stroke="#F97316" stroke-width="2"/></svg>
          Оплата после работы
        </span>
      </div>
    </div>

    <div class="hero__media<?= $hasMaster ? '' : ' is-empty' ?>">
      <?php if ($hasMaster): ?>
      <img src="/assets/images/<?= e($masterFile) ?>" alt="Мастер МастерФикс" width="430" height="470">
      <?php endif; ?>
    </div>

    <?php // Стикеры-задачи вокруг мастера: редактируются в админке (блоки страницы «Главная») ?>
    <?= render_page_blocks($pdo, 'home', 'stickers') ?>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section__head">
      <h2 class="section__title">Популярные услуги</h2>
      <a class="section__all" href="/uslugi/">Все услуги →</a>
    </div>

    <div class="svc-grid">
      <?php foreach ($popular as $c):
        $min   = site_category_min_price($c['name']);
        $price = $min ?? ($fallbackPrice[$c['slug']] ?? null);
        $short = site_chip_label($c['slug']) ?: $c['name'];
      ?>
      <a class="svc-card" href="/<?= e($c['slug']) ?>/">
        <span class="svc-card__ico"><?= renderServiceIcon($c['slug']) ?></span>
        <span class="svc-card__name"><?= e($short) ?></span>
        <span class="svc-card__row">
          <span class="svc-card__price"><?= $price ? 'от ' . e(rtrim(rtrim(number_format((float)$price, 2, '.', ''), '0'), '.')) . ' BYN' : 'цена по запросу' ?></span>
          <span class="svc-card__cta" data-modal-open data-category="<?= e(site_chip_label($c['slug'])) ?>">Вызвать →</span>
        </span>
      </a>
      <?php endforeach; ?>
    </div>

    <!-- Плашки доверия: значения по макету, редактируются здесь -->
    <div class="trust-row">
      <span class="trust-badge"><span class="star">★</span><b>4.9</b><small>(1200+ отзывов)</small></span>
      <span class="trust-badge">Фиксированная цена</span>
      <span class="trust-badge">Безналичный расчет</span>
      <span class="trust-badge">Официальный договор</span>
    </div>
  </div>
</section>

<?php // Остальные блоки главной из конструктора (стикеры уже отрисованы в hero) ?>
<?php $homeBlocks = render_page_blocks($pdo, 'home', '', ['stickers']); ?>
<?php if ($homeBlocks !== ''): ?>
<section class="section">
  <div class="wrap">
    <?= $homeBlocks ?>
  </div>
</section>
<?php endif; ?>