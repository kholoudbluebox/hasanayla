-- Points Banner Table Migration
-- This table stores banner image and video for AREPoints system on the home page
-- Only one record is allowed (single row constraint)
-- Single image and video for all languages

CREATE TABLE IF NOT EXISTS `points_banner` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `image` VARCHAR(255) NULL COMMENT 'Banner image file name (for all languages)',
  `video` VARCHAR(255) NULL COMMENT 'Banner video file name (for all languages)',
  `is_active` TINYINT(1) UNSIGNED DEFAULT 1 COMMENT '1 = active, 0 = inactive',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add constraint to ensure only one record exists
-- This is enforced at application level, but we can add a unique constraint on a constant
-- Note: MySQL doesn't support CHECK constraints well, so we'll enforce this in PHP

