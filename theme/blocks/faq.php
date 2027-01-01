<?php
// Блок «Вопрос/ответ». Данные: $data['items'] — список [['q'=>..., 'a'=>...], ...]
// Аккордеон на нативных <details> — работает без JS. Оформление — на этапе дизайна.
$items = $data['items'] ?? [];
if (!$items) return;
?>
<section class="faq">
  <h2>Вопрос / ответ</h2>
  <?php foreach ($items as $it): ?>
  <details class="qa">
    <summary><?= e($it['q'] ?? '') ?></summary>
    <div class="ans"><?= nl2br(e($it['a'] ?? '')) ?></div>
  </details>
  <?php endforeach; ?>
</section>