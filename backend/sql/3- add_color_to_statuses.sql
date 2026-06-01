-- Migration: Add color column to statuses table
-- Description: Adds color column to store color codes for each order status
-- Colors will be unified across the app and website

-- ============================================
-- Step 1: Add color column
-- ============================================
SET @col_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'statuses' 
    AND COLUMN_NAME = 'color'
);

SET @sql_add_col = IF(@col_exists = 0,
    'ALTER TABLE `statuses` ADD COLUMN `color` VARCHAR(7) NULL COMMENT ''Hex color code for status display (e.g., #FF0000 for red)'' AFTER `name`',
    'SELECT ''Column color already exists in statuses table'' AS message'
);

PREPARE stmt FROM @sql_add_col;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================
-- Step 2: Update existing statuses with their colors
-- ============================================
-- 1. جاري العمل (In Progress) - Red
UPDATE `statuses` SET `color` = '#FF0000' WHERE `id` = 1 AND (`color` IS NULL OR `color` != '#FF0000');

-- 2. جاهز (Ready) - Blue
UPDATE `statuses` SET `color` = '#0000FF' WHERE `id` = 2 AND (`color` IS NULL OR `color` != '#0000FF');

-- 3. جاري التوصيل (In Delivery) - Brown
UPDATE `statuses` SET `color` = '#A52A2A' WHERE `id` = 3 AND (`color` IS NULL OR `color` != '#A52A2A');

-- 4. تم الاستلام (Delivered) - Green
UPDATE `statuses` SET `color` = '#008000' WHERE `id` = 4 AND (`color` IS NULL OR `color` != '#008000');

-- 5. ملغي (Cancelled) - Yellow
UPDATE `statuses` SET `color` = '#FFFF00' WHERE `id` = 5 AND (`color` IS NULL OR `color` != '#FFFF00');

-- 6. معلق (Pending) - Orange
UPDATE `statuses` SET `color` = '#FFA500' WHERE `id` = 6 AND (`color` IS NULL OR `color` != '#FFA500');

-- 7. مرفوض (Rejected) - Gray
UPDATE `statuses` SET `color` = '#808080' WHERE `id` = 7;

-- ============================================
-- Migration Complete!
-- ============================================
SELECT 'Migration completed successfully! Color column added to statuses table.' AS status;
SELECT id, name, color FROM statuses ORDER BY id;

