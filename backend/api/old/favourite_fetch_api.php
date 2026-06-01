<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

$client_id = isset($_POST['client_id']) ? trim($_POST['client_id']) : '';

try {
    // Step 1: Base query
    $sql = "SELECT f.id AS favourite_id,
                   f.product_id,
                   p.name AS product_name,
                   p.main_image AS product_image,
                   p.*, c.name as category_name, (SELECT id FROM categories WHERE id = c.parent_id) as main_category_id, (SELECT name FROM categories WHERE id = c.parent_id) as main_category_name,
                   f.client_id,
                   u.name AS client_name,
                   f.created_at,
                   f.updated_at
            FROM favourites f
            JOIN products p ON f.product_id = p.id
            JOIN users u ON f.client_id = u.id
            JOIN categories c ON p.category_id=c.id
            WHERE f.is_favourite = 1 ";

    // Step 2: Optional filter by client_id
    if (!empty($client_id)) {
        $sql .= " AND f.client_id = :client_id";
    }

    $stmt = $conn_pdo->prepare($sql);

    if (!empty($client_id)) {
        $stmt->bindParam(':client_id', $client_id, PDO::PARAM_INT);
    }

    $stmt->execute();
    $favourites = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // fetch additional images for each product
    foreach ($favourites as &$favourite) {
        $stmt_img = $conn_pdo->prepare("SELECT image FROM product_images WHERE product_id=:pid");
        $stmt_img->execute([':pid'=>$favourite['product_id']]);
        $favourite['additional_images'] = $stmt_img->fetchAll(PDO::FETCH_COLUMN);
    }
    echo json_encode([
        'status' => 'success',
        'data'   => $favourites
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
