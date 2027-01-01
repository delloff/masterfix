<?php
// SVG-иконки категорий MasterFix (обновлённый набор).
// Использование: renderServiceIcon($slug) — 44px (карточки),
//                renderServiceIcon($slug, 20) — мелкие (чипсы, меню).

/** Возвращает готовый HTML иконки категории по её slug */
function renderServiceIcon(string $slug, int $size = 44): string {
    // Внутренности SVG (viewBox у всех общий 0 0 48 48)
    static $icons = [
        // Сантехника: кран с каплей
        'uslugi-santehnika' => '
            <rect x="6" y="15" width="4" height="12" rx="1.5" fill="#90A4AE" stroke="#263238" stroke-width="1.6"/>
            <path d="M10 18H27C31.4183 18 35 21.5817 35 26V27.5H29.5V26C29.5 24.6193 28.3807 23.5 27 23.5H10V18Z" fill="#CFD8DC" stroke="#263238" stroke-width="1.6" stroke-linejoin="round"/>
            <rect x="19" y="13" width="3.5" height="5" fill="#B0BEC5" stroke="#263238" stroke-width="1.6"/>
            <rect x="14.5" y="10" width="12.5" height="3.2" rx="1.6" fill="#C96A6A" stroke="#263238" stroke-width="1.6"/>
            <path d="M32.25 31.5C32.25 31.5 29 35.6 29 37.75C29 39.5449 30.4551 41 32.25 41C34.0449 41 35.5 39.5449 35.5 37.75C35.5 35.6 32.25 31.5 32.25 31.5Z" fill="#64B5F6" stroke="#263238" stroke-width="1.6" stroke-linejoin="round"/>',
        // Электрика: молния
        'uslugi-elektrika' => '
            <path d="M26.5 7L13 25.5H23.5L21 41L35 22.5H24.5L26.5 7Z" fill="#FFD54F" stroke="#263238" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>',
        // Сборка мебели: шкаф и шуруповерт
        'sborka-mebeli' => '
            <rect x="8" y="8" width="18" height="31" rx="1.5" fill="#E6C39C" stroke="#263238" stroke-width="1.6" stroke-linejoin="round"/>
            <line x1="17" y1="8" x2="17" y2="29" stroke="#263238" stroke-width="1.5"/>
            <line x1="8" y1="29" x2="26" y2="29" stroke="#263238" stroke-width="1.5"/>
            <line x1="8" y1="34" x2="26" y2="34" stroke="#263238" stroke-width="1.5"/>
            <circle cx="14.5" cy="19" r="1" fill="#263238"/>
            <circle cx="19.5" cy="19" r="1" fill="#263238"/>
            <line x1="15.5" y1="31.5" x2="18.5" y2="31.5" stroke="#263238" stroke-width="1.5" stroke-linecap="round"/>
            <line x1="15.5" y1="36.5" x2="18.5" y2="36.5" stroke="#263238" stroke-width="1.5" stroke-linecap="round"/>
            <rect x="22" y="21.5" width="4" height="3.5" rx="0.8" fill="#78909C" stroke="#263238" stroke-width="1.5"/>
            <path d="M26 20H37C38.6569 20 40 21.3431 40 23C40 24.6569 38.6569 26 37 26H26V20Z" fill="#FFD54F" stroke="#263238" stroke-width="1.6" stroke-linejoin="round"/>
            <path d="M31.5 26L30 35.5H35L36.5 26H31.5Z" fill="#FFD54F" stroke="#263238" stroke-width="1.6" stroke-linejoin="round"/>
            <rect x="29" y="35.5" width="7" height="3.5" rx="1" fill="#607D8B" stroke="#263238" stroke-width="1.6"/>',
        // Мелкий ремонт: гаечный ключ и молоток
        'master-na-chas' => '
            <path d="M18.2 19.5L35.5 36.8C36.6 37.9 36.6 39.7 35.5 40.8C34.4 41.9 32.6 41.9 31.5 40.8L14.2 23.5C11.4 24.2 8.3 23.4 6.2 21.3C4.1 19.2 3.3 16.2 4 13.5L8.2 17.7L11.8 16.8L12.7 13.2L8.5 9C11.2 8.3 14.2 9.1 16.3 11.2C18.4 13.3 19.2 16.5 18.2 19.5Z" fill="#CFD8DC" stroke="#263238" stroke-width="1.6" stroke-linejoin="round"/>
            <path d="M26.5 21.5L11.5 36.5C10.4 37.6 10.4 39.4 11.5 40.5C12.6 41.6 14.4 41.6 15.5 40.5L30.5 25.5L26.5 21.5Z" fill="#F28B50" stroke="#263238" stroke-width="1.6" stroke-linejoin="round"/>
            <path d="M24.5 14.5L32.5 6.5L37 11L34.5 13.5L40 19L36.5 22.5L31 17L28.5 19.5L24.5 14.5Z" fill="#90A4AE" stroke="#263238" stroke-width="1.6" stroke-linejoin="round"/>',
    ];

    if (isset($icons[$slug])) {
        $size = (int)$size;
        return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">' . $icons[$slug] . '</svg>';
    }

    // Фолбэк для категорий без SVG (пока — отделочные работы): эмодзи из карты
    $emoji = ['otdelochnye-raboty' => '🧱'];
    $ch = $emoji[$slug] ?? '🔧';
    $fs = (int)round($size * 0.8);
    return '<span class="svc-emoji" style="font-size:' . $fs . 'px;line-height:1">' . $ch . '</span>';
}