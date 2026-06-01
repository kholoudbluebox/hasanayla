<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.']);
    exit;
}

$qr_token = isset($_POST['qr_token']) ? trim($_POST['qr_token']) : '';
$scanned_by = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

if (empty($qr_token)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'QR token is required.']);
    exit;
}

if ($scanned_by <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'User ID is required.']);
    exit;
}

try {
    $conn_pdo->beginTransaction();
    
    // Find order by QR token
    $stmt = $conn_pdo->prepare("
        SELECT id, is_scanned, scanned_by 
        FROM orders 
        WHERE qr_token = :qr_token 
        FOR UPDATE
    ");
    $stmt->execute([':qr_token' => $qr_token]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        $conn_pdo->rollBack();
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Order not found.']);
        exit;
    }
    
    // Check if already scanned
    if ($order['is_scanned'] == 1) {
        $conn_pdo->rollBack();
        echo json_encode([
            'status' => 'success',
            'message' => 'Order already scanned.',
            'data' => [
                'order_id' => $order['id'],
                'is_scanned' => 1,
                'scanned_by' => $order['scanned_by']
            ]
        ]);
        exit;
    }
    
    // Update order as scanned
    $update_stmt = $conn_pdo->prepare("
        UPDATE orders 
        SET is_scanned = 1, 
            scanned_by = :scanned_by,
            updated_at = NOW()
        WHERE id = :order_id
    ");
    $update_stmt->execute([
        ':scanned_by' => $scanned_by,
        ':order_id' => $order['id']
    ]);
    
    $conn_pdo->commit();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Order scanned successfully.',
        'data' => [
            'order_id' => $order['id'],
            'is_scanned' => 1,
            'scanned_by' => $scanned_by
        ]
    ]);
    
} catch (PDOException $e) {
    $conn_pdo->rollBack();
    error_log("Order QR Scan Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
}

