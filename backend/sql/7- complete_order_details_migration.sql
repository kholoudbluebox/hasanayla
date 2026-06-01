-- Complete SQL migration for order_details table
-- This migration:
-- 1. Adds product_name_custom column for text field products
-- 2. Makes product_id nullable to allow custom product names
-- 3. Updates foreign key constraint to allow NULL values

-- ============================================
-- Step 1: Add product_name_custom column
-- ============================================
SET @col_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'order_details' 
    AND COLUMN_NAME = 'product_name_custom'
);

SET @sql_add_col = IF(@col_exists = 0,
    'ALTER TABLE `order_details` ADD COLUMN `product_name_custom` VARCHAR(255) NULL COMMENT ''Custom product name for text field categories (balloons, printing, flowers)'' AFTER `product_id`',
    'SELECT ''Column product_name_custom already exists'' AS message'
);

PREPARE stmt FROM @sql_add_col;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================
-- Step 2: Find and drop the foreign key constraint (if it exists)
-- ============================================
SET @fk_name = (
    SELECT CONSTRAINT_NAME 
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'order_details' 
    AND COLUMN_NAME = 'product_id'
    AND REFERENCED_TABLE_NAME = 'products'
    LIMIT 1
);

SET @sql_drop_fk = IF(@fk_name IS NOT NULL,
    CONCAT('ALTER TABLE `order_details` DROP FOREIGN KEY `', @fk_name, '`'),
    'SELECT ''No foreign key constraint found for product_id'' AS message'
);

PREPARE stmt FROM @sql_drop_fk;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================
-- Step 3: Make product_id nullable (matching products.id type exactly)
-- ============================================
-- First, get the exact data type from products.id
SET @products_id_type = (
    SELECT COLUMN_TYPE 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'products' 
    AND COLUMN_NAME = 'id'
    LIMIT 1
);

SET @col_nullable = (
    SELECT IS_NULLABLE 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'order_details' 
    AND COLUMN_NAME = 'product_id'
);

-- Get current product_id type to compare
SET @current_product_id_type = (
    SELECT COLUMN_TYPE 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'order_details' 
    AND COLUMN_NAME = 'product_id'
    LIMIT 1
);

-- Modify column to match products.id type exactly (including UNSIGNED), but make it nullable
-- Always modify if types don't match OR if column is not nullable (to ensure UNSIGNED is included)
SET @sql_modify = IF(@products_id_type IS NOT NULL,
    IF(@col_nullable = 'NO' OR @current_product_id_type != @products_id_type,
        CONCAT('ALTER TABLE `order_details` MODIFY COLUMN `product_id` ', @products_id_type, ' NULL COMMENT ''Product ID (NULL for custom text field products)'''),
        'SELECT ''Column product_id already matches products.id type and is nullable'' AS message'
    ),
    'SELECT ''Could not determine products.id type - please check products table'' AS message'
);

PREPARE stmt FROM @sql_modify;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================
-- Step 4: Re-add the foreign key constraint (allowing NULL values)
-- ============================================
-- Check if products table exists and has id column
SET @products_table_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.TABLES 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'products'
);

SET @products_id_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'products' 
    AND COLUMN_NAME = 'id'
);

SET @fk_exists_after = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'order_details' 
    AND COLUMN_NAME = 'product_id'
    AND REFERENCED_TABLE_NAME = 'products'
);

-- Only add foreign key if products table exists, has id column, and constraint doesn't exist
SET @sql_add_fk = IF(@products_table_exists > 0 AND @products_id_exists > 0 AND @fk_exists_after = 0,
    'ALTER TABLE `order_details` ADD CONSTRAINT `fk_order_details_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE',
    IF(@fk_exists_after > 0,
        'SELECT ''Foreign key constraint already exists - skipping'' AS message',
        'SELECT ''Skipping foreign key addition - products table check failed'' AS message'
    )
);

PREPARE stmt FROM @sql_add_fk;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================
-- Migration Complete!
-- ============================================
SELECT 'Migration completed successfully!' AS status;

