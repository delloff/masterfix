<?php
// Цены: таблицы «от» по всем категориям (с общими услугами).
$site = get_site_settings();
$cats = $pdo->query("SELECT * FROM service_cats WHERE published = 1 ORDER BY `order`, id")->fetchAll();
$groups = [];
foreach ($cats as $c) {
    $groups[] = ['cat' => $c, 'services' => site_category_services($c['name'], $c['slug'])];
}

$page_meta_title = 'Цены на услуги мастера на час в Минске — ' . SITE_NAME;
$page_meta_desc  = 'Стоимость работ: электрика, сантехника, ремонт, сборка мебели, отделка.';

require_once THEME_DIR . '/templates/header.php';
require_once THEME_DIR . '/templates/prices.php';
require_once THEME_DIR . '/templates/footer.php';