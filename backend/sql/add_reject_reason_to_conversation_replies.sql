-- Add reject_reason column to conversation_replies for client_order rejections only.
-- client_order does not create a row in orders table, so rejection reason is stored here.
-- message_type 'order' is not affected (it continues to use message JSON / orders table).

ALTER TABLE conversation_replies
ADD COLUMN reject_reason VARCHAR(255) NULL DEFAULT NULL
COMMENT 'Rejection reason for client_order (when admin/employee rejects before approval)';
