<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

$job_id = isset($_POST['job_id']) ? intval($_POST['job_id']) : null;
$client_id = isset($_POST['client_id']) ? intval($_POST['client_id']) : null;
$complaint_text = isset($_POST['complaint_text']) ? trim($_POST['complaint_text']) : null;

if (!$job_id || !$client_id || !$complaint_text) {
    http_response_code(400);
    echo json_encode(['status'=>'error','message'=>'يرجى تعبئة جميع الحقول المطلوبة.']);
    exit;
}

try {
    // Insert complaint
    $stmt = $conn_pdo->prepare("
        INSERT INTO customer_complaints (job_id, client_id, complaint_text, created_at) 
        VALUES (:job_id, :client_id, :complaint_text, NOW())
    ");
    $stmt->execute([
        ':job_id' => $job_id,
        ':client_id' => $client_id,
        ':complaint_text' => $complaint_text
    ]);
    $complaint_id = $conn_pdo->lastInsertId();

    // Fetch client name
    $stmtClient = $conn_pdo->prepare("SELECT name FROM users WHERE id = :client_id");
    $stmtClient->execute([':client_id' => $client_id]);
    $client = $stmtClient->fetch(PDO::FETCH_ASSOC);
    $client_name = $client['name'] ?? 'غير معروف';

    // Fetch category name for notification
    $stmtCategory = $conn_pdo->prepare("SELECT name FROM categories WHERE id = :job_id");
    $stmtCategory->execute([':job_id' => $job_id]);
    $category = $stmtCategory->fetch(PDO::FETCH_ASSOC);
    $category_name = $category['name'] ?? '';

    $type = "complaint";
    $type_id = $complaint_id;

    // Fetch all admins (user_type_id = 1) and employees (user_type_id = 2) with job_id matching the complaint
    // For admins, send notification regardless of job_id
    // For employees, send notification only if their job_id matches the complaint's job_id
    $stmtRecipients = $conn_pdo->prepare("
        SELECT id, mobile_token, user_type_id, job_id 
        FROM users 
        WHERE (user_type_id = 1 OR (user_type_id = 2 AND job_id = :job_id))
        AND mobile_token IS NOT NULL 
        AND mobile_token != '' 
        AND mobile_token != 'null'
        AND (is_deleted = 0 OR is_deleted IS NULL)
        AND (is_blocked = 0 OR is_blocked IS NULL)
    ");
    $stmtRecipients->execute([':job_id' => $job_id]);
    $recipients = $stmtRecipients->fetchAll(PDO::FETCH_ASSOC);

    $client_name_en = $client_name;
    $category_suffix_ar = !empty($category_name) ? " - القسم: $category_name" : '';
    $category_suffix_en = !empty($category_name) ? " - Category: $category_name" : '';
    $notificationMessage = api_push_notification(
        'شكوى جديدة',
        'New complaint',
        "تم استلام شكوى من العميل $client_name" . $category_suffix_ar . ": \"$complaint_text\"",
        "A complaint was received from client $client_name_en" . $category_suffix_en . ": \"$complaint_text\"",
        [
            'complaint_id' => $complaint_id,
            'client_id' => (string)$client_id,
            'type' => (string)$type,
            'type_id' => (string)$type_id
        ]
    );

    // Send notification to all recipients
    $notification_count = 0;
    foreach ($recipients as $recipient) {
        $mobile_token = trim($recipient['mobile_token'] ?? '');
        if (!empty($mobile_token) && $mobile_token !== 'null') {
            // For admins, check if they want notifications for this category
            if ($recipient['user_type_id'] == 1) {
                $stmtNotifyCheck = $conn_pdo->prepare("SELECT notify_admin FROM categories WHERE id = :job_id LIMIT 1");
                $stmtNotifyCheck->execute([':job_id' => $job_id]);
                $notifyCheck = $stmtNotifyCheck->fetch(PDO::FETCH_ASSOC);
                if ($notifyCheck && $notifyCheck['notify_admin'] == 1) {
                    sendMobileNotification($notificationMessage, $mobile_token, 'type_id', $type_id);
                    $notification_count++;
                }
            } else {
                // For employees (user_type_id = 2), always send notification
                sendMobileNotification($notificationMessage, $mobile_token, 'type_id', $type_id);
                $notification_count++;
            }
        }
    }

    echo json_encode([
        'status'=>'success',
        'message'=>'تم إرسال الشكوى بنجاح.',
        'complaint_id' => $complaint_id,
        'client_id' => $client_id
    ]);

} catch(PDOException $e){
    error_log("Insert Complaint حدث خطأ غير متوقع. ".$e->getMessage());
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
?>
