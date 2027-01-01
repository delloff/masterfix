<?php // Обычная страница (конструктор блоков). Каркас. ?>
<article class="page">
  <h1><?= e($page['title']) ?></h1>
  <div class="content"><?= $page['content'] ?></div>
  <?= render_page_blocks($pdo, $page['slug']) ?>
</article>