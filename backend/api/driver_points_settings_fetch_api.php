<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$driver_job_id = isset($_POST['driver_job_id']) ? intval($_POST['driver_job_id']) : 0;
$active_on = isset($_POST['active_on']) ? trim($_POST['active_on']) : '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

try {
    $check_table = $conn_pdo->query("SHOW TABLES LIKE 'driver_points_settings'");
    if (!$check_table || $check_table->rowCount() === 0) {
        echo json_encode(['status' => 'success', 'data' => []]);
        exit;
    }

    $sql = "SELECT dps.id,
                   dps.driver_job_id,
                   j.job_name,
                   dps.valid_from,
                   dps.valid_to,
                   dps.points_effect,
                   dps.points_value,
                   dps.redeem_limit_points,
                   dps.payment_limit_points,
                   dps.created_by,
                   dps.updated_by,
                   dps.created_at,
                   dps.updated_at
            FROM driver_points_settings dps
            LEFT JOIN jobs j ON dps.driver_job_id = j.id
            WHERE 1=1";

    $params = [];
    if ($id > 0) {
        $sql .= " AND dps.id = :id";
        $params[':id'] = $id;
    }
    if ($driver_job_id > 0) {
        $sql .= " AND dps.driver_job_id = :driver_job_id";
        $params[':driver_job_id'] = $driver_job_id;
    }
    if ($active_on !== '') {
        $sql .= " AND :active_on BETWEEN dps.valid_from AND dps.valid_to";
        $params[':active_on'] = $active_on;
    }

    $sql .= " ORDER BY dps.valid_from DESC, dps.id DESC";

    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rows as &$row) {
        $row['id'] = (int)$row['id'];
        $row['driver_job_id'] = (int)$row['driver_job_id'];
        $row['points_effect'] = (int)$row['points_effect'];
        $row['points_value'] = (int)$row['points_value'];
        $row['redeem_limit_points'] = (int)$row['redeem_limit_points'];
        $row['payment_limit_points'] = (int)$row['payment_limit_points'];
        $row['created_by'] = $row['created_by'] !== null ? (int)$row['created_by'] : null;
        $row['updated_by'] = $row['updated_by'] !== null ? (int)$row['updated_by'] : null;
    }
    unset($row);

    echo json_encode([
        'status' => 'success',
        'data' => $rows
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
?>
