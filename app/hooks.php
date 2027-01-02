<?php
// Хуки и хелперы сайта MasterFix для ядра lynxcore.

/** Системные слаги: эти адреса обслуживают контроллеры, а не обычные страницы */
function site_system_slugs(): array {
    return ['price', 'gallery'];
}

/** Общие услуги: одна страница, вход из нескольких категорий.
 *  slug услуги => slug'и категорий, где показывать её дополнительно.
 *  Сама услуга живёт в основной категории — адрес у неё один. */
function site_shared_services(): array {
    return [
        'podklyuchenie-stiralnoi-mashiny' => ['uslugi-santehnika'],
    ];
}

/** Услуги категории + общие, с готовым адресом страницы в поле url */
function site_category_services(string $catName, string $catSlug): array {
    $rows = get_services_by_category($catName);
    foreach ($rows as &$r) {
        $r['url'] = '/' . $catSlug . '/' . $r['slug'] . '/';
    }
    unset($r);
    // Подмешиваем общие услуги из других категорий (ссылка на их родной адрес)
    foreach (site_shared_services() as $slug => $extraCats) {
        if (!in_array($catSlug, $extraCats, true)) continue;
        $st = db()->prepare("SELECT * FROM services WHERE slug = ? AND published = 1 LIMIT 1");
        $st->execute([$slug]);
        $s = $st->fetch();
        if (!$s) continue;
        $c = db()->prepare("SELECT slug FROM service_cats WHERE name = ? LIMIT 1");
        $c->execute([$s['category']]);
        $home = $c->fetchColumn();
        if (!$home) continue;
        $s['url'] = '/' . $home . '/' . $s['slug'] . '/';
        $rows[] = $s;
    }
    usort($rows, function ($a, $b) {
        return [$a['order'], $a['id']] <=> [$b['order'], $b['id']];
    });
    return $rows;
}

/** Подпись цены для таблиц: «от 40 р. / шт» или «по запросу» */
function site_price_label(array $s): string {
    $p = (float)($s['price_from'] ?? 0);
    if ($p <= 0) return 'по запросу';
    $num = rtrim(rtrim(number_format($p, 2, '.', ''), '0'), '.');
    return 'от ' . $num . ' р.' . (!empty($s['unit']) ? ' / ' . $s['unit'] : '');
}

/** Стартовый набор стикеров для блока «Стикеры-задачи» (контент сайта, не ядра).
 *  Порядок важен: позиции закладок вокруг мастера задаются по порядку в CSS. */
function site_default_stickers(): array {
    return [
        ['text' => 'Замена розетки', 'category' => 'Электрика',     'color' => 'yellow'],
        ['text' => 'Повесить ТВ',    'category' => 'Мелкий ремонт', 'color' => 'green'],
        ['text' => 'Течет кран',     'category' => 'Сантехника',    'color' => 'cyan'],
        ['text' => 'Замена замка',   'category' => 'Мелкий ремонт', 'color' => 'purple'],
        ['text' => 'Собрать шкаф',   'category' => 'Сборка мебели', 'color' => 'orange'],
        ['text' => 'Навеска полок',  'category' => 'Мелкий ремонт', 'color' => 'pink'],
    ];
}

/** Короткая метка категории для чипсов в форме заказа */
function site_chip_label(string $catSlug): string {
    $map = [
        'uslugi-santehnika' => 'Сантехника',
        'uslugi-elektrika'  => 'Электрика',
        'sborka-mebeli'     => 'Сборка мебели',
        'master-na-chas' => 'Мелкий ремонт',
        'otdelochnye-raboty' => 'Отделка',
    ];
    return $map[$catSlug] ?? '';
}

/** Минимальная цена «от» среди услуг категории (null = цен пока нет) */
function site_category_min_price(string $catName): ?float {
    $st = db()->prepare("SELECT MIN(price_from) FROM services WHERE category = ? AND published = 1 AND price_from > 0");
    $st->execute([$catName]);
    $v = $st->fetchColumn();
    return ($v !== null && $v !== false) ? (float)$v : null;
}