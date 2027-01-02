<?php
// Главная v2 по макету: сетка-миллиметровка, мастер со стикерами,
// жёлтая бегущая строка, популярные услуги с иконками-картинками.

// Порядок карточек строго по макету
$popularOrder = ['uslugi-santehnika', 'uslugi-elektrika', 'sborka-mebeli', 'master-na-chas'];
$popular = [];
foreach ($popularOrder as $pSlug) {
    foreach ($cats as $c) {
        if ($c['slug'] === $pSlug) { $popular[] = $c; break; }
    }
}

// Временные цены «от» из макета — пока реальные не заполнены в админке
$fallbackPrice = ['uslugi-santehnika' => 35, 'uslugi-elektrika' => 30, 'sborka-mebeli' => 40, 'master-na-chas' => 25];

// Описания и файлы иконок карточек (иконки: theme/assets/images/icons/)
$popularMeta = [
    'uslugi-santehnika' => ['icon' => 'santehnika.png',    'desc' => 'Устранение засоров, ремонт смесителей, установка сантехники'],
    'uslugi-elektrika'  => ['icon' => 'elektrika.png',     'desc' => 'Замена розеток, монтаж люстр, ремонт проводки'],
    'sborka-mebeli'     => ['icon' => 'sborka-mebeli.png', 'desc' => 'Сборка шкафов, кухонь, диванов и комодов'],
    'master-na-chas'    => ['icon' => 'melkiy-remont.png', 'desc' => 'Навеска полок, карнизов, зеркал, замена замков и фурнитуры'],
];

// Фото мастера: master.png или master.webp в theme/assets/images/
$masterFile = is_file(ROOT_DIR . '/theme/assets/images/master.png')
    ? 'master.png'
    : (is_file(ROOT_DIR . '/theme/assets/images/master.webp') ? 'master.webp' : '');
$hasMaster = $masterFile !== '';

// Бегущая строка: список задач (редактируется здесь)
$tickerItems = ['ЗАМЕНА РОЗЕТОК', 'РЕМОНТ СМЕСИТЕЛЯ', 'СБОРКА МЕБЕЛИ', 'НАВЕСКА ТВ И ПОЛОК', 'ЗАМЕНА ЗАМКОВ', 'УСТАНОВКА КАРНИЗОВ', 'УСТРАНЕНИЕ ЗАСОРОВ', 'МОНТАЖ ЛЮСТР', 'ПОДКЛЮЧЕНИЕ ТЕХНИКИ', 'УСТАНОВКА СМЕСИТЕЛЯ'];
?>
<section class="hero hero--home">
  <div class="wrap hero__inner">
    <div class="hero__content">
      <span class="hero__badge">
        <svg viewBox="0 0 24 24" width="13" height="13"><path fill="#F97316" d="M13 2L4 14h6l-1 8 9-12h-6l1-8z"/></svg>
        Срочный выезд по Минску
      </span>
      <h1 class="hero__title">Мастер на час<br>за 45 минут</h1>
      <p class="hero__sub">Сантехника, электрика, сборка мебели с гарантией 1 год</p>

      <div class="hero__actions">
        <button class="btn btn--accent" type="button" data-modal-open>Вызвать мастера →</button>
        <a class="btn btn--ghost" href="/price/">Рассчитать стоимость</a>
      </div>

      <div class="hero__rating">
        <svg viewBox="0 0 24 24"><path d="M12 2l2.9 6.3 6.9.8-5.1 4.7 1.4 6.8L12 17l-6.1 3.6 1.4-6.8L2.2 9.1l6.9-.8z"/></svg>
        <b>4.9/5</b> на основе более 2 500 отзывов
      </div>
    </div>

    <div class="hero__media<?= $hasMaster ? '' : ' is-empty' ?>">
      <?php // Декор за мастером: пунктирный круг, шестерёнки, искры ?>
      <span class="hero__deco-circle" aria-hidden="true"></span>
      <svg class="hero__gear hero__gear--1" viewBox="0 0 24 24" aria-hidden="true"><path d="M19.4 13c.04-.32.06-.66.06-1s-.02-.68-.06-1l2.1-1.65a.5.5 0 00.12-.64l-2-3.46a.5.5 0 00-.6-.22l-2.49 1a7.3 7.3 0 00-1.73-1l-.38-2.65A.5.5 0 0014 1h-4a.5.5 0 00-.5.42l-.38 2.65c-.63.26-1.21.6-1.73 1l-2.49-1a.5.5 0 00-.6.22l-2 3.46a.5.5 0 00.12.64L4.6 11c-.04.32-.06.66-.06 1s.02.68.06 1l-2.1 1.65a.5.5 0 00-.12.64l2 3.46c.14.24.42.34.6.22l2.49-1c.52.4 1.1.74 1.73 1l.38 2.65c.04.24.25.42.5.42h4c.25 0 .46-.18.5-.42l.38-2.65a7.3 7.3 0 001.73-1l2.49 1c.18.12.46.02.6-.22l2-3.46a.5.5 0 00-.12-.64L19.4 13zM12 15.5a3.5 3.5 0 110-7 3.5 3.5 0 010 7z"/></svg>
      <svg class="hero__gear hero__gear--2" viewBox="0 0 24 24" aria-hidden="true"><path d="M19.4 13c.04-.32.06-.66.06-1s-.02-.68-.06-1l2.1-1.65a.5.5 0 00.12-.64l-2-3.46a.5.5 0 00-.6-.22l-2.49 1a7.3 7.3 0 00-1.73-1l-.38-2.65A.5.5 0 0014 1h-4a.5.5 0 00-.5.42l-.38 2.65c-.63.26-1.21.6-1.73 1l-2.49-1a.5.5 0 00-.6.22l-2 3.46a.5.5 0 00.12.64L4.6 11c-.04.32-.06.66-.06 1s.02.68.06 1l-2.1 1.65a.5.5 0 00-.12.64l2 3.46c.14.24.42.34.6.22l2.49-1c.52.4 1.1.74 1.73 1l.38 2.65c.04.24.25.42.5.42h4c.25 0 .46-.18.5-.42l.38-2.65a7.3 7.3 0 001.73-1l2.49 1c.18.12.46.02.6-.22l2-3.46a.5.5 0 00-.12-.64L19.4 13zM12 15.5a3.5 3.5 0 110-7 3.5 3.5 0 010 7z"/></svg>
      <span class="hero__spark hero__spark--1" aria-hidden="true">✦</span>
      <span class="hero__spark hero__spark--2" aria-hidden="true">✦</span>
      <span class="hero__spark hero__spark--3" aria-hidden="true">✦</span>
      <?php if ($hasMaster): ?>
      <img src="/assets/images/<?= e($masterFile) ?>" alt="Мастер МастерФикс">
      <?php endif; ?>
    </div>

    <?php // Стикеры-задачи вокруг мастера: редактируются в админке (блоки главной) ?>
    <?= render_page_blocks($pdo, 'home', 'stickers') ?>
  </div>
