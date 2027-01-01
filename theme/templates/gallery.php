<?php // Галерея: рубрики + сетка фото. Каркас. ?>
<section class="gallery">
  <h1>Галерея работ</h1>
  <?php if ($gallery_cats): ?>
  <div class="gal-cats">
    <?php foreach ($gallery_cats as $gc): ?>
    <a href="/galereya/<?= e($gc['slug']) ?>/"><?= e($gc['name']) ?></a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <div class="gal-grid">
    <?php foreach ($gallery_images as $img): ?>
    <figure><img src="<?= UPLOADS_URL ?>/gallery/<?= e($img['image']) ?>" alt="<?= e($img['title']) ?>" loading="lazy"></figure>
    <?php endforeach; ?>
  </div>
</section>