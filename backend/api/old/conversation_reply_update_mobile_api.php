<?php
header('Content-Type: application/json');
include "../includes/functions.php"; // assumes $conn and insert_query() are available

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.']);
    exit;
}

$reply_id = isset($_POST['reply_id']) ? intval($_POST['reply_id']) : 0;
$order_status = isset($_POST['order_status']) ? intval($_POST['order_status']) : 0; // optional 1 approved, 2 rejected
$client_id = isset($_POST['client_id']) ? intval($_POST['client_id']) : 0; // who is sending the message (client or user/admin)
$message_type = $_POST['message_type'] ?? 'order';
$reject_reason = isset($_POST['reject_reason']) ? trim($_POST['reject_reason']) : null; // rejection reason for order
$conversation_id = get_col('conversation_replies', 'conversation_id', 'id', $reply_id);
$category_id = get_col('conversations', 'category_id', 'id', $conversation_id);
$is_fav = get_col('conversations', 'is_favorite', 'id', $conversation_id);

// Validate required fields
if (!$reply_id || !$client_id) {
    echo json_encode(['status' => 'error', 'message' => 'Missing reply_id or client_id.']);
    exit;
}

// Get the current message and message_type
$sql_get_message = "SELECT message, message_type FROM conversation_replies WHERE id = $reply_id";
$result_get_message = mysqli_query($conn, $sql_get_message);
$current_message = null;
$reply_message_type = null;
if ($result_get_message && mysqli_num_rows($result_get_message) > 0) {
    $row = mysqli_fetch_assoc($result_get_message);
    $current_message = $row['message'];
    $reply_message_type = isset($row['message_type']) ? trim($row['message_type']) : null;
}

// If approving (status = 1) and order_id is provided, update the message JSON with order_id
$order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;

if ($order_status == 1 && $order_id > 0 && $current_message) {
    // Try to parse as JSON (for order messages)
    $message_data = json_decode($current_message, true);
    if ($message_data && is_array($message_data)) {
        // Update the order_id in the JSON
        $message_data['order_id'] = (string)$order_id;
        
        // Get serial number from orders table
        global $conn_pdo;
        if (isset($conn_pdo)) {
            $serial_stmt = $conn_pdo->prepare("SELECT serial FROM orders WHERE id = :order_id");
            $serial_stmt->execute([':order_id' => $order_id]);
            $serial_result = $serial_stmt->fetch(PDO::FETCH_ASSOC);
            if ($serial_result && !empty($serial_result['serial'])) {
                $message_data['serial'] = $serial_result['serial'];
            }
        }
        
        $updated_message = json_encode($message_data);
        
        // Update both order_status and message with order_id and serial
        $reply_update = "UPDATE conversation_replies SET `order_status` = $order_status, `message` = '" . mysqli_real_escape_string($conn, $updated_message) . "' WHERE id = $reply_id";
    } else {
        // Not JSON, just update order_status
        $reply_update = "UPDATE conversation_replies SET `order_status` = $order_status WHERE id = $reply_id";
    }
} elseif ($order_status == 2 && $reject_reason !== null && !empty(trim($reject_reason))) {
    $reject_reason_esc = mysqli_real_escape_string($conn, trim($reject_reason));
    // client_order: store reject_reason in column only (no orders table row exists)
    if ($reply_message_type === 'client_order') {
        $reply_update = "UPDATE conversation_replies SET `order_status` = $order_status, `reject_reason` = '$reject_reason_esc' WHERE id = $reply_id";
    } else {
        // message_type order: keep existing behavior (update message JSON only, do not affect order flow)
        if ($current_message) {
            $message_data = json_decode($current_message, true);
            if ($message_data && is_array($message_data)) {
                $message_data['reject_reason'] = trim($reject_reason);
                $updated_message = json_encode($message_data);
                $reply_update = "UPDATE conversation_replies SET `order_status` = $order_status, `message` = '" . mysqli_real_escape_string($conn, $updated_message) . "' WHERE id = $reply_id";
            } else {
                $reply_update = "UPDATE conversation_replies SET `order_status` = $order_status WHERE id = $reply_id";
            }
        } else {
            $reply_update = "UPDATE conversation_replies SET `order_status` = $order_status WHERE id = $reply_id";
        }
    }
} else {
    // Just update order_status
    $reply_update = "UPDATE conversation_replies SET `order_status` = $order_status WHERE id = $reply_id";
}

