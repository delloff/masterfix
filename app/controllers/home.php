<?php
// Главная страница MasterFix (по макетам: hero + популярные услуги).
$site = get_site_settings();
$cats = db()->query("SELECT * FROM service_cats WHERE published = 1 ORDER BY `order`, id")->fetchAll();

$page_meta_title = 'Мастер на час в Минске за 45 минут — МастерФикс';
$page_meta_desc  = 'Сантехника, электрика, сборка мебели с гарантией 1 год. Приезд за 45 минут по Минску, оплата после проверки.';

require_once THEME_DIR . '/templates/header.php';
require_once THEME_DIR . '/templates/home.php';
require_once THEME_DIR . '/templates/footer.php';