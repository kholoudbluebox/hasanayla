<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

$order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
$driver_id = isset($_POST['driver_id']) ? intval($_POST['driver_id']) : 0;

if ($order_id <= 0 || $driver_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'بيانات الطلب والسائق مطلوبة.']);
    exit;
}

try {
    $check_cols_sql = "SELECT COUNT(*) as col_count
                       FROM INFORMATION_SCHEMA.COLUMNS
                       WHERE TABLE_SCHEMA = DATABASE()
                         AND TABLE_NAME = 'orders'
                         AND COLUMN_NAME IN ('driver_id', 'driver_assignment_status')";
    $check_stmt = $conn_pdo->query($check_cols_sql);
    $col_check = $check_stmt->fetch(PDO::FETCH_ASSOC);
    if ((int)($col_check['col_count'] ?? 0) !== 2) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'تعذر تعيين السائق. يرجى تحديث التطبيق.']);
        exit;
    }

    $driver_stmt = $conn_pdo->prepare("SELECT id, name, job_id, points_balance, mobile_token FROM users WHERE id = :driver_id AND user_type_id = 5 LIMIT 1");
    $driver_stmt->execute([':driver_id' => $driver_id]);
    $driver = $driver_stmt->fetch(PDO::FETCH_ASSOC);
    if (!$driver) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'بيانات السائق غير صحيحة.']);
        exit;
    }

    $order_stmt = $conn_pdo->prepare("
        SELECT id, serial, address, status_id, driver_id, driver_assignment_status
        FROM orders
        WHERE id = :order_id
        LIMIT 1
    ");
    $order_stmt->execute([':order_id' => $order_id]);
    $order = $order_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'لم يتم العثور على الطلب.']);
        exit;
    }

    // if (!in_array((int)$order['status_id'], [9, 10], true)) {
    //     http_response_code(400);
    //     echo json_encode(['status' => 'error', 'message' => 'الطلب غير جاهز للتوصيل حالياً.']);
    //     exit;
    // }

    if (!empty($order['driver_id']) || ($order['driver_assignment_status'] ?? '') === 'accepted') {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'تم قبول هذا الطلب من سائق آخر.']);
        exit;
    }

    $check_settings_table = $conn_pdo->query("SHOW TABLES LIKE 'driver_points_settings'");
    if ($check_settings_table && $check_settings_table->rowCount() > 0 && !empty($driver['job_id'])) {
        $active_setting_stmt = $conn_pdo->prepare("
            SELECT id, payment_limit_points
            FROM driver_points_settings
            WHERE driver_job_id = :driver_job_id
              AND :today BETWEEN valid_from AND valid_to
            ORDER BY id DESC
            LIMIT 1
        ");
        $today = date('Y-m-d');
        $active_setting_stmt->execute([
            ':driver_job_id' => (int)$driver['job_id'],
            ':today' => $today
        ]);
        $active_setting = $active_setting_stmt->fetch(PDO::FETCH_ASSOC);

        if ($active_setting) {
            $current_balance = (int)($driver['points_balance'] ?? 0);
            $payment_limit_points = (int)($active_setting['payment_limit_points'] ?? 0);
            if ($payment_limit_points > 0 && $current_balance < 0 && abs($current_balance) >= $payment_limit_points) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'تجاوز السائق حد الدفع المسموح ولا يمكن تعيين طلبات جديدة له.']);
                exit;
            }
        }
    }

    $delivery_status_id = resolve_delivery_status_id_for_driver($conn_pdo, (int)($driver['job_id'] ?? 0));

    $assign_stmt = $conn_pdo->prepare("
        UPDATE orders
        SET driver_id = :driver_id,
            driver_assignment_status = 'accepted',
            status_id = :status_id,
            updated_at = NOW()
        WHERE id = :order_id
    ");
    $assign_stmt->execute([
        ':driver_id' => $driver_id,
        ':status_id' => $delivery_status_id,
        ':order_id' => $order_id
    ]);

    $order_number = !empty($order['serial']) ? $order['serial'] : $order['id'];
    $order_address = trim((string)($order['address'] ?? ''));
    $address_text = $order_address !== '' ? ' (' . $order_address . ')' : '';
    $driver_notification = api_push_notification(
        'تم تعيين طلب لك',
        'Order assigned to you',
        'تم تعيين الطلب رقم #' . $order_number . $address_text . ' لك للتوصيل.',
        'Order #' . $order_number . $address_text . ' has been assigned to you for delivery.',
        ['order_id' => $order_id, 'driver_id' => (string)$driver_id]
    );

    $driver_token = trim((string)($driver['mobile_token'] ?? ''));
    if ($driver_token !== '') {
        sendMobileNotification($driver_notification, $driver_token, 'driver_id', $driver_id);
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'تم تعيين السائق بنجاح.',
        'data' => [
            'order_id' => $order_id,
            'driver_id' => $driver_id,
            'driver_name' => $driver['name'],
            'driver_assignment_status' => 'accepted',
            'status_id' => $delivery_status_id
        ]
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
?>
