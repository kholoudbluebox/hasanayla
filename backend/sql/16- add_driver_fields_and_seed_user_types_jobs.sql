-- Add driver-specific fields to users and seed driver lookup values

-- users.car_number
SET @column_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'car_number'
);
SET @sql_column = IF(
    @column_exists = 0,
    'ALTER TABLE `users` ADD COLUMN `car_number` VARCHAR(100) NULL AFTER `job_id`',
    'SELECT ''Column car_number already exists'' AS message'
);
PREPARE stmt FROM @sql_column; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- users.car_type
SET @column_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'car_type'
);
SET @sql_column = IF(
    @column_exists = 0,
    'ALTER TABLE `users` ADD COLUMN `car_type` VARCHAR(100) NULL AFTER `car_number`',
    'SELECT ''Column car_type already exists'' AS message'
);
PREPARE stmt FROM @sql_column; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Seed jobs
INSERT INTO `jobs` (`job_name`)
SELECT 'سائق داخلي'
WHERE NOT EXISTS (
    SELECT 1 FROM `jobs` WHERE `job_name` = 'سائق داخلي'
);

INSERT INTO `jobs` (`job_name`)
SELECT 'سائق خارجي'
WHERE NOT EXISTS (
    SELECT 1 FROM `jobs` WHERE `job_name` = 'سائق خارجي'
);

-- Seed user type
INSERT INTO `user_types` (`type_name`)
SELECT 'سائق'
WHERE NOT EXISTS (
    SELECT 1 FROM `user_types` WHERE `type_name` = 'سائق'
);
