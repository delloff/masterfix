<?php
// Главная страница MasterFix.
$site     = get_site_settings();
$menu     = get_menu_pages();
$services = get_home_services();
$reviews  = get_home_reviews();

$page_meta_title = 'Мастер на час в Минске — ' . SITE_NAME;
$page_meta_desc  = 'Мелкий бытовой ремонт, сантехника, электрика, сборка мебели. Минск.';

require_once THEME_DIR . '/templates/header.php';
require_once THEME_DIR . '/templates/home.php';
require_once THEME_DIR . '/templates/footer.php';