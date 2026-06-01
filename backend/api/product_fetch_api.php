<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : null;
$client_id = isset($_POST['client_id']) ? intval($_POST['client_id']) : null;
$category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : null;
$job_id = isset($_POST['job_id']) ? intval($_POST['job_id']) : null;
$is_best_seller = isset($_POST['is_best_seller']) ? intval($_POST['is_best_seller']) : null;
$is_weekly_offer = isset($_POST['is_weekly_offer']) ? intval($_POST['is_weekly_offer']) : null;

try {
    $sql = "SELECT p.*, c.name as category_name, pc.id as main_category_id, pc.name as main_category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id=c.id
            LEFT JOIN categories pc ON c.parent_id = pc.id";
    $params = [];

    // Conversation category may be a parent (e.g. main farm) while products use leaf categories (parent_id = that category).
    // Match products in that category OR in any subcategory under it.
    if ($category_id !== null && $category_id > 0) {
        $sql .= " WHERE (p.category_id = :category_id OR c.parent_id = :category_id)";
        $params[':category_id'] = $category_id;
    }
    elseif ($is_best_seller !== null) {
        $sql .= " WHERE p.is_best_seller=:is_best_seller";
        $params[':is_best_seller'] = $is_best_seller;
    }
    elseif ($product_id !== null) {
        $sql .= " WHERE p.id=:product_id";
        $params[':product_id'] = $product_id;
    }
    elseif ($is_weekly_offer !== null) {
        $sql .= " WHERE p.is_weekly_offer=:is_weekly_offer";
        $params[':is_weekly_offer'] = $is_weekly_offer;
    }
    elseif ($client_id !== null) { // Only filter by is_fav if client_id is also provided
        $sql .= " JOIN favourites cf ON p.id = cf.product_id WHERE cf.client_id = :client_id";
        $params[':client_id'] = $client_id;
    }
    elseif ($job_id !== null) {
        $sql .= " WHERE c.parent_id=:job_id";
        $params[':job_id'] = $job_id;
    }
    $sql .= "  ORDER BY IFNULL(sort_order, 9999) ASC";

    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $additional_images_by_product = [];
    if (!empty($products)) {
        $product_ids = array_column($products, 'id');
        $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
        $stmt_img = $conn_pdo->prepare("SELECT product_id, image FROM product_images WHERE product_id IN ($placeholders) ORDER BY id ASC");
        $stmt_img->execute($product_ids);
        while ($img_row = $stmt_img->fetch(PDO::FETCH_ASSOC)) {
            $pid = $img_row['product_id'];
            if (!isset($additional_images_by_product[$pid])) {
                $additional_images_by_product[$pid] = [];
            }
            $additional_images_by_product[$pid][] = $img_row['image'];
        }
    }

    // fetch additional images for each product and calculate available quantity
    foreach ($products as &$product) {
        $product['additional_images'] = $additional_images_by_product[$product['id']] ?? [];
        
        // Calculate available quantity based on category parent_id
        // Use qty column instead of options JSON
        $category_parent_id = isset($product['main_category_id']) ? intval($product['main_category_id']) : null;
        
        // Get current qty from products table
        $current_qty = intval($product['qty'] ?? 0);
        
        // Calculate available quantity
        $available_quantity = $current_qty;
        
        if ($category_parent_id == 2) {
            // Events products: qty is already deducted temporarily, will be restored next day
            // The qty column already reflects the current available quantity
            $available_quantity = $current_qty;
        } elseif ($category_parent_id == 5) {
            // Baby products: qty is permanently deducted, current qty is the available quantity
            $available_quantity = $current_qty;
        }
        
        // Add available_quantity to product data
        $product['available_quantity'] = $available_quantity;
        $product['original_quantity'] = $current_qty; // For backward compatibility
    }

    // Check if product is favorited by the client
    if ($client_id > 0) {
        foreach ($products as &$product) {
            $favSql = "SELECT 1 FROM favourites WHERE client_id = ? AND product_id = ? LIMIT 1";
            $favStmt = $conn_pdo->prepare($favSql);
            $favStmt->execute([$client_id, $product['id']]);
            $product['is_favorite'] = $favStmt->fetchColumn() ? true : false;
        }
    }

    echo json_encode(['status'=>'success','data'=>$products]);
} catch(PDOException $e){
    error_log("Fetch Products حدث خطأ غير متوقع. ".$e->getMessage());
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
?>
