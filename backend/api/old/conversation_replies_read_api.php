<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST allowed.']);
    exit;
}

$conversation_id = isset($_POST['conversation_id']) ? intval($_POST['conversation_id']) : 0;
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

if ($conversation_id <= 0 || $user_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid conversation ID or user ID.']);
    exit;
}

try {
    // Get user's type to determine which messages to mark as read
    $user_type_sql = "SELECT user_type_id FROM users WHERE id = :user_id LIMIT 1";
    $user_type_stmt = $conn_pdo->prepare($user_type_sql);
    $user_type_stmt->execute([':user_id' => $user_id]);
    $user_type_data = $user_type_stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user_type_data) {
        echo json_encode(['status' => 'error', 'message' => 'User not found.']);
        exit;
    }
    
    $user_type_id = (int)$user_type_data['user_type_id'];
    
    // Build the UPDATE query based on user type
    // Client (type 3): only mark messages from admins/users (type 1 or 2) as read
    // Admin/User (type 1 or 2): only mark messages from clients (type 3) as read
    // Always exclude messages where sender_id = user_id (don't mark own messages as read)
    if ($user_type_id == 3) {
        // Client viewing: mark messages from admins/users (type 1 or 2) as read
        $sql = "UPDATE conversation_replies cr
                INNER JOIN users u_sender ON u_sender.id = cr.sender_id
                SET cr.is_read = 1 
                WHERE cr.conversation_id = :conversation_id 
                AND cr.sender_id != :user_id
                AND (u_sender.user_type_id = 1 OR u_sender.user_type_id = 2)";
    } else if ($user_type_id == 1 || $user_type_id == 2 || $user_type_id == 4) {
        // Admin/User viewing: mark messages from clients (type 3) as read
        $sql = "UPDATE conversation_replies cr
                INNER JOIN users u_sender ON u_sender.id = cr.sender_id
                SET cr.is_read = 1 
                WHERE cr.conversation_id = :conversation_id 
                AND cr.sender_id != :user_id
                AND u_sender.user_type_id = 3";
    } else {
        // Unknown user type, don't update anything
        $sql = "UPDATE conversation_replies 
                SET is_read = 1 
                WHERE conversation_id = :conversation_id 
                AND 1=0"; // Never match
    }
    
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute([
        ':conversation_id' => $conversation_id,
        ':user_id' => $user_id
    ]);

    // Send response immediately (before any slow operations)
    echo json_encode([
        'status' => 'success',
        'message' => 'Conversation replies marked as read.'
    ]);
    
    // Flush output to send response to client immediately
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } else {
        // Fallback for non-FastCGI environments
        if (ob_get_level() > 0) {
            ob_end_flush();
        }
        flush();
    }

    // Get conversation details to find affected users (after response sent)
    $conv_sql = "SELECT client_id, category_id FROM conversations WHERE id = :conversation_id LIMIT 1";
    $conv_stmt = $conn_pdo->prepare($conv_sql);
    $conv_stmt->execute([':conversation_id' => $conversation_id]);
    $conv_data = $conv_stmt->fetch(PDO::FETCH_ASSOC);
    
    $device_tokens = [];
    if ($conv_data) {
        $conv_client_id = (int)$conv_data['client_id'];
        $conv_category_id = (int)$conv_data['category_id'];
        
        // Get all admins, all users, and the client in this conversation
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
    
    // Send silent badge update notifications (after response already sent/flushed)
    // Short delay so UPDATE is committed and sendMobileNotification's badge query sees is_read = 1
    if (!empty($device_tokens)) {
        usleep(100000); // 0.1s - same as conversation_reply_api.php
        foreach ($device_tokens as $device_token) {
            if (!empty($device_token)) {
                try {
                    @sendMobileNotification(
                        ['data' => ['type' => 'badge_update']],
                        $device_token,
                        '',
                        '',
                        null,
                        true // silent = true for badge-only updates
                    );
                } catch (Exception $e) {
                    error_log("Badge notification error: " . $e->getMessage());
                }
            }
        }
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error.']);
}
?>
