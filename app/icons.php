<?php
// SVG-иконки категорий MasterFix.
// Использование: renderServiceIcon($slug) — 44px (карточки),
//                renderServiceIcon($slug, 20) — мелкие (чипсы, меню).

/** Возвращает готовый HTML иконки категории по её slug */
function renderServiceIcon(string $slug, int $size = 44): string {
    // Внутренности SVG (viewBox у всех общий 0 0 48 48)
    static $icons = [
        // Сантехника: кран с каплей
        'uslugi-santehnika' => '
            <path d="M6 16H14V28H6V16Z" fill="#94A3B8" stroke="#1E293B" stroke-width="2.5" stroke-linejoin="round"/>
            <path d="M14 18H29C33.4183 18 37 21.5817 37 26V28H31V26C31 24.8954 30.1046 24 29 24H14V18Z" fill="#CBD5E1" stroke="#1E293B" stroke-width="2.5" stroke-linejoin="round"/>
            <path d="M22 12V18" stroke="#1E293B" stroke-width="2.5" stroke-linecap="round"/>
            <rect x="16" y="9" width="12" height="3.5" rx="1.75" fill="#F97316" stroke="#1E293B" stroke-width="2"/>
            <path d="M34 32C34 32 30 36.8 30 39.2C30 41.4091 31.7909 43.2 34 43.2C36.2091 43.2 38 41.4091 38 39.2C38 36.8 34 32 34 32Z" fill="#38BDF8" stroke="#1E293B" stroke-width="2.2" stroke-linejoin="round"/>',
        // Электрика: молния
        'uslugi-elektrika' => '
            <path d="M27 6L12 26H24L21 42L36 22H24L27 6Z" fill="#FACC15" stroke="#1E293B" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>',
        // Сборка мебели: шкаф и шуруповерт
        'sborka-mebeli' => '
            <rect x="7" y="8" width="20" height="32" rx="2" fill="#D97706" stroke="#1E293B" stroke-width="2.5" stroke-linejoin="round"/>
            <line x1="17" y1="8" x2="17" y2="32" stroke="#1E293B" stroke-width="2.2"/>
            <line x1="7" y1="32" x2="27" y2="32" stroke="#1E293B" stroke-width="2.2"/>
            <circle cx="14" cy="21" r="1.2" fill="#1E293B"/>
            <circle cx="20" cy="21" r="1.2" fill="#1E293B"/>
            <path d="M25 22H38C39.6569 22 41 23.3431 41 25C41 26.6569 39.6569 28 38 28H25V22Z" fill="#FACC15" stroke="#1E293B" stroke-width="2.3" stroke-linejoin="round"/>
            <path d="M21 23.5H25V26.5H21V23.5Z" fill="#94A3B8" stroke="#1E293B" stroke-width="2"/>
            <path d="M31 28L29 38H35L36.5 28H31Z" fill="#FACC15" stroke="#1E293B" stroke-width="2.3" stroke-linejoin="round"/>
            <rect x="28" y="38" width="8" height="3.5" rx="1" fill="#475569" stroke="#1E293B" stroke-width="2"/>',
        // Мелкий ремонт: гаечный ключ и молоток
        'master-na-chas' => '
            <path d="M18.5 19.5L34.5 35.5C35.8807 36.8807 35.8807 39.1193 34.5 40.5C33.1193 41.8807 30.8807 41.8807 29.5 40.5L13.5 24.5C10.5 25.2 7.3 24.3 5.2 22.1C3.1 20 2.3 16.9 3 14L7.5 18.5L11.5 17.5L12.5 13.5L8 9C10.9 8.3 14 9.1 16.1 11.2C18.3 13.3 19.2 16.5 18.5 19.5Z" fill="#CBD5E1" stroke="#1E293B" stroke-width="2.3" stroke-linejoin="round"/>
            <path d="M26 22L11 37C9.89543 38.1046 9.89543 39.8954 11 41C12.1046 42.1046 13.8954 42.1046 15 41L30 26L26 22Z" fill="#F97316" stroke="#1E293B" stroke-width="2.3" stroke-linejoin="round"/>
            <path d="M24 14L33 5L38 10L35 13L41 19L37 23L31 17L28 20L24 14Z" fill="#94A3B8" stroke="#1E293B" stroke-width="2.3" stroke-linejoin="round"/>',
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