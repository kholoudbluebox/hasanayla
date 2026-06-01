<?php
/**
 * Daily Cron Job: Reset temporary quantity deductions for party products (parent_id = 2)
 * 
 * This script should be run daily (e.g., via cron job at midnight) to reset
 * temporary quantity deductions for party products back to their original values.
 * 
 * Usage (via cron):
 * 0 0 * * * /usr/bin/php /path/to/backend/cron/reset_party_quantities.php
 * 
 * Or run manually:
 * php backend/cron/reset_party_quantities.php
 */

// Set timezone
date_default_timezone_set('Asia/Amman');

// Include database connection
require_once __DIR__ . '/../includes/functions.php';

global $conn_pdo;

try {
    echo "[" . date('Y-m-d H:i:s') . "] Starting party product quantity reset...\n";
    
    // Reset temporary event deductions once their stored order date has passed.
    $today = date('Y-m-d');
    
    // Get all temporary deductions due before today for events products (parent_id = 2)
    // Restore products.qty using logged deducted quantities
    $sql = "SELECT 
                pqd.product_id,
                SUM(pqd.quantity_deducted) as total_deductions
            FROM product_quantity_deductions pqd
            WHERE pqd.deduction_date < :today
            AND pqd.is_temporary = 1
            AND pqd.category_parent_id = 2
            GROUP BY pqd.product_id";
    
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute([':today' => $today]);
    $deductions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($deductions)) {
        echo "[" . date('Y-m-d H:i:s') . "] No temporary deductions due before $today. Nothing to reset.\n";
        exit(0);
    }
    
    echo "[" . date('Y-m-d H:i:s') . "] Found " . count($deductions) . " temporary deduction groups due before $today.\n";
    
    $reset_count = 0;
    
    $processed_products = [];
    foreach ($deductions as $deduction) {
        $product_id = intval($deduction['product_id']);
        $total_deductions = intval($deduction['total_deductions']);
        // Get current product qty
        $sql_product = "SELECT qty FROM products WHERE id = :product_id";
        $stmt_product = $conn_pdo->prepare($sql_product);
        $stmt_product->execute([':product_id' => $product_id]);
        $product = $stmt_product->fetch(PDO::FETCH_ASSOC);
        
        if (!$product) {
            echo "[" . date('Y-m-d H:i:s') . "] Warning: Product ID $product_id not found. Skipping.\n";
            continue;
        }
        
        $current_qty = max(0, intval($product['qty'] ?? 0));
        // Restore only expired event deductions so future-date bookings remain reserved.
        $restored_qty = $current_qty + $total_deductions;

        $sql_update = "UPDATE products SET qty = :qty WHERE id = :product_id";
        $stmt_update = $conn_pdo->prepare($sql_update);
        $stmt_update->execute([
            ':qty' => $restored_qty,
            ':product_id' => $product_id
        ]);
        
        echo "[" . date('Y-m-d H:i:s') . "] Product ID $product_id: Restoring $total_deductions units (from $current_qty to $restored_qty).\n";
        $processed_products[$product_id] = true;
        
        $reset_count++;
    }

    // Delete temporary deduction records for processed products that were due before today
    foreach (array_keys($processed_products) as $product_id) {
        $sql_delete = "DELETE FROM product_quantity_deductions 
                       WHERE product_id = :product_id 
                       AND deduction_date < :today 
                       AND is_temporary = 1 
                       AND category_parent_id = 2";
        $stmt_delete = $conn_pdo->prepare($sql_delete);
        $stmt_delete->execute([
            ':product_id' => $product_id,
            ':today' => $today
        ]);
    }
    
    echo "[" . date('Y-m-d H:i:s') . "] Reset completed. $reset_count products restored.\n";
    exit(0);
    
} catch (PDOException $e) {
    echo "[" . date('Y-m-d H:i:s') . "] ERROR: " . $e->getMessage() . "\n";
    exit(1);
} catch (Exception $e) {
    echo "[" . date('Y-m-d H:i:s') . "] ERROR: " . $e->getMessage() . "\n";
    exit(1);
}

