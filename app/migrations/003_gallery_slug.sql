-- masterfix 003: галерея переезжает с /galereya/ на /gallery/ (стандартный префикс ядра)
UPDATE pages SET slug = 'gallery' WHERE slug = 'galereya';