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
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

if (empty($user_id) || $user_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'لم يتم التعرف على المستخدم. يرجى تسجيل الدخول.']);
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
            'message' => 'لم يتم العثور على المستخدم.',
            'is_active' => 0
        ]);
        exit;
    }

    // Return user active status
    $is_active = isset($user['is_active']) ? (int)$user['is_active'] : 1;
    
    echo json_encode([
        'status' => 'success',
        'is_active' => $is_active,
        'message' => $is_active == 0 ? 'تم تعطيل حسابك. يرجى التواصل مع الدعم.' : 'الحساب نشط.'
    ]);

} catch (PDOException $e) {
    error_log("Check Active Status حدث خطأ غير متوقع. " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى.']);
}
?>

