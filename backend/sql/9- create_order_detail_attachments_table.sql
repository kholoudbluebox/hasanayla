-- Create order_detail_attachments table for multiple attachments per product
-- This allows each product in an order to have multiple attachments

SET @table_exists = (
    SELECT COUNT(*) 
    FROM information_schema.TABLES 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'order_detail_attachments'
);

SET @sql = IF(@table_exists = 0,
    'CREATE TABLE `order_detail_attachments` (
        `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
        `order_detail_id` INT(10) UNSIGNED NOT NULL COMMENT ''Reference to order_details.id'',
        `attachment` VARCHAR(255) NOT NULL COMMENT ''File name/path of the attachment'',
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `idx_order_detail_id` (`order_detail_id`),
        CONSTRAINT `fk_order_detail_attachments_order_detail` 
            FOREIGN KEY (`order_detail_id`) 
            REFERENCES `order_details` (`id`) 
            ON DELETE CASCADE 
            ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT=''Attachments for order details (multiple attachments per product)'';',
    'SELECT ''Table order_detail_attachments already exists'' AS message'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
