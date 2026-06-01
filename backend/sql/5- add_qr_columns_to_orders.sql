-- Migration: Add QR code columns to orders table
-- Date: 2025-01-01
-- Description: Adds qr_token and qr_image columns to store QR code information for orders

-- Check if columns already exist before adding them
SET @dbname = DATABASE();
SET @tablename = "orders";
SET @columnname1 = "qr_token";
SET @columnname2 = "qr_image";

-- Check if qr_token column exists
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (TABLE_SCHEMA = @dbname)
      AND (TABLE_NAME = @tablename)
      AND (COLUMN_NAME = @columnname1)
  ) > 0,
  "SELECT 'Column qr_token already exists in orders table.' AS message;",
  CONCAT("ALTER TABLE ", @tablename, " ADD COLUMN ", @columnname1, " VARCHAR(255) NULL COMMENT 'Unique QR code token for order verification' AFTER order_date;")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Check if qr_image column exists
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (TABLE_SCHEMA = @dbname)
      AND (TABLE_NAME = @tablename)
      AND (COLUMN_NAME = @columnname2)
  ) > 0,
  "SELECT 'Column qr_image already exists in orders table.' AS message;",
  CONCAT("ALTER TABLE ", @tablename, " ADD COLUMN ", @columnname2, " VARCHAR(255) NULL COMMENT 'QR code image filename stored in uploads folder' AFTER qr_token;")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Simple version (uncomment if you prefer a simpler approach without checks):
-- ALTER TABLE orders 
-- ADD COLUMN qr_token VARCHAR(255) NULL COMMENT 'Unique QR code token for order verification' AFTER order_date,
-- ADD COLUMN qr_image VARCHAR(255) NULL COMMENT 'QR code image filename stored in uploads folder' AFTER qr_token;

