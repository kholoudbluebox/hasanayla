<?php
header('Content-Type: application/json');
include "../includes/functions.php"; // assumes $conn is initialized

$users = [];

// Get user_id parameter if provided
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : null;
$job_id = isset($_POST['job_id']) ? intval($_POST['job_id']) : null;
$user_type_ids = isset($_POST['user_type_ids']) ? trim($_POST['user_type_ids']) : null;

$explicit_type_ids = [];
if ($user_type_ids !== null && $user_type_ids !== '') {
    $explicit_type_ids = array_values(array_filter(array_map('intval', explode(',', $user_type_ids))));
}

// Build SQL query (jobs join: internal vs external drivers differ by job_id / job_name)
$sql = "SELECT u.*, ut.type_name AS user_type_name, j.job_name AS driver_job_label
        FROM users u 
        LEFT JOIN user_types ut ON u.user_type_id = ut.id 
        LEFT JOIN jobs j ON u.job_id = j.id
        WHERE 1=1";

$params = [];
$types = '';

// Default list: type 2 (clients/staff bucket) plus all drivers (type 5, every job_id = internal + external).
// When user_type_ids is set explicitly, do not combine with this default (avoids impossible AND).
if (($user_id === null || $user_id <= 0) && empty($explicit_type_ids)) {
    $sql .= " AND u.user_type_id IN (2, 5)";
}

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

if (!empty($explicit_type_ids)) {
    $placeholders = implode(',', array_fill(0, count($explicit_type_ids), '?'));
    $sql .= " AND u.user_type_id IN ($placeholders)";
    foreach ($explicit_type_ids as $type_id) {
        $params[] = $type_id;
        $types .= 'i';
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
        $typeId = isset($row['user_type_id']) ? (int) $row['user_type_id'] : 0;
        $users[] = [
            'id' => $row['id'] !== null ? (string)$row['id'] : null,
            'name' => $row['name'],
            'phone' => $row['phone'],
            'image' => !empty($row['image']) ? $row['image'] : 'user.png',
            'user_type_id' => $row['user_type_id'] !== null ? (string)$row['user_type_id'] : null,
            'user_type_name' => $row['user_type_name'],
            'job_id' => $row['job_id'] !== null ? (string)$row['job_id'] : null,
            'driver_type' => ($typeId === 5 && !empty($row['driver_job_label'])) ? $row['driver_job_label'] : null,
            'car_number' => isset($row['car_number']) ? $row['car_number'] : null,
            'car_type' => isset($row['car_type']) ? $row['car_type'] : null,
            'is_active' => (string)(isset($row['is_active']) ? $row['is_active'] : 1)
        ];
    }
}

echo json_encode($users);
