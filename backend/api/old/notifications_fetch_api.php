<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

try {
    $product_id  = isset($_GET['product_id']) ? intval($_GET['product_id']) : null;
    $category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : null;

    // Base query
    $sql = "SELECT n.id,
                   n.type_id,
                   nt.name AS type_name,
                   n.title,
                   n.description,
                   n.image,
                   n.product_id,
                   n.category_id,
                   n.created_at,
                   n.updated_at
            FROM notifications n
            JOIN notification_type nt ON n.type_id = nt.id
            WHERE 1=1";

    $params = [];

    // Apply filters if provided
    if (!empty($product_id)) {
        $sql .= " AND n.product_id = :product_id";
        $params[':product_id'] = $product_id;
    }
    if (!empty($category_id)) {
        $sql .= " AND n.category_id = :category_id";
        $params[':category_id'] = $category_id;
    }

    $sql .= " ORDER BY n.created_at DESC";

    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute($params);

    $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success',
        'data'   => $notifications
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
