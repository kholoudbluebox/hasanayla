<?php
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
include "../includes/functions.php";
global $conn_pdo;

$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;

if ($user_id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'لم يتم التعرف على المستخدم. يرجى تسجيل الدخول.']);
    exit;
}

try {
    $driver_points_balance = 0;
    $check_points_balance_sql = "SELECT COUNT(*) AS col_count
                                 FROM INFORMATION_SCHEMA.COLUMNS
                                 WHERE TABLE_SCHEMA = DATABASE()
                                   AND TABLE_NAME = 'users'
                                   AND COLUMN_NAME = 'points_balance'";
    $check_points_balance_stmt = $conn_pdo->query($check_points_balance_sql);
    $points_balance_col_check = $check_points_balance_stmt->fetch(PDO::FETCH_ASSOC);
    $has_points_balance = (($points_balance_col_check['col_count'] ?? 0) == 1);
    $points_balance_select = $has_points_balance ? 'COALESCE(points_balance, 0) AS points_balance' : '0 AS points_balance';

    $driver_stmt = $conn_pdo->prepare("SELECT id, {$points_balance_select} FROM users WHERE id = :user_id AND user_type_id = 5 LIMIT 1");
    $driver_stmt->execute([':user_id' => $user_id]);
    $driver_row = $driver_stmt->fetch(PDO::FETCH_ASSOC);
    if (!$driver_row) {
        echo json_encode(['status' => 'error', 'message' => 'بيانات السائق غير صحيحة.']);
        exit;
    }
    $driver_points_balance = (int)($driver_row['points_balance'] ?? 0);

    // Check if is_scanned and scanned_by columns exist
    $check_cols_sql = "SELECT COUNT(*) as col_count
                       FROM INFORMATION_SCHEMA.COLUMNS
                       WHERE TABLE_SCHEMA = DATABASE()
                       AND TABLE_NAME = 'orders'
                       AND COLUMN_NAME IN ('is_scanned', 'scanned_by')";
    $check_stmt = $conn_pdo->query($check_cols_sql);
    $col_check = $check_stmt->fetch(PDO::FETCH_ASSOC);
    $has_qr_columns = (($col_check['col_count'] ?? 0) == 2);

    $check_potential_drivers_sql = "SELECT COUNT(*) as col_count
                                    FROM INFORMATION_SCHEMA.COLUMNS
                                    WHERE TABLE_SCHEMA = DATABASE()
                                      AND TABLE_NAME = 'orders'
                                      AND COLUMN_NAME = 'potential_driver_ids'";
    $check_potential_drivers_stmt = $conn_pdo->query($check_potential_drivers_sql);
    $potential_drivers_col_check = $check_potential_drivers_stmt->fetch(PDO::FETCH_ASSOC);
    $has_potential_driver_ids = (($potential_drivers_col_check['col_count'] ?? 0) == 1);

    $check_driver_assignment_cols_sql = "SELECT COUNT(*) as col_count
                                         FROM INFORMATION_SCHEMA.COLUMNS
                                         WHERE TABLE_SCHEMA = DATABASE()
                                           AND TABLE_NAME = 'orders'
                                           AND COLUMN_NAME IN ('driver_id', 'driver_assignment_status', 'driver_rejections')";
    $check_driver_assignment_stmt = $conn_pdo->query($check_driver_assignment_cols_sql);
    $driver_assignment_col_check = $check_driver_assignment_stmt->fetch(PDO::FETCH_ASSOC);
    $has_driver_assignment_columns = (($driver_assignment_col_check['col_count'] ?? 0) == 3);

    if (!$has_potential_driver_ids) {
        echo json_encode([
            'status' => 'success',
            'data' => [],
            'driver_points_balance' => $driver_points_balance
        ]);
        exit;
    }

    $qr_columns = $has_qr_columns ? "o.is_scanned, o.scanned_by, " : "";
    $driver_assignment_columns = $has_driver_assignment_columns
        ? "o.driver_id AS _driver_id, o.driver_assignment_status AS _driver_assignment_status, o.driver_rejections AS _driver_rejections, "
        : "";
    $sql = "SELECT DISTINCT o.id AS order_id,
                   o.client_id,
                   COALESCE(o.client_name, u.name) AS client_name,
                   o.category_id,
                   cat.name AS category_name,
                   u.job_id AS client_job_id,
                   o.user_id,
                   us.name AS created_by,
                   o.address,
                   o.note,
                   o.total,
                   o.order_date as order_date,
                   s.name AS status_name,
                   s.color AS status_color,
                   o.status_id,
                   o.payment_method_id,
                   pm.name AS payment_method_name,
                   o.serial,
                   o.qr_image,
                   o.latitude,
                   o.longitude,
                   " . $qr_columns . $driver_assignment_columns . "o.potential_driver_ids,
                   o.reject_reason,
                   o.created_at,
                   o.updated_at
            FROM orders o
            LEFT JOIN users u ON o.client_id = u.id
            LEFT JOIN users us ON o.user_id = us.id
            LEFT JOIN statuses s ON o.status_id = s.id
            LEFT JOIN payment_methods pm ON o.payment_method_id = pm.id
            LEFT JOIN categories cat ON o.category_id = cat.id
            WHERE s.id IN (9, 10)
              AND o.potential_driver_ids IS NOT NULL
              AND JSON_VALID(o.potential_driver_ids) = 1
              AND JSON_CONTAINS(o.potential_driver_ids, :driver_id_json, '$')";

    if ($has_driver_assignment_columns) {
        $sql .= " AND (o.driver_assignment_status IS NULL OR o.driver_assignment_status != 'accepted')
                  AND o.driver_id IS NULL";
    }

    if ($order_id > 0) {
        $sql .= " AND o.id = :order_id";
    }

    $sql .= " ORDER BY o.id DESC";

    $stmt = $conn_pdo->prepare($sql);
    $driver_id_json = json_encode($user_id);
    $stmt->bindParam(':driver_id_json', $driver_id_json, PDO::PARAM_STR);
    if ($order_id > 0) {
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    }
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!empty($orders)) {
        $order_ids = array_column($orders, 'order_id');
        $placeholders = implode(',', array_fill(0, count($order_ids), '?'));

        $details_sql = "SELECT od.id, od.order_id, od.product_id, od.product_name_custom, COALESCE(p.name, od.product_name_custom) AS product_name, od.price, p.main_image, od.note, od.attachment
                        FROM order_details od
                        LEFT JOIN products p ON od.product_id = p.id
                        WHERE od.order_id IN ($placeholders)";
        $details_stmt = $conn_pdo->prepare($details_sql);
        $details_stmt->execute($order_ids);
        $all_details = $details_stmt->fetchAll(PDO::FETCH_ASSOC);

        $attachments_by_detail_id = [];
        $check_table = $conn_pdo->query("SHOW TABLES LIKE 'order_detail_attachments'");
        if ($check_table && $check_table->rowCount() > 0 && !empty($all_details)) {
            $detail_ids = array_values(array_unique(array_map(function ($d) {
                return (int)(isset($d['id']) ? $d['id'] : 0);
            }, $all_details)));
            $detail_ids = array_filter($detail_ids);
            if (!empty($detail_ids)) {
                $ph = implode(',', array_fill(0, count($detail_ids), '?'));
                $att_sql = "SELECT order_detail_id, attachment FROM order_detail_attachments WHERE order_detail_id IN ($ph) ORDER BY order_detail_id, id ASC";
                $att_stmt = $conn_pdo->prepare($att_sql);
                $att_stmt->execute($detail_ids);
                while ($row = $att_stmt->fetch(PDO::FETCH_ASSOC)) {
                    $oid = (int)$row['order_detail_id'];
                    if (!isset($attachments_by_detail_id[$oid])) {
                        $attachments_by_detail_id[$oid] = [];
                    }
                    $attachments_by_detail_id[$oid][] = $row['attachment'];
                }
            }
        }

        $details_by_order = [];
        foreach ($all_details as $detail) {
            if ($detail['product_id']) {
                $stmt_img = $conn_pdo->prepare("SELECT image FROM product_images WHERE product_id = :pid");
                $stmt_img->execute([':pid' => $detail['product_id']]);
                $detail['additional_images'] = $stmt_img->fetchAll(PDO::FETCH_COLUMN);
            } else {
                $detail['additional_images'] = [];
            }

            $detail_id = isset($detail['id']) ? (int)$detail['id'] : 0;
            $attachments = $attachments_by_detail_id[$detail_id] ?? [];
            if (!empty($attachments)) {
                $detail['attachments'] = $attachments;
                $detail['attachment'] = $attachments[0];
            } elseif (!empty($detail['attachment'])) {
                $detail['attachments'] = [$detail['attachment']];
            } else {
                $detail['attachments'] = [];
            }

            $details_by_order[$detail['order_id']][] = $detail;
        }

        foreach ($orders as &$order) {
            $order['details'] = $details_by_order[$order['order_id']] ?? [];
            if (!$has_qr_columns) {
                $order['is_scanned'] = 0;
                $order['scanned_by'] = null;
            }

            $decoded_potential_driver_ids = [];
            if (!empty($order['potential_driver_ids'])) {
                $decoded_value = json_decode($order['potential_driver_ids'], true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_value)) {
                    $decoded_potential_driver_ids = array_values($decoded_value);
                }
            }
            $order['potential_driver_ids'] = $decoded_potential_driver_ids;

            $driver_rejected_current_order = false;
            if ($has_driver_assignment_columns && !empty($order['_driver_rejections'])) {
                $decoded_rejections = json_decode($order['_driver_rejections'], true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_rejections)) {
                    foreach ($decoded_rejections as $rejection_entry) {
                        if ((int)($rejection_entry['driver_id'] ?? 0) === $user_id) {
                            $driver_rejected_current_order = true;
                            break;
                        }
                    }
                }
            }

            unset($order['_driver_id'], $order['_driver_assignment_status'], $order['_driver_rejections']);
            $order['_hidden_rejected_for_driver'] = $driver_rejected_current_order;
        }
        unset($order);

        $orders = array_values(array_filter($orders, function ($order) {
            return empty($order['_hidden_rejected_for_driver']);
        }));

        foreach ($orders as &$order) {
            unset($order['_hidden_rejected_for_driver']);
        }
        unset($order);
    }

    echo json_encode([
        'status' => 'success',
        'data' => $orders,
        'driver_points_balance' => $driver_points_balance
    ]);
} catch (PDOException $e) {
    error_log('orders_notification_fetch_api: ' . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
