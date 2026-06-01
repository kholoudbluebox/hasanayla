<?php
header('Content-Type: application/json');
include "../includes/functions.php"; // assumes $conn and $conn_pdo are initialized
global $conn_pdo;

$job_id = isset($_POST['job_id']) ? trim($_POST['job_id']) : '';
$conversation_id = isset($_POST['conversation_id']) ? trim($_POST['conversation_id']) : '';
$is_favorite = isset($_POST['is_favorite']) ? trim($_POST['is_favorite']) : '';
$is_blocked = isset($_POST['is_blocked']) ? trim($_POST['is_blocked']) : '';
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$user_type_id = isset($_POST['user_type_id']) ? intval($_POST['user_type_id']) : 0;

// If user_type_id is not provided and user_id > 0, fetch user_type_id and job_id from users table
if ($user_type_id === 0 && $user_id > 0) {
    $user_query = "SELECT user_type_id, job_id FROM users WHERE id = ?";
    $user_stmt = mysqli_prepare($conn, $user_query);
    if ($user_stmt) {
        mysqli_stmt_bind_param($user_stmt, "i", $user_id);
        mysqli_stmt_execute($user_stmt);
        $user_result = mysqli_stmt_get_result($user_stmt);
        if ($user_row = mysqli_fetch_assoc($user_result)) {
            $user_type_id = intval($user_row['user_type_id']);
            // If job_id is not provided and user has a job_id, use it
            if (empty($job_id) && !empty($user_row['job_id'])) {
                $job_id = $user_row['job_id'];
            }
        }
        mysqli_stmt_close($user_stmt);
    }
}

// Get user's job_id for filtering when user_type_id === 2
$user_job_id = null;
if ($user_type_id === 2 && $user_id > 0) {
    $user_job_query = "SELECT job_id FROM users WHERE id = ?";
    $user_job_stmt = mysqli_prepare($conn, $user_job_query);
    if ($user_job_stmt) {
        mysqli_stmt_bind_param($user_job_stmt, "i", $user_id);
        mysqli_stmt_execute($user_job_stmt);
        $user_job_result = mysqli_stmt_get_result($user_job_stmt);
        if ($user_job_row = mysqli_fetch_assoc($user_job_result)) {
            $user_job_id = !empty($user_job_row['job_id']) ? intval($user_job_row['job_id']) : null;
        }
        mysqli_stmt_close($user_job_stmt);
    }
}

if(isset($_POST['conversation_id'])){
    $sql = "SELECT 
            CAST(conversations.id AS CHAR) AS conversation_id,
            CAST(users.name AS CHAR) AS client_name,
            CAST(users.phone AS CHAR) AS client_phone,
            CAST((SELECT image FROM users WHERE id = conversations.client_id) AS CHAR) AS client_image,
            CAST((SELECT image FROM users WHERE id = conversations.user_id) AS CHAR) AS user_image,
            CAST(conversations.client_id AS CHAR) as client_id,
            CAST(conversations.user_id AS CHAR) as user_id,
            CAST(conversations.category_id AS CHAR) as job_id,
            CAST(categories.name AS CHAR) AS category_name,
            COALESCE(users.points_balance, 0) AS client_points
        FROM conversations
        JOIN users ON users.id = conversations.client_id
        JOIN categories ON categories.id = conversations.category_id WHERE 1 ";
}else{
$sql = "SELECT 
            CAST(conversations.id AS CHAR) AS conversation_id,
            CAST(users.name AS CHAR) AS client_name,
            CAST(users.phone AS CHAR) AS client_phone,
            CAST((SELECT image FROM users WHERE id = conversations.client_id) AS CHAR) AS client_image,
            CAST((SELECT image FROM users WHERE id = conversations.user_id) AS CHAR) AS user_image,
            CAST(conversations.client_id AS CHAR) as client_id,
            CAST(conversations.user_id AS CHAR) as user_id,
            CAST(conversations.category_id AS CHAR) as job_id,
            CAST(categories.name AS CHAR) AS category_name,
            COALESCE(users.points_balance, 0) AS client_points,
            COUNT(conversation_replies.id) as message_count
        FROM conversations
        JOIN users ON users.id = conversations.client_id
        JOIN categories ON categories.id = conversations.category_id
        LEFT JOIN conversation_replies ON conversation_replies.conversation_id = conversations.id
        WHERE (users.is_deleted = 0 OR users.is_deleted IS NULL) ";
}
$params = [];
$types = '';

