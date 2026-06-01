<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'البيانات المحددة غير صحيحة.']);
    exit;
}

try {
    $check_table = $conn_pdo->query("SHOW TABLES LIKE 'driver_points_settings'");
    if (!$check_table || $check_table->rowCount() === 0) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'تعذر تحميل الإعدادات. يرجى المحاولة لاحقاً.']);
        exit;
    }

    $exists_stmt = $conn_pdo->prepare("SELECT id FROM driver_points_settings WHERE id = :id LIMIT 1");
    $exists_stmt->execute([':id' => $id]);
    if (!$exists_stmt->fetch(PDO::FETCH_ASSOC)) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'لم يتم العثور على الإعداد.']);
        exit;
    }

    $delete_stmt = $conn_pdo->prepare("DELETE FROM driver_points_settings WHERE id = :id");
    $delete_stmt->execute([':id' => $id]);

    echo json_encode([
        'status' => 'success',
        'message' => 'تم حذف الإعداد بنجاح.',
        'data' => ['id' => $id]
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
?>
