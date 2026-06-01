-- Add separate internal/external delivery statuses while preserving status 3 for legacy rows only

-- 9. جاري التوصيل داخلي
INSERT INTO `statuses` (`id`, `name`, `color`)
SELECT 9, 'جاري التوصيل داخلي', '#8B4513'
WHERE NOT EXISTS (
    SELECT 1
    FROM `statuses`
    WHERE `id` = 9 OR `name` = 'جاري التوصيل داخلي'
);

UPDATE `statuses`
SET `color` = '#8B4513'
WHERE `id` = 9
  AND (`color` IS NULL OR `color` != '#8B4513');

-- 10. جاري التوصيل خارجي
INSERT INTO `statuses` (`id`, `name`, `color`)
SELECT 10, 'جاري التوصيل خارجي', '#CD853F'
WHERE NOT EXISTS (
    SELECT 1
    FROM `statuses`
    WHERE `id` = 10 OR `name` = 'جاري التوصيل خارجي'
);

UPDATE `statuses`
SET `color` = '#CD853F'
WHERE `id` = 10
  AND (`color` IS NULL OR `color` != '#CD853F');
