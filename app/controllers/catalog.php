<?php
// Каталог: список категорий-хабов.
$site = get_site_settings();
$cats = $pdo->query("SELECT * FROM service_cats WHERE published = 1 ORDER BY `order`, id")->fetchAll();

$page_meta_title = 'Услуги мастера на час в Минске — ' . SITE_NAME;
$page_meta_desc  = 'Электрика, сантехника, мелкий ремонт, сборка мебели, отделочные работы.';

require_once THEME_DIR . '/templates/header.php';
require_once THEME_DIR . '/templates/catalog.php';
require_once THEME_DIR . '/templates/footer.php';