<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

$message_file_name = null;

// Handle image upload if provided
if (isset($_FILES['message']) && $_FILES['message']['error'] === UPLOAD_ERR_OK) {
    $tmp_name = $_FILES['message']['tmp_name'];
    $original_name = $_FILES['message']['name'];
    $message_file_name = time() . "_" . preg_replace('/\s+/', '_', basename($original_name));
    $target_path = "../uploads/" . $message_file_name;

    $image_info = getimagesize($tmp_name);
    if ($image_info !== false) {
        $width = $image_info[0];
        $height = $image_info[1];

        // Minimal dimension check
        if ($width >= 50 && $height >= 50) {
            move_uploaded_file($tmp_name, $target_path);
        } else {
            $message_file_name = null;
        }
    } else {
        $message_file_name = null;
    }
}

if (!$message_file_name) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'يرجى اختيار صورة صالحة للرسالة.']);
    exit;
}

try {
    // Update latest message (or create if table empty)
    $stmt = $conn_pdo->prepare("SELECT id FROM welcome_message ORDER BY id DESC LIMIT 1");
    $stmt->execute();
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        $stmt = $conn_pdo->prepare("UPDATE welcome_message SET message = :message, updated_at = NOW() WHERE id = :id");
        $stmt->execute([':message' => $message_file_name, ':id' => $existing['id']]);
    } else {
        $stmt = $conn_pdo->prepare("INSERT INTO welcome_message (message) VALUES (:message)");
        $stmt->execute([':message' => $message_file_name]);
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'تم تحديث رسالة الترحيب بنجاح.',
        'data' => ['message' => $message_file_name]
    ]);

} catch (PDOException $e) {
    error_log("Update Welcome Message حدث خطأ غير متوقع. " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
?>
