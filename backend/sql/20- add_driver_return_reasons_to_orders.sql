-- Add driver return reasons history to orders

SET @driver_returns_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'orders'
      AND COLUMN_NAME = 'driver_returns'
);

SET @sql_add_driver_returns = IF(
    @driver_returns_exists = 0,
    'ALTER TABLE `orders` ADD COLUMN `driver_returns` LONGTEXT NULL COMMENT ''JSON array of returned drivers with reasons'' AFTER `driver_rejections`',
    'SELECT ''Column driver_returns already exists in orders table'' AS message'
);

PREPARE stmt FROM @sql_add_driver_returns;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
