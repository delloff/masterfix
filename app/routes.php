<?php
// Маршруты сайта MasterFix: URL → контроллер.
if (!function_exists('lynx_get')) {
    return; // контекст админки: маршруты не нужны
}

lynx_get('/',         __DIR__ . '/controllers/home.php');
lynx_get('/uslugi',   __DIR__ . '/controllers/catalog.php');
lynx_get('/price',    __DIR__ . '/controllers/prices.php');
lynx_get('/galereya', __DIR__ . '/controllers/gallery.php');