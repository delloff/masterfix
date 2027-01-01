<?php // Обычная страница (инфо, контакты, о нас, гарантия...). ?>
<div class="wrap">
  <nav class="breadcrumbs" aria-label="Хлебные крошки">
    <a href="/">Главная</a><span><?= e($page['title']) ?></span>
  </nav>
</div>
<section class="section">
  <div class="wrap">
    <h1 class="page-title"><?= e($page['title']) ?></h1>
    <div class="content"><?= $page['content'] ?></div>
    <?= render_page_blocks($pdo, $page['slug']) ?>
  </div>
</section>