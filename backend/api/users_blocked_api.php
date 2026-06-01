<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

$user_id   = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$block     = isset($_POST['block']) ? intval($_POST['block']) : null; // 1 = block, 0 = unblock
$reason    = trim($_POST['reason'] ?? '');
$by = isset($_POST['by']) ? intval($_POST['by']) : null; // who is make this action reqiured


try {
    // Initialize variables
    $block_time = null;
    $user = null;
    $userby = null;

    // Only admin (user_type_id = 1) can unblock
    if ($block == 0 && $by > 0) {
        $stmtBy = $conn_pdo->prepare("SELECT user_type_id FROM users WHERE id = :id");
        $stmtBy->execute([':id' => $by]);
        $byRow = $stmtBy->fetch(PDO::FETCH_ASSOC);
        if (!$byRow || (int)($byRow['user_type_id'] ?? 0) !== 1) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'ليس لديك صلاحية لإلغاء الحظر.']);
            exit;
        }
    }

    // Update user block status
    $sql = "UPDATE users SET is_blocked = :block, reason = :reason, blocked_by = :blocked_by, updated_at = NOW() WHERE id = :user_id";
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute([':block' => $block, ':reason' => $reason, ':blocked_by' => $by, ':user_id' => $user_id]);

    // Get user's name for response
    $stmtUser = $conn_pdo->prepare("SELECT name FROM users WHERE id = :id");
    $stmtUser->execute([':id' => $user_id]);
    $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

    // Get admin name for response
    $stmtby = $conn_pdo->prepare("SELECT name FROM users WHERE id = :id");
    $stmtby->execute([':id' => $by]);
    $userby = $stmtby->fetch(PDO::FETCH_ASSOC);

    // Send notification to admin if user is blocked
    if ($block == 1) {
        $block_time = date('Y-m-d H:i:s');

        $type = "block";
        $type_id = $user_id;
        if ($user && $userby) {
            $notificationMessage = api_push_notification(
                'تم حظر العميل',
                'Client blocked',
                'تم حظر العميل ' . $user['name'] . ' بتاريخ ' . $block_time . ' بواسطة ' . $userby['name'] . ($reason ? ' مع السبب: ' . $reason : ''),
                'Client ' . $user['name'] . ' was blocked on ' . $block_time . ' by ' . $userby['name'] . ($reason ? '. Reason: ' . $reason : ''),
                [
                    'blocked_user_id' => (string)$user_id,
                    'type' => (string)$type,
                    'type_id' => (string)$type_id
                ]
            );

            $admin_id = 1;
            $stmtAdmin = $conn_pdo->prepare("SELECT mobile_token FROM users WHERE id = :id");
            $stmtAdmin->execute([':id' => $admin_id]);
            $admin = $stmtAdmin->fetch(PDO::FETCH_ASSOC);

            if ($admin && !empty($admin['mobile_token'])) {
                sendMobileNotification($notificationMessage, $admin['mobile_token'], 'type_id', $type_id, 'id', $type_id);
            }
        }
    }

    echo json_encode([
        'status' => 'success',
        'message' => $block ? 'تم حظر المستخدم.' : 'تم إلغاء حظر المستخدم.',
        'blocked_user_id' => $user_id,
        'name' => $user['name'] ?? '',
        'reason' => $reason,
        'block_time' => $block_time,
        'by' => $userby['name'] ?? '',
        'by_id' => $by
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
?>