</section>

<?php // Жёлтая бегущая строка: две одинаковые ленты для бесшовного цикла ?>
<div class="ticker" aria-hidden="true">
  <div class="ticker__track">
    <?php for ($g = 0; $g < 2; $g++): ?>
    <div class="ticker__group">
      <?php for ($r = 0; $r < 2; $r++): foreach ($tickerItems as $t): ?><span><?= e($t) ?></span><i>✦</i><?php endforeach; endfor; ?>
    </div>
    <?php endfor; ?>
  </div>
</div>

<section class="section popular">
  <div class="wrap">
    <div class="popular__head">
      <h2 class="popular__title">Наши популярные услуги</h2>
      <p class="popular__sub">Решим любую бытовую проблему быстро и аккуратно</p>
    </div>
    <div class="pop-grid">
      <?php foreach ($popular as $c):
        $meta  = $popularMeta[$c['slug']] ?? ['icon' => '', 'desc' => ''];
        $min   = site_category_min_price($c['name']);
        $price = $min ?? ($fallbackPrice[$c['slug']] ?? null);
        $name  = site_chip_label($c['slug']) ?: $c['name'];
        $iconOk = $meta['icon'] && is_file(ROOT_DIR . '/theme/assets/images/icons/' . $meta['icon']);
      ?>
      <a class="pop-card" href="/<?= e($c['slug']) ?>/">
        <span class="pop-card__top">
          <span class="pop-card__ico">
            <?php if ($iconOk): ?><img src="/assets/images/icons/<?= e($meta['icon']) ?>" alt="" loading="lazy">
            <?php else: ?><?= renderServiceIcon($c['slug']) ?><?php endif; ?>
          </span>
          <span class="pop-card__name"><?= e($name) ?></span>
        </span>
        <span class="pop-card__desc"><?= e($meta['desc']) ?></span>
        <span class="pop-card__price"><?= $price ? 'от ' . e(rtrim(rtrim(number_format((float)$price, 2, '.', ''), '0'), '.')) . ' BYN' : 'цена по запросу' ?></span>
      </a>
      <?php endforeach; ?>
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