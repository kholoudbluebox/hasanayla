<?php
/**
 * One-time script: backfill orders.category_id where it is NULL.
 * Uses the same logic as order creation:
 *   1) First product's category (from order_details -> products -> categories: COALESCE(parent_id, id))
 *   2) Else creator's job_id (orders.user_id -> users.job_id)
 * Only updates rows where category_id IS NULL. Safe to run multiple times.
 * Run from browser: backend/backfill_orders_category_id.php?key=backfill_2025
 * Dry run (no DB changes): add &dry=1 or use CLI: php backfill_orders_category_id.php --dry
 * Or CLI: php backend/backfill_orders_category_id.php
 */

// Optional: restrict to CLI or allow browser with a secret key
$allow_browser = true; // set false to only allow CLI
$secret = 'backfill_2025'; // change or use ?key=backfill_2025 when calling from browser

if (php_sapi_name() !== 'cli') {
    if (!$allow_browser) {
        http_response_code(403);
        die('Run this script from command line: php backfill_orders_category_id.php');
    }
    if (!isset($_GET['key']) || $_GET['key'] !== $secret) {
        http_response_code(403);
        die('Forbidden. Use ?key=' . $secret . ' to run.');
    }
    header('Content-Type: text/plain; charset=utf-8');
}

include __DIR__ . '/includes/functions.php';
global $conn_pdo;

$dry_run = isset($_GET['dry']) || (php_sapi_name() === 'cli' && in_array('--dry', $argv ?? []));

echo $dry_run ? "--- DRY RUN (no updates) ---\n" : "--- Backfilling orders.category_id ---\n";

// 1) Get all orders where category_id IS NULL
$stmt = $conn_pdo->query("SELECT id, user_id FROM orders WHERE category_id IS NULL ORDER BY id ASC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total_null = count($orders);
echo "Orders with category_id NULL: $total_null\n";

if ($total_null === 0) {
    echo "Nothing to do.\n";
    exit(0);
}

$updated = 0;
$from_product = 0;
$from_user_job = 0;
$unchanged = 0;
$updated_ids = [];

$get_category_from_product = $conn_pdo->prepare("
    SELECT COALESCE(NULLIF(c.parent_id, 0), c.id) AS category_id 
    FROM order_details od 
    JOIN products p ON od.product_id = p.id 
    JOIN categories c ON p.category_id = c.id 
    WHERE od.order_id = :order_id AND od.product_id IS NOT NULL AND od.product_id > 0 
    LIMIT 1
");
$get_user_job = $conn_pdo->prepare("SELECT job_id FROM users WHERE id = :user_id LIMIT 1");
$update_order = $conn_pdo->prepare("UPDATE orders SET category_id = :category_id WHERE id = :order_id AND category_id IS NULL");

foreach ($orders as $order) {
    $order_id = (int) $order['id'];
    $user_id = (int) $order['user_id'];
    $resolved = null;
    $source = null;

    // 1) Try first product's category (parent or self)
    $get_category_from_product->execute([':order_id' => $order_id]);
    $row = $get_category_from_product->fetch(PDO::FETCH_ASSOC);
    if ($row && isset($row['category_id']) && (int) $row['category_id'] > 0) {
        $resolved = (int) $row['category_id'];
        $source = 'product';
    }

    // 2) Else creator's job_id
    if ($resolved === null && $user_id > 0) {
        $get_user_job->execute([':user_id' => $user_id]);
        $job = $get_user_job->fetch(PDO::FETCH_ASSOC);
        if ($job && isset($job['job_id']) && $job['job_id'] !== null && (int) $job['job_id'] > 0) {
            $resolved = (int) $job['job_id'];
            $source = 'user_job';
        }
    }

    if ($resolved !== null && $resolved > 0) {
        if (!$dry_run) {
            $update_order->execute([':category_id' => $resolved, ':order_id' => $order_id]);
            if ($update_order->rowCount() > 0) {
                $updated++;
                if ($source === 'product') $from_product++;
                else $from_user_job++;
                $updated_ids[] = $order_id;
            } else {
                $unchanged++;
            }
        } else {
            $updated++;
            if ($source === 'product') $from_product++;
            else $from_user_job++;
            $updated_ids[] = $order_id;
        }
    } else {
        $unchanged++;
    }
}

if ($dry_run) {
    echo "Would update: $updated (from product: $from_product, from user job_id: $from_user_job). Would leave unchanged: $unchanged.\n";
    if (!empty($updated_ids)) {
        echo "Order IDs that would be updated: " . implode(', ', array_slice($updated_ids, 0, 50));
        if (count($updated_ids) > 50) echo " ... (+" . (count($updated_ids) - 50) . " more)";
        echo "\n";
    }
} else {
    echo "Updated: $updated (from product: $from_product, from user job_id: $from_user_job). Unchanged (no source): $unchanged.\n";
    if (!empty($updated_ids)) {
        echo "Updated order IDs: " . implode(', ', array_slice($updated_ids, 0, 50));
        if (count($updated_ids) > 50) echo " ... (+" . (count($updated_ids) - 50) . " more)";
        echo "\n";
    }
}

echo "Done.\n";
