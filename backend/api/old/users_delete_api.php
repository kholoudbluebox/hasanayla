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
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$phone = str_replace(' ', '', $phone); // Remove spaces from phone
$password_raw = isset($_POST['password']) ? trim($_POST['password']) : '';

if (empty($password_raw)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Password is required to delete account.']);
    exit;
}

if ($user_id <= 0 && empty($phone)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'User ID or phone number is required.']);
    exit;
}

try {
    // Get user data by user_id or phone and verify password
    if ($user_id > 0) {
        $stmt = $conn_pdo->prepare("SELECT id, password FROM users WHERE id = :user_id AND (is_deleted = 0 OR is_deleted IS NULL)");
        $stmt->execute([':user_id' => $user_id]);
    } else {
        $stmt = $conn_pdo->prepare("SELECT id, password FROM users WHERE phone = :phone AND (is_deleted = 0 OR is_deleted IS NULL)");
        $stmt->execute([':phone' => $phone]);
    }
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'User not found or already deleted.']);
        exit;
    }

    // Verify password for security
    if (!password_verify($password_raw, $user['password'])) {
        http_response_code(401);
        echo json_encode(['status' => 'error', 'message' => 'Invalid password. Account deletion requires password verification.']);
        exit;
    }

    // Soft delete: Set is_deleted = 1
    $update_stmt = $conn_pdo->prepare("UPDATE users SET is_deleted = 1, updated_at = NOW() WHERE id = :user_id");
    $update_stmt->execute([':user_id' => $user_id]);

    if ($update_stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'User not found or already deleted.']);
        exit;
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'Account deleted successfully.'
    ]);

} catch (PDOException $e) {
    error_log("Delete Account Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
}
?>

