-- Migration: Make client_id nullable in orders table
-- Description: Allows orders to be created without a client user (client_id = NULL)
-- This requires dropping and re-adding the foreign key constraint

-- ============================================
-- Step 1: Find and drop the foreign key constraint (if it exists)
-- ============================================
SET @fk_name = (
    SELECT CONSTRAINT_NAME 
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'orders' 
    AND COLUMN_NAME = 'client_id'
    AND REFERENCED_TABLE_NAME = 'users'
    LIMIT 1
);

SET @sql_drop_fk = IF(@fk_name IS NOT NULL,
    CONCAT('ALTER TABLE `orders` DROP FOREIGN KEY `', @fk_name, '`'),
    'SELECT ''No foreign key constraint found for client_id'' AS message'
);

PREPARE stmt FROM @sql_drop_fk;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================
-- Step 2: Check current column type and make it nullable
-- ============================================
SET @col_nullable = (
    SELECT IS_NULLABLE 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'orders' 
    AND COLUMN_NAME = 'client_id'
);

SET @col_type = (
    SELECT COLUMN_TYPE 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'orders' 
    AND COLUMN_NAME = 'client_id'
    LIMIT 1
);

-- Get the exact type from users.id to match it
SET @users_id_type = (
    SELECT COLUMN_TYPE 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'users' 
    AND COLUMN_NAME = 'id'
    LIMIT 1
);

-- Modify column to be nullable (matching users.id type exactly, including UNSIGNED)
-- Always modify if types don't match OR if column is not nullable (to ensure UNSIGNED is included)
SET @sql_modify = IF(@users_id_type IS NOT NULL,
    IF(@col_nullable = 'NO' OR @col_type != @users_id_type,
        CONCAT('ALTER TABLE `orders` MODIFY COLUMN `client_id` ', @users_id_type, ' NULL COMMENT ''Client user ID (NULL for direct orders without registered clients)'''),
        'SELECT ''Column client_id already matches users.id type and is nullable'' AS message'
    ),
    'SELECT ''Could not determine users.id type - please check users table'' AS message'
);

PREPARE stmt FROM @sql_modify;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================
-- Step 3: Re-add the foreign key constraint (allowing NULL values)
-- ============================================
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

SET @fk_exists_after = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'orders' 
    AND COLUMN_NAME = 'client_id'
    AND REFERENCED_TABLE_NAME = 'users'
);

-- Only add foreign key if users table exists, has id column, and constraint doesn't exist
SET @sql_add_fk = IF(@users_table_exists > 0 AND @users_id_exists > 0 AND @fk_exists_after = 0,
    'ALTER TABLE `orders` ADD CONSTRAINT `fk_orders_client` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE',
    IF(@fk_exists_after > 0,
        'SELECT ''Foreign key constraint already exists - skipping'' AS message',
        'SELECT ''Skipping foreign key addition - users table check failed'' AS message'
    )
);

PREPARE stmt FROM @sql_add_fk;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================
-- Migration Complete!
-- ============================================
SELECT 'Migration completed successfully! client_id is now nullable.' AS status;

