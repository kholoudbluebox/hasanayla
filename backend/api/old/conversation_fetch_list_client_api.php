<?php
header('Content-Type: application/json');
include "../includes/functions.php"; // assumes $conn and $conn_pdo are initialized
global $conn_pdo;

// Get client_id from query string
$client_id = isset($_POST['client_id']) ? intval($_POST['client_id']) : 0;
$job_id = isset($_POST['job_id']) ? trim($_POST['job_id']) : '';


if ($client_id === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Missing or invalid client_id']);
    exit;
}

// Blocked clients cannot load conversations or use chat
$block_check = mysqli_query($conn, "SELECT is_blocked FROM users WHERE id = $client_id LIMIT 1");
if ($block_check && $row = mysqli_fetch_assoc($block_check) && isset($row['is_blocked']) && $row['is_blocked'] == 1) {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['status' => 'error', 'message' => 'Access denied. You are blocked.', 'is_blocked' => 1]);
    exit;
}

if ($job_id != '') {
    $jod_id_where = " AND conversations.category_id = $job_id ";
} else {
    $jod_id_where = "";
}
$conversations = [];

$sql = "SELECT 
            conversations.id AS conversation_id,
            users.name AS client_name,
            users.phone AS client_phone,
            categories.name AS category_name,
            (SELECT image FROM users WHERE id = conversations.client_id) AS client_image,
            (SELECT image FROM users WHERE id = conversations.user_id) AS user_image,
            conversations.client_id,
            conversations.user_id,
            conversations.category_id as job_id,
            COALESCE(users.points_balance, 0) AS client_points_balance,
            COALESCE((SELECT MAX(created_at) FROM conversation_replies WHERE conversation_id = conversations.id), conversations.created_at) AS last_message_time
        FROM conversations
        JOIN users ON users.id = conversations.client_id
        JOIN categories ON categories.id = conversations.category_id
        WHERE conversations.client_id = $client_id $jod_id_where 
        ORDER BY last_message_time DESC, conversations.id DESC";

