<?php
// Шапка сайта. Временный каркас — дизайн обсудим отдельно.
$site = $site ?? get_site_settings();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_meta_title ?? SITE_NAME) ?></title>
<meta name="description" content="<?= e($page_meta_desc ?? '') ?>">
</head>
<body>
<header class="site-header">
  <a class="logo" href="/"><?= e(SITE_NAME) ?></a>
  <nav class="main-nav">
    <a href="/uslugi/">Услуги</a>
    <a href="/price/">Цены</a>
    <a href="/galereya/">Галерея</a>
    <a href="/info/">Инфо</a>
    <a href="/contacts/">Контакты</a>
    <a href="/o-nas/">О нас</a>
  </nav>
  <?php if (!empty($site['phone'])): ?>
  <a class="phone" href="tel:<?= e($site['phone']) ?>"><?= e($site['phone_display'] ?: $site['phone']) ?></a>
  <?php endif; ?>
</header>
<main>