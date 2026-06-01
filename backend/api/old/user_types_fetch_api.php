<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST or GET method is allowed.']);
    exit;
}

try {
    $sql = "SELECT id, type_name FROM user_types ORDER BY id ASC";
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute();
    $user_types = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'status' => 'success',
        'data' => $user_types
    ]);
} catch (PDOException $e) {
    error_log("User Types Fetch Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
}
?>
