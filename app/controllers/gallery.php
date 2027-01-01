<?php
// Галерея работ: рубрики + все фото.
$site = get_site_settings();
$gallery_cats   = get_gallery_cats();
$gallery_images = $pdo->query("SELECT * FROM gallery_images ORDER BY `order`, id")->fetchAll();

$page_meta_title = 'Галерея работ — ' . SITE_NAME;
$page_meta_desc  = 'Фото выполненных работ мастера в Минске.';

require_once THEME_DIR . '/templates/header.php';
require_once THEME_DIR . '/templates/gallery.php';
require_once THEME_DIR . '/templates/footer.php';