<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;
$job_id = isset($_POST['job_id']) ? trim($_POST['job_id']) : '';
$conversation_id = isset($_POST['conversation_id']) ? trim($_POST['conversation_id']) : '';


try {
    // Step 1: Fetch conversations with blocked users
    $sql = "SELECT c.id AS conversation_id, u.name AS client_name, cat.name as category_name,
            (SELECT image FROM users WHERE id = c.client_id) AS client_image,
            (SELECT image FROM users WHERE id = c.user_id) AS user_image,
            c.client_id,
            c.user_id,
            c.category_id as job_id,
            u.is_blocked, u.blocked_by as blocked_by_id, (SELECT name FROM users WHERE id = u.blocked_by)as blocked_by_name, u.reason,
            (SELECT cr.created_at FROM conversation_replies cr WHERE cr.conversation_id = c.id ORDER BY cr.created_at DESC LIMIT 1) AS block_time 
            FROM conversations c
            JOIN users u ON c.client_id = u.id
            JOIN categories cat ON c.category_id = cat.id
            WHERE u.is_blocked = 1";
    
    $params = [];

    if (!empty($job_id)) {
        $sql .= " AND c.category_id = :job_id";
        $params[':job_id'] = $job_id;
    }
    if (!empty($conversation_id)) {
        $sql .= " AND c.id = :conversation_id";
        $params[':conversation_id'] = $conversation_id;
    }

    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute($params);
    $conversations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!empty($conversations)) {
        // Step 2: Extract conversation IDs
        $conversation_ids = array_column($conversations, 'conversation_id');

        // Step 3: Fetch all replies for these conversations in a single query
        $placeholders = implode(',', array_fill(0, count($conversation_ids), '?'));
        $replies_sql = "SELECT conversation_id, message, sender_id, (SELECT name FROM users WHERE id = sender_id) AS senderName, created_by, created_at, attachment_path, message_type, is_read
                        FROM conversation_replies
                        WHERE conversation_id IN ($placeholders)
                        ORDER BY created_at ASC";
        
        $replies_stmt = $conn_pdo->prepare($replies_sql);
        $replies_stmt->execute($conversation_ids);
        $all_replies = $replies_stmt->fetchAll(PDO::FETCH_ASSOC);

        // Step 4: Create a map of replies
        $replies_by_conversation = [];
        foreach ($all_replies as $reply) {
            $replies_by_conversation[$reply['conversation_id']][] = $reply;
        }

        // Step 5: Add replies to each conversation
        foreach ($conversations as &$conversation) {
            $conversation['replies'] = $replies_by_conversation[$conversation['conversation_id']] ?? [];
        }
    }

    echo json_encode([
        'status' => 'success',
        'data'   => $conversations
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>