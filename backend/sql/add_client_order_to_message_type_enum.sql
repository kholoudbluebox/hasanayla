-- Migration: Add 'client_order' to message_type enum in conversation_replies table
-- Description: Adds 'client_order' as a new message type for client-initiated orders
-- Date: 2025-01-23

-- Check current enum values
SET @current_enum = (
    SELECT COLUMN_TYPE 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'conversation_replies' 
    AND COLUMN_NAME = 'message_type'
    LIMIT 1
);

-- Check if 'client_order' already exists in enum
SET @client_order_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'conversation_replies' 
    AND COLUMN_NAME = 'message_type'
    AND COLUMN_TYPE LIKE '%client_order%'
);

-- Add 'client_order' to enum if it doesn't exist
SET @sql_add_enum = IF(@client_order_exists = 0,
    CONCAT('ALTER TABLE `conversation_replies` MODIFY COLUMN `message_type` ENUM(''text'',''voice'',''image'',''pdf'',''location'',''product'',''order'',''client_order'') NOT NULL DEFAULT ''text'''),
    'SELECT ''client_order already exists in message_type enum'' AS message'
);

PREPARE stmt FROM @sql_add_enum;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SELECT 'Migration completed successfully! client_order added to message_type enum.' AS status;
