-- Migration: Add QR code columns to orders table (Simple Version)
-- Date: 2025-01-01
-- Description: Adds qr_token and qr_image columns to store QR code information for orders
-- 
-- Usage: Execute this file in your MySQL database
-- Note: If columns already exist, you may get an error. Use add_qr_columns_to_orders.sql for safe execution.

ALTER TABLE orders 
ADD COLUMN qr_token VARCHAR(255) NULL COMMENT 'Unique QR code token for order verification' AFTER order_date,
ADD COLUMN qr_image VARCHAR(255) NULL COMMENT 'QR code image filename stored in uploads folder' AFTER qr_token;

