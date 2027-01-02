-- masterfix 003: чистка дублей служебных страниц + порядок меню по макету
-- Ядро (005_sys_pages) создало prices и gallery, сид сайта — price и galereya.
-- Оставляем слаги сайта: /price/ и /gallery/ (системные, всегда в шапке).
DELETE FROM pages WHERE slug IN ('prices', 'galereya');

-- SEO-записи удалённых страниц не оставляем сиротами
DELETE sm FROM seo_meta sm
LEFT JOIN pages p ON p.id = sm.entity_id
WHERE sm.entity_type = 'page' AND p.id IS NULL;

-- Пункты шапки по макету: Гарантия, Контакты, О нас. Инфо — в подвале, из шапки убираем.
UPDATE pages SET show_in_menu = 1, menu_order = 1 WHERE slug = 'garantiya';
UPDATE pages SET show_in_menu = 1, menu_order = 2 WHERE slug = 'contacts';
UPDATE pages SET show_in_menu = 1, menu_order = 3 WHERE slug = 'o-nas';
UPDATE pages SET show_in_menu = 0 WHERE slug = 'info';