<?php
// ===== ОБРАЗЕЦ КОНФИГА masterfix =====
// Скопируй этот файл в config.php и заполни своими данными.
// config.php в git не попадает (там пароли).

// ===== Подключение к БД (Laragon: root без пароля) =====
define('DB_HOST', 'localhost');
define('DB_NAME', 'masterfix');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ===== Пути =====
define('ROOT_DIR', __DIR__);
define('THEME_DIR', __DIR__ . '/theme');
define('ASSETS_URL', '/assets');
define('UPLOADS_DIR', ROOT_DIR . '/uploads');
define('UPLOADS_URL', '/uploads');

// ===== Сессия (нужна для админки) =====
session_start();

// ===== lynxcore =====
define('CORE_VERSION', require __DIR__ . '/core/version.php');
define('SITE_NAME', 'MasterFix');
define('SITE_DOMAIN', 'masterfix.by');