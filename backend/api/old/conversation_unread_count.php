<?php
header('Content-Type: application/json');
include "../includes/functions.php"; // assumes $conn is initialized

$client_id = isset($_POST['client_id']) ? trim($_POST['client_id']) : '';
$job_id = isset($_POST['job_id']) ? trim($_POST['job_id']) : '';

// if client_id is provided, then counter is need for user_type_id = 3
// if job_id is provided, then counter is need for user_type_id = 2
// if both are not provided, then counter is need for user_type_id = 1
$user_type_id = 1; // Default to admin
$user_id = null;
$user_job_id = null;

if (!empty($client_id)) {
    $user_type_id = 3; // Client
    $user_id = (int)$client_id;
} elseif (!empty($job_id)) {
    $user_type_id = 2; // User with job
    $user_job_id = (int)$job_id;
    // Get user_id for this job_id if needed
    $user_query = "SELECT id FROM users WHERE job_id = ? AND user_type_id = 2 LIMIT 1";
    $user_stmt = mysqli_prepare($conn, $user_query);
    if ($user_stmt) {
        mysqli_stmt_bind_param($user_stmt, 'i', $user_job_id);
        mysqli_stmt_execute($user_stmt);
        $user_result = mysqli_stmt_get_result($user_stmt);
        if ($user_row = mysqli_fetch_assoc($user_result)) {
            $user_id = (int)$user_row['id'];
        }
        mysqli_free_result($user_result);
        mysqli_stmt_close($user_stmt);
    }
}

// Get categories based on user_type_id
$jobs_query = "";
if ($user_type_id == 2) {
    // User type 2: only get the category where id = user job_id
    $jobs_query = "SELECT id, name FROM categories WHERE id = ?";
} else {
    // Admin (type 1) and Client (type 3): only get categories where parent_id IS NULL
    $jobs_query = "SELECT id, name FROM categories WHERE parent_id IS NULL ORDER BY id";
}

$job_counts = [];

