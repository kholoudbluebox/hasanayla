-- AREPoints System Migration
-- Add points_balance to users table
ALTER TABLE `users` 
ADD COLUMN `points_balance` INT(11) UNSIGNED DEFAULT 0 AFTER `is_active`;

-- Create points_redemption_history table
CREATE TABLE IF NOT EXISTS `points_redemption_history` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_id` INT(11) UNSIGNED NOT NULL,
  `redeemed_points` INT(11) NOT NULL,
  `cash_value` DECIMAL(10,2) NOT NULL,
  `redemption_date` DATETIME NOT NULL,
  `status` ENUM('pending', 'approved', 'completed', 'cancelled') DEFAULT 'pending',
  `qr_code_data` TEXT NULL,
  `transaction_id` VARCHAR(255) NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_client_id` (`client_id`),
  KEY `idx_status` (`status`),
  KEY `idx_redemption_date` (`redemption_date`),
  CONSTRAINT `fk_points_redemption_client` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Initialize points_balance for existing users (set to 0)
UPDATE `users` SET `points_balance` = 0 WHERE `points_balance` IS NULL;

