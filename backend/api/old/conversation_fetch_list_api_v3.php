<?php
/**
 * Conversation fetch list API v3 – optimized for large datasets.
 * When conversation_id is empty: returns only the last reply per conversation and unread_count per conversation.
 * When conversation_id is set: returns full replies (same as v1).
 *
 * Viewer resolution (same as conversation_unread_count.php):
 * - client_id → client (user_type_id 3)
 * - job_id only → user with that job (user_type_id 2)
 * - none → admin (user_type_id 1). Unread count uses get_conversations_unread_counts() with same logic as conversation_unread_count.php.
 */
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

$job_id = isset($_POST['job_id']) ? trim($_POST['job_id']) : '';
$conversation_id = isset($_POST['conversation_id']) ? trim($_POST['conversation_id']) : '';
$is_favorite = isset($_POST['is_favorite']) ? trim($_POST['is_favorite']) : '';
$is_blocked = isset($_POST['is_blocked']) ? trim($_POST['is_blocked']) : '';
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$user_type_id = isset($_POST['user_type_id']) ? intval($_POST['user_type_id']) : 0;
$client_id_post = isset($_POST['client_id']) ? trim($_POST['client_id']) : '';
$user_job_id = null;

// Resolve viewer like conversation_unread_count.php: client_id → client (3), job_id → user (2), else → admin (1)
if (!empty($client_id_post)) {
    $user_type_id = 3;
    $user_id = (int) $client_id_post;
} elseif (!empty($job_id)) {
    $user_type_id = 2;
    $job_id_int = (int) $job_id;
    $user_job_id = $job_id_int;
    $user_query = "SELECT id FROM users WHERE job_id = ? AND user_type_id = 2 LIMIT 1";
    $user_stmt = mysqli_prepare($conn, $user_query);
    if ($user_stmt) {
        mysqli_stmt_bind_param($user_stmt, 'i', $job_id_int);
        mysqli_stmt_execute($user_stmt);
        $user_result = mysqli_stmt_get_result($user_stmt);
        if ($user_row = mysqli_fetch_assoc($user_result)) {
            $user_id = (int) $user_row['id'];
        }
        mysqli_stmt_close($user_stmt);
    }
} elseif ($user_id === 0) {
    // No client_id, no job_id, no user_id → admin view (same as conversation_unread_count.php)
    $user_type_id = 1;
}

if ($user_type_id === 0 && $user_id > 0) {
    $user_query = "SELECT user_type_id, job_id FROM users WHERE id = ?";
    $user_stmt = mysqli_prepare($conn, $user_query);
    if ($user_stmt) {
        mysqli_stmt_bind_param($user_stmt, "i", $user_id);
        mysqli_stmt_execute($user_stmt);
        $user_result = mysqli_stmt_get_result($user_stmt);
        if ($user_row = mysqli_fetch_assoc($user_result)) {
            $user_type_id = intval($user_row['user_type_id']);
            if (empty($job_id) && !empty($user_row['job_id'])) {
                $job_id = $user_row['job_id'];
            }
        }
        mysqli_stmt_close($user_stmt);
    }
}

if ($user_type_id === 2 && $user_id > 0 && $user_job_id === null) {
    $user_job_stmt = mysqli_prepare($conn, "SELECT job_id FROM users WHERE id = ?");
    if ($user_job_stmt) {
        mysqli_stmt_bind_param($user_job_stmt, "i", $user_id);
        mysqli_stmt_execute($user_job_stmt);
        $res = mysqli_stmt_get_result($user_job_stmt);
        if ($row = mysqli_fetch_assoc($res)) {
            $user_job_id = !empty($row['job_id']) ? intval($row['job_id']) : null;
        }
        mysqli_stmt_close($user_job_stmt);
    }
}

$list_mode = !isset($_POST['conversation_id']) || $conversation_id === '';

if (!$list_mode) {
    // --- Single conversation: full replies (same as v1) ---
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
        JOIN categories ON categories.id = conversations.category_id
        WHERE 1 ";
} else {
    // --- List mode: last reply only; unread_count via get_conversations_unread_counts() ---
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
        JOIN categories ON categories.id = conversations.category_id
        WHERE (users.is_deleted = 0 OR users.is_deleted IS NULL)
        AND (SELECT COUNT(*) FROM conversation_replies WHERE conversation_id = conversations.id) > 1 ";
}

$params = [];
$types = '';

if ($list_mode && $user_type_id === 3 && $user_id > 0) {
    $sql .= " AND conversations.client_id = ?";
    $params[] = $user_id;
    $types .= 'i';
}
if ($user_type_id === 2 && $user_job_id !== null) {
    $sql .= " AND conversations.category_id = ?";
    $params[] = $user_job_id;
    $types .= 'i';
} elseif (!empty($job_id)) {
    $sql .= " AND conversations.category_id = ?";
    $params[] = $job_id;
    $types .= 's';
}
if (!empty($conversation_id)) {
    $sql .= " AND conversations.id = ?";
    $params[] = $conversation_id;
    $types .= 's';
}
if ($is_favorite !== '' && ($is_favorite == 0 || $is_favorite == 1)) {
    $sql .= " AND conversations.is_favorite = ?";
    $params[] = $is_favorite;
    $types .= 's';
}
if ($is_blocked !== '' && ($is_blocked == 0 || $is_blocked == 1)) {
    $sql .= " AND users.is_blocked = ?";
    $params[] = $is_blocked;
    $types .= 's';
}

$sql .= $list_mode ? " ORDER BY conversations.created_at ASC" : " ORDER BY conversations.created_at ASC";

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$rows = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}

