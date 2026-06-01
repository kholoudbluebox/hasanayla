-- Migration: Add category_id column to orders table
-- Description: Adds category_id column to store the category associated with the order (nullable foreign key to categories)

-- ============================================
-- Step 1: Add category_id column
-- ============================================
SET @col_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'orders' 
    AND COLUMN_NAME = 'category_id'
);

SET @sql_add_col = IF(@col_exists = 0,
    'ALTER TABLE `orders` ADD COLUMN `category_id` INT(10) UNSIGNED NULL COMMENT ''Category ID associated with this order'' AFTER `client_name`',
    'SELECT ''Column category_id already exists in orders table'' AS message'
);

PREPARE stmt FROM @sql_add_col;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================
-- Step 2: Get the exact data type from categories.id
-- ============================================
SET @categories_id_type = (
    SELECT COLUMN_TYPE 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'categories' 
    AND COLUMN_NAME = 'id'
    LIMIT 1
);

-- ============================================
-- Step 3: Ensure category_id type matches categories.id exactly (including UNSIGNED)
-- ============================================
SET @current_category_id_type = (
    SELECT COLUMN_TYPE 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'orders' 
    AND COLUMN_NAME = 'category_id'
    LIMIT 1
);

-- Modify column to match categories.id type exactly if types don't match
SET @sql_modify = IF(@categories_id_type IS NOT NULL AND @current_category_id_type != @categories_id_type,
    CONCAT('ALTER TABLE `orders` MODIFY COLUMN `category_id` ', @categories_id_type, ' NULL COMMENT ''Category ID associated with this order'''),
    'SELECT ''Column category_id type already matches categories.id type'' AS message'
);

PREPARE stmt FROM @sql_modify;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================
-- Step 4: Add foreign key constraint (if it doesn't exist)
-- ============================================
SET @categories_table_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.TABLES 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'categories'
);

SET @categories_id_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'categories' 
    AND COLUMN_NAME = 'id'
);

SET @fk_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'orders' 
    AND COLUMN_NAME = 'category_id'
    AND REFERENCED_TABLE_NAME = 'categories'
);

-- Only add foreign key if categories table exists, has id column, and constraint doesn't exist
SET @sql_add_fk = IF(@categories_table_exists > 0 AND @categories_id_exists > 0 AND @fk_exists = 0,
    'ALTER TABLE `orders` ADD CONSTRAINT `fk_orders_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE',
    IF(@fk_exists > 0,
        'SELECT ''Foreign key constraint already exists - skipping'' AS message',
        'SELECT ''Skipping foreign key addition - categories table check failed'' AS message'
    )
);

PREPARE stmt FROM @sql_add_fk;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================
-- Migration Complete!
-- ============================================
SELECT 'Migration completed successfully! category_id added to orders table.' AS status;

