<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$driver_job_id = isset($_POST['driver_job_id']) ? intval($_POST['driver_job_id']) : 0;
$valid_from = isset($_POST['valid_from']) ? trim($_POST['valid_from']) : '';
$valid_to = isset($_POST['valid_to']) ? trim($_POST['valid_to']) : '';
$points_effect = isset($_POST['points_effect']) ? intval($_POST['points_effect']) : 0;
$points_value = isset($_POST['points_value']) ? intval($_POST['points_value']) : -1;
$redeem_limit_points = isset($_POST['redeem_limit_points']) ? intval($_POST['redeem_limit_points']) : -1;
$payment_limit_points = isset($_POST['payment_limit_points']) ? intval($_POST['payment_limit_points']) : -1;
$actor_id = isset($_SESSION['id']) ? intval($_SESSION['id']) : (isset($_POST['user_id']) ? intval($_POST['user_id']) : null);

if ($driver_job_id <= 0 || $valid_from === '' || $valid_to === '' || !in_array($points_effect, [1, -1], true) || $points_value < 0 || $redeem_limit_points < 0 || $payment_limit_points < 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'بيانات الإعدادات غير صحيحة.']);
    exit;
}

if ($valid_from > $valid_to) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'تاريخ البداية يجب أن يكون قبل تاريخ النهاية.']);
    exit;
}

