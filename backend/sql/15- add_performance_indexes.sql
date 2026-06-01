-- Add lightweight performance indexes used by chat/order/product flows

-- products.category_id
SET @idx_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'products'
      AND INDEX_NAME = 'idx_products_category_id'
);
SET @sql_idx = IF(
    @idx_exists = 0,
    'ALTER TABLE `products` ADD INDEX `idx_products_category_id` (`category_id`)',
    'SELECT ''Index idx_products_category_id already exists'' AS message'
);
PREPARE stmt FROM @sql_idx; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- products.sort_order
SET @idx_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'products'
      AND INDEX_NAME = 'idx_products_sort_order'
);
SET @sql_idx = IF(
    @idx_exists = 0,
    'ALTER TABLE `products` ADD INDEX `idx_products_sort_order` (`sort_order`)',
    'SELECT ''Index idx_products_sort_order already exists'' AS message'
);
PREPARE stmt FROM @sql_idx; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- categories.parent_id
SET @idx_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'categories'
      AND INDEX_NAME = 'idx_categories_parent_id'
);
SET @sql_idx = IF(
    @idx_exists = 0,
    'ALTER TABLE `categories` ADD INDEX `idx_categories_parent_id` (`parent_id`)',
    'SELECT ''Index idx_categories_parent_id already exists'' AS message'
);
PREPARE stmt FROM @sql_idx; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- product_images.product_id
SET @idx_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'product_images'
      AND INDEX_NAME = 'idx_product_images_product_id'
);
SET @sql_idx = IF(
    @idx_exists = 0,
    'ALTER TABLE `product_images` ADD INDEX `idx_product_images_product_id` (`product_id`)',
    'SELECT ''Index idx_product_images_product_id already exists'' AS message'
);
PREPARE stmt FROM @sql_idx; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- favourites(client_id, product_id)
SET @idx_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'favourites'
      AND INDEX_NAME = 'idx_favourites_client_product'
);
SET @sql_idx = IF(
    @idx_exists = 0,
    'ALTER TABLE `favourites` ADD INDEX `idx_favourites_client_product` (`client_id`, `product_id`)',
    'SELECT ''Index idx_favourites_client_product already exists'' AS message'
);
PREPARE stmt FROM @sql_idx; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- order_details.order_id
SET @idx_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'order_details'
      AND INDEX_NAME = 'idx_order_details_order_id'
);
SET @sql_idx = IF(
    @idx_exists = 0,
    'ALTER TABLE `order_details` ADD INDEX `idx_order_details_order_id` (`order_id`)',
    'SELECT ''Index idx_order_details_order_id already exists'' AS message'
);
PREPARE stmt FROM @sql_idx; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- order_details.product_id
SET @idx_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'order_details'
      AND INDEX_NAME = 'idx_order_details_product_id'
);
SET @sql_idx = IF(
    @idx_exists = 0,
    'ALTER TABLE `order_details` ADD INDEX `idx_order_details_product_id` (`product_id`)',
    'SELECT ''Index idx_order_details_product_id already exists'' AS message'
);
PREPARE stmt FROM @sql_idx; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- product_quantity_deductions composite reset index
SET @idx_exists = (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'product_quantity_deductions'
      AND INDEX_NAME = 'idx_pqd_reset_lookup'
);
SET @sql_idx = IF(
    @idx_exists = 0,
    'ALTER TABLE `product_quantity_deductions` ADD INDEX `idx_pqd_reset_lookup` (`deduction_date`, `is_temporary`, `category_parent_id`, `product_id`)',
    'SELECT ''Index idx_pqd_reset_lookup already exists'' AS message'
);
PREPARE stmt FROM @sql_idx; EXECUTE stmt; DEALLOCATE PREPARE stmt;
