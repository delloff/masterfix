<?php
// Шапка MasterFix: мобильная по Вложению 1, десктопная по Вложению 2.
$site = $site ?? get_site_settings();

// Телефон: из настроек, с запасным вариантом-заглушкой
$phoneHref = !empty($site['phone']) ? $site['phone'] : '+375291234567';
$phoneText = !empty($site['phone_display']) ? $site['phone_display'] : '+375 (29) 123-45-67';

// Ссылки мессенджеров (пока по номеру телефона; юзернейм подставим позже)
$viberHref = 'viber://chat?number=' . urlencode($phoneHref);
$tgHref    = 'https://t.me/' . $phoneHref;

// Категории для дропдауна и мобильного каталога
$navCats = db()->query("SELECT * FROM service_cats WHERE published = 1 ORDER BY `order`, id")->fetchAll();

// Пункты меню из админки: обычные страницы с тумблером «В меню» (порядок = menu_order).
// Системные (Услуги, Цены, Галерея) в шапке всегда — тумблеров у них нет.
$sysSlugs = get_system_slugs();
$ph = implode(',', array_fill(0, count($sysSlugs), '?'));
$menuSt = db()->prepare("SELECT title, slug FROM pages WHERE published = 1 AND show_in_menu = 1 AND slug NOT IN ($ph) ORDER BY menu_order, id");
$menuSt->execute($sysSlugs);
$menuPages = $menuSt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($page_meta_title ?? SITE_NAME) ?></title>
<meta name="description" content="<?= e($page_meta_desc ?? '') ?>">
<meta name="csrf" content="<?= e(csrf_token()) ?>">
<meta name="theme-color" content="#FFFFFF">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<header class="header">
  <div class="wrap header__inner">

    <!-- Логотип -->
    <a class="logo" href="/">
      <svg class="logo__mark" viewBox="0 0 24 24" aria-hidden="true">
        <path fill="#F97316" d="M21.4 13.5l-2.1-.4c-.1-.5-.3-1-.5-1.4l1.2-1.7c.2-.3.2-.7-.1-1l-1.9-1.9c-.3-.3-.7-.3-1-.1l-1.7 1.2c-.4-.2-.9-.4-1.4-.5l-.4-2.1c-.1-.4-.4-.6-.8-.6h-2.6c-.4 0-.7.2-.8.6l-.4 2.1c-.5.1-1 .3-1.4.5L5.8 6.5c-.3-.2-.7-.2-1 .1L2.9 8.5c-.3.3-.3.7-.1 1l1.2 1.7c-.2.4-.4.9-.5 1.4l-2.1.4c-.4.1-.6.4-.6.8v2.6c0 .4.2.7.6.8l2.1.4c.1.5.3 1 .5 1.4l-1.2 1.7c-.2.3-.2.7.1 1l1.9 1.9c.3.3.7.3 1 .1l1.7-1.2c.4.2.9.4 1.4.5l.4 2.1c.1.4.4.6.8.6h2.6c.4 0 .7-.2.8-.6l.4-2.1c.5-.1 1-.3 1.4-.5l1.7 1.2c.3.2.7.2 1-.1l1.9-1.9c.3-.3.3-.7.1-1l-1.2-1.7c.2-.4.4-.9.5-1.4l2.1-.4c.4-.1.6-.4.6-.8v-2.6c0-.4-.2-.7-.6-.8z"/>
        <circle cx="12" cy="12" r="2.4" fill="#fff"/>
      </svg>
      <span>
        <span class="logo__name">МастерФикс</span>
        <span class="logo__city">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 00-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 00-7-7zm0 9.5A2.5 2.5 0 1112 6a2.5 2.5 0 010 5.5z"/></svg>
          Минск
        </span>
      </span>
    </a>

    <!-- Десктопное меню -->
    <nav class="nav" aria-label="Основное меню">
      <div class="nav__item">
        <a class="nav__toggle" href="/uslugi/">Услуги
          <svg class="nav__caret" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg>
        </a>
        <div class="nav__drop">
          <?php foreach ($navCats as $c): ?>
          <a href="/<?= e($c['slug']) ?>/"><?= renderServiceIcon($c['slug'], 20) ?><?= e($c['name']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <a href="/price/">Цены</a>
      <a href="/gallery/">Галерея</a>
      <?php foreach ($menuPages as $mp): ?>
      <a href="/<?= e($mp['slug']) ?>/"><?= e($mp['title']) ?></a>
      <?php endforeach; ?>
    </nav>

    <!-- Десктопные действия -->
    <div class="header__actions">
      <a class="icon-btn icon-btn--viber" href="<?= e($viberHref) ?>" aria-label="Viber">
        <svg viewBox="0 0 24 24"><path fill="#fff" d="M12 2C6.5 2 2 6 2 11c0 2.9 1.5 5.4 3.9 7.1V22l3.7-2c.8.2 1.6.3 2.4.3 5.5 0 10-4 10-9s-4.5-9-10-9z"/><g transform="translate(6.2 5.4) scale(.55)"><path fill="#7360F2" d="M6.6 10.8c1.5 3 3.6 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/></g></svg>
      </a>
      <a class="icon-btn icon-btn--tg" href="<?= e($tgHref) ?>" target="_blank" rel="noopener" aria-label="Telegram">
        <svg viewBox="0 0 24 24"><path fill="#fff" d="M21.9 4.6L18.9 19c-.2 1-.8 1.2-1.6.8l-4.5-3.3-2.2 2.1c-.2.2-.4.4-.9.4l.3-4.6L18.5 6c.4-.3-.1-.5-.6-.2L7.6 12.3l-4.4-1.4c-1-.3-1-1 .2-1.4L20.6 3c.8-.3 1.5.2 1.3 1.6z"/></svg>
      </a>
      <a class="header__phone" href="tel:<?= e($phoneHref) ?>"><?= e($phoneText) ?></a>
      <button class="btn btn--ghost" type="button" data-modal-open>Заказать звонок</button>
    </div>

    <!-- Мобильная пилюля с телефоном -->
    <a class="header__pill" href="tel:<?= e($phoneHref) ?>">
      <svg viewBox="0 0 24 24"><path d="M6.6 10.8c1.5 3 3.6 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/></svg>
      <?= e($phoneText) ?>
    </a>

    <!-- Бургер: меню-каталог -->
    <button class="burger" type="button" data-drawer-open aria-label="Открыть меню">
      <span></span><span></span><span></span>
    </button>

  </div>
</header>

<!-- Мобильное выезжающее меню-каталог -->
<div class="drawer" id="drawer" hidden>
  <div class="drawer__overlay" data-drawer-close></div>
  <div class="drawer__panel" role="dialog" aria-modal="true" aria-label="Меню">
    <div class="drawer__head">
      <span class="drawer__title">Меню</span>
      <button class="drawer__close" type="button" data-drawer-close aria-label="Закрыть">×</button>
    </div>
    <nav class="drawer__nav">
      <a class="drawer__link" href="/uslugi/">Все услуги</a>
      <?php foreach ($navCats as $c): ?>
      <details class="drawer__group">
        <summary><?= renderServiceIcon($c['slug'], 20) ?><?= e($c['name']) ?></summary>
        <div class="drawer__sub">
          <?php foreach (site_category_services($c['name'], $c['slug']) as $s): ?>
          <a href="<?= e($s['url']) ?>"><?= e($s['title']) ?></a>
          <?php endforeach; ?>
        </div>
      </details>
      <?php endforeach; ?>
      <a class="drawer__link" href="/price/">Цены</a>
      <a class="drawer__link" href="/gallery/">Галерея</a>
      <?php foreach ($menuPages as $mp): ?>
      <a class="drawer__link" href="/<?= e($mp['slug']) ?>/"><?= e($mp['title']) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="drawer__foot">
      <button class="btn btn--accent btn--block" type="button" data-modal-open>Вызвать мастера →</button>
      <div class="drawer__messengers">
        <a class="btn btn--viber" href="<?= e($viberHref) ?>">Viber</a>
        <a class="btn btn--tg" href="<?= e($tgHref) ?>" target="_blank" rel="noopener">Telegram</a>
      </div>
    </div>
  </div>
</div>

<main>