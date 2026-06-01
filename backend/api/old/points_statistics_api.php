<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.']);
    exit;
}

// Check if user is admin (user_type_id = 1)
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

if ($user_id <= 0) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'User ID is required.']);
    exit;
}

try {
    // Verify user is admin
    $stmt = $conn_pdo->prepare("SELECT user_type_id FROM users WHERE id = :user_id");
    $stmt->execute([':user_id' => $user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user || $user['user_type_id'] != 1) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Access denied. Admin only.']);
        exit;
    }
    
    // Get total remaining points (sum of all users' points_balance)
    $stmt = $conn_pdo->prepare("
        SELECT COALESCE(SUM(points_balance), 0) AS total_remaining_points 
        FROM users 
        WHERE user_type_id = 3 AND (is_deleted = 0 OR is_deleted IS NULL)
    ");
    $stmt->execute();
    $remaining_result = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_remaining_points = (int)($remaining_result['total_remaining_points'] ?? 0);
    
    // Get total redeemed points (sum of completed redemptions)
    $stmt = $conn_pdo->prepare("
        SELECT COALESCE(SUM(redeemed_points), 0) AS total_redeemed_points 
        FROM points_redemption_history 
        WHERE status = 'completed'
    ");
    $stmt->execute();
    $redeemed_result = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_redeemed_points = (int)($redeemed_result['total_redeemed_points'] ?? 0);
    
    // Calculate total points (remaining + redeemed)
    $total_points = $total_remaining_points + $total_redeemed_points;
    
    // Calculate percentages for chart
    $remaining_percentage = $total_points > 0 ? round(($total_remaining_points / $total_points) * 100, 2) : 0;
    $redeemed_percentage = $total_points > 0 ? round(($total_redeemed_points / $total_points) * 100, 2) : 0;
    
    echo json_encode([
        'status' => 'success',
        'data' => [
            'total_points' => $total_points,
            'total_remaining_points' => $total_remaining_points,
            'total_redeemed_points' => $total_redeemed_points,
            'remaining_percentage' => $remaining_percentage,
            'redeemed_percentage' => $redeemed_percentage
        ]
    ]);
    
} catch (PDOException $e) {
    error_log("Points Statistics Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
}
?>
