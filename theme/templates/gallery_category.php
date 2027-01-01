<?php // Рубрика галереи. Данные даёт ядро: $gallery_category, $gallery_images. ?>
<section class="gallery">
  <h1><?= e($gallery_category['name']) ?></h1>
  <p><a href="/galereya/">← Вся галерея</a></p>
  <div class="gal-grid">
    <?php foreach ($gallery_images as $img): ?>
    <figure><img src="<?= UPLOADS_URL ?>/gallery/<?= e($img['image']) ?>" alt="<?= e($img['title']) ?>" loading="lazy"></figure>
    <?php endforeach; ?>
  </div>
</section>