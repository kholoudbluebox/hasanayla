-- Create driver points redemption/payment history tables

CREATE TABLE IF NOT EXISTS `driver_points_redemption_history` (
    `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    `driver_id` INT(10) UNSIGNED NOT NULL,
    `redeemed_points` INT NOT NULL,
    `cash_value` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `redemption_date` DATETIME NOT NULL,
    `status` VARCHAR(20) NOT NULL DEFAULT 'pending',
    `qr_code_data` LONGTEXT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_driver_redemption_driver` (`driver_id`),
    KEY `idx_driver_redemption_status` (`status`)
);

CREATE TABLE IF NOT EXISTS `driver_points_payment_history` (
    `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    `driver_id` INT(10) UNSIGNED NOT NULL,
    `paid_points` INT NOT NULL,
    `cash_value` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `status` VARCHAR(20) NOT NULL DEFAULT 'pending',
    `tran_ref` VARCHAR(100) NULL,
    `payment_response` LONGTEXT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_driver_payment_driver` (`driver_id`),
    KEY `idx_driver_payment_status` (`status`),
    KEY `idx_driver_payment_tran_ref` (`tran_ref`)
);
