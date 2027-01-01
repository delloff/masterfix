<?php // Галерея /galereya/: рубрики + сетка фото. ?>
<section class="section">
  <div class="wrap">
    <h1 class="page-title">Галерея работ</h1>
    <?php if ($gallery_cats): ?>
    <div class="gal-cats">
      <?php foreach ($gallery_cats as $gc): ?>
      <a href="/galereya/<?= e($gc['slug']) ?>/"><?= e($gc['name']) ?></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ($gallery_images): ?>
    <div class="gal-grid">
      <?php foreach ($gallery_images as $img): ?>
      <figure><img src="<?= UPLOADS_URL ?>/gallery/<?= e($img['image']) ?>" alt="<?= e($img['title']) ?>" loading="lazy"></figure>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-note">Фото работ скоро появятся — добавьте их в админке: «Галерея».</div>
    <?php endif; ?>
  </div>
</section>