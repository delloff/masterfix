/* ============================================================
   MasterFix — клиентская логика (Vanilla JS, без библиотек)
   ============================================================ */
(() => {
  'use strict';

  const $  = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

  /* ---------- Маска телефона +375 (__) ___-__-__ ---------- */

  // Собираем красивую строку из цифр номера (до 9 цифр после 375)
  const formatPhone = (d) => {
    let out = '+375';
    if (d.length > 0) out += ' (' + d.slice(0, 2);
    if (d.length >= 2) out += ')';
    if (d.length > 2) out += ' ' + d.slice(2, 5);
    if (d.length > 5) out += '-' + d.slice(5, 7);
    if (d.length > 7) out += '-' + d.slice(7, 9);
    return out;
  };

  // Достаём «свои» 9 цифр из любого ввода (даже если вставили +375 целиком)
  const phoneDigits = (value) => {
    let d = value.replace(/\D/g, '');
    if (d.startsWith('375')) d = d.slice(3);
    return d.slice(0, 9);
  };

  $$('[data-phone-mask]').forEach((input) => {
    input.addEventListener('input', () => {
      const d = phoneDigits(input.value);
      input.value = d ? formatPhone(d) : '';
      const field = input.closest('.field');
      if (field) field.classList.remove('is-error');
      const form = input.closest('form');
      const err = form && $('[data-form-error]', form);
      if (err) err.hidden = true;
    });
    // Backspace на символе маски — удаляем последнюю цифру, а не скобку
    input.addEventListener('keydown', (e) => {
      if (e.key === 'Backspace' && input.selectionStart === input.value.length && /\D$/.test(input.value)) {
        e.preventDefault();
        const d = phoneDigits(input.value).slice(0, -1);
        input.value = d ? formatPhone(d) : '';
      }
    });
    input.addEventListener('blur', () => {
      if (!phoneDigits(input.value)) input.value = '';
    });
  });

  /* ---------- Модальное окно заказа ---------- */

  const modal = $('#orderModal');

  const activateChip = (label) => {
    if (!modal) return;
    const chips = $$('.chip', modal);
    const target = chips.find((c) => c.dataset.chip === label);
    if (!target) return;
    chips.forEach((c) => c.classList.toggle('is-active', c === target));
    const hidden = $('input[name="category"]', modal);
    if (hidden) hidden.value = label;
  };

  const openModal = (category) => {
    if (!modal) return;
    // Возвращаем форму (могла быть показана «успешная» панель)
    $('[data-order-body]', modal).hidden = false;
    $('[data-order-success]', modal).hidden = true;
    if (category) activateChip(category);
    modal.hidden = false;
    document.body.classList.add('lock');
    setTimeout(() => { const p = $('[data-phone-mask]', modal); if (p) p.focus(); }, 250);
  };

  const closeModal = () => {
    if (!modal || modal.hidden) return;
    modal.hidden = true;
    document.body.classList.remove('lock');
  };

  $$('[data-modal-open]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      // Триггер может лежать внутри ссылки (карточка услуги):
      // отменяем переход, открываем модалку с предвыбранной категорией
      e.preventDefault();
      e.stopPropagation();
      openModal(btn.dataset.category || '');
    });
  });
  if (modal) {
    $$('[data-modal-close]', modal).forEach((el) => el.addEventListener('click', closeModal));
    // Чипсы категорий
    $$('.chip', modal).forEach((chip) => {
      chip.addEventListener('click', () => activateChip(chip.dataset.chip));
    });
  }

  /* ---------- Мобильное меню-каталог ---------- */

  const drawer = $('#drawer');
  const openDrawer = () => { if (drawer) { drawer.hidden = false; document.body.classList.add('lock'); } };
  const closeDrawer = () => { if (drawer && !drawer.hidden) { drawer.hidden = true; document.body.classList.remove('lock'); } };

  $$('[data-drawer-open]').forEach((b) => b.addEventListener('click', openDrawer));
  if (drawer) {
    $$('[data-drawer-close]', drawer).forEach((b) => b.addEventListener('click', closeDrawer));
    // Аккордеон: открыли одну категорию — остальные закрываем
    $$('.drawer__group', drawer).forEach((g) => {
      g.addEventListener('toggle', () => {
        if (g.open) $$('.drawer__group', drawer).forEach((o) => { if (o !== g) o.open = false; });
      });
    });
    // Клик по ссылке внутри меню — закрываем панель
    $$('a', drawer).forEach((a) => a.addEventListener('click', closeDrawer));
  }

  // Esc закрывает верхний слой
  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    if (modal && !modal.hidden) { closeModal(); return; }
    closeDrawer();
  });

  /* ---------- Отправка заявок ----------
     Шлём на СВОЙ обработчик /api/order (app/controllers/order.php).
     Он сохраняет заявку в БД; Telegram-уведомление подключим там же,
     на СЕРВЕРЕ. Токен бота в браузер отдавать нельзя — его украдут. */

  const showError = (form, text) => {
    const err = $('[data-form-error]', form);
    if (err) { err.textContent = text; err.hidden = false; }
    else alert(text);
  };

  $$('.js-order-form').forEach((form) => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      const phoneInput = $('[data-phone-mask]', form);
      if (phoneDigits(phoneInput.value).length !== 9) {
        const field = phoneInput.closest('.field');
        if (field) field.classList.add('is-error');
        showError(form, 'Введите номер полностью: +375 (__) ___-__-__');
        phoneInput.focus();
        return;
      }

      const fd = new FormData(form);
      fd.set('source', location.pathname + location.search); // с какой страницы заявка

      const btn = $('button[type="submit"]', form);
      const btnText = btn.textContent;
      btn.disabled = true;
      btn.textContent = 'Отправляем…';

      try {
        const res = await fetch('/api/order', { method: 'POST', body: fd });
        const data = await res.json();
        if (!data.ok) throw new Error(data.error || 'Не удалось отправить заявку. Попробуйте ещё раз.');

        const inModal = form.closest('.modal');
        if (inModal) {
          $('[data-order-body]', inModal).hidden = true;
          $('[data-order-success]', inModal).hidden = false;
        } else {
          // Встроенная форма (hero на десктопе) — заменяем её плашкой успеха
          form.outerHTML = '<div class="inline-success">✅ <b>Заявка принята!</b> Мастер свяжется с вами в течение 2 минут.</div>';
        }
      } catch (err) {
        showError(form, err.message || 'Ошибка сети. Позвоните нам, пожалуйста.');
      } finally {
        if (btn.isConnected) { btn.disabled = false; btn.textContent = btnText; }
      }
    });
  });
  /* ---------- Стикеры-задачи в hero (десктоп) ---------- */
  $$('.sticky-tab').forEach((tab) => {
    tab.addEventListener('click', () => {
      // 1) Выделение: активна только нажатая закладка
      $$('.sticky-tab').forEach((t) => t.classList.toggle('is-selected', t === tab));

      const task = tab.dataset.task || '';
      const cat  = tab.dataset.category || '';

      // 2) Подставляем задачу и категорию в скрытые поля форм (hero и модалка)
      $$('.js-order-form').forEach((form) => {
        const svc = form.querySelector('input[name="service"]');
        const catIn = form.querySelector('input[name="category"]');
        if (svc) svc.value = task;
        if (catIn && cat) catIn.value = cat;
      });
      // В модалке: активный чипс категории + текст проблемы, если поле пустое
      if (modal) {
        if (cat) activateChip(cat);
        const ta = modal.querySelector('textarea[name="message"]');
        if (ta && !ta.value.trim() && task) ta.value = task;
      }

      // 3) Фокус на телефон hero-формы + оранжевый импульс рамки на 1 секунду
      const heroForm = $('.hero__form');
      const phone = heroForm ? heroForm.querySelector('input[name="phone"]') : null;
      if (phone) {
        phone.focus();
        const box = phone.closest('.field__box');
        if (box) {
          box.classList.remove('is-pulse');
          void box.offsetWidth; // перезапуск анимации
          box.classList.add('is-pulse');
          setTimeout(() => box.classList.remove('is-pulse'), 1000);
        }
      }
    });
  });
})();