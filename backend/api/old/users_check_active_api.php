<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

// Allow only POST method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.']);
    exit;
}

// Collect input
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

if (empty($user_id) || $user_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'User ID is required.']);
    exit;
}

try {
    // Find user by ID
    $sql = "SELECT id, is_active 
            FROM users
            WHERE id = :user_id AND (is_deleted = 0 OR is_deleted IS NULL)
            LIMIT 1";
    $stmt = $conn_pdo->prepare($sql);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // If no account found
    if (!$user) {
        http_response_code(404);
        echo json_encode([
            'status' => 'error', 
            'message' => 'User not found.',
            'is_active' => 0
        ]);
        exit;
    }

    // Return user active status
    $is_active = isset($user['is_active']) ? (int)$user['is_active'] : 1;
    
    echo json_encode([
        'status' => 'success',
        'is_active' => $is_active,
        'message' => $is_active == 0 ? 'Account is deactivated.' : 'Account is active.'
    ]);

} catch (PDOException $e) {
    error_log("Check Active Status Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'An error occurred. Please try again.']);
}
?>

