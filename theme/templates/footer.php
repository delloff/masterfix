<?php
// Подвал + фиксированная нижняя панель (мобильная) + модалка заказа.
// Переменные $site, $phoneHref, $phoneText, $viberHref, $tgHref заданы в header.php.
?>
</main>

<footer class="footer">
  <div class="wrap">
    <div class="footer__grid">
      <div>
        <a class="logo" href="/">
          <svg class="logo__mark" viewBox="0 0 24 24" aria-hidden="true"><path fill="#F97316" d="M21.4 13.5l-2.1-.4c-.1-.5-.3-1-.5-1.4l1.2-1.7c.2-.3.2-.7-.1-1l-1.9-1.9c-.3-.3-.7-.3-1-.1l-1.7 1.2c-.4-.2-.9-.4-1.4-.5l-.4-2.1c-.1-.4-.4-.6-.8-.6h-2.6c-.4 0-.7.2-.8.6l-.4 2.1c-.5.1-1 .3-1.4.5L5.8 6.5c-.3-.2-.7-.2-1 .1L2.9 8.5c-.3.3-.3.7-.1 1l1.2 1.7c-.2.4-.4.9-.5 1.4l-2.1.4c-.4.1-.6.4-.6.8v2.6c0 .4.2.7.6.8l2.1.4c.1.5.3 1 .5 1.4l-1.2 1.7c-.2.3-.2.7.1 1l1.9 1.9c.3.3.7.3 1 .1l1.7-1.2c.4.2.9.4 1.4.5l.4 2.1c.1.4.4.6.8.6h2.6c.4 0 .7-.2.8-.6l.4-2.1c.5-.1 1-.3 1.4-.5l1.7 1.2c.3.2.7.2 1-.1l1.9-1.9c.3-.3.3-.7.1-1l-1.2-1.7c.2-.4.4-.9.5-1.4l2.1-.4c.4-.1.6-.4.6-.8v-2.6c0-.4-.2-.7-.6-.8z"/><circle cx="12" cy="12" r="2.4" fill="#fff"/></svg>
          <span><span class="logo__name">МастерФикс</span><span class="logo__city">Минск</span></span>
        </a>
        <p class="footer__note" style="margin-top:12px">Мастер на час: сантехника, электрика, сборка мебели, мелкий ремонт. Выезд по Минску.</p>
      </div>
      <div>
        <div class="footer__col-title">Разделы</div>
        <div class="footer__links">
          <a href="/uslugi/">Услуги</a>
          <a href="/price/">Цены</a>
          <a href="/galereya/">Галерея</a>
          <a href="/garantiya/">Гарантия</a>
          <a href="/o-nas/">О нас</a>
        </div>
      </div>
      <div>
        <div class="footer__col-title">Информация</div>
        <div class="footer__links">
          <a href="/info/">Инфо</a>
          <a href="/stati/">Статьи</a>
          <a href="/vakansii/">Вакансии</a>
          <a href="/contacts/">Контакты</a>
        </div>
      </div>
      <div>
        <div class="footer__col-title">Контакты</div>
        <a class="footer__phone" href="tel:<?= e($phoneHref) ?>"><?= e($phoneText) ?></a>
        <?php if (!empty($site['work_time'])): ?><p class="footer__note"><?= e($site['work_time']) ?></p><?php endif; ?>
        <div class="footer__messengers">
          <a class="icon-btn icon-btn--viber" href="<?= e($viberHref) ?>" aria-label="Viber"><svg viewBox="0 0 24 24"><path fill="#fff" d="M12 2C6.5 2 2 6 2 11c0 2.9 1.5 5.4 3.9 7.1V22l3.7-2c.8.2 1.6.3 2.4.3 5.5 0 10-4 10-9s-4.5-9-10-9z"/></svg></a>
          <a class="icon-btn icon-btn--tg" href="<?= e($tgHref) ?>" target="_blank" rel="noopener" aria-label="Telegram"><svg viewBox="0 0 24 24"><path fill="#fff" d="M21.9 4.6L18.9 19c-.2 1-.8 1.2-1.6.8l-4.5-3.3-2.2 2.1c-.2.2-.4.4-.9.4l.3-4.6L18.5 6c.4-.3-.1-.5-.6-.2L7.6 12.3l-4.4-1.4c-1-.3-1-1 .2-1.4L20.6 3c.8-.3 1.5.2 1.3 1.6z"/></svg></a>
        </div>
      </div>
    </div>
    <div class="footer__bottom">© <?= date('Y') ?> МастерФикс · Мастер на час в Минске</div>
  </div>
</footer>

<!-- Нижняя липкая панель: только мобильные (по Вложению 1) -->
<div class="bottom-bar">
  <div class="bottom-bar__msg">
    <div class="bottom-bar__icons">
      <a class="bottom-bar__sq bottom-bar__sq--viber" href="<?= e($viberHref) ?>" aria-label="Viber">
        <svg viewBox="0 0 24 24"><path fill="#fff" d="M12 2C6.5 2 2 6 2 11c0 2.9 1.5 5.4 3.9 7.1V22l3.7-2c.8.2 1.6.3 2.4.3 5.5 0 10-4 10-9s-4.5-9-10-9z"/><g transform="translate(6.2 5.4) scale(.55)"><path fill="#7360F2" d="M6.6 10.8c1.5 3 3.6 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/></g></svg>
      </a>
      <a class="bottom-bar__sq bottom-bar__sq--tg" href="<?= e($tgHref) ?>" target="_blank" rel="noopener" aria-label="Telegram">
        <svg viewBox="0 0 24 24"><path fill="#fff" d="M21.9 4.6L18.9 19c-.2 1-.8 1.2-1.6.8l-4.5-3.3-2.2 2.1c-.2.2-.4.4-.9.4l.3-4.6L18.5 6c.4-.3-.1-.5-.6-.2L7.6 12.3l-4.4-1.4c-1-.3-1-1 .2-1.4L20.6 3c.8-.3 1.5.2 1.3 1.6z"/></svg>
      </a>
    </div>
    <span class="bottom-bar__caption">Написать</span>
  </div>
  <a class="btn btn--accent bottom-bar__call" href="tel:<?= e($phoneHref) ?>">
    <svg viewBox="0 0 24 24"><path d="M6.6 10.8c1.5 3 3.6 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/></svg>
    <span class="bottom-bar__call-text"><small>Позвонить</small><b><?= e($phoneText) ?></b></span>
  </a>
</div>

<?php // Модалка заказа подключается на всех страницах ?>
<?php require_once THEME_DIR . '/templates/partials/modal-order.php'; ?>

<script src="/assets/js/app.js" defer></script>
</body>
</html>