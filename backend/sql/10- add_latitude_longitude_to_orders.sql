-- Migration: Add latitude and longitude columns to orders table
-- Description: Store delivery/order location (lat, long) with order for map display in chat and order details

SET @dbname = DATABASE();
SET @tablename = "orders";

-- Add latitude if not exists
SET @col_lat = "latitude";
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
   WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = @col_lat) > 0,
  "SELECT 'Column latitude already exists.' AS message;",
  "ALTER TABLE orders ADD COLUMN latitude DECIMAL(10,8) NULL COMMENT 'Order/delivery location latitude' AFTER address;"
));
PREPARE stmt FROM @preparedStatement;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add longitude if not exists
SET @col_lng = "longitude";
SET @preparedStatement2 = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
   WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = @col_lng) > 0,
  "SELECT 'Column longitude already exists.' AS message;",
  "ALTER TABLE orders ADD COLUMN longitude DECIMAL(11,8) NULL COMMENT 'Order/delivery location longitude' AFTER latitude;"
));
PREPARE stmt2 FROM @preparedStatement2;
EXECUTE stmt2;
DEALLOCATE PREPARE stmt2;

SELECT 'Migration completed: latitude and longitude added to orders.' AS status;
