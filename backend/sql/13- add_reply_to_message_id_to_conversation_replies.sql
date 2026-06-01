-- Nullable self-reference: reply targets another message in the same conversation.
-- Safe to run once; skips if column already exists.

SET @dbname = DATABASE();
SET @tablename = 'conversation_replies';
SET @columnname = 'reply_to_message_id';
SET @preparedStatement = (SELECT IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
   WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = @columnname) > 0,
  'SELECT 1',
  CONCAT('ALTER TABLE ', @tablename, ' ADD COLUMN ', @columnname, ' INT UNSIGNED NULL DEFAULT NULL COMMENT ''ID of message being replied to'' AFTER conversation_id')
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Optional index for lookups (ignore error if exists)
-- CREATE INDEX idx_reply_to_message_id ON conversation_replies (reply_to_message_id);

SELECT 'Migration 13: reply_to_message_id on conversation_replies (if missing).' AS status;