$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $conversation_id = $row['conversation_id'];

        // Get replies with order payment_method_id (so chat can hide Pay Now when order is paid)
        $replies_sql = "SELECT cr.id, cr.message, cr.sender_id, (SELECT name FROM users WHERE id = cr.sender_id) AS senderName, cr.created_by, cr.created_at, cr.attachment_path, cr.message_type, cr.order_status, cr.reject_reason, cr.is_read, cr.latitude, cr.longitude, u_sender.user_type_id AS sender_user_type_id,
                        CAST(o.payment_method_id AS CHAR) AS payment_method_id, CAST(o.latitude AS CHAR) AS order_latitude, CAST(o.longitude AS CHAR) AS order_longitude
                        FROM conversation_replies cr
                        LEFT JOIN users u_sender ON u_sender.id = cr.sender_id
                        LEFT JOIN orders o ON o.id = CASE WHEN cr.message LIKE '{%' THEN CAST(JSON_UNQUOTE(JSON_EXTRACT(cr.message, '$.order_id')) AS UNSIGNED) ELSE NULL END
                        WHERE cr.conversation_id = $conversation_id
                        ORDER BY cr.created_at ASC";
        $replies_result = mysqli_query($conn, $replies_sql);

        $replies = [];
        if ($replies_result) {
            while ($reply = mysqli_fetch_assoc($replies_result)) {
                $reject_reason = isset($reply['reject_reason']) && $reply['reject_reason'] !== '' && $reply['reject_reason'] !== null ? trim($reply['reject_reason']) : null;
                $payment_method = isset($reply['payment_method_id']) && $reply['payment_method_id'] !== '' && $reply['payment_method_id'] !== null ? trim($reply['payment_method_id']) : null;
                if (!empty($reply['message'])) {
                    $decoded = json_decode($reply['message'], true);
                    if (is_array($decoded)) {
                        if ($reject_reason !== null) {
                            $decoded['reject_reason'] = $reject_reason;
                        } elseif (!array_key_exists('reject_reason', $decoded)) {
                            $decoded['reject_reason'] = null;
                        }
                        if ($payment_method !== null) {
                            $decoded['payment_method_id'] = $payment_method;
                        }
                        // Merge order location from orders table into message JSON (always set keys for frontend)
                        $order_lat = isset($reply['order_latitude']) && $reply['order_latitude'] !== '' && $reply['order_latitude'] !== null ? $reply['order_latitude'] : null;
                        $order_lng = isset($reply['order_longitude']) && $reply['order_longitude'] !== '' && $reply['order_longitude'] !== null ? $reply['order_longitude'] : null;
                        $decoded['latitude'] = $order_lat;
                        $decoded['longitude'] = $order_lng;
                        $reply['message'] = json_encode($decoded);
                    }
                }
                // Replace/read attachments in message.products from order_detail_attachments when message has order_id (only if table exists; old orders stay as-is)
                if (!empty($reply['message'])) {
                    $decoded = json_decode($reply['message'], true);
                    if (is_array($decoded) && !empty($decoded['order_id'])) {
                        $order_id_msg = is_numeric($decoded['order_id']) ? (int)$decoded['order_id'] : (int)trim((string)$decoded['order_id']);
                        if ($order_id_msg > 0) {
                            $check_table = $conn_pdo->query("SHOW TABLES LIKE 'order_detail_attachments'");
                            if ($check_table && $check_table->rowCount() > 0) {
                                $details_sql = "SELECT id, order_id, attachment FROM order_details WHERE order_id = ? ORDER BY id ASC";
                                $details_stmt = mysqli_prepare($conn, $details_sql);
                                mysqli_stmt_bind_param($details_stmt, "i", $order_id_msg);
                                mysqli_stmt_execute($details_stmt);
                                $details_result = mysqli_stmt_get_result($details_stmt);
                                $order_details = [];
                                while ($d = mysqli_fetch_assoc($details_result)) {
                                    $order_details[] = $d;
                                }
                                mysqli_stmt_close($details_stmt);
                                if (!empty($order_details)) {
                                    $attachments_by_detail_id = [];
                                    $detail_ids = array_column($order_details, 'id');
                                    $ph = implode(',', array_fill(0, count($detail_ids), '?'));
                                    $att_sql = "SELECT order_detail_id, attachment FROM order_detail_attachments WHERE order_detail_id IN ($ph) ORDER BY order_detail_id, id ASC";
                                    $att_stmt = $conn_pdo->prepare($att_sql);
                                    $att_stmt->execute($detail_ids);
                                    while ($ar = $att_stmt->fetch(PDO::FETCH_ASSOC)) {
                                        $oid = (int)$ar['order_detail_id'];
                                        if (!isset($attachments_by_detail_id[$oid])) {
                                            $attachments_by_detail_id[$oid] = [];
                                        }
                                        $attachments_by_detail_id[$oid][] = $ar['attachment'];
                                    }
                                    $products = isset($decoded['products']) && is_array($decoded['products']) ? $decoded['products'] : [];
                                    foreach ($order_details as $i => $detail_row) {
                                        $detail_id = (int)$detail_row['id'];
                                        $attachments = $attachments_by_detail_id[$detail_id] ?? [];
                                        if (empty($attachments) && !empty($detail_row['attachment'])) {
                                            $attachments = [$detail_row['attachment']];
                                        }
                                        if (isset($products[$i])) {
                                            $products[$i]['attachments'] = $attachments;
                                            $products[$i]['attachment'] = !empty($attachments) ? $attachments[0] : ($products[$i]['attachment'] ?? null);
                                        }
                                    }
                                    $decoded['products'] = $products;
                                    $reply['message'] = json_encode($decoded);
                                }
                            }
                        }
                    }
                }
                $replies[] = $reply;
            }
        }

        $conversations[] = [
            'conversation_id' => $conversation_id,
            'client_name' => $row['client_name'],
            'client_phone' => $row['client_phone'] ?? '',
            'client_image' => $row['client_image'],
            'user_image' => $row['user_image'],
            'client_id' => $row['client_id'],
            'user_id' => $row['user_id'],
            'job_id' => $row['job_id'],
            'category_name' => $row['category_name'],
            'client_points_balance' => isset($row['client_points_balance']) ? (int)$row['client_points_balance'] : 0,
            'replies' => $replies
        ];
    }
}

echo json_encode($conversations);

// Flush output to send response immediately
if (function_exists('fastcgi_finish_request')) {
    fastcgi_finish_request();
} else {
    // For non-FastCGI environments, try to flush output
    if (ob_get_level() > 0) {
        ob_end_flush();
    }
    flush();
}

// Send badge update notification to all users in the background (after response is sent)
$device_ids = [];
$is_deleted = 0;
$is_blocked = 0;
$sqlClientDeviceId = "SELECT mobile_token FROM users WHERE is_deleted = ? AND is_blocked = ? AND mobile_token IS NOT NULL AND mobile_token != ''";
$stmtClientDeviceId = mysqli_prepare($conn, $sqlClientDeviceId);
if ($stmtClientDeviceId) {
    mysqli_stmt_bind_param($stmtClientDeviceId, "ii", $is_deleted, $is_blocked);
    mysqli_stmt_execute($stmtClientDeviceId);
    $resClientDeviceId = mysqli_stmt_get_result($stmtClientDeviceId);
    while ($rowDevice = mysqli_fetch_assoc($resClientDeviceId)) {
        if (!empty($rowDevice['mobile_token'])) {
            $device_ids[] = $rowDevice['mobile_token'];
        }
    }
    mysqli_free_result($resClientDeviceId);
    mysqli_stmt_close($stmtClientDeviceId);
}

// BADGE UPDATES DISABLED - This was causing infinite loops and server overload
// Badge counts are fetched by the app when needed via conversation_unread_count.php
// Removed the loop that was sending badge updates to all users
