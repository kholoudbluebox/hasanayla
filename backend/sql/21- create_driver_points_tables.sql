-- Create driver points settings and movements tables

CREATE TABLE IF NOT EXISTS `driver_points_settings` (
    `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    `driver_job_id` INT(10) UNSIGNED NOT NULL COMMENT 'Driver type from jobs table (internal/external)',
    `valid_from` DATE NOT NULL,
    `valid_to` DATE NOT NULL,
    `points_effect` TINYINT NOT NULL COMMENT '1 increase, -1 decrease',
    `points_value` INT NOT NULL DEFAULT 0,
    `redeem_limit_points` INT NOT NULL DEFAULT 0,
    `payment_limit_points` INT NOT NULL DEFAULT 0,
    `created_by` INT(10) UNSIGNED NULL,
    `updated_by` INT(10) UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_driver_points_settings_job` (`driver_job_id`),
    KEY `idx_driver_points_settings_dates` (`valid_from`, `valid_to`)
);

CREATE TABLE IF NOT EXISTS `driver_points_movements` (
    `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    `driver_id` INT(10) UNSIGNED NOT NULL,
    `order_id` INT(10) UNSIGNED NULL,
    `setting_id` INT(10) UNSIGNED NULL,
    `movement_type` VARCHAR(30) NOT NULL DEFAULT 'delivery_complete',
    `points_delta` INT NOT NULL,
    `balance_before` INT NOT NULL,
    `balance_after` INT NOT NULL,
    `movement_note` VARCHAR(255) NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_driver_points_movements_driver` (`driver_id`),
    KEY `idx_driver_points_movements_order` (`order_id`),
    KEY `idx_driver_points_movements_setting` (`setting_id`)
);
