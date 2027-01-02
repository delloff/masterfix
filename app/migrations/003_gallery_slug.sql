-- masterfix 003: чистка дублей служебных страниц + меню + наполнение «Инфо»
-- Ядро (005) создаёт prices и gallery, сид сайта добавил price и galereya — убираем дубли сайта.
DELETE FROM pages WHERE slug IN ('price', 'galereya');

-- SEO-записи удалённых страниц не оставляем сиротами
DELETE sm FROM seo_meta sm
LEFT JOIN pages p ON p.id = sm.entity_id
WHERE sm.entity_type = 'page' AND p.id IS NULL;

-- Пункты шапки по макету: Гарантия, Контакты, О нас. Инфо — в подвале, из шапки убираем.
UPDATE pages SET show_in_menu = 1, menu_order = 1 WHERE slug = 'garantiya';
UPDATE pages SET show_in_menu = 1, menu_order = 2 WHERE slug = 'contacts';
UPDATE pages SET show_in_menu = 1, menu_order = 3 WHERE slug = 'o-nas';
UPDATE pages SET show_in_menu = 0 WHERE slug = 'info';

-- Страница «Инфо»: ссылки на Гарантию, Статьи, Вакансии (как на балконике)
UPDATE pages SET content = '<p>Полезная информация о нашей работе:</p>
<ul>
<li><a href="/garantiya/">Гарантия</a> — 1 год на все работы</li>
<li><a href="/stati/">Статьи</a> — советы по ремонту и уходу за домом</li>
<li><a href="/vakansii/">Вакансии</a> — присоединяйтесь к команде</li>
</ul>' WHERE slug = 'info';