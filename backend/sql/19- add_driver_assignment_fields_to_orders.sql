-- Add driver assignment fields to orders

SET @driver_id_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'orders'
      AND COLUMN_NAME = 'driver_id'
);

SET @sql_add_driver_id = IF(
    @driver_id_exists = 0,
    'ALTER TABLE `orders` ADD COLUMN `driver_id` INT(10) UNSIGNED NULL COMMENT ''Accepted driver user ID'' AFTER `potential_driver_ids`',
    'SELECT ''Column driver_id already exists in orders table'' AS message'
);

PREPARE stmt FROM @sql_add_driver_id;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @driver_status_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'orders'
      AND COLUMN_NAME = 'driver_assignment_status'
);

SET @sql_add_driver_status = IF(
    @driver_status_exists = 0,
    'ALTER TABLE `orders` ADD COLUMN `driver_assignment_status` VARCHAR(20) NOT NULL DEFAULT ''pending'' COMMENT ''pending or accepted'' AFTER `driver_id`',
    'SELECT ''Column driver_assignment_status already exists in orders table'' AS message'
);

PREPARE stmt FROM @sql_add_driver_status;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @driver_rejections_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'orders'
      AND COLUMN_NAME = 'driver_rejections'
);

SET @sql_add_driver_rejections = IF(
    @driver_rejections_exists = 0,
    'ALTER TABLE `orders` ADD COLUMN `driver_rejections` LONGTEXT NULL COMMENT ''JSON array of rejected drivers with reasons'' AFTER `driver_assignment_status`',
    'SELECT ''Column driver_rejections already exists in orders table'' AS message'
);

PREPARE stmt FROM @sql_add_driver_rejections;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
