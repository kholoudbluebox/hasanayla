-- Migration: Create periods table and add period columns to orders

SET @dbname = DATABASE();

-- 1) Create periods table if not exists
CREATE TABLE IF NOT EXISTS periods (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name_ar VARCHAR(100) NOT NULL,
  color_hex VARCHAR(20) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed default periods (safe insert)
INSERT INTO periods (name_ar, color_hex)
SELECT 'صباحا', '#4CAF50'
WHERE NOT EXISTS (SELECT 1 FROM periods WHERE name_ar = 'صباحا');

INSERT INTO periods (name_ar, color_hex)
SELECT 'مساءا', '#FFC107'
WHERE NOT EXISTS (SELECT 1 FROM periods WHERE name_ar = 'مساءا');

INSERT INTO periods (name_ar, color_hex)
SELECT 'صباحا + مساءا', '#F44336'
WHERE NOT EXISTS (SELECT 1 FROM periods WHERE name_ar = 'صباحا + مساءا');

-- 2) Add period column to orders if not exists
SET @tablename = "orders";
SET @col_period = "period";
SET @preparedStatement1 = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
   WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = @col_period) > 0,
  "SELECT 'Column period already exists.' AS message;",
  "ALTER TABLE orders ADD COLUMN period INT NULL COMMENT 'Reference to periods.id' AFTER order_date;"
));
PREPARE stmt1 FROM @preparedStatement1;
EXECUTE stmt1;
DEALLOCATE PREPARE stmt1;

-- 3) Add period_date column to orders if not exists
SET @col_period_date = "period_date";
SET @preparedStatement2 = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
   WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = @col_period_date) > 0,
  "SELECT 'Column period_date already exists.' AS message;",
  "ALTER TABLE orders ADD COLUMN period_date DATE NULL COMMENT 'Selected period date' AFTER period;"
));
PREPARE stmt2 FROM @preparedStatement2;
EXECUTE stmt2;
DEALLOCATE PREPARE stmt2;

SELECT 'Migration completed: periods table created and orders.period/orders.period_date added.' AS status;