try {
    $check_table = $conn_pdo->query("SHOW TABLES LIKE 'driver_points_settings'");
    if (!$check_table || $check_table->rowCount() === 0) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'تعذر تحميل الإعدادات. يرجى المحاولة لاحقاً.']);
        exit;
    }

    $job_stmt = $conn_pdo->prepare("SELECT id FROM jobs WHERE id = :id LIMIT 1");
    $job_stmt->execute([':id' => $driver_job_id]);
    if (!$job_stmt->fetch(PDO::FETCH_ASSOC)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'نوع السائق غير صحيح.']);
        exit;
    }

    $overlap_sql = "SELECT id
                    FROM driver_points_settings
                    WHERE driver_job_id = :driver_job_id
                      AND NOT (valid_to < :valid_from OR valid_from > :valid_to)";
    $overlap_params = [
        ':driver_job_id' => $driver_job_id,
        ':valid_from' => $valid_from,
        ':valid_to' => $valid_to
    ];

    if ($id > 0) {
        $overlap_sql .= " AND id != :id";
        $overlap_params[':id'] = $id;
    }

    $overlap_stmt = $conn_pdo->prepare($overlap_sql);
    $overlap_stmt->execute($overlap_params);
    if ($overlap_stmt->fetch(PDO::FETCH_ASSOC)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'يوجد إعداد نشط لنفس نوع السائق في هذه الفترة.']);
        exit;
    }

    if ($id > 0) {
        $update_stmt = $conn_pdo->prepare("
            UPDATE driver_points_settings
            SET driver_job_id = :driver_job_id,
                valid_from = :valid_from,
                valid_to = :valid_to,
                points_effect = :points_effect,
                points_value = :points_value,
                redeem_limit_points = :redeem_limit_points,
                payment_limit_points = :payment_limit_points,
                updated_by = :updated_by,
                updated_at = NOW()
            WHERE id = :id
        ");
        $update_stmt->execute([
            ':driver_job_id' => $driver_job_id,
            ':valid_from' => $valid_from,
            ':valid_to' => $valid_to,
            ':points_effect' => $points_effect,
            ':points_value' => $points_value,
            ':redeem_limit_points' => $redeem_limit_points,
            ':payment_limit_points' => $payment_limit_points,
            ':updated_by' => $actor_id,
            ':id' => $id
        ]);
        $setting_id = $id;
    } else {
        $insert_stmt = $conn_pdo->prepare("
            INSERT INTO driver_points_settings
            (driver_job_id, valid_from, valid_to, points_effect, points_value, redeem_limit_points, payment_limit_points, created_by, updated_by, created_at)
            VALUES
            (:driver_job_id, :valid_from, :valid_to, :points_effect, :points_value, :redeem_limit_points, :payment_limit_points, :created_by, :updated_by, NOW())
        ");
        $insert_stmt->execute([
            ':driver_job_id' => $driver_job_id,
            ':valid_from' => $valid_from,
            ':valid_to' => $valid_to,
            ':points_effect' => $points_effect,
            ':points_value' => $points_value,
            ':redeem_limit_points' => $redeem_limit_points,
            ':payment_limit_points' => $payment_limit_points,
            ':created_by' => $actor_id,
            ':updated_by' => $actor_id
        ]);
        $setting_id = (int)$conn_pdo->lastInsertId();
    }

    // Notify only drivers of the same driver type (internal/external) about updated points settings.
    try {
        $job_name_stmt = $conn_pdo->prepare("SELECT job_name FROM jobs WHERE id = :id LIMIT 1");
        $job_name_stmt->execute([':id' => $driver_job_id]);
        $job_row = $job_name_stmt->fetch(PDO::FETCH_ASSOC);
        $driver_type_name = trim((string)($job_row['job_name'] ?? ''));

        $effect_labels = api_points_effect_labels($points_effect);
        $driver_type_suffix_ar = $driver_type_name !== '' ? $driver_type_name . ' ' : '';
        $driver_type_suffix_en = $driver_type_name !== '' ? $driver_type_name . ' ' : '';
        $notificationMessage = api_push_notification(
            'تحديث إعدادات نقاط السائقين',
            'Driver points settings updated',
            'تم تحديث إعدادات نقاط السائقين ' . $driver_type_suffix_ar .
                '- الحالة: ' . $effect_labels['ar'] .
                ' - القيمة: ' . $points_value .
                ' - أعلى حد للتجميع: ' . $redeem_limit_points .
                ' - أعلى حد الدفع: ' . $payment_limit_points,
            'Driver points settings updated for ' . $driver_type_suffix_en .
                '- mode: ' . $effect_labels['en'] .
                ' - value: ' . $points_value .
                ' - max collect: ' . $redeem_limit_points .
                ' - max payment: ' . $payment_limit_points,
            [
                'type' => 'driver_points_settings',
                'driver_job_id' => (string)$driver_job_id,
                'points_effect' => (string)$points_effect,
                'points_value' => (string)$points_value,
                'redeem_limit_points' => (string)$redeem_limit_points,
                'payment_limit_points' => (string)$payment_limit_points
            ]
        );
        $driver_tokens_stmt = $conn_pdo->prepare("
            SELECT id, mobile_token
            FROM users
            WHERE user_type_id = 5
              AND job_id = :job_id
              AND mobile_token IS NOT NULL
              AND mobile_token <> ''
              AND mobile_token <> 'null'
              AND (is_deleted = 0 OR is_deleted IS NULL)
              AND (is_blocked = 0 OR is_blocked IS NULL)
        ");
        $driver_tokens_stmt->execute([':job_id' => $driver_job_id]);
        $driver_rows = $driver_tokens_stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($driver_rows as $driver_row) {
            $token = trim((string)($driver_row['mobile_token'] ?? ''));
            if ($token === '') {
                continue;
            }
            sendMobileNotification($notificationMessage, $token, 'driver_job_id', $driver_job_id);
        }
    } catch (Exception $notifyEx) {
        error_log('Driver points settings notification failed: ' . $notifyEx->getMessage());
    }

    echo json_encode([
        'status' => 'success',
        'data' => [
            'id' => $setting_id,
            'driver_job_id' => $driver_job_id,
            'valid_from' => $valid_from,
            'valid_to' => $valid_to,
            'points_effect' => $points_effect,
            'points_value' => $points_value,
            'redeem_limit_points' => $redeem_limit_points,
            'payment_limit_points' => $payment_limit_points
        ]
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
?>
