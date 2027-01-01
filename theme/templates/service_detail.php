<?php
// Конечная SEO-страница услуги в стиле макета:
// hero + таблица стоимости + контент + этапы + FAQ (Schema.org) + перелинковка.
$h1 = $service['title'] . ' в Минске';
$priceLabel = site_price_label($service);
$hasPrice = (float)($service['price_from'] ?? 0) > 0;

// Предвыбор в модалке заказа
$order_category = $category ? site_chip_label($category['slug']) : '';
$order_service  = $service['title'];

// Соседние услуги раздела (перелинковка)
$related = [];
if ($category) {
    foreach (site_category_services($category['name'], $category['slug']) as $s) {
        if ($s['slug'] !== $service['slug']) $related[] = $s;
    }
    $related = array_slice($related, 0, 6);
}

// FAQ: типовые вопросы с подстановкой услуги и цены (позже можно вынести в админку)
$faq = [
    ['q' => 'Сколько стоит «' . $service['title'] . '»?',
     'a' => $hasPrice
        ? 'Стоимость — ' . $priceLabel . '. Точную цену мастер называет до начала работ, после осмотра — без скрытых доплат.'
        : 'Цену мастер назовёт по телефону или после осмотра. Выезд и осмотр при заказе работ — бесплатно.'],
    ['q' => 'Как быстро приедет мастер?',
     'a' => 'Обычно в течение 45 минут по Минску. Оставьте заявку — перезвоним за 2 минуты и согласуем время.'],
    ['q' => 'Какая гарантия на работы?',
     'a' => 'Гарантия — 1 год. Если что-то пойдёт не так, приедем и исправим бесплатно.'],
    ['q' => 'Как оплатить?',
     'a' => 'Оплата после проверки работы: наличные, карта или безналичный расчёт. Материалы и расходники — отдельно, по чекам.'],
];

// Микроразметка: хлебные крошки + FAQ
$bcItems = [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Главная', 'item' => 'https://' . SITE_DOMAIN . '/'],
    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Услуги', 'item' => 'https://' . SITE_DOMAIN . '/uslugi/'],
];
if ($category) $bcItems[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $category['name'], 'item' => 'https://' . SITE_DOMAIN . '/' . $category['slug'] . '/'];
$bcItems[] = ['@type' => 'ListItem', 'position' => count($bcItems) + 1, 'name' => $service['title']];
$bcLd = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $bcItems];
$faqLd = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(function ($f) {
    return ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]];
}, $faq)];
?>
<div class="wrap">
  <nav class="breadcrumbs" aria-label="Хлебные крошки">
    <a href="/">Главная</a><span><a href="/uslugi/">Услуги</a></span>
    <?php if ($category): ?><span><a href="/<?= e($category['slug']) ?>/"><?= e($category['name']) ?></a></span><?php endif; ?>
    <span><?= e($service['title']) ?></span>
  </nav>
</div>

<section class="hero hero--compact">
  <div class="wrap hero__inner">
    <div class="hero__content">
      <h1 class="hero__title"><?= e($h1) ?></h1>
      <?php if ($hasPrice): ?><p class="hero__price">Цена: <?= e($priceLabel) ?></p><?php endif; ?>
      <?php if (!empty($service['short'])): ?><p class="hero__sub"><?= e($service['short']) ?></p><?php endif; ?>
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
    <h2 class="section__title" style="margin-bottom:16px">Стоимость работ</h2>
    <div class="panel">
      <table class="price-table">
        <thead><tr><th>Вид работ</th><th>Цена</th></tr></thead>
        <tbody>
          <tr><td><?= e($service['title']) ?></td><td><?= e($priceLabel) ?></td></tr>
        </tbody>
      </table>
      <div class="price-note">Точную стоимость мастер называет до начала работ. Материалы — отдельно, по чекам.</div>
    </div>

    <?php if (!empty($service['content'])): ?>
    <div class="content"><?= $service['content'] ?></div>
    <?php endif; ?>
  </div>
</section>

<section class="section section--soft">
  <div class="wrap">
    <h2 class="section__title" style="margin-bottom:16px">Как проходит работа</h2>
    <ol class="steps">
      <li class="steps__item"><b>Заявка</b><span>Оставьте номер — перезвоним за 2 минуты</span></li>
      <li class="steps__item"><b>Согласование</b><span>Назовём точную цену и время приезда</span></li>
      <li class="steps__item"><b>Выезд</b><span>Мастер приедет за 45 минут с инструментом</span></li>
      <li class="steps__item"><b>Работа</b><span>Проверяете результат — оплачиваете после</span></li>
    </ol>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <h2 class="section__title" style="margin-bottom:16px">Вопрос / ответ</h2>
    <div class="faq">
      <?php foreach ($faq as $f): ?>
      <details class="faq__item">
        <summary><?= e($f['q']) ?></summary>
        <div class="faq__answer"><?= e($f['a']) ?></div>
      </details>
      <?php endforeach; ?>
    </div>

    <?php if ($related): ?>
    <h2 class="section__title" style="margin:28px 0 16px">Другие услуги раздела</h2>
    <div class="related">
      <?php foreach ($related as $r): ?>
      <a href="<?= e($r['url']) ?>"><?= e($r['title']) ?><span><?= e(site_price_label($r)) ?></span></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="cta-banner">
      <div>
        <div class="cta-banner__title">Нужен мастер сегодня?</div>
        <div class="cta-banner__sub">Перезвоним за 2 минуты и назовём точную цену</div>
      </div>
      <button class="btn btn--accent" type="button" data-modal-open data-category="<?= e($order_category) ?>">Вызвать мастера →</button>
    </div>
  </div>
</section>

<script type="application/ld+json"><?= json_encode($bcLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<script type="application/ld+json"><?= json_encode($faqLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>