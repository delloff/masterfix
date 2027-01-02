<?php
// Блок «Стикеры-задачи» v2: пастельные закладки с линейной иконкой вокруг мастера.
// Иконка подбирается по ключевому слову в тексте задачи.
$items = $data['items'] ?? [];
if (!$items) return;

// Ключевое слово в тексте => SVG-иконка (порядок важен: первое совпадение выигрывает)
$icons = [
    'розет'  => '<path d="M9 3v5M15 3v5M7 8h10v3a5 5 0 01-10 0V8zM12 16v5"/>',
    'тв'     => '<rect x="3" y="5" width="18" height="12" rx="2"/><path d="M9 21h6"/>',
    'телев'  => '<rect x="3" y="5" width="18" height="12" rx="2"/><path d="M9 21h6"/>',
    'кран'   => '<path d="M12 3s6 6.6 6 11a6 6 0 01-12 0c0-4.4 6-11 6-11z"/>',
    'течет'  => '<path d="M12 3s6 6.6 6 11a6 6 0 01-12 0c0-4.4 6-11 6-11z"/>',
    'течёт'  => '<path d="M12 3s6 6.6 6 11a6 6 0 01-12 0c0-4.4 6-11 6-11z"/>',
    'замк'   => '<circle cx="7.5" cy="12" r="3.5"/><path d="M11 12h10M18 12v3M21 12v2"/>',
    'шкаф'   => '<path d="M20.3 6.7a5 5 0 01-6.6 6.6L7 20a2.1 2.1 0 01-3-3l6.7-6.7a5 5 0 016.6-6.6L14 7l3 3 3.3-3.3z"/>',
    'мебел'  => '<path d="M20.3 6.7a5 5 0 01-6.6 6.6L7 20a2.1 2.1 0 01-3-3l6.7-6.7a5 5 0 016.6-6.6L14 7l3 3 3.3-3.3z"/>',
    'полок'  => '<path d="M5 4h14M5 12h14M5 20h14M8 4v16M16 4v16"/>',
    'полк'   => '<path d="M5 4h14M5 12h14M5 20h14M8 4v16M16 4v16"/>',
    'карниз' => '<path d="M5 4h14M5 12h14M5 20h14M8 4v16M16 4v16"/>',
];
$wrench = '<path d="M20.3 6.7a5 5 0 01-6.6 6.6L7 20a2.1 2.1 0 01-3-3l6.7-6.7a5 5 0 016.6-6.6L14 7l3 3 3.3-3.3z"/>';
?>
<div class="hero-stickers" aria-label="Быстрый выбор частой задачи">
  <?php foreach ($items as $it):
    $text = (string)($it['text'] ?? '');
    $path = $wrench;
    foreach ($icons as $kw => $p) {
        if (mb_stripos($text, $kw) !== false) { $path = $p; break; }
    }
  ?>
  <button type="button"
          class="sticky-tab sticky-tab--<?= e($it['color'] ?? 'yellow') ?>"
          data-task="<?= e($text) ?>"
          data-category="<?= e($it['category'] ?? '') ?>">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $path ?></svg>
    <span class="sticky-tab__text"><?= e($text) ?></span>
  </button>
  <?php endforeach; ?>
</div>