// List mode: unread counts via shared function (same logic as conversation_unread_count.php)
$unread_counts = [];
if ($list_mode && count($rows) > 0 && $user_type_id > 0) {
    $cids = array_column($rows, 'conversation_id');
    $unread_counts = get_conversations_unread_counts($cids, $user_id, $user_type_id);
}

$last_replies_by_cid = [];
if ($list_mode && count($rows) > 0) {
    $cids = array_column($rows, 'conversation_id');
    $placeholders = implode(',', array_fill(0, count($cids), '?'));
    $last_sql = "SELECT 
        CAST(cr.id AS CHAR) as id,
        CAST(cr.message AS CHAR) as message,
        CAST(cr.sender_id AS CHAR) as sender_id,
        CAST((SELECT name FROM users WHERE id = cr.sender_id) AS CHAR) as senderName,
        CAST(cr.created_by AS CHAR) as created_by,
        CAST(cr.created_at AS CHAR) as created_at,
        CAST(cr.attachment_path AS CHAR) as attachment_path,
        CAST(cr.message_type AS CHAR) as message_type,
        CAST(cr.order_status AS CHAR) as order_status,
        CAST(cr.reject_reason AS CHAR) as reject_reason,
        CAST(pm.name AS CHAR) as payment_method_name,
        CAST(cr.is_read AS CHAR) as is_read,
        CAST(o.latitude AS CHAR) as order_latitude,
        CAST(o.longitude AS CHAR) as order_longitude,
        CAST(u_sender.user_type_id AS CHAR) as sender_user_type_id,
        cr.conversation_id
        FROM conversation_replies cr
        INNER JOIN (
            SELECT conversation_id, MAX(id) as last_id 
            FROM conversation_replies 
            GROUP BY conversation_id
        ) last ON last.conversation_id = cr.conversation_id AND last.last_id = cr.id
        LEFT JOIN orders o ON o.id = CASE 
            WHEN cr.message LIKE '{%' THEN CAST(JSON_UNQUOTE(JSON_EXTRACT(cr.message, '$.order_id')) AS UNSIGNED) 
            ELSE NULL 
        END
        LEFT JOIN payment_methods pm ON pm.id = o.payment_method_id
        JOIN users u_sender ON u_sender.id = cr.sender_id
        WHERE cr.conversation_id IN ($placeholders)";
    $last_stmt = mysqli_prepare($conn, $last_sql);
    mysqli_stmt_bind_param($last_stmt, str_repeat('s', count($cids)), ...$cids);
    mysqli_stmt_execute($last_stmt);
    $last_result = mysqli_stmt_get_result($last_stmt);
    while ($lr = mysqli_fetch_assoc($last_result)) {
        $last_replies_by_cid[$lr['conversation_id']] = $lr;
    }
    mysqli_stmt_close($last_stmt);
}

$conversations = [];

foreach ($rows as $row) {
    $conversation_id = $row['conversation_id'];

    if ($list_mode) {
        // Attach only last reply (light processing: payment_method + lat/long in message JSON)
        $replies = [];
        $unread_count = isset($unread_counts[(int)$conversation_id]) ? $unread_counts[(int)$conversation_id] : 0;

        if (isset($last_replies_by_cid[$conversation_id])) {
            $reply = $last_replies_by_cid[$conversation_id];
            unset($reply['conversation_id']);
            $reject_reason = isset($reply['reject_reason']) && $reply['reject_reason'] !== '' && $reply['reject_reason'] !== null ? trim($reply['reject_reason']) : null;
            $payment_method = isset($reply['payment_method_name']) && $reply['payment_method_name'] !== '' ? trim($reply['payment_method_name']) : null;
            if (!empty($reply['message'])) {
                $decoded = json_decode($reply['message'], true);
                if (is_array($decoded)) {
                    if ($reject_reason !== null) $decoded['reject_reason'] = $reject_reason;
                    if ($payment_method !== null) $decoded['payment_method_name'] = $payment_method;
                    $order_lat = isset($reply['order_latitude']) && $reply['order_latitude'] !== '' && $reply['order_latitude'] !== null ? $reply['order_latitude'] : null;
                    $order_lng = isset($reply['order_longitude']) && $reply['order_longitude'] !== '' && $reply['order_longitude'] !== null ? $reply['order_longitude'] : null;
                    $decoded['latitude'] = $order_lat;
                    $decoded['longitude'] = $order_lng;
                    $reply['message'] = json_encode($decoded);
                }
            }
            // unread_count is already set from get_conversations_unread_counts() (all unread replies for this viewer, excluding own messages)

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
            'unread_count' => $unread_count,
            'replies' => $replies
        ];
        continue;
    }

    // Single conversation: full replies (same as v1)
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
    CAST(orders.longitude AS CHAR) as order_longitude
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
                $order_lat = isset($reply['order_latitude']) && $reply['order_latitude'] !== '' && $reply['order_latitude'] !== null ? $reply['order_latitude'] : null;
                $order_lng = isset($reply['order_longitude']) && $reply['order_longitude'] !== '' && $reply['order_longitude'] !== null ? $reply['order_longitude'] : null;
                $decoded['latitude'] = $order_lat;
                $decoded['longitude'] = $order_lng;
                $reply['message'] = json_encode($decoded);
            }
        }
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
                                if (!isset($attachments_by_detail_id[$oid])) $attachments_by_detail_id[$oid] = [];
                                $attachments_by_detail_id[$oid][] = $ar['attachment'];
                            }
                            $products = isset($decoded['products']) && is_array($decoded['products']) ? $decoded['products'] : [];
                            foreach ($order_details as $i => $detail_row) {
                                $detail_id = (int)$detail_row['id'];
                                $attachments = $attachments_by_detail_id[$detail_id] ?? [];
                                if (empty($attachments) && !empty($detail_row['attachment'])) $attachments = [$detail_row['attachment']];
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
