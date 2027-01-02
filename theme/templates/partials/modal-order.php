<?php
// Модальное окно быстрого заказа (по Вложению 3: Bottom Sheet на мобильных).
// Страница услуги может заранее задать: $order_category (короткая метка чипса) и $order_service.
// Чипсы: slug категории => подпись. Иконки — SVG через renderServiceIcon()
$chips = [
    'uslugi-santehnika' => 'Сантехника',
    'uslugi-elektrika'  => 'Электрика',
    'sborka-mebeli'     => 'Сборка мебели',
    'master-na-chas'    => 'Мелкий ремонт',
    'otdelochnye-raboty' => 'Отделка',
];
$activeChip = $order_category ?? 'Сантехника';
if (!in_array($activeChip, $chips, true)) $activeChip = 'Сантехника';
?>
<div class="modal" id="orderModal" hidden>
  <div class="modal__overlay" data-modal-close></div>
  <div class="modal__sheet" role="dialog" aria-modal="true" aria-labelledby="orderTitle">
    <div class="modal__grabber" aria-hidden="true"></div>
    <button class="modal__close" type="button" data-modal-close aria-label="Закрыть">×</button>

    <div data-order-body>
      <h2 class="modal__title" id="orderTitle">Вызвать мастера за 45 минут</h2>
      <p class="modal__sub">Перезвоним за 2 минуты и назовем точную цену</p>

      <form class="js-order-form" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="category" value="<?= e($activeChip) ?>">
        <input type="hidden" name="service" value="<?= e($order_service ?? '') ?>">
        <input type="hidden" name="source" value="">
        <!-- Антиспам-поле: люди его не видят, боты заполняют -->
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">

        <!-- Чипсы категорий -->
        <div class="chips">
          <?php foreach ($chips as $slug => $label): ?>
          <button type="button" class="chip<?= $label === $activeChip ? ' is-active' : '' ?>" data-chip="<?= e($label) ?>">
            <?= renderServiceIcon($slug, 20) ?><?= e($label) ?>
          </button>
          <?php endforeach; ?>
        </div>

        <label class="field">
          <span class="field__label">Номер телефона</span>
          <span class="field__box">
            <svg viewBox="0 0 24 24"><path d="M6.6 10.8c1.5 3 3.6 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/></svg>
            <input type="tel" name="phone" data-phone-mask inputmode="tel" placeholder="+375 (__) ___-__-__" autocomplete="tel">
          </span>
        </label>

        <label class="field">
          <span class="field__label">Что случилось? <i>(необязательно)</i></span>
          <textarea name="message" rows="3" placeholder="Например, течет кран, собрать комод..."></textarea>
        </label>

        <p class="form-error" data-form-error hidden></p>
        <button class="btn btn--accent btn--block" type="submit">Жду звонка мастера →</button>
        <p class="modal__note">✓ Бесплатный выезд при заказе работ • Оплата после проверки</p>
      </form>

      <div class="modal__divider"><span>Или напишите нам с фото поломки:</span></div>
      <div class="modal__messengers">
        <a class="btn btn--viber" href="<?= e($viberHref) ?>">
          <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#fff" d="M12 2C6.5 2 2 6 2 11c0 2.9 1.5 5.4 3.9 7.1V22l3.7-2c.8.2 1.6.3 2.4.3 5.5 0 10-4 10-9s-4.5-9-10-9z"/></svg>
          Viber
        </a>
        <a class="btn btn--tg" href="<?= e($tgHref) ?>" target="_blank" rel="noopener">
          <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#fff" d="M21.9 4.6L18.9 19c-.2 1-.8 1.2-1.6.8l-4.5-3.3-2.2 2.1c-.2.2-.4.4-.9.4l.3-4.6L18.5 6c.4-.3-.1-.5-.6-.2L7.6 12.3l-4.4-1.4c-1-.3-1-1 .2-1.4L20.6 3c.8-.3 1.5.2 1.3 1.6z"/></svg>
          Telegram
        </a>
      </div>
    </div>

    <!-- Экран успеха после отправки -->
    <div class="modal__success" data-order-success hidden>
      <div class="success-ico">✓</div>
      <h3>Заявка принята!</h3>
      <p>Мастер свяжется с вами в течение 2 минут</p>
      <button class="btn btn--ghost btn--block" type="button" data-modal-close>Отлично</button>
    </div>

  </div>
</div>