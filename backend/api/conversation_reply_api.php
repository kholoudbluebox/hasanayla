<?php
header('Content-Type: application/json');
include "../includes/functions.php"; // assumes $conn and insert_query() are available

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

$client_id       = $_POST['client_id'] ?? null;
$real_estate_id  = $_POST['real_estate_id'] ?? null;
$reservation_id  = $_POST['reservation_id'] ?? null;
$message         = $_POST['message'] ?? '';
$created_by      = $_POST['created_by'] ?? 'system';
$conversation_type = $_POST['conversation_type'] ?? null;
$category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : null;

if (!$client_id || !$real_estate_id || !$message) {
    echo json_encode(['status' => 'error', 'message' => 'يرجى تعبئة جميع الحقول المطلوبة.']);
    exit;
}

// Check if conversation exists
$sql = "SELECT id FROM conversations 
        WHERE client_id = '$client_id' AND real_estate_id = '$real_estate_id' 
        LIMIT 1";
$existingConv = get_record($sql);

if ($existingConv) {
    $conversation_id = $existingConv['id'];
} else {
    $conv_insert = "INSERT INTO conversations (client_id, real_estate_id, reservation_id, conversation_type, created_at, category_id) 
                    VALUES ('$client_id', '$real_estate_id', " . ($reservation_id ? "'$reservation_id'" : "NULL") . ", 
                    " . ($conversation_type ? "'$conversation_type'" : "NULL") . ", NOW(), " . ($category_id ? "'$category_id'" : "NULL") . ")";
    $conversation_id = insert_query($conv_insert);
}

if ($conversation_id) {
    $reply_insert = "INSERT INTO conversation_replies (conversation_id, sender_id, message, created_by, created_at) 
                     VALUES ('$conversation_id', '$client_id', '$message', '$created_by', NOW())";

    if (mysqli_query($conn, $reply_insert)) {
        /*** Mobile Notification Part: client <-> admin/user ***/
        $conv_sql = "SELECT client_id, category_id FROM conversations WHERE id = :conversation_id LIMIT 1";
        $conv_stmt = $conn_pdo->prepare($conv_sql);
        $conv_stmt->execute([':conversation_id' => $conversation_id]);
        $conv_data = $conv_stmt->fetch(PDO::FETCH_ASSOC);
        
        $conv_client_id = $conv_data ? (int)$conv_data['client_id'] : 0;
        $conv_category_id = $conv_data ? (int)$conv_data['category_id'] : 0;
        $is_from_client = ($created_by == $client_id || $created_by === 'system' || (is_numeric($created_by) && (int)$created_by === (int)$client_id));
        
        if ($is_from_client) {
            // Message from client -> notify admin and user (by category)
            $recipient_sql = "SELECT u.mobile_token FROM users u
                WHERE (u.user_type_id = 1 OR (u.user_type_id = 2 AND u.job_id = :cat_id))
                AND u.mobile_token IS NOT NULL AND u.mobile_token != '' AND u.mobile_token != 'null'
                AND (u.is_deleted = 0 OR u.is_deleted IS NULL) AND (u.is_blocked = 0 OR u.is_blocked IS NULL)";
            if ($conv_category_id > 0) {
                $recipient_stmt = $conn_pdo->prepare($recipient_sql);
                $recipient_stmt->execute([':cat_id' => $conv_category_id]);
            } else {
                $recipient_stmt = $conn_pdo->query("SELECT mobile_token FROM users WHERE user_type_id = 1 AND mobile_token IS NOT NULL AND mobile_token != '' AND (is_deleted = 0 OR is_deleted IS NULL) AND (is_blocked = 0 OR is_blocked IS NULL)");
            }
            if (isset($recipient_stmt) && $recipient_stmt) {
                $msg_short = mb_strlen($message) > 80 ? mb_substr($message, 0, 80) . '...' : $message;
            $notificationMessage = api_push_notification(
                'لديك رسالة جديدة',
                'You have a new message',
                $msg_short,
                $msg_short,
                ['conversation_id' => $conversation_id]
            );
                while ($row = $recipient_stmt->fetch(PDO::FETCH_ASSOC)) {
                    $device_id = trim($row['mobile_token'] ?? '');
                    if ($device_id) {
                        sendMobileNotification($notificationMessage, $device_id, 'conversation_id', $conversation_id);
                    }
                }
            }
        } else {
            // Message from admin/user -> notify client
            $sqlClientDeviceId = "SELECT mobile_token FROM users WHERE id = :cid LIMIT 1";
            $stmtClient = $conn_pdo->prepare($sqlClientDeviceId);
            $stmtClient->execute([':cid' => $conv_client_id]);
            $client_row = $stmtClient->fetch(PDO::FETCH_ASSOC);
            $device_id = $client_row ? trim($client_row['mobile_token'] ?? '') : null;
            if ($device_id) {
                $notificationMessage = api_push_chat_notification(
                    $message,
                    ['conversation_id' => $conversation_id]
                );
                sendMobileNotification($notificationMessage, $device_id, 'conversation_id', $conversation_id);
            }
        }
        
        $device_tokens = [];
        if ($conv_data) {
            $conv_category_id = (int)$conv_data['category_id'];
            $user_sql = "SELECT mobile_token FROM users 
                        WHERE (
                            user_type_id = 1
                            OR user_type_id = 2
                            OR (user_type_id = 3 AND id = :conv_client_id)
                        )
                        AND mobile_token IS NOT NULL 
                        AND mobile_token != '' 
                        AND (is_deleted = 0 OR is_deleted IS NULL)
                        AND (is_blocked = 0 OR is_blocked IS NULL)
                        ORDER BY user_type_id ASC";
            $user_stmt = $conn_pdo->prepare($user_sql);
            $user_stmt->execute([
                ':conv_client_id' => $conv_client_id
            ]);
            while ($row = $user_stmt->fetch(PDO::FETCH_ASSOC)) {
                if (!empty($row['mobile_token'])) {
                    $device_tokens[] = $row['mobile_token'];
                }
            }
        }
        echo json_encode(['status' => 'success', 'conversation_id' => $conversation_id]);
        // Send silent badge update notifications (non-blocking since response already sent)
        // Each notification will calculate the actual badge count for that user
        // Small delay to ensure database changes are committed and visible
        if (!empty($device_tokens)) {
            // Small delay to ensure PDO changes are committed and visible to mysqli queries
            usleep(100000); // 0.1 second delay
            
            foreach ($device_tokens as $device_token) {
                if (!empty($device_token)) {
                    // Send badge update - the function will calculate the actual badge count
                    // The badge count will reflect the updated read status
                    // Use silent = true to trigger badge-only update logic
                    sendMobileNotification(
                        ['data' => ['type' => 'badge_update']], 
                        $device_token, 
                        '', 
                        '', 
                        null, 
                        true // silent = true for badge-only updates
                    );
                }
            }
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'تعذر إرسال الرسالة. يرجى المحاولة مرة أخرى.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'تعذر فتح المحادثة. يرجى المحاولة مرة أخرى.']);
}
?>