if (mysqli_query($conn, $reply_update)) {


    /*** Mobile Notification Part ***/
    $send_to = 'user';
        
    // Fetch recipients
    $device_ids = [];
    $user_sql = "SELECT id, mobile_token, user_type_id, job_id FROM users 
                WHERE (user_type_id = 2 AND job_id = $category_id) OR (user_type_id = 1)"; // include admins and users
    $user_result = mysqli_query($conn, $user_sql);

    while ($row = mysqli_fetch_assoc($user_result)) {
        if ($row['user_type_id'] == 1) {
            // Check if admin wants notifications for this category
            $cat_check_sql = "SELECT notify_admin FROM categories 
                            WHERE id = '$category_id' LIMIT 1";
            $cat_check_res = mysqli_query($conn, $cat_check_sql);
            if ($cat_check_res) {
                $cat_row = mysqli_fetch_assoc($cat_check_res);
                if ($cat_row && $cat_row['notify_admin'] == 1) {
                    $device_ids[] = $row['mobile_token'];
                }
            }
        } else {
            // user_type_id = 2, always send
            $device_ids[] = $row['mobile_token'];
        }
    }

    // Get sender info
    $user_info_sql = "SELECT name, image FROM users WHERE id = $client_id";
    $user_info_res = mysqli_query($conn, $user_info_sql);
    $user_info = mysqli_fetch_assoc($user_info_res);
    $user_name = $user_info['name'] ?? '';
    $user_image = $user_info['image'] ?? '';

    // Send notifications to admins/users (who performed action or need to know)
    foreach ($device_ids as $device_id) {
        if ($device_id) {
            if ($order_status == 1) {
                $title = 'تمت الموافقة على الطلب.';
                $message = 'تمت الموافقة على الطلب من ' . $user_name . '.';
            } elseif ($order_status == 2) {
                $title = 'تم رفض الطلب.';
                $message = 'تم رفض الطلب من ' . $user_name . '.';
            } else {
                $title = 'لديك رسالة جديدة.';
            }
            $notificationMessage = [
                'message' => $message,
                'title'   => $title,
                'data'    => [
                    'conversation_id' => $conversation_id,
                    'is_fav' => $is_fav,
                    'name' => $user_name,
                    'image' => $user_image,
                ]
            ];
            sendMobileNotification($notificationMessage, $device_id, 'conversation_id', $conversation_id);
        }
    }

    // When order is approved (order_status == 1): notify the client
    if ($order_status == 1) {
        $conv_client_id = get_col('conversations', 'client_id', 'id', $conversation_id);
        if ($conv_client_id) {
            $client_token_sql = "SELECT mobile_token FROM users WHERE id = " . intval($conv_client_id) . " AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'";
            $client_token_res = mysqli_query($conn, $client_token_sql);
            if ($client_token_res && $row_client = mysqli_fetch_assoc($client_token_res)) {
                $client_token = trim($row_client['mobile_token'] ?? '');
                if ($client_token) {
                    $clientNotification = [
                        'message' => 'تمت الموافقة على طلبك من قبل ' . $user_name,
                        'title'   => 'تمت الموافقة على الطلب',
                        'data'    => [
                            'conversation_id' => $conversation_id,
                            'is_fav' => $is_fav,
                            'name' => $user_name,
                            'image' => $user_image,
                        ]
                    ];
                    sendMobileNotification($clientNotification, $client_token, 'conversation_id', $conversation_id);
                }
            }
        }
    }

    // When client_order is rejected: notify the client and the conversation user
    if ($order_status == 2 && $reply_message_type === 'client_order') {
        $conv_client_id = get_col('conversations', 'client_id', 'id', $conversation_id);
        if ($conv_client_id) {
            $client_token_sql = "SELECT mobile_token FROM users WHERE id = " . intval($conv_client_id) . " AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'";
            $client_token_res = mysqli_query($conn, $client_token_sql);
            if ($client_token_res && $row_client = mysqli_fetch_assoc($client_token_res)) {
                $client_token = trim($row_client['mobile_token'] ?? '');
                if ($client_token) {
                    $reject_title = 'تم رفض طلبك';
                    $reject_body = 'تم رفض طلبك من قبل الإدارة.' . ($reject_reason ? ' السبب: ' . mb_substr($reject_reason, 0, 100) : '');
                    $clientNotification = [
                        'message' => $reject_body,
                        'title'   => $reject_title,
                        'data'    => [
                            'conversation_id' => $conversation_id,
                            'is_fav' => $is_fav,
                            'name' => $user_name,
                            'image' => $user_image,
                        ]
                    ];
                    sendMobileNotification($clientNotification, $client_token, 'conversation_id', $conversation_id);
                }
            }
        }
        // Notify the user (conversations.user_id) assigned to this conversation
        $conv_user_id = get_col('conversations', 'user_id', 'id', $conversation_id);
        if ($conv_user_id) {
            $user_token_sql = "SELECT mobile_token FROM users WHERE id = " . intval($conv_user_id) . " AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'";
            $user_token_res = mysqli_query($conn, $user_token_sql);
            if ($user_token_res && $row_user = mysqli_fetch_assoc($user_token_res)) {
                $user_token = trim($row_user['mobile_token'] ?? '');
                if ($user_token) {
                    $user_reject_title = 'تم رفض الطلب';
                    $user_reject_body = 'تم رفض طلب العميل من قبل ' . $user_name . ($reject_reason ? '. السبب: ' . mb_substr($reject_reason, 0, 80) : '');
                    $userNotification = [
                        'message' => $user_reject_body,
                        'title'   => $user_reject_title,
                        'data'    => [
                            'conversation_id' => $conversation_id,
                            'is_fav' => $is_fav,
                            'name' => $user_name,
                            'image' => $user_image,
                        ]
                    ];
                    sendMobileNotification($userNotification, $user_token, 'conversation_id', $conversation_id);
                }
            }
        }
    }
    /*** End Mobile Notification Part ***/

    // Website toast is shown by polling order_status_changes_fetch_api (no notification table)

    echo json_encode(['status' => 'success', 'conversation_id' => $conversation_id, 'reply_id' => $reply_id, 'order_status' => $order_status]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to insert message.']);
}
