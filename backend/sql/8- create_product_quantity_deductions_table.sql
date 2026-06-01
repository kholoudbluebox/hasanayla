-- Migration: Create product_quantity_deductions table
-- Description: Tracks temporary quantity deductions for party products (parent_id = 2)
--              and permanent deductions for children products (parent_id = 5)

-- Check if table exists
SET @table_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.TABLES 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'product_quantity_deductions'
);

SET @sql_create_table = IF(@table_exists = 0,
    'CREATE TABLE `product_quantity_deductions` (
        `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
        `product_id` INT(10) UNSIGNED NOT NULL,
        `order_id` INT(10) UNSIGNED NOT NULL,
        `order_detail_id` INT(10) UNSIGNED NOT NULL,
        `quantity_deducted` INT(10) UNSIGNED NOT NULL DEFAULT 1,
        `category_parent_id` INT(10) UNSIGNED NOT NULL COMMENT ''2 for party (temporary), 5 for children (permanent)'',
        `is_temporary` TINYINT(1) NOT NULL DEFAULT 1 COMMENT ''1 for party (temporary), 0 for children (permanent)'',
        `deduction_date` DATE NOT NULL COMMENT ''Date when deduction was made'',
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        INDEX `idx_product_id` (`product_id`),
        INDEX `idx_order_id` (`order_id`),
        INDEX `idx_deduction_date` (`deduction_date`),
        INDEX `idx_is_temporary` (`is_temporary`),
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
        FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci',
    'SELECT ''Table product_quantity_deductions already exists'' AS message'
);

PREPARE stmt FROM @sql_create_table;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SELECT 'Migration to create product_quantity_deductions table completed.' AS status;
-- Add qty column to products table
ALTER TABLE products ADD COLUMN qty INT DEFAULT 0;

-- Add original_qty column to product_quantity_deductions table (if not exists)
ALTER TABLE product_quantity_deductions ADD COLUMN original_qty INT DEFAULT NULL;

