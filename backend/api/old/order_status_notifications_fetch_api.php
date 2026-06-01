<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.']);
    exit;
}

$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$user_type_id = isset($_POST['user_type_id']) ? intval($_POST['user_type_id']) : 0;

if ($user_id <= 0 || ($user_type_id != 1 && $user_type_id != 2)) {
    echo json_encode(['status' => 'success', 'data' => []]);
    exit;
}

try {
    $check_table = $conn_pdo->query("SHOW TABLES LIKE 'order_status_website_notifications'");
    if (!$check_table || $check_table->rowCount() == 0) {
        echo json_encode(['status' => 'success', 'data' => []]);
        exit;
    }

    $sql = "SELECT id, user_id, order_id, order_serial, client_name, status_id, created_at
            FROM order_status_website_notifications
            WHERE user_id = :user_id
            ORDER BY id DESC
            LIMIT 20";
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute([':user_id' => $user_id]);
    $list = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['status' => 'success', 'data' => $list]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage(), 'data' => []]);
}
