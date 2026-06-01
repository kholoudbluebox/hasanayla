<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

// Allow only POST method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.']);
    exit;
}

try {
    // Count total conversations for all clients (exclude deleted users and conversations with only 1 message)
    $total_sql = "SELECT COUNT(*) as total_count
                   FROM (
                       SELECT c.id
                       FROM conversations c
                       INNER JOIN users u ON u.id = c.client_id
                       INNER JOIN conversation_replies cr ON cr.conversation_id = c.id
                       WHERE (u.is_deleted = 0 OR u.is_deleted IS NULL)
                       GROUP BY c.id
                       HAVING COUNT(cr.id) > 1
                   ) as valid_conversations";
    
    $total_stmt = $conn_pdo->prepare($total_sql);
    $total_stmt->execute();
    $total_result = $total_stmt->fetch(PDO::FETCH_ASSOC);
    $total_count = $total_result['total_count'] ?? 0;

    // Count conversations grouped by job_id (category_id), excluding conversations with only 1 message
    $by_job_sql = "SELECT 
                       c.category_id as job_id,
                       j.job_name,
                       COUNT(DISTINCT c.id) as count
                   FROM conversations c
                   INNER JOIN users u ON u.id = c.client_id
                   LEFT JOIN jobs j ON j.id = c.category_id
                   INNER JOIN conversation_replies cr ON cr.conversation_id = c.id
                   WHERE (u.is_deleted = 0 OR u.is_deleted IS NULL)
                   GROUP BY c.id, c.category_id, j.job_name
                   HAVING COUNT(cr.id) > 1";
    
    $by_job_stmt = $conn_pdo->prepare($by_job_sql);
    $by_job_stmt->execute();
    $by_job_results_temp = $by_job_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Group by job_id and sum the counts
    $by_job_results = [];
    foreach ($by_job_results_temp as $row) {
        $job_id = (int)$row['job_id'];
        if (!isset($by_job_results[$job_id])) {
            $by_job_results[$job_id] = [
                'job_id' => $job_id,
                'job_name' => $row['job_name'] ?? 'Unknown',
                'count' => 0
            ];
        }
        $by_job_results[$job_id]['count'] += 1; // Count each conversation once
    }
    $by_job_results = array_values($by_job_results);

    // Format the results by job_id (already formatted above)
    $by_job_id = $by_job_results;

    echo json_encode([
        'status' => 'success',
        'data' => [
            'total_count' => (int)$total_count,
            'by_job_id' => $by_job_id
        ]
    ]);

} catch (PDOException $e) {
    error_log("Conversations Count Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
}
?>

