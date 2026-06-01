-- Add quantity column to order_details for ordered units per line
SET @col_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'order_details'
      AND COLUMN_NAME = 'quantity'
);

SET @sql_add_col = IF(
    @col_exists = 0,
    'ALTER TABLE `order_details` ADD COLUMN `quantity` INT NOT NULL DEFAULT 0 AFTER `price`',
    'SELECT ''Column quantity already exists'' AS message'
);

PREPARE stmt FROM @sql_add_col;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
