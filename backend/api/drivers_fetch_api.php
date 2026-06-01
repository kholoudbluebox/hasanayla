<?php
header('Content-Type: application/json');
include "../includes/functions.php"; // assumes $conn is initialized

$drivers = [];

// Optional filters
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : null;
$job_id = isset($_POST['job_id']) ? intval($_POST['job_id']) : null;
$driver_type = isset($_POST['driver_type']) ? trim($_POST['driver_type']) : null;

$sql = "SELECT u.id,
               u.name,
               u.phone,
               u.image,
               u.user_type_id,
               ut.type_name AS user_type_name,
               u.job_id,
               j.job_name AS driver_type,
               u.car_number,
               u.car_type,
               u.is_active
        FROM users u
        LEFT JOIN user_types ut ON u.user_type_id = ut.id
        LEFT JOIN jobs j ON u.job_id = j.id
        WHERE u.user_type_id = 5";

$params = [];
$types = '';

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

if ($driver_type !== null && $driver_type !== '') {
    $sql .= " AND j.job_name = ?";
    $params[] = $driver_type;
    $types .= 's';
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
        $drivers[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'phone' => $row['phone'],
            'image' => $row['image'],
            'user_type_id' => $row['user_type_id'],
            'user_type_name' => $row['user_type_name'],
            'job_id' => $row['job_id'],
            'driver_type' => $row['driver_type'],
            'car_number' => isset($row['car_number']) ? $row['car_number'] : null,
            'car_type' => isset($row['car_type']) ? $row['car_type'] : null,
            'is_active' => isset($row['is_active']) ? $row['is_active'] : 1
        ];
    }
}

echo json_encode([
    'status' => 'success',
    'data' => $drivers
]);
?>
