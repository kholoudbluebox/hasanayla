<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

$order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$action = isset($_POST['action']) ? trim(strtolower($_POST['action'])) : '';
$reject_reason = isset($_POST['reject_reason']) ? trim($_POST['reject_reason']) : '';
$return_reason = isset($_POST['return_reason']) ? trim($_POST['return_reason']) : '';

if ($order_id <= 0 || $user_id <= 0 || !in_array($action, ['accept', 'decline', 'delivered', 'returned'], true)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'order_id, user_id, and valid action are required.']);
    exit;
}

if ($action === 'returned' && $return_reason === '') {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Return reason is required when returning the order.']);
    exit;
}

try {
    $driver_stmt = $conn_pdo->prepare("SELECT id, name, job_id, points_balance FROM users WHERE id = :user_id AND user_type_id = 5 LIMIT 1");
    $driver_stmt->execute([':user_id' => $user_id]);
    $driver = $driver_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$driver) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid driver ID provided.']);
        exit;
    }

    $check_cols_sql = "SELECT COUNT(*) as col_count
                       FROM INFORMATION_SCHEMA.COLUMNS
                       WHERE TABLE_SCHEMA = DATABASE()
                         AND TABLE_NAME = 'orders'
                         AND COLUMN_NAME IN ('potential_driver_ids', 'driver_id', 'driver_assignment_status', 'driver_rejections', 'driver_returns')";
    $check_stmt = $conn_pdo->query($check_cols_sql);
    $col_check = $check_stmt->fetch(PDO::FETCH_ASSOC);
    if ((int)($col_check['col_count'] ?? 0) !== 5) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Required driver assignment columns are missing.']);
        exit;
    }

    $order_stmt = $conn_pdo->prepare("
        SELECT o.id, o.serial, o.address, o.client_id, o.user_id, o.status_id, o.potential_driver_ids, o.driver_id, o.driver_assignment_status, o.driver_rejections, o.driver_returns
        FROM orders o
        WHERE o.id = :order_id
        LIMIT 1
    ");
    $order_stmt->execute([':order_id' => $order_id]);
    $order = $order_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Order not found.']);
        exit;
    }

    $potential_driver_ids = [];
    if (!empty($order['potential_driver_ids'])) {
        $decoded_potential_driver_ids = json_decode($order['potential_driver_ids'], true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_potential_driver_ids)) {
            $potential_driver_ids = array_values(array_unique(array_filter(array_map('intval', $decoded_potential_driver_ids))));
        }
    }

    $driver_rejections = [];
    if (!empty($order['driver_rejections'])) {
        $decoded_driver_rejections = json_decode($order['driver_rejections'], true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_driver_rejections)) {
            $driver_rejections = $decoded_driver_rejections;
        }
    }

    $driver_returns = [];
    if (!empty($order['driver_returns'])) {
        $decoded_driver_returns = json_decode($order['driver_returns'], true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_driver_returns)) {
            $driver_returns = $decoded_driver_returns;
        }
    }

    if (in_array($action, ['accept', 'decline'], true)) {
        if (!in_array((int)$order['status_id'], [9, 10], true)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Order is not in a driver delivery status.']);
            exit;
        }

        if (!in_array($user_id, $potential_driver_ids, true)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Driver is not assigned as a potential driver for this order.']);
            exit;
        }

        foreach ($driver_rejections as $rejection_entry) {
            if ((int)($rejection_entry['driver_id'] ?? 0) === $user_id) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Driver already declined this order.']);
                exit;
            }
        }

        if (!empty($order['driver_id']) || ($order['driver_assignment_status'] ?? '') === 'accepted') {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Order has already been accepted by another driver.']);
            exit;
        }

        if ($action === 'accept') {
            $settings_job_id = resolve_driver_points_settings_job_id(
                $conn_pdo,
                (int)($driver['job_id'] ?? 0),
                (int)($order['status_id'] ?? 0)
            );
            $active_setting = fetch_active_driver_points_setting($conn_pdo, $settings_job_id);

            if ($active_setting) {
                $current_balance = (int)($driver['points_balance'] ?? 0);
                $points_effect = normalize_driver_points_effect($active_setting['points_effect'] ?? 1);
                $payment_limit_points = (int)($active_setting['payment_limit_points'] ?? 0);
                if ($points_effect === -1 && $payment_limit_points > 0 && $current_balance < 0 && abs($current_balance) >= $payment_limit_points) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Driver exceeded the allowed payment limit and cannot accept new orders.']);
                    exit;
                }
            }
        }
    } else {
        if ((int)($order['driver_id'] ?? 0) !== $user_id || ($order['driver_assignment_status'] ?? '') !== 'accepted') {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Order is not currently accepted by this driver.']);
            exit;
        }

        if (!in_array((int)$order['status_id'], [9, 10], true)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Order is not in a valid driver handling state.']);
            exit;
        }
    }

    $conn_pdo->beginTransaction();

    if ($action === 'accept') {
        $accept_stmt = $conn_pdo->prepare("UPDATE orders SET driver_id = :driver_id, driver_assignment_status = 'accepted', updated_at = NOW() WHERE id = :order_id");
        $accept_stmt->execute([
            ':driver_id' => $user_id,
            ':order_id' => $order_id
        ]);

        $order_number = !empty($order['serial']) ? $order['serial'] : $order['id'];
        $order_address = trim((string)($order['address'] ?? ''));
        $address_text = $order_address !== '' ? ' (' . $order_address . ')' : '';
        $driver_name = trim((string)($driver['name'] ?? ''));
        $notification = api_push_notification(
            'تم قبول الطلب',
            'Order accepted',
            'تم قبول الطلب رقم #' . $order_number . $address_text . ' من قبل السائق ' . $driver_name,
            'Order #' . $order_number . $address_text . ' was accepted by driver ' . $driver_name,
            ['order_id' => $order_id]
        );

        $recipient_ids = [];

        $admins_stmt = $conn_pdo->query("SELECT id, mobile_token FROM users WHERE user_type_id = 1 AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'");
        while ($admin_row = $admins_stmt->fetch(PDO::FETCH_ASSOC)) {
            $recipient_ids[(int)$admin_row['id']] = trim($admin_row['mobile_token'] ?? '');
        }

        if (!empty($order['user_id'])) {
            $staff_stmt = $conn_pdo->prepare("SELECT id, mobile_token FROM users WHERE id = :user_id AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null' LIMIT 1");
            $staff_stmt->execute([':user_id' => $order['user_id']]);
            $staff_row = $staff_stmt->fetch(PDO::FETCH_ASSOC);
            if ($staff_row) {
                $recipient_ids[(int)$staff_row['id']] = trim($staff_row['mobile_token'] ?? '');
            }
        }

        if (!empty($order['client_id'])) {
            $client_stmt = $conn_pdo->prepare("SELECT id, mobile_token FROM users WHERE id = :client_id AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null' LIMIT 1");
            $client_stmt->execute([':client_id' => $order['client_id']]);
            $client_row = $client_stmt->fetch(PDO::FETCH_ASSOC);
            if ($client_row) {
                $recipient_ids[(int)$client_row['id']] = trim($client_row['mobile_token'] ?? '');
            }
        }

        foreach ($recipient_ids as $recipient_token) {
            if ($recipient_token !== '') {
                sendMobileNotification($notification, $recipient_token, 'order_id', $order_id);
            }
        }
    } elseif ($action === 'decline') {
        $driver_rejections[] = [
            'driver_id' => $user_id,
            'reason' => $reject_reason
        ];

        $decline_stmt = $conn_pdo->prepare("UPDATE orders SET driver_rejections = :driver_rejections, updated_at = NOW() WHERE id = :order_id");
        $decline_stmt->execute([
            ':driver_rejections' => json_encode($driver_rejections, JSON_UNESCAPED_UNICODE),
            ':order_id' => $order_id
        ]);
    } elseif ($action === 'delivered') {
        $delivered_stmt = $conn_pdo->prepare("UPDATE orders SET status_id = 4, updated_at = NOW() WHERE id = :order_id");
        $delivered_stmt->execute([
            ':order_id' => $order_id
        ]);

        $check_movements_table = $conn_pdo->query("SHOW TABLES LIKE 'driver_points_movements'");
        if ($check_movements_table && $check_movements_table->rowCount() > 0) {
            ensure_driver_points_balance_allows_negative($conn_pdo);

            $driver_lock_stmt = $conn_pdo->prepare("SELECT points_balance FROM users WHERE id = :driver_id FOR UPDATE");
            $driver_lock_stmt->execute([':driver_id' => $user_id]);
            $driver_locked = $driver_lock_stmt->fetch(PDO::FETCH_ASSOC);
            $balance_before = (int)($driver_locked['points_balance'] ?? 0);

            $existing_movement_stmt = $conn_pdo->prepare("
                SELECT id
                FROM driver_points_movements
                WHERE driver_id = :driver_id
                  AND order_id = :order_id
                  AND movement_type = 'delivery_complete'
                LIMIT 1
            ");
            $existing_movement_stmt->execute([
                ':driver_id' => $user_id,
                ':order_id' => $order_id
            ]);

            if (!$existing_movement_stmt->fetch(PDO::FETCH_ASSOC)) {
                $settings_job_id = resolve_driver_points_settings_job_id(
                    $conn_pdo,
                    (int)($driver['job_id'] ?? 0),
                    (int)($order['status_id'] ?? 0)
                );
                $active_setting = fetch_active_driver_points_setting($conn_pdo, $settings_job_id);

                if ($active_setting) {
                    $points_calc = calculate_driver_delivery_points_delta($active_setting, $balance_before);
                    $points_delta = (int)$points_calc['points_delta'];
                    $balance_after = (int)$points_calc['balance_after'];

                    if ($points_delta !== 0) {
                        $update_driver_points_stmt = $conn_pdo->prepare("UPDATE users SET points_balance = :points_balance WHERE id = :driver_id");
                        $update_driver_points_stmt->execute([
                            ':points_balance' => $balance_after,
                            ':driver_id' => $user_id
                        ]);
                    }

                    $movement_note = 'Delivery completion for order #' . (!empty($order['serial']) ? $order['serial'] : $order['id'])
                        . ' (effect=' . ($points_calc['points_effect'] === -1 ? 'decrease' : 'increase')
                        . ', value=' . (int)$active_setting['points_value'] . ')';
                    if ($points_delta === 0 && !empty($points_calc['limit_note'])) {
                        $movement_note .= ' - ' . $points_calc['limit_note'];
                    }

                    $insert_movement_stmt = $conn_pdo->prepare("
                        INSERT INTO driver_points_movements
                        (driver_id, order_id, setting_id, movement_type, points_delta, balance_before, balance_after, movement_note, created_at)
                        VALUES
                        (:driver_id, :order_id, :setting_id, 'delivery_complete', :points_delta, :balance_before, :balance_after, :movement_note, NOW())
                    ");
                    $insert_movement_stmt->execute([
                        ':driver_id' => $user_id,
                        ':order_id' => $order_id,
                        ':setting_id' => (int)$active_setting['id'],
                        ':points_delta' => $points_delta,
                        ':balance_before' => $balance_before,
                        ':balance_after' => $balance_after,
                        ':movement_note' => $movement_note
                    ]);
                }
            }
        }

        $order_number = !empty($order['serial']) ? $order['serial'] : $order['id'];
        $order_address = trim((string)($order['address'] ?? ''));
        $address_text = $order_address !== '' ? ' (' . $order_address . ')' : '';
        $driver_name = trim((string)($driver['name'] ?? ''));
        $notification = api_push_notification(
            'تم تسليم الطلب',
            'Order delivered',
            'تم تسليم الطلب رقم #' . $order_number . $address_text . ' من قبل السائق ' . $driver_name,
            'Order #' . $order_number . $address_text . ' was delivered by driver ' . $driver_name,
            ['order_id' => $order_id]
        );

        $recipient_ids = [];

        $admins_stmt = $conn_pdo->query("SELECT id, mobile_token FROM users WHERE user_type_id = 1 AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'");
        while ($admin_row = $admins_stmt->fetch(PDO::FETCH_ASSOC)) {
            $recipient_ids[(int)$admin_row['id']] = trim($admin_row['mobile_token'] ?? '');
        }

        if (!empty($order['user_id'])) {
            $staff_stmt = $conn_pdo->prepare("SELECT id, mobile_token FROM users WHERE id = :user_id AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null' LIMIT 1");
            $staff_stmt->execute([':user_id' => $order['user_id']]);
            $staff_row = $staff_stmt->fetch(PDO::FETCH_ASSOC);
            if ($staff_row) {
                $recipient_ids[(int)$staff_row['id']] = trim($staff_row['mobile_token'] ?? '');
            }
        }

        if (!empty($order['client_id'])) {
            $client_stmt = $conn_pdo->prepare("SELECT id, mobile_token FROM users WHERE id = :client_id AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null' LIMIT 1");
            $client_stmt->execute([':client_id' => $order['client_id']]);
            $client_row = $client_stmt->fetch(PDO::FETCH_ASSOC);
            if ($client_row) {
                $recipient_ids[(int)$client_row['id']] = trim($client_row['mobile_token'] ?? '');
            }
        }

        foreach ($recipient_ids as $recipient_token) {
            if ($recipient_token !== '') {
                sendMobileNotification($notification, $recipient_token, 'order_id', $order_id);
            }
        }
    } else {
        $driver_returns[] = [
            'driver_id' => $user_id,
            'reason' => $return_reason
        ];

        // Keep order in delivery (internal 9 or external 10) so it stays "جاري التوصيل".
        // Clear assigned driver + acceptance so the order shows again in order notifications
        // for the same potential_driver_ids pool (accept/decline). Return reason is stored in driver_returns.
        $returned_stmt = $conn_pdo->prepare("UPDATE orders SET status_id = :status_id, driver_id = NULL, driver_assignment_status = NULL, driver_rejections = NULL, driver_returns = :driver_returns, updated_at = NOW() WHERE id = :order_id");
        $returned_stmt->execute([
            ':status_id' => (int)$order['status_id'],
            ':driver_returns' => json_encode($driver_returns, JSON_UNESCAPED_UNICODE),
            ':order_id' => $order_id
        ]);

        $order_number = !empty($order['serial']) ? $order['serial'] : $order['id'];
        $order_address = trim((string)($order['address'] ?? ''));
        $address_text = $order_address !== '' ? ' (' . $order_address . ')' : '';
        $driver_name = trim((string)($driver['name'] ?? ''));
        $notification = api_push_notification(
            'إرجاع طلب',
            'Order returned',
            'تم إرجاع الطلب رقم #' . $order_number . $address_text . ' من قبل السائق ' . $driver_name . '. السبب: ' . $return_reason,
            'Order #' . $order_number . $address_text . ' was returned by driver ' . $driver_name . '. Reason: ' . $return_reason,
            ['order_id' => $order_id]
        );

        $recipient_ids = [];
        $admins_stmt = $conn_pdo->query("SELECT id, mobile_token FROM users WHERE user_type_id = 1 AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'");
        while ($admin_row = $admins_stmt->fetch(PDO::FETCH_ASSOC)) {
            $recipient_ids[(int)$admin_row['id']] = trim($admin_row['mobile_token'] ?? '');
        }
        if (!empty($order['user_id'])) {
            $staff_stmt = $conn_pdo->prepare("SELECT id, mobile_token FROM users WHERE id = :user_id AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null' LIMIT 1");
            $staff_stmt->execute([':user_id' => $order['user_id']]);
            $staff_row = $staff_stmt->fetch(PDO::FETCH_ASSOC);
            if ($staff_row) {
                $recipient_ids[(int)$staff_row['id']] = trim($staff_row['mobile_token'] ?? '');
            }
        }
        if (!empty($order['client_id'])) {
            $client_stmt = $conn_pdo->prepare("SELECT id, mobile_token FROM users WHERE id = :client_id AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null' LIMIT 1");
            $client_stmt->execute([':client_id' => $order['client_id']]);
            $client_row = $client_stmt->fetch(PDO::FETCH_ASSOC);
            if ($client_row) {
                $recipient_ids[(int)$client_row['id']] = trim($client_row['mobile_token'] ?? '');
            }
        }
        foreach ($recipient_ids as $recipient_token) {
            if ($recipient_token !== '') {
                sendMobileNotification($notification, $recipient_token, 'order_id', $order_id);
            }
        }
    }

    $conn_pdo->commit();

    if ($action === 'accept') {
        $success_message = api_localize('تم قبول الطلب بنجاح.', 'Order accepted successfully.');
    } elseif ($action === 'decline') {
        $success_message = api_localize('تم رفض الطلب بنجاح.', 'Order declined successfully.');
    } elseif ($action === 'delivered') {
        $success_message = api_localize('تم تسليم الطلب بنجاح.', 'Order marked as delivered successfully.');
    } else {
        $success_message = api_localize('تم إرجاع الطلب بنجاح.', 'Order returned successfully.');
    }

    echo json_encode([
        'status' => 'success',
        'message' => $success_message
    ]);
} catch (PDOException $e) {
    if ($conn_pdo->inTransaction()) {
        $conn_pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
