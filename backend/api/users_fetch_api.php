<?php
header('Content-Type: application/json');
include "../includes/functions.php"; // assumes $conn is initialized

$users = [];

// Get user_id parameter if provided
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : null;
$job_id = isset($_POST['job_id']) ? intval($_POST['job_id']) : null;
$exclude_job_ids = isset($_POST['exclude_job_ids']) ? trim($_POST['exclude_job_ids']) : '';
$user_type_ids = isset($_POST['user_type_ids']) ? trim($_POST['user_type_ids']) : null;

// Build SQL query
$sql = "SELECT u.*, ut.type_name AS user_type_name 
        FROM users u 
        LEFT JOIN user_types ut ON u.user_type_id = ut.id 
        WHERE 1=1";

$params = [];
$types = '';

// Add conditions based on parameters
if ($user_id !== null && $user_id > 0) {
    $sql .= " AND u.id = ?";
    $params[] = $user_id;
    $types .= 'i';
}

if ($job_id !== null && $job_id > 0) {
    $sql .= " AND u.job_id = ?";
    $params[] = $job_id;
    $types .= 'i';
}

if ($exclude_job_ids !== '') {
    $excluded = array_filter(array_map('intval', explode(',', $exclude_job_ids)));
    if (!empty($excluded)) {
        $placeholders = implode(',', array_fill(0, count($excluded), '?'));
        $sql .= " AND (u.job_id IS NULL OR u.job_id NOT IN ($placeholders))";
        foreach ($excluded as $exId) {
            $params[] = $exId;
            $types .= 'i';
        }
    }
}

if ($user_type_ids !== null && !empty($user_type_ids)) {
    // Parse comma-separated values like "1,2"
    $type_ids = array_map('intval', explode(',', $user_type_ids));
    $type_ids = array_filter($type_ids); // Remove empty values
    if (!empty($type_ids)) {
        $placeholders = implode(',', array_fill(0, count($type_ids), '?'));
        $sql .= " AND u.user_type_id IN ($placeholders)";
        foreach ($type_ids as $type_id) {
            $params[] = $type_id;
            $types .= 'i';
        }
    }
}

// Check if is_deleted column exists before using it
$check_col_sql = "SELECT COUNT(*) as col_count FROM INFORMATION_SCHEMA.COLUMNS 
                  WHERE TABLE_SCHEMA = DATABASE() 
                  AND TABLE_NAME = 'users' 
                  AND COLUMN_NAME = 'is_deleted'";
$check_result = mysqli_query($conn, $check_col_sql);
$col_check = mysqli_fetch_assoc($check_result);
$has_is_deleted = ($col_check['col_count'] > 0);

if ($has_is_deleted) {
    $sql .= " AND (u.is_deleted = 0 OR u.is_deleted IS NULL)";
}

$sql .= " ORDER BY u.id DESC";

// Prepare and execute query
if (!empty($params)) {
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        if (!empty($types)) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    } else {
        $result = false;
    }
} else {
    $result = mysqli_query($conn, $sql);
}

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'phone' => $row['phone'],
            'image' => $row['image'],
            'user_type_id' => $row['user_type_id'],
            'user_type_name' => $row['user_type_name'],
            'job_id' => $row['job_id'],
            'car_number' => isset($row['car_number']) ? $row['car_number'] : null,
            'car_type' => isset($row['car_type']) ? $row['car_type'] : null,
            'is_active' => isset($row['is_active']) ? $row['is_active'] : 1
        ];
    }
}

// Return consistent format expected by my-account.php and other callers
echo json_encode([
    'status' => 'success',
    'data' => $users
]);