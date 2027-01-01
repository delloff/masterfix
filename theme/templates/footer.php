<?php // Подвал сайта. Временный каркас — дизайн позже. ?>
</main>
<footer class="site-footer">
  <div class="contacts">
    <?php if (!empty($site['phone'])): ?>
    <a href="tel:<?= e($site['phone']) ?>"><?= e($site['phone_display'] ?: $site['phone']) ?></a>
    <?php endif; ?>
    <?php if (!empty($site['work_time'])): ?><span><?= e($site['work_time']) ?></span><?php endif; ?>
    <span>Минск</span>
  </div>
  <div class="copy">© <?= date('Y') ?> <?= e(SITE_NAME) ?></div>
</footer>
</body>
</html>