if ($user_type_id == 2) {
    // For user type 2, use prepared statement with job_id parameter
    $jobs_stmt = mysqli_prepare($conn, $jobs_query);
    if ($jobs_stmt) {
        mysqli_stmt_bind_param($jobs_stmt, 'i', $user_job_id);
        mysqli_stmt_execute($jobs_stmt);
        $jobs_result = mysqli_stmt_get_result($jobs_stmt);
        
        if ($jobs_result) {
            while ($category = mysqli_fetch_assoc($jobs_result)) {
                $category_id = (int)$category['id'];
                
                // Build base conditions based on user_type_id
                $where_conditions = [];
                $where_params = [];
                $where_types = '';
                
                // User (user_type_id == 2): already filtered by category query above
                
                // Always filter by category
                $where_conditions[] = "c.category_id = ?";
                $where_params[] = $category_id;
                $where_types .= 'i';
                
                // Filter out blocked clients
                $where_conditions[] = "u_client.is_blocked = 0";
                
                $where_clause = " AND " . implode(" AND ", $where_conditions);
                
                // Build sender type condition
                $sender_type_condition = " AND cr.sender_id IS NOT NULL AND u_sender.user_type_id IS NOT NULL AND u_sender.user_type_id = 3";
                
                // Build exclude condition (exclude own messages)
                $exclude_condition = "1=1";
                if (!empty($user_job_id) && $user_id) {
                    $exclude_condition = "NOT (cr.sender_id = " . (int)$user_id . " AND c.category_id = " . (int)$user_job_id . ")";
                }
                
                // Subquery to get latest reply per conversation
                $latest_reply_subquery = "SELECT conversation_id, MAX(id) AS last_reply_id
                                          FROM conversation_replies
                                          GROUP BY conversation_id";
                
                // Count unread conversations (regular)
                $unread_conv_sql = "SELECT COUNT(DISTINCT c.id) as unread_count
                                   FROM conversations c
                                   JOIN users u_client ON u_client.id = c.client_id
                                   JOIN ($latest_reply_subquery) lr ON lr.conversation_id = c.id
                                   JOIN conversation_replies cr ON cr.id = lr.last_reply_id
                                   INNER JOIN users u_sender ON u_sender.id = cr.sender_id
                                   WHERE cr.sender_id IS NOT NULL
                                   AND c.is_favorite = 0
                                   AND c.replied = 0
                                   AND cr.is_read = 0
                                   AND ($exclude_condition)
                                   $sender_type_condition
                                   $where_clause";
                
                $unread_conv_stmt = mysqli_prepare($conn, $unread_conv_sql);
                $unread_conversation = 0;
                if ($unread_conv_stmt) {
                    if (!empty($where_params)) {
                        mysqli_stmt_bind_param($unread_conv_stmt, $where_types, ...$where_params);
                    }
                    mysqli_stmt_execute($unread_conv_stmt);
                    $unread_conv_result = mysqli_stmt_get_result($unread_conv_stmt);
                    if ($unread_conv_row = mysqli_fetch_assoc($unread_conv_result)) {
                        $unread_conversation = (int)($unread_conv_row['unread_count'] ?? 0);
                    }
                    mysqli_free_result($unread_conv_result);
                    mysqli_stmt_close($unread_conv_stmt);
                }
                
                // Count unread replies (regular)
                $unread_replies_sql = "SELECT COUNT(cr.id) as unread_count
                                      FROM conversations c
                                      JOIN users u_client ON u_client.id = c.client_id
                                      JOIN conversation_replies cr ON cr.conversation_id = c.id
                                      INNER JOIN users u_sender ON u_sender.id = cr.sender_id
                                      WHERE cr.sender_id IS NOT NULL
                                      AND c.is_favorite = 0
                                      AND cr.is_read = 0
                                      AND ($exclude_condition)
                                      $sender_type_condition
                                      $where_clause";
                
                $unread_replies_stmt = mysqli_prepare($conn, $unread_replies_sql);
                $unread_replies = 0;
                if ($unread_replies_stmt) {
                    if (!empty($where_params)) {
                        mysqli_stmt_bind_param($unread_replies_stmt, $where_types, ...$where_params);
                    }
                    mysqli_stmt_execute($unread_replies_stmt);
                    $unread_replies_result = mysqli_stmt_get_result($unread_replies_stmt);
                    if ($unread_replies_row = mysqli_fetch_assoc($unread_replies_result)) {
                        $unread_replies = (int)($unread_replies_row['unread_count'] ?? 0);
                    }
                    mysqli_free_result($unread_replies_result);
                    mysqli_stmt_close($unread_replies_stmt);
                }
                
                // Count unread favorite conversations
                $unread_fav_conv_sql = "SELECT COUNT(DISTINCT c.id) as unread_count
                                       FROM conversations c
                                       JOIN users u_client ON u_client.id = c.client_id
                                       JOIN ($latest_reply_subquery) lr ON lr.conversation_id = c.id
                                       JOIN conversation_replies cr ON cr.id = lr.last_reply_id
                                       INNER JOIN users u_sender ON u_sender.id = cr.sender_id
                                       WHERE cr.sender_id IS NOT NULL
                                       AND c.is_favorite = 1
                                       AND c.replied = 0
                                       AND cr.is_read = 0
                                       AND ($exclude_condition)
                                       $sender_type_condition
                                       $where_clause";
                
                $unread_fav_conv_stmt = mysqli_prepare($conn, $unread_fav_conv_sql);
                $unread_fav_conversation = 0;
                if ($unread_fav_conv_stmt) {
                    if (!empty($where_params)) {
                        mysqli_stmt_bind_param($unread_fav_conv_stmt, $where_types, ...$where_params);
                    }
                    mysqli_stmt_execute($unread_fav_conv_stmt);
                    $unread_fav_conv_result = mysqli_stmt_get_result($unread_fav_conv_stmt);
                    if ($unread_fav_conv_row = mysqli_fetch_assoc($unread_fav_conv_result)) {
                        $unread_fav_conversation = (int)($unread_fav_conv_row['unread_count'] ?? 0);
                    }
                    mysqli_free_result($unread_fav_conv_result);
                    mysqli_stmt_close($unread_fav_conv_stmt);
                }
                
                // Count unread favorite replies
                $unread_fav_replies_sql = "SELECT COUNT(cr.id) as unread_count
                                          FROM conversations c
                                          JOIN users u_client ON u_client.id = c.client_id
                                          JOIN conversation_replies cr ON cr.conversation_id = c.id
                                          INNER JOIN users u_sender ON u_sender.id = cr.sender_id
                                          WHERE cr.sender_id IS NOT NULL
                                          AND c.is_favorite = 1
                                          AND cr.is_read = 0
                                          AND ($exclude_condition)
                                          $sender_type_condition
                                          $where_clause";
                
                $unread_fav_replies_stmt = mysqli_prepare($conn, $unread_fav_replies_sql);
                $unread_fav_replies = 0;
                if ($unread_fav_replies_stmt) {
                    if (!empty($where_params)) {
                        mysqli_stmt_bind_param($unread_fav_replies_stmt, $where_types, ...$where_params);
                    }
                    mysqli_stmt_execute($unread_fav_replies_stmt);
                    $unread_fav_replies_result = mysqli_stmt_get_result($unread_fav_replies_stmt);
                    if ($unread_fav_replies_row = mysqli_fetch_assoc($unread_fav_replies_result)) {
                        $unread_fav_replies = (int)($unread_fav_replies_row['unread_count'] ?? 0);
                    }
                    mysqli_free_result($unread_fav_replies_result);
                    mysqli_stmt_close($unread_fav_replies_stmt);
                }
                
                $job_counts[$category_id] = [
                    'job_id' => $category_id,
                    'job_name' => $category['name'],
                    'unread_conversation' => ($unread_replies + $unread_fav_replies),
                    'unread_replies' => $unread_replies,
                    'unread_fav_conversation' => $unread_fav_replies,
                    'unread_fav_replies' => $unread_fav_replies
                ];
            }
            mysqli_free_result($jobs_result);
        }
        mysqli_stmt_close($jobs_stmt);
    }
} else {
    // For admin (type 1) and client (type 3): get categories where parent_id IS NULL
    $jobs_result = mysqli_query($conn, $jobs_query);
    
    if ($jobs_result) {
        while ($category = mysqli_fetch_assoc($jobs_result)) {
            $category_id = (int)$category['id'];
            
            // Build base conditions based on user_type_id
            $where_conditions = [];
            $where_params = [];
            $where_types = '';
            
            // Filter by user type
            if ($user_type_id == 3) {
                // Client: only their conversations
                $where_conditions[] = "c.client_id = ?";
                $where_params[] = $user_id;
                $where_types .= 'i';
            }
            // Admin (user_type_id == 1): no additional filter, see all
            
            // Always filter by category
            $where_conditions[] = "c.category_id = ?";
            $where_params[] = $category_id;
            $where_types .= 'i';
            
            // Filter out blocked clients
            $where_conditions[] = "u_client.is_blocked = 0";
            
            $where_clause = " AND " . implode(" AND ", $where_conditions);
            
            // Build sender type condition
            // Client (type 3): only count messages from admins/users (type 1 or 2)
            // Admin (type 1): only count messages from clients (type 3)
            $sender_type_condition = "";
            if ($user_type_id == 3) {
                $sender_type_condition = " AND cr.sender_id IS NOT NULL AND u_sender.user_type_id IS NOT NULL AND (u_sender.user_type_id = 1 OR u_sender.user_type_id = 2)";
            } else if ($user_type_id == 1) {
                $sender_type_condition = " AND cr.sender_id IS NOT NULL AND u_sender.user_type_id IS NOT NULL AND u_sender.user_type_id = 3";
            }
            
            // Build exclude condition (exclude own messages)
            $exclude_condition = "1=1";
            if ($user_type_id == 3 && $user_id) {
                $exclude_condition = "cr.sender_id != " . (int)$user_id;
            } else if ($user_type_id == 1 && $user_id) {
                $exclude_condition = "cr.sender_id != " . (int)$user_id;
            }
            
            // Subquery to get latest reply per conversation
            $latest_reply_subquery = "SELECT conversation_id, MAX(id) AS last_reply_id
                                      FROM conversation_replies
                                      GROUP BY conversation_id";
            
            // Count unread conversations (regular)
            $unread_conv_sql = "SELECT COUNT(DISTINCT c.id) as unread_count
                               FROM conversations c
                               JOIN users u_client ON u_client.id = c.client_id
                               JOIN ($latest_reply_subquery) lr ON lr.conversation_id = c.id
                               JOIN conversation_replies cr ON cr.id = lr.last_reply_id
                               INNER JOIN users u_sender ON u_sender.id = cr.sender_id
                               WHERE cr.sender_id IS NOT NULL
                               AND c.is_favorite = 0
                               AND c.replied = 0
                               AND cr.is_read = 0
                               AND ($exclude_condition)
                               $sender_type_condition
                               $where_clause";
            
            $unread_conv_stmt = mysqli_prepare($conn, $unread_conv_sql);
            $unread_conversation = 0;
            if ($unread_conv_stmt) {
                if (!empty($where_params)) {
                    mysqli_stmt_bind_param($unread_conv_stmt, $where_types, ...$where_params);
                }
                mysqli_stmt_execute($unread_conv_stmt);
                $unread_conv_result = mysqli_stmt_get_result($unread_conv_stmt);
                if ($unread_conv_row = mysqli_fetch_assoc($unread_conv_result)) {
                    $unread_conversation = (int)($unread_conv_row['unread_count'] ?? 0);
                }
                mysqli_free_result($unread_conv_result);
                mysqli_stmt_close($unread_conv_stmt);
            }
            
            // Count unread replies (regular)
            $unread_replies_sql = "SELECT COUNT(cr.id) as unread_count
                                  FROM conversations c
                                  JOIN users u_client ON u_client.id = c.client_id
                                  JOIN conversation_replies cr ON cr.conversation_id = c.id
                                  INNER JOIN users u_sender ON u_sender.id = cr.sender_id
                                  WHERE cr.sender_id IS NOT NULL
                                  AND c.is_favorite = 0
                                  AND cr.is_read = 0
                                  AND ($exclude_condition)
                                  $sender_type_condition
                                  $where_clause";
            
            $unread_replies_stmt = mysqli_prepare($conn, $unread_replies_sql);
            $unread_replies = 0;
            if ($unread_replies_stmt) {
                if (!empty($where_params)) {
                    mysqli_stmt_bind_param($unread_replies_stmt, $where_types, ...$where_params);
                }
                mysqli_stmt_execute($unread_replies_stmt);
                $unread_replies_result = mysqli_stmt_get_result($unread_replies_stmt);
                if ($unread_replies_row = mysqli_fetch_assoc($unread_replies_result)) {
                    $unread_replies = (int)($unread_replies_row['unread_count'] ?? 0);
                }
                mysqli_free_result($unread_replies_result);
                mysqli_stmt_close($unread_replies_stmt);
            }
            
            // Count unread favorite conversations
            $unread_fav_conv_sql = "SELECT COUNT(DISTINCT c.id) as unread_count
                                   FROM conversations c
                                   JOIN users u_client ON u_client.id = c.client_id
                                   JOIN ($latest_reply_subquery) lr ON lr.conversation_id = c.id
                                   JOIN conversation_replies cr ON cr.id = lr.last_reply_id
                                   INNER JOIN users u_sender ON u_sender.id = cr.sender_id
                                   WHERE cr.sender_id IS NOT NULL
                                   AND c.is_favorite = 1
                                   AND c.replied = 0
                                   AND cr.is_read = 0
                                   AND ($exclude_condition)
                                   $sender_type_condition
                                   $where_clause";
            
            $unread_fav_conv_stmt = mysqli_prepare($conn, $unread_fav_conv_sql);
            $unread_fav_conversation = 0;
            if ($unread_fav_conv_stmt) {
                if (!empty($where_params)) {
                    mysqli_stmt_bind_param($unread_fav_conv_stmt, $where_types, ...$where_params);
                }
                mysqli_stmt_execute($unread_fav_conv_stmt);
                $unread_fav_conv_result = mysqli_stmt_get_result($unread_fav_conv_stmt);
                if ($unread_fav_conv_row = mysqli_fetch_assoc($unread_fav_conv_result)) {
                    $unread_fav_conversation = (int)($unread_fav_conv_row['unread_count'] ?? 0);
                }
                mysqli_free_result($unread_fav_conv_result);
                mysqli_stmt_close($unread_fav_conv_stmt);
            }
            
            // Count unread favorite replies
            $unread_fav_replies_sql = "SELECT COUNT(cr.id) as unread_count
                                      FROM conversations c
                                      JOIN users u_client ON u_client.id = c.client_id
                                      JOIN conversation_replies cr ON cr.conversation_id = c.id
                                      INNER JOIN users u_sender ON u_sender.id = cr.sender_id
                                      WHERE cr.sender_id IS NOT NULL
                                      AND c.is_favorite = 1
                                      AND cr.is_read = 0
                                      AND ($exclude_condition)
                                      $sender_type_condition
                                      $where_clause";
            
            $unread_fav_replies_stmt = mysqli_prepare($conn, $unread_fav_replies_sql);
            $unread_fav_replies = 0;
            if ($unread_fav_replies_stmt) {
                if (!empty($where_params)) {
                    mysqli_stmt_bind_param($unread_fav_replies_stmt, $where_types, ...$where_params);
                }
                mysqli_stmt_execute($unread_fav_replies_stmt);
                $unread_fav_replies_result = mysqli_stmt_get_result($unread_fav_replies_stmt);
                if ($unread_fav_replies_row = mysqli_fetch_assoc($unread_fav_replies_result)) {
                    $unread_fav_replies = (int)($unread_fav_replies_row['unread_count'] ?? 0);
                }
                mysqli_free_result($unread_fav_replies_result);
                mysqli_stmt_close($unread_fav_replies_stmt);
            }
            
            $job_counts[$category_id] = [
                'job_id' => $category_id,
                'job_name' => $category['name'],
                'unread_conversation' => ($unread_replies + $unread_fav_replies),
                'unread_replies' => $unread_replies,
                'unread_fav_conversation' => $unread_fav_replies,
                'unread_fav_replies' => $unread_fav_replies
            ];
        }
        mysqli_free_result($jobs_result);
    }
}

// Convert the associative array to a simple array for JSON output
$result = array_values($job_counts);

// Return the counts for each job
echo json_encode([
    'jobs' => $result,
    'total_jobs' => count($result)
]);
