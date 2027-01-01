<?php
// SVG-иконки категорий MasterFix (финальный набор по макету).
// Использование: renderServiceIcon($slug) — карточки,
//                renderServiceIcon($slug, 20) — чипсы, дропдаун, меню.

/** Возвращает готовый HTML иконки категории по её slug */
function renderServiceIcon(?string $slug = null, int $size = 44): string {
    $slug = (string)($slug ?? ''); // защита: пустой slug не роняет страницу
    // Внутренности SVG (viewBox у всех общий 0 0 48 48)
    static $icons = [
        // Сантехника: левый фланец в виде трапеции, расширяющейся влево
        'uslugi-santehnika' => '
            <path d="M13 19.5H16.2C17.5 17.5 19.2 16.6 21.5 16.6C23.8 16.6 25.5 17.5 26.8 19.5H28.5C33.8 19.5 38 23.7 38 29V30.5H32.2V29C32.2 26.9 30.6 25.3 28.5 25.3H26.8C25.5 27.3 23.8 28.2 21.5 28.2C19.2 28.2 17.5 27.3 16.2 25.3H13V19.5Z" fill="#DCE8F2" stroke="#3B4D5E" stroke-width="1.35" stroke-linejoin="round"/>
            <path d="M7.5 16C7.5 15.2 8.2 14.6 9 14.8L11.6 15.4C12.5 15.6 13.1 16.3 13.1 17.2V27.6C13.1 28.5 12.5 29.2 11.6 29.4L9 30C8.2 30.2 7.5 29.6 7.5 28.8V16Z" fill="#95A9BE" stroke="#3B4D5E" stroke-width="1.35" stroke-linejoin="round"/>
            <rect x="30.6" y="29.8" width="9" height="3.3" rx="1.65" fill="#B2C5D8" stroke="#3B4D5E" stroke-width="1.35"/>
            <path d="M19.2 16.6L19.8 12.6H23.2L23.8 16.6H19.2Z" fill="#7D9EC2" stroke="#3B4D5E" stroke-width="1.35" stroke-linejoin="round"/>
            <path d="M15.2 8.2C17.2 8.2 19 9.4 21.5 9.4C24 9.4 25.8 8.2 27.8 8.2C29.3 8.2 30.3 9.2 30.3 10.5C30.3 11.8 29.3 12.8 27.8 12.8C25.8 12.8 24 11.6 21.5 11.6C19 11.6 17.2 12.8 15.2 12.8C13.7 12.8 12.7 11.8 12.7 10.5C12.7 9.2 13.7 8.2 15.2 8.2Z" fill="#D67272" stroke="#3B4D5E" stroke-width="1.35" stroke-linejoin="round"/>
            <circle cx="21.5" cy="10.5" r="2.2" fill="#D67272" stroke="#3B4D5E" stroke-width="1.35"/>
            <path d="M35.1 34.8C35.1 34.8 31.9 38.7 31.9 40.9C31.9 42.7 33.3 44.1 35.1 44.1C36.9 44.1 38.3 42.7 38.3 40.9C38.3 38.7 35.1 34.8 35.1 34.8Z" fill="#68B7F7" stroke="#3B4D5E" stroke-width="1.35" stroke-linejoin="round"/>',


        // Электрика: вытянутая молния средней ширины
        'uslugi-elektrika' => '
            <path d="M27.2 6.5L14 27.3H23.9L20.8 41.5L34 20.7H24.1L27.2 6.5Z" fill="#FFCA28" stroke="#3B4D5E" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round"/>',




        // Сборка мебели: шкаф с компактными ножками + детализированный шуруповерт
        'sborka-mebeli' => '
            <rect x="7.5" y="8" width="17.5" height="29.5" rx="1.5" fill="#E6C39C" stroke="#3B4D5E" stroke-width="1.35" stroke-linejoin="round"/>
            <path d="M10 37.5H12.5V39.2C12.5 39.6 12.2 39.9 11.8 39.9H10.7C10.3 39.9 10 39.6 10 39.2V37.5Z" fill="#B5895A" stroke="#3B4D5E" stroke-width="1.35" stroke-linejoin="round"/>
            <path d="M20 37.5H22.5V39.2C22.5 39.6 22.2 39.9 21.8 39.9H20.7C20.3 39.9 20 39.6 20 39.2V37.5Z" fill="#B5895A" stroke="#3B4D5E" stroke-width="1.35" stroke-linejoin="round"/>
            <line x1="16.25" y1="8" x2="16.25" y2="27.5" stroke="#3B4D5E" stroke-width="1.35"/>
            <line x1="7.5" y1="27.5" x2="25" y2="27.5" stroke="#3B4D5E" stroke-width="1.35"/>
            <line x1="7.5" y1="32.5" x2="25" y2="32.5" stroke="#3B4D5E" stroke-width="1.35"/>
            <circle cx="13.8" cy="18.5" r="1" fill="#3B4D5E"/>
            <circle cx="18.7" cy="18.5" r="1" fill="#3B4D5E"/>
            <line x1="14.8" y1="30" x2="17.7" y2="30" stroke="#3B4D5E" stroke-width="1.35" stroke-linecap="round"/>
            <line x1="14.8" y1="35" x2="17.7" y2="35" stroke="#3B4D5E" stroke-width="1.35" stroke-linecap="round"/>
            <!-- Бита и двухступенчатый патрон -->
            <line x1="18.5" y1="23.2" x2="21.5" y2="23.2" stroke="#3B4D5E" stroke-width="1.5" stroke-linecap="round"/>
            <path d="M21.5 21.6L23.5 21.2V25.2L21.5 24.8V21.6Z" fill="#95A9BE" stroke="#3B4D5E" stroke-width="1.35" stroke-linejoin="round"/>
            <rect x="23.5" y="20.7" width="3" height="5" rx="0.6" fill="#7D9EC2" stroke="#3B4D5E" stroke-width="1.35"/>
            <!-- Курок -->
            <path d="M29 26.2H31.5V28.5C30.2 28.5 29.2 27.6 29 26.2Z" fill="#F27D42" stroke="#3B4D5E" stroke-width="1.2" stroke-linejoin="round"/>
            <!-- Эргономичная рукоятка и аккумулятор -->
            <path d="M31.5 26.2H36.2L34.8 36H30L31.5 26.2Z" fill="#FFCA28" stroke="#3B4D5E" stroke-width="1.35" stroke-linejoin="round"/>
            <rect x="28.8" y="36" width="7.4" height="3.8" rx="1.2" fill="#78909C" stroke="#3B4D5E" stroke-width="1.35"/>
            <!-- Моторный блок шуруповерта -->
            <path d="M26.5 19.8H37.2C39.1 19.8 40.6 21.3 40.6 23.2C40.6 25.1 39.1 26.6 37.2 26.6H26.5V19.8Z" fill="#FFCA28" stroke="#3B4D5E" stroke-width="1.35" stroke-linejoin="round"/>
            <!-- Декоративная накладка/вентиляция на корпусе -->
            <line x1="34.5" y1="22" x2="37.2" y2="22" stroke="#3B4D5E" stroke-width="1.2" stroke-linecap="round"/>
            <line x1="34.5" y1="24.4" x2="37.2" y2="24.4" stroke="#3B4D5E" stroke-width="1.2" stroke-linecap="round"/>',


        // Мелкий ремонт: мощная цельная головка молотка + ручка длиннее на 1px
        'master-na-chas' => '
            <!-- Гаечный ключ (снизу) -->
            <path d="M19.5 21L35.5 37C36.8 38.3 36.8 40.4 35.5 41.7C34.2 43 32.1 43 30.8 41.7L14.8 25.7C11.9 26.6 8.6 25.8 6.3 23.5C4 21.2 3.2 17.9 4.1 15L8.8 19.7L13.1 18.6L14.2 14.3L9.5 9.6C12.4 8.7 15.7 9 18 11.3C20.3 13.6 21.1 17.3 19.5 21Z" fill="#CBD7E3" stroke="#3B4D5E" stroke-width="1.35" stroke-linejoin="round"/>
            <circle cx="33.1" cy="39.3" r="1.4" fill="#95A9BE" stroke="#3B4D5E" stroke-width="1.2"/>

            <!-- Молоток (сверху, поворот ровно 45°) -->
            <g transform="rotate(45 24 24)">
              <rect x="21.5" y="13.5" width="5" height="10.5" fill="#CBD7E3" stroke="#3B4D5E" stroke-width="1.35" stroke-linejoin="round"/>
              <path d="M21.2 23.5H26.8L27.4 46C27.4 47.8 25.9 49.2 24 49.2C22.1 49.2 20.6 47.8 20.6 46L21.2 23.5Z" fill="#F27D42" stroke="#3B4D5E" stroke-width="1.35" stroke-linejoin="round"/>
              <path d="M12.2 12.2C15.5 7.6 22.5 6.4 29.8 7.6C30.4 7.7 31 7.4 31.4 7.2H33.6C34.4 7.2 35 7.8 35 8.6V13.4C35 14.2 34.4 14.8 33.6 14.8H31.4C30.8 14.8 30.2 14.3 29.6 13.9H26.6V15.2H21.4V12.6C18.6 11.6 15.6 12.1 13.2 13.8C12.5 14.3 11.7 12.9 12.2 12.2Z" fill="#8FA3B8" stroke="#3B4D5E" stroke-width="1.35" stroke-linejoin="round"/>
            </g>',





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