// Conditional filtering for user_type_id === 2
if ($user_type_id === 2 && $user_job_id !== null) {
    $sql .= " AND conversations.category_id = ?";
    $params[] = $user_job_id;
    $types .= 'i';
} elseif (!empty($job_id)) {
    // Use existing job_id parameter filter for other user types
    $sql .= " AND conversations.category_id = ?";
    $params[] = $job_id;
    $types .= 's';
}
if (!empty($conversation_id)) {
    $sql .= " AND conversations.id = ?";
    $params[] = $conversation_id;
    $types .= 's';
}
if ($is_favorite != '' && ($is_favorite == 0 || $is_favorite == 1)) {
    $sql .= " AND conversations.is_favorite = ?";
    $params[] = $is_favorite;
    $types .= 's';
}
if ($is_blocked != '' && ($is_blocked == 0 || $is_blocked == 1)) {
    $sql .= " AND users.is_blocked = ?";
    $params[] = $is_blocked;
    $types .= 's';
}
if(isset($_POST['conversation_id'])){
$sql .= " ORDER BY conversations.created_at ASC";
}else{
    $sql .= " GROUP BY conversations.id, users.name, users.phone, users.points_balance, conversations.client_id, conversations.user_id, conversations.category_id, categories.name
          HAVING COUNT(conversation_replies.id) > 1
          ORDER BY conversations.created_at ASC";
}

$stmt = mysqli_prepare($conn, $sql);

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$conversations = [];

