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
$user_id      = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$password_raw = isset($_POST['password']) ? trim($_POST['password']) : null;

if ($user_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid user ID.']);
    exit;
}

try {
    $fields = [];
    $params = [];

    if ($password_raw !== null && $password_raw !== '') {
        $fields[] = "password = :password";
        $params[':password'] = password_hash($password_raw, PASSWORD_DEFAULT);
    }

    if (empty($fields)) {
        echo json_encode(['status' => 'error', 'message' => 'No fields to update.']);
        exit;
    }

    $params[':user_id'] = $user_id;

    $sql = "UPDATE users SET " . implode(", ", $fields) . ", updated_at = NOW() WHERE id = :user_id";
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute($params);

    // Fetch updated record
    $stmt_user = $conn_pdo->prepare("SELECT id, name, phone, job_id, image, mobile_token FROM users WHERE id = :id");
    $stmt_user->execute([':id' => $user_id]);
    $updated_user = $stmt_user->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'status'  => 'success',
        'message' => 'Password reset successfully.',
        'password' => $password_raw,
        'encrypted_password' => password_hash($password_raw, PASSWORD_DEFAULT),
        'data'    => $updated_user
    ]);

} catch (PDOException $e) {
    error_log("User Update Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
}
?>
