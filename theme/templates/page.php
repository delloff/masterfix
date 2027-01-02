<?php // Обычная страница (инфо, контакты, о нас, гарантия...). ?>
<section class="section">
  <div class="wrap">
    <h1 class="page-title"><?= e($page['title']) ?></h1>
    <div class="content"><?= $page['content'] ?></div>
    <?= render_page_blocks($pdo, $page['slug']) ?>
  </div>
</section>