<?php
// Блок «Вопрос/ответ»: аккордеон на нативных <details>, оформление по макету.
// Данные: $data['items'] — список [['q'=>..., 'a'=>...], ...]
$items = $data['items'] ?? [];
if (!$items) return;
?>
<h2 class="section__title" style="margin-bottom:16px">Вопрос / ответ</h2>
<div class="faq">
  <?php foreach ($items as $it): ?>
  <details class="faq__item">
    <summary><?= e($it['q'] ?? '') ?></summary>
    <div class="faq__answer"><?= nl2br(e($it['a'] ?? '')) ?></div>
  </details>
  <?php endforeach; ?>
</div>