<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.']);
    exit;
}

$client_id = isset($_POST['client_id']) ? intval($_POST['client_id']) : 0;

if ($client_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Client ID is required.']);
    exit;
}

try {
    // Get user points balance
    $stmt = $conn_pdo->prepare("SELECT points_balance, user_type_id FROM users WHERE id = :client_id");
    $stmt->execute([':client_id' => $client_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'User not found.']);
        exit;
    }
    
    $total_points = (int)($user['points_balance'] ?? 0);
    
    // Calculate withdrawable points (must be multiple of 100)
    // Minimum withdrawal: 100 points
    $withdrawable_points = floor($total_points / 100) * 100;
    
    // Calculate withdrawable cash value (100 points = 5 JOD)
    $withdrawable_cash = ($withdrawable_points / 100) * 5;
    
    echo json_encode([
        'status' => 'success',
        'data' => [
            'total_points' => $total_points,
            'withdrawable_points' => $withdrawable_points,
            'withdrawable_cash' => number_format($withdrawable_cash, 2, '.', ''),
            'conversion_rate' => '100 points = 5 JOD',
            'minimum_withdrawal' => 100
        ]
    ]);
    
} catch (PDOException $e) {
    error_log("Points Fetch Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
}