while ($row = mysqli_fetch_assoc($result)) {
    $conversation_id = $row['conversation_id'];

    // Get replies for this conversation (order_id is inside message JSON, not a column)
    $replies_sql = "SELECT CAST(conversation_replies.id AS CHAR) as id,
    CAST(conversation_replies.message AS CHAR) as message,
    CAST(conversation_replies.sender_id AS CHAR) as sender_id,
    CAST((SELECT name FROM users WHERE id = conversation_replies.sender_id) AS CHAR) as senderName,
    CAST(conversation_replies.created_by AS CHAR) as created_by,
    CAST(conversation_replies.created_at AS CHAR) as created_at,
    CAST(conversation_replies.attachment_path AS CHAR) as attachment_path,
    CAST(conversation_replies.message_type AS CHAR) as message_type,
    CAST(conversation_replies.order_status AS CHAR) as order_status,
    CAST(conversation_replies.reject_reason AS CHAR) as reject_reason,
    CAST(payment_methods.name AS CHAR) as payment_method_name,
    CAST(conversation_replies.is_read AS CHAR) as is_read,
    CAST(orders.latitude AS CHAR) as order_latitude,
    CAST(orders.longitude AS CHAR) as order_longitude,
    CAST(orders.serial AS CHAR) as order_serial
    FROM conversation_replies
    LEFT JOIN orders ON orders.id = CASE
        WHEN conversation_replies.message LIKE '{%' THEN CAST(JSON_UNQUOTE(JSON_EXTRACT(conversation_replies.message, '$.order_id')) AS UNSIGNED)
        ELSE NULL
    END
    LEFT JOIN payment_methods ON payment_methods.id = orders.payment_method_id
    WHERE conversation_replies.conversation_id = ?
    ORDER BY conversation_replies.created_at ASC";
    $replies_stmt = mysqli_prepare($conn, $replies_sql);
    mysqli_stmt_bind_param($replies_stmt, "i", $conversation_id);
    mysqli_stmt_execute($replies_stmt);
    $replies_result = mysqli_stmt_get_result($replies_stmt);

    $replies = [];
    while ($reply = mysqli_fetch_assoc($replies_result)) {
        $reject_reason = isset($reply['reject_reason']) && $reply['reject_reason'] !== '' && $reply['reject_reason'] !== null ? trim($reply['reject_reason']) : null;
        $payment_method = isset($reply['payment_method_name']) && $reply['payment_method_name'] !== '' && $reply['payment_method_name'] !== null ? trim($reply['payment_method_name']) : null;
        if (!empty($reply['message'])) {
            $decoded = json_decode($reply['message'], true);
            if (is_array($decoded)) {
                if ($reject_reason !== null) {
                    $decoded['reject_reason'] = $reject_reason;
                } elseif (!array_key_exists('reject_reason', $decoded)) {
                    $decoded['reject_reason'] = null;
                } else {
                    $reject_reason = $decoded['reject_reason'];
                }
                $reply['message'] = json_encode($decoded);
            }
        }
        if (!empty($reply['message'])) {
            $decoded = json_decode($reply['message'], true);
            if (is_array($decoded)) {
                if ($payment_method !== null) {
                    $decoded['payment_method_name'] = $payment_method;
                } elseif (!array_key_exists('payment_method_name', $decoded)) {
                    $decoded['payment_method_name'] = null;
                } else {
                    $payment_method = $decoded['payment_method_name'];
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
                    if (!$check_table || $check_table->rowCount() === 0) {
                        // Old system: order_detail_attachments table not there – keep message unchanged
                    } else {
                        $details_sql = "SELECT od.id, od.order_id, od.attachment, COALESCE(od.quantity, 1) AS quantity, c.parent_id AS product_main_category_id, p.latitude AS product_latitude, p.longitude AS product_longitude, p.category_id AS product_category_id
                                        FROM order_details od
                                        LEFT JOIN products p ON p.id = od.product_id
                                        LEFT JOIN categories c ON c.id = p.category_id
                                        WHERE od.order_id = ? ORDER BY od.id ASC";
                        $details_stmt = mysqli_prepare($conn, $details_sql);
                        mysqli_stmt_bind_param($details_stmt, "i", $order_id_msg);
                        mysqli_stmt_execute($details_stmt);
                        $details_result = mysqli_stmt_get_result($details_stmt);
                        $order_details = [];
                        while ($d = mysqli_fetch_assoc($details_result)) {
                            $order_details[] = $d;
                        }
                        mysqli_stmt_close($details_stmt);
                        if (empty($order_details)) {
                            // No order details (e.g. old/invalid order) – keep message unchanged
                        } else {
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
                                    $products[$i]['quantity'] = isset($detail_row['quantity']) ? $detail_row['quantity'] : ($products[$i]['quantity'] ?? null);
                                    $products[$i]['main_category_id'] = isset($detail_row['product_main_category_id']) ? $detail_row['product_main_category_id'] : ($products[$i]['main_category_id'] ?? null);
                                    if (isset($detail_row['product_category_id']) && (int)$detail_row['product_category_id'] === 3) {
                                        $products[$i]['latitude'] = isset($detail_row['product_latitude']) && $detail_row['product_latitude'] !== '' ? $detail_row['product_latitude'] : null;
                                        $products[$i]['longitude'] = isset($detail_row['product_longitude']) && $detail_row['product_longitude'] !== '' ? $detail_row['product_longitude'] : null;
                                    }
                                }
                            }
                            $decoded['products'] = $products;
                            $reply['message'] = json_encode($decoded);
                        }
                    }
                }
            }
        }
        $reply['message'] = reply_message_order_id_value_use_serial_when_approved(
            $reply['message'] ?? '',
            $reply['order_status'] ?? null,
            $reply['order_serial'] ?? null
        );
        unset($reply['order_serial']);
        $reply['reject_reason'] = $reject_reason;
        $reply['payment_method_name'] = $payment_method;
        $replies[] = $reply;
    }

        $conversations[] = [
        'conversation_id' => $conversation_id,
        'client_name' => $row['client_name'],
        'client_image' => $row['client_image'],
        'client_phone' => $row['client_phone'],
        'user_image' => $row['user_image'],
        'client_id' => $row['client_id'],
        'user_id' => $row['user_id'],
        'job_id' => $row['job_id'],
        'category_name' => $row['category_name'],
        'client_points' => isset($row['client_points']) ? (int)$row['client_points'] : 0,
        'replies' => $replies
    ];
}

echo json_encode($conversations);

// Note: Badge updates are now sent directly when messages are created/replied
// No need to update badges on fetch - badges are updated in real-time
