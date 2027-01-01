<?php // Главная. Временный каркас: дизайн и секции обсудим отдельно. ?>
<section class="hero">
  <h1>Мастер на час в Минске</h1>
  <p>Мелкий бытовой ремонт, сантехника, электрика, сборка мебели.</p>
  <?php if (!empty($site['phone'])): ?>
  <a class="btn" href="tel:<?= e($site['phone']) ?>">Позвонить мастеру</a>
  <?php endif; ?>
</section>

<section class="services">
  <h2>Услуги</h2>
  <?php if ($services): ?>
  <ul>
    <?php foreach ($services as $s): ?>
    <li><?= e($s['title']) ?></li>
    <?php endforeach; ?>
  </ul>
  <?php else: ?>
  <p>Услуги скоро появятся — добавьте их через админку.</p>
  <?php endif; ?>
</section>