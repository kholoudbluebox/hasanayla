<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'Only POST method is allowed.']);
    exit;
}

$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
if ($product_id <= 0) {
    http_response_code(400);
    echo json_encode(['status'=>'error','message'=>'Invalid product ID.']);
    exit;
}

try {
    $stmt = $conn_pdo->prepare("DELETE FROM products WHERE id=:product_id");
    $stmt->execute([':product_id'=>$product_id]);

    echo json_encode(['status'=>'success','message'=>'Product deleted successfully.']);
} catch(PDOException $e){
    error_log("Delete Product Error: ".$e->getMessage());
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>'Database error occurred.']);
}
?>
