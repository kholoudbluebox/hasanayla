<?php
/**
 * One-time script: backfill orders.category_id where it is NULL.
 * Uses the same logic as order creation: first product's category (parent or self), else creator's job_id.
 * Safe: only updates rows where category_id IS NULL and we can derive a value. No data overwritten otherwise.
 *
 * Run from browser: backend/scripts/backfill_order_category_id.php
 * Optional: ?dry_run=1 to only report what would be updated (no writes).
 */

// Dry run by default (no writes). To apply: browser ?run=1 or CLI: php backfill_order_category_id.php --execute
$dry_run = true;
if (php_sapi_name() === 'cli') {
    $dry_run = !in_array('--execute', $argv ?? []);
} else {
    if (isset($_GET['run']) && $_GET['run'] === '1') $dry_run = false;
    if (isset($_GET['dry_run']) && $_GET['dry_run'] === '1') $dry_run = true;
}

if (php_sapi_name() !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

include __DIR__ . '/../includes/functions.php';
global $conn_pdo;

$updated = 0;
$skipped_no_value = 0;
$errors = [];

// Get all orders with category_id IS NULL
$stmt = $conn_pdo->query("SELECT id, user_id FROM orders WHERE category_id IS NULL ORDER BY id ASC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Found " . count($orders) . " orders with category_id NULL.\n";

if ($dry_run) {
    echo "[DRY RUN] No changes will be written. Use ?run=1 (browser) or --execute (CLI) to apply.\n\n";
}

foreach ($orders as $order) {
    $order_id = (int) $order['id'];
    $user_id = (int) $order['user_id'];
    $resolved_category_id = null;

    // 1) From first order_detail that has a product_id -> product's category (parent or self)
    $details_stmt = $conn_pdo->prepare("
        SELECT od.product_id
        FROM order_details od
        WHERE od.order_id = :order_id AND od.product_id IS NOT NULL AND od.product_id > 0
        ORDER BY od.id ASC
        LIMIT 1
    ");
    $details_stmt->execute([':order_id' => $order_id]);
    $first = $details_stmt->fetch(PDO::FETCH_ASSOC);

    if ($first && (int)$first['product_id'] > 0) {
        $cat_stmt = $conn_pdo->prepare("
            SELECT COALESCE(NULLIF(c.parent_id, 0), c.id) AS category_id
            FROM products p
            JOIN categories c ON p.category_id = c.id
            WHERE p.id = :pid
            LIMIT 1
        ");
        $cat_stmt->execute([':pid' => (int)$first['product_id']]);
        $cat_row = $cat_stmt->fetch(PDO::FETCH_ASSOC);
        if ($cat_row && isset($cat_row['category_id']) && (int)$cat_row['category_id'] > 0) {
            $resolved_category_id = (int) $cat_row['category_id'];
        }
    }

    // 2) Fallback: creator's job_id
    if ($resolved_category_id === null && $user_id > 0) {
        $job_stmt = $conn_pdo->prepare("SELECT job_id FROM users WHERE id = :user_id LIMIT 1");
        $job_stmt->execute([':user_id' => $user_id]);
        $job_row = $job_stmt->fetch(PDO::FETCH_ASSOC);
        if ($job_row && isset($job_row['job_id']) && $job_row['job_id'] !== null && (int)$job_row['job_id'] > 0) {
            $resolved_category_id = (int) $job_row['job_id'];
        }
    }

    if ($resolved_category_id === null) {
        $skipped_no_value++;
        if ($dry_run) {
            echo "Order #$order_id: would skip (no product with category and user_id=$user_id has no job_id).\n";
        }
        continue;
    }

    if ($dry_run) {
        echo "Order #$order_id: would set category_id = $resolved_category_id.\n";
        $updated++;
        continue;
    }

    try {
        $up = $conn_pdo->prepare("UPDATE orders SET category_id = :category_id WHERE id = :id AND category_id IS NULL");
        $up->execute([
            ':category_id' => $resolved_category_id,
            ':id' => $order_id
        ]);
        if ($up->rowCount() > 0) {
            $updated++;
            echo "Order #$order_id: set category_id = $resolved_category_id.\n";
        }
    } catch (Exception $e) {
        $errors[] = "Order #$order_id: " . $e->getMessage();
    }
}

echo "\nDone. Updated: $updated. Skipped (no value): $skipped_no_value.\n";
if (!empty($errors)) {
    echo "Errors:\n" . implode("\n", $errors) . "\n";
}
