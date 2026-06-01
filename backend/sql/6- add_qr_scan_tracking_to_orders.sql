-- Migration: Add QR scan tracking columns to orders table
-- Description: Adds is_scanned and scanned_by columns to track when orders are scanned by accountants

-- Check if is_scanned column exists
SET @col_exists_is_scanned = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'orders' 
    AND COLUMN_NAME = 'is_scanned'
);

-- Add is_scanned column if it doesn't exist
SET @sql_add_is_scanned = IF(@col_exists_is_scanned = 0,
    'ALTER TABLE `orders` ADD COLUMN `is_scanned` TINYINT(1) NOT NULL DEFAULT 0 COMMENT ''1 if scanned by accountant, 0 if not scanned'' AFTER `qr_image`',
    'SELECT ''Column is_scanned already exists in orders table'' AS message'
);

PREPARE stmt FROM @sql_add_is_scanned;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Check if scanned_by column exists
SET @col_exists_scanned_by = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'orders' 
    AND COLUMN_NAME = 'scanned_by'
);

-- Add scanned_by column if it doesn't exist
SET @sql_add_scanned_by = IF(@col_exists_scanned_by = 0,
    'ALTER TABLE `orders` ADD COLUMN `scanned_by` INT(10) UNSIGNED NULL COMMENT ''User ID who scanned the QR code'' AFTER `is_scanned`',
    'SELECT ''Column scanned_by already exists in orders table'' AS message'
);

PREPARE stmt FROM @sql_add_scanned_by;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add foreign key constraint for scanned_by (if users table exists)
SET @fk_name = (
    SELECT CONSTRAINT_NAME 
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'orders' 
    AND COLUMN_NAME = 'scanned_by'
    AND REFERENCED_TABLE_NAME = 'users'
    LIMIT 1
);

SET @users_table_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.TABLES 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'users'
);

SET @users_id_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'users' 
    AND COLUMN_NAME = 'id'
);

SET @sql_add_fk = IF(@fk_name IS NULL AND @users_table_exists > 0 AND @users_id_exists > 0,
    'ALTER TABLE `orders` ADD CONSTRAINT `fk_orders_scanned_by` FOREIGN KEY (`scanned_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE',
    'SELECT ''Foreign key constraint for scanned_by already exists or users table/id not found'' AS message'
);

PREPARE stmt FROM @sql_add_fk;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SELECT 'Migration to add QR scan tracking to orders table completed.' AS status;

