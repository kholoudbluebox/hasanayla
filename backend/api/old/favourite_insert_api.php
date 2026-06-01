<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.']);
    exit;
}

$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$client_id  = isset($_POST['client_id']) ? intval($_POST['client_id']) : 0;

if ($product_id <= 0 || $client_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Product ID and Client ID are required.']);
    exit;
}

try {
    // Check if already exists
    $check = $conn_pdo->prepare("SELECT id FROM favourites WHERE product_id = :product_id AND client_id = :client_id");
    $check->execute([':product_id' => $product_id, ':client_id' => $client_id]);
    if ($check->fetch()) {
        // If it exists, delete it
        $delete = $conn_pdo->prepare("DELETE FROM favourites WHERE product_id = :product_id AND client_id = :client_id");
        $delete->execute([':product_id' => $product_id, ':client_id' => $client_id]);
        echo json_encode(['status' => 'success', 'message' => 'Product removed from favourites.']);
        exit;
    }

    $sql = "INSERT INTO favourites (product_id, client_id, is_favourite, created_at, updated_at) 
            VALUES (:product_id, :client_id, 1, NOW(), NOW())";
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute([':product_id' => $product_id, ':client_id' => $client_id]);

    echo json_encode([
        'status' => 'success',
        'message' => 'Product added to favourites.',
        'data' => [
            'id'         => $conn_pdo->lastInsertId(),
            'product_id' => $product_id,
            'client_id'  => $client_id,
            'is_favourite' => 1
        ]
    ]);
} catch (PDOException $e) {
    error_log("Add Favourite Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
}
