<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

// Allow only POST method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

// Collect input
$user_id = isset($_POST['id']) ? trim($_POST['id']) : '';


if (empty($user_id)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'لم يتم التعرف على المستخدم. يرجى تسجيل الدخول.']);
    exit;
}

try {
    // Find user by phone only
    $sql = "SELECT id, name, phone, mobile_token, is_blocked, user_type_id 
            FROM users
            WHERE id = :user_id
            LIMIT 1";
    $stmt = $conn_pdo->prepare($sql);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'لم يتم العثور على المستخدم.', 'is_blocked' => 0]);
        exit;
    }
    $is_blocked = isset($user['is_blocked']) ? (int)$user['is_blocked'] : 0;
    echo json_encode(['status' => 'success', 'is_blocked' => $is_blocked]);

} catch (PDOException $e) {
    error_log("Login حدث خطأ غير متوقع. " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى. حاول مرة اخرى.']);
}
?>
