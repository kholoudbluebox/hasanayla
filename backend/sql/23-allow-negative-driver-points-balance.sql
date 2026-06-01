-- Allow negative points balances for drivers when points effect is "decrease".
-- Previous schema used UNSIGNED, which prevented storing values below zero.

ALTER TABLE `users`
MODIFY COLUMN `points_balance` INT(11) NOT NULL DEFAULT 0;

