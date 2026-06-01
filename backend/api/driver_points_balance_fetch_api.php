<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

if ($user_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'لم يتم التعرف على المستخدم. يرجى تسجيل الدخول.']);
    exit;
}

try {
    $stmt = $conn_pdo->prepare("SELECT id, user_type_id, job_id, points_balance FROM users WHERE id = :user_id LIMIT 1");
    $stmt->execute([':user_id' => $user_id]);
    $driver = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$driver || (int)$driver['user_type_id'] !== 5) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'بيانات السائق غير صحيحة.']);
        exit;
    }

    $balance = (int)($driver['points_balance'] ?? 0);
    $redeemable_points = max($balance, 0);
    $payable_points = $balance < 0 ? abs($balance) : 0;
    $point_value_jod = 0.05;
    $active_setting = null;

    $check_settings_table = $conn_pdo->query("SHOW TABLES LIKE 'driver_points_settings'");
    if ($check_settings_table && $check_settings_table->rowCount() > 0) {
        $today = date('Y-m-d');
        $setting_row = null;

        // Primary: setting for driver's own type.
        if (!empty($driver['job_id'])) {
            $setting_stmt = $conn_pdo->prepare("
                SELECT id, driver_job_id, valid_from, valid_to, points_effect, points_value, redeem_limit_points, payment_limit_points
                FROM driver_points_settings
                WHERE driver_job_id = :driver_job_id
                  AND :today BETWEEN valid_from AND valid_to
                ORDER BY id DESC
                LIMIT 1
            ");
            $setting_stmt->execute([
                ':driver_job_id' => (int)$driver['job_id'],
                ':today' => $today
            ]);
            $setting_row = $setting_stmt->fetch(PDO::FETCH_ASSOC);
        }

        // Fallback: any active setting (prevents empty banner when driver job mapping is inconsistent).
        if (!$setting_row) {
            $fallback_stmt = $conn_pdo->prepare("
                SELECT id, driver_job_id, valid_from, valid_to, points_effect, points_value, redeem_limit_points, payment_limit_points
                FROM driver_points_settings
                WHERE :today BETWEEN valid_from AND valid_to
                ORDER BY id DESC
                LIMIT 1
            ");
            $fallback_stmt->execute([':today' => $today]);
            $setting_row = $fallback_stmt->fetch(PDO::FETCH_ASSOC);
        }
        if ($setting_row) {
            $active_setting = [
                'id' => (int)$setting_row['id'],
                'driver_job_id' => (int)$setting_row['driver_job_id'],
                'valid_from' => $setting_row['valid_from'],
                'valid_to' => $setting_row['valid_to'],
                'points_effect' => (int)$setting_row['points_effect'],
                'points_value' => (int)$setting_row['points_value'],
                'redeem_limit_points' => (int)$setting_row['redeem_limit_points'],
                'payment_limit_points' => (int)$setting_row['payment_limit_points']
            ];
        }
    }

    echo json_encode([
        'status' => 'success',
        'data' => [
            'total_points' => $balance,
            'redeemable_points' => $redeemable_points,
            'redeemable_cash' => number_format($redeemable_points * $point_value_jod, 2, '.', ''),
            'payable_points' => $payable_points,
            'payable_cash' => number_format($payable_points * $point_value_jod, 2, '.', ''),
            'point_value_jod' => number_format($point_value_jod, 2, '.', ''),
            'can_redeem' => $redeemable_points > 0,
            'must_pay' => $payable_points > 0,
            'active_setting' => $active_setting
        ]
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
?>
