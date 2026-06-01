-- Add potential driver IDs storage to orders

SET @col_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'orders'
      AND COLUMN_NAME = 'potential_driver_ids'
);

SET @sql_add_col = IF(
    @col_exists = 0,
    'ALTER TABLE `orders` ADD COLUMN `potential_driver_ids` LONGTEXT NULL COMMENT ''JSON array of potential driver user IDs'' AFTER `user_id`',
    'SELECT ''Column potential_driver_ids already exists in orders table'' AS message'
);

PREPARE stmt FROM @sql_add_col;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
