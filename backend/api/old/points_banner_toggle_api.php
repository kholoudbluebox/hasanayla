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
    echo json_encode(['status' => 'error', 'message' => 'User authentication required.']);
    exit;
}

// Verify user is admin
$user_check = $conn_pdo->prepare("SELECT user_type_id FROM users WHERE id = :user_id");
$user_check->execute([':user_id' => $user_id]);
$user_data = $user_check->fetch(PDO::FETCH_ASSOC);

if (!$user_data || intval($user_data['user_type_id']) !== 1) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Admin access only.']);
    exit;
}

$media_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$is_active = isset($_POST['is_active']) ? intval($_POST['is_active']) : 0;

if ($media_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Media ID is required.']);
    exit;
}

// Validate is_active (must be 0 or 1)
$is_active = ($is_active == 1) ? 1 : 0;

try {
    // Check if record exists
    $check_stmt = $conn_pdo->prepare("SELECT id FROM points_banner WHERE id = :id");
    $check_stmt->execute([':id' => $media_id]);
    $exists = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$exists) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Points banner not found.']);
        exit;
    }

    // Update is_active
    $update_stmt = $conn_pdo->prepare("UPDATE points_banner SET is_active = :is_active, updated_at = NOW() WHERE id = :id");
    $update_stmt->execute([
        ':is_active' => $is_active,
        ':id' => $media_id
    ]);

    echo json_encode([
        'status' => 'success',
        'message' => 'Points banner status updated successfully.',
        'data' => [
            'id' => $media_id,
            'is_active' => $is_active
        ]
    ]);
} catch (PDOException $e) {
    error_log("Points Banner Toggle Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
}

