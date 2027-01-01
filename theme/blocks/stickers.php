<?php
// Блок «Стикеры-задачи»: клейкие закладки вокруг мастера (видны только на десктопе).
// Данные из админки: $data['items'] = [['text'=>..., 'category'=>..., 'color'=>...], ...]
$items = $data['items'] ?? [];
if (!$items) return;
?>
<div class="hero-stickers" aria-label="Быстрый выбор частой задачи">
  <?php foreach ($items as $it): ?>
  <button type="button"
          class="sticky-tab sticky-tab--<?= e($it['color'] ?? 'yellow') ?>"
          data-task="<?= e($it['text'] ?? '') ?>"
          data-category="<?= e($it['category'] ?? '') ?>">
    <span class="sticky-tab__glue"></span>
    <span class="sticky-tab__text"><?= e($it['text'] ?? '') ?></span>
  </button>
  <?php endforeach; ?>
</div>