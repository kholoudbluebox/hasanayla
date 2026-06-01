<?php
/**
 * Fetch favorite conversations. Includes client_points and unread_count per conversation.
 * Viewer resolution (same as conversation_unread_count.php / conversation_fetch_list_api_v3):
 * client_id → client (3), job_id → user (2), else → admin (1).
 */
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo, $conn;

$job_id = isset($_POST['job_id']) ? trim($_POST['job_id']) : '';
$conversation_id = isset($_POST['conversation_id']) ? trim($_POST['conversation_id']) : '';
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$user_type_id = isset($_POST['user_type_id']) ? intval($_POST['user_type_id']) : 0;
$client_id_post = isset($_POST['client_id']) ? trim($_POST['client_id']) : '';
$user_job_id = null;

// Resolve viewer like conversation_unread_count.php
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

try {
    // Step 1: Fetch favorite conversations with client_points
    $sql = "SELECT c.id AS conversation_id,
            CAST(u.name AS CHAR) AS client_name,
            CAST(u.phone AS CHAR) AS client_phone,
            CAST((SELECT image FROM users WHERE id = c.client_id) AS CHAR) AS client_image,
            CAST((SELECT image FROM users WHERE id = c.user_id) AS CHAR) AS user_image,
            CAST(c.client_id AS CHAR) AS client_id,
            CAST(c.user_id AS CHAR) AS user_id,
            CAST(c.category_id AS CHAR) AS job_id,
            CAST(cat.name AS CHAR) AS category_name,
            COALESCE(u.points_balance, 0) AS client_points
            FROM conversations c
            JOIN users u ON c.client_id = u.id
            JOIN categories cat ON c.category_id = cat.id
            WHERE c.is_favorite = 1 AND (u.is_blocked = 0 OR u.is_blocked IS NULL) ";

    if (!empty($job_id)) {
        $sql .= " AND c.category_id = :job_id";
    } elseif ($user_type_id === 2 && $user_job_id !== null) {
        $sql .= " AND c.category_id = :user_job_id";
    }
    if (!empty($conversation_id)) {
        $sql .= " AND c.id = :conversation_id";
    }
    if ($user_type_id === 3 && $user_id > 0) {
        $sql .= " AND c.client_id = :client_id";
        $sql .= " AND c.category_id NOT IN (SELECT c_hide.id FROM categories c_hide WHERE c_hide.id = 5 OR c_hide.parent_id = 5)";
    }

    $stmt = $conn_pdo->prepare($sql);

    if (!empty($job_id)) {
        $stmt->bindValue(':job_id', $job_id);
    } elseif ($user_type_id === 2 && $user_job_id !== null) {
        $stmt->bindValue(':user_job_id', $user_job_id);
    }
    if (!empty($conversation_id)) {
        $stmt->bindValue(':conversation_id', $conversation_id);
    }
    if ($user_type_id === 3 && $user_id > 0) {
        $stmt->bindValue(':client_id', $user_id);
    }

    $stmt->execute();
    $conversations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Unread counts (same logic as conversation_fetch_list_api_v3)
    $unread_counts = [];
    if (count($conversations) > 0 && $user_type_id > 0) {
        $conversation_ids = array_column($conversations, 'conversation_id');
        $unread_counts = get_conversations_unread_counts($conversation_ids, $user_id, $user_type_id);
    }

    if (!empty($conversations)) {
        // Step 2: Extract conversation IDs
        $conversation_ids = array_column($conversations, 'conversation_id');

        // Step 3: Fetch all replies for these conversations in a single query
        $placeholders = implode(',', array_fill(0, count($conversation_ids), '?'));
        $replies_sql = "SELECT id, conversation_id, message, sender_id, (SELECT name FROM users WHERE id = sender_id) AS senderName, created_by, created_at, attachment_path, message_type, order_status, is_read
                        FROM conversation_replies
                        WHERE conversation_id IN ($placeholders)
                        ORDER BY created_at ASC";

        $replies_stmt = $conn_pdo->prepare($replies_sql);
        $replies_stmt->execute($conversation_ids);
        $all_replies = $replies_stmt->fetchAll(PDO::FETCH_ASSOC);

        $orderPkForSerial = [];
        foreach ($all_replies as $rep) {
            if ((int) ($rep['order_status'] ?? 0) !== 1) {
                continue;
            }
            $msg = $rep['message'] ?? '';
            if ($msg === '') {
                continue;
            }
            $dec = json_decode($msg, true);
            if (!is_array($dec) || empty($dec['order_id'])) {
                continue;
            }
            $pk = is_numeric($dec['order_id']) ? (int) $dec['order_id'] : (int) trim((string) $dec['order_id']);
            if ($pk > 0) {
                $orderPkForSerial[$pk] = true;
            }
        }
        $serialByOrderId = [];
        if (!empty($orderPkForSerial)) {
            $oids = array_keys($orderPkForSerial);
            $ph = implode(',', array_fill(0, count($oids), '?'));
            $serStmt = $conn_pdo->prepare("SELECT id, serial FROM orders WHERE id IN ($ph)");
            $serStmt->execute($oids);
            while ($sr = $serStmt->fetch(PDO::FETCH_ASSOC)) {
                $serialByOrderId[(int) $sr['id']] = $sr['serial'];
            }
        }
        foreach ($all_replies as &$rep) {
            $serial = null;
            if (!empty($rep['message']) && (int) ($rep['order_status'] ?? 0) === 1) {
                $dec = json_decode($rep['message'], true);
                if (is_array($dec) && !empty($dec['order_id'])) {
                    $pk = is_numeric($dec['order_id']) ? (int) $dec['order_id'] : (int) trim((string) $dec['order_id']);
                    if ($pk > 0 && array_key_exists($pk, $serialByOrderId)) {
                        $serial = $serialByOrderId[$pk];
                    }
                }
            }
            $rep['message'] = reply_message_order_id_value_use_serial_when_approved(
                $rep['message'] ?? '',
                $rep['order_status'] ?? null,
                $serial
            );
        }
        unset($rep);

        // Step 4: Create a map of replies
        $replies_by_conversation = [];
        foreach ($all_replies as $reply) {
            $replies_by_conversation[$reply['conversation_id']][] = $reply;
        }

        // Step 5: Add replies, client_points (already in row), and unread_count to each conversation
        foreach ($conversations as &$conversation) {
            $conversation['replies'] = $replies_by_conversation[$conversation['conversation_id']] ?? [];
            $conversation['client_points'] = isset($conversation['client_points']) ? (int) $conversation['client_points'] : 0;
            $conversation['unread_count'] = isset($unread_counts[(int) $conversation['conversation_id']]) ? $unread_counts[(int) $conversation['conversation_id']] : 0;
        }
    }

    echo json_encode([
        'status' => 'success',
        'data'   => $conversations
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}