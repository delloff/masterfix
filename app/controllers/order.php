<?php
// Приём заявки: POST /api/order (fetch из app.js).
// Сейчас: сохраняем в таблицу requests — заявка сразу видна в админке.
// Telegram-уведомление подключим здесь же позже (токен — только на сервере!).
header('Content-Type: application/json; charset=utf-8');

// Антиспам: скрытое поле «website» человек не заполняет
if (!empty($_POST['website'])) {
    echo json_encode(['ok' => true]); // боту делаем вид, что всё приняли
    exit;
}

// CSRF-проверка (токен из meta-тега в шапке)
$token = $_POST['csrf_token'] ?? '';
if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Сессия устарела — обновите страницу (Ctrl+F5) и попробуйте снова']);
    exit;
}

// Телефон: ждём 12 цифр — 375 + 9 цифр номера
$phoneRaw = preg_replace('/\D+/', '', (string)($_POST['phone'] ?? ''));
if (strlen($phoneRaw) !== 12 || !str_starts_with($phoneRaw, '375')) {
    echo json_encode(['ok' => false, 'error' => 'Введите номер полностью: +375 (__) ___-__-__']);
    exit;
}
$phone = '+' . $phoneRaw;

$category = trim((string)($_POST['category'] ?? ''));
$service  = trim((string)($_POST['service'] ?? ''));
$message  = trim((string)($_POST['message'] ?? ''));
$source   = mb_substr(trim((string)($_POST['source'] ?? '')), 0, 255);

// Собираем комментарий: категория + услуга + текст клиента
$parts = [];
if ($category !== '') $parts[] = 'Категория: ' . $category;
if ($service !== '')  $parts[] = 'Услуга: ' . $service;
if ($message !== '')  $parts[] = $message;
$comment = implode("\n", $parts);

db()->prepare("INSERT INTO requests (name, phone, comment, source) VALUES ('', ?, ?, ?)")
    ->execute([$phone, $comment, $source]);

// TODO (этап Telegram): отправить уведомление ботом.
// Токен и chat_id брать из get_site_settings(), НЕ из браузера.

echo json_encode(['ok' => true]);