<?php // Рубрика галереи. Данные даёт ядро: $gallery_category, $gallery_images. ?>
<div class="wrap">
  <nav class="breadcrumbs" aria-label="Хлебные крошки">
    <a href="/">Главная</a><span><a href="/galereya/">Галерея</a></span><span><?= e($gallery_category['name']) ?></span>
  </nav>
</div>
<section class="section">
  <div class="wrap">
    <h1 class="page-title"><?= e($gallery_category['name']) ?></h1>
    <?php if ($gallery_images): ?>
    <div class="gal-grid">
      <?php foreach ($gallery_images as $img): ?>
      <figure><img src="<?= UPLOADS_URL ?>/gallery/<?= e($img['image']) ?>" alt="<?= e($img['title']) ?>" loading="lazy"></figure>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-note">В этой рубрике пока нет фото.</div>
    <?php endif; ?>
  </div>
</section>