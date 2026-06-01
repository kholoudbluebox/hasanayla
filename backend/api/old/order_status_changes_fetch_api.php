<?php
/**
 * Returns recent orders relevant to the current user with status_id and updated_at.
 * - Admin/employee: detect when a client accepts (1) or rejects (5/7); show toast.
 * - Client (user_type_id=3): detect when admin approves (6→1) so chat can auto-refresh (e.g. show Approved, hide Pay Now).
 * No notification table; detection is by comparing previous status to current.
 */
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.', 'data' => []]);
    exit;
}

$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$user_type_id = isset($_POST['user_type_id']) ? intval($_POST['user_type_id']) : 0;

if ($user_id <= 0 || ($user_type_id != 1 && $user_type_id != 2 && $user_type_id != 3)) {
    echo json_encode(['status' => 'success', 'data' => []]);
    exit;
}

try {
    $sql = "SELECT o.id AS order_id, o.serial AS order_serial,
            COALESCE(o.client_name, u.name) AS client_name,
            o.status_id, o.updated_at
            FROM orders o
            LEFT JOIN users u ON o.client_id = u.id
            WHERE 1=1";

    $execute_params = [];

    if ($user_type_id == 1) {
        // Admin: orders assigned to this admin or unassigned
        $sql .= " AND (o.user_id = :user_id OR o.user_id IS NULL OR o.user_id = 0)";
        $execute_params[':user_id'] = $user_id;
    } elseif ($user_type_id == 3) {
        // Client: only their orders (so they see when admin approves: 6 → 1)
        $sql .= " AND o.client_id = :user_id";
        $execute_params[':user_id'] = $user_id;
    } else {
        // Employee: orders in their category (job_id = category_id)
        $job_sql = "SELECT job_id FROM users WHERE id = ? LIMIT 1";
        $job_stmt = $conn_pdo->prepare($job_sql);
        $job_stmt->execute([$user_id]);
        $job_row = $job_stmt->fetch(PDO::FETCH_ASSOC);
        $job_id = $job_row && !empty($job_row['job_id']) ? intval($job_row['job_id']) : null;
        if ($job_id !== null) {
            $sql .= " AND (o.category_id = :job_id OR o.user_id = :user_id)";
            $execute_params[':job_id'] = $job_id;
            $execute_params[':user_id'] = $user_id;
        } else {
            $sql .= " AND o.user_id = :user_id";
            $execute_params[':user_id'] = $user_id;
        }
    }

    $sql .= " ORDER BY o.updated_at DESC LIMIT 50";

    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute($execute_params);
    $list = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['status' => 'success', 'data' => $list]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage(), 'data' => []]);
}
