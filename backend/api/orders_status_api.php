<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.']);
    exit;
}

$order_id  = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
$new_status = isset($_POST['status_id']) ? intval($_POST['status_id']) : 0;
$payment_method_id = isset($_POST['payment_method_id']) ? intval($_POST['payment_method_id']) : null;
// 1 for "قيد العمل" (default)
// 2 for "جاهز"
// 3 for "جاري التوصيل" (legacy)
// 4 for "تم الاستلام"
// 5 for "ملغي"
// 6 for "معلق"
// 7 for "مرفوض"
// 9 for "جاري التوصيل داخلي"
// 10 for "جاري التوصيل خارجي"
$reject_reason = $_POST['reject_reason'] ?? null;
$user_id = $_POST['user_id'] ?? 1;
$potential_driver_ids = $_POST['potential_driver_ids'] ?? [];
$potential_driver_ids_json = null;

function getLocalizedStatusName(array $order): string
{
    return api_order_status_label(
        isset($order['status_id']) ? (int)$order['status_id'] : 0,
        (string)($order['status_name'] ?? '')
    );
}

if ($order_id <= 0 || $new_status <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Order ID and Status ID are required.']);
    exit;
}

if ($new_status === 3) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Status ID 3 is legacy and can no longer be used.']);
    exit;
}

try {
    // Initialize variables
    $conversation_id = null;
    $order = null;
    $description = '';

    if (in_array($new_status, [9, 10], true)) {
        if (is_string($potential_driver_ids) && $potential_driver_ids !== '') {
            $decoded_driver_ids = json_decode($potential_driver_ids, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_driver_ids)) {
                $potential_driver_ids = $decoded_driver_ids;
            } else {
                $potential_driver_ids = array_map('trim', explode(',', $potential_driver_ids));
            }
        }

        if (!is_array($potential_driver_ids)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'potential_driver_ids must be an array of driver IDs.']);
            exit;
        }

        $potential_driver_ids = array_values(array_unique(array_filter(array_map('intval', $potential_driver_ids), function ($id) {
            return $id > 0;
        })));

        if (empty($potential_driver_ids)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'At least one potential driver is required for delivery statuses.']);
            exit;
        }

        $driver_placeholders = implode(',', array_fill(0, count($potential_driver_ids), '?'));
        $driver_check_sql = "SELECT id FROM users WHERE user_type_id = 5 AND id IN ($driver_placeholders)";
        $driver_check_stmt = $conn_pdo->prepare($driver_check_sql);
        $driver_check_stmt->execute($potential_driver_ids);
        $valid_driver_ids = array_map('intval', $driver_check_stmt->fetchAll(PDO::FETCH_COLUMN));
        sort($valid_driver_ids);
        $submitted_driver_ids = $potential_driver_ids;
        sort($submitted_driver_ids);

        if ($valid_driver_ids !== $submitted_driver_ids) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'One or more potential_driver_ids are invalid.']);
            exit;
        }

        $potential_driver_ids_json = json_encode($potential_driver_ids, JSON_UNESCAPED_UNICODE);
    }
    
    // Check if the new status ID is valid
    $check_status = $conn_pdo->prepare("SELECT id FROM statuses WHERE id = :status_id");
    $check_status->execute([':status_id' => $new_status]);
    if (!$check_status->fetch()) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid Status ID provided.']);
        exit;
    }

    $conn_pdo->beginTransaction();

    if ($new_status == 1) {
        $order_check = $conn_pdo->prepare("SELECT category_id, period, period_date FROM orders WHERE id = :order_id LIMIT 1");
        $order_check->execute([':order_id' => $order_id]);
        $order_info = $order_check->fetch(PDO::FETCH_ASSOC);

        if ($order_info && category_is_farm_related($conn_pdo, (int)$order_info['category_id'])) {
            $period_value = isset($order_info['period']) ? intval($order_info['period']) : null;
            $period_date_value = trim((string)($order_info['period_date'] ?? ''));

            if ($period_value <= 0 || $period_date_value === '') {
                $conn_pdo->rollBack();
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Farm orders must include a valid period and reservation date before approval.']);
                exit;
            }

            $chk = $conn_pdo->prepare(
                "SELECT period FROM orders WHERE category_id = 3 AND period_date = :d AND period IS NOT NULL
                 AND status_id NOT IN (5, 7, 6) AND id != :order_id"
            );
            $chk->execute([':d' => $period_date_value, ':order_id' => $order_id]);
            $existing = $chk->fetchAll(PDO::FETCH_COLUMN);
            if (!farm_booking_allowed_for_period($existing, $period_value)) {
                $conn_pdo->rollBack();
                http_response_code(409);
                echo json_encode(['status' => 'error', 'message' => 'Selected period is no longer available for this date.']);
                exit;
            }
        }
    }

    // 1️⃣ Update order status
    $sql_update = "UPDATE orders SET status_id = :status_id, updated_at = NOW() WHERE id = :order_id";
    $stmt_update = $conn_pdo->prepare($sql_update);
    $stmt_update->execute([
        ':status_id' => $new_status,
        ':order_id'  => $order_id
    ]);

    if ($potential_driver_ids_json !== null) {
        $stmt_update_drivers = $conn_pdo->prepare("UPDATE orders SET potential_driver_ids = :potential_driver_ids WHERE id = :order_id");
        $stmt_update_drivers->execute([
            ':potential_driver_ids' => $potential_driver_ids_json,
            ':order_id' => $order_id
        ]);

        $stmt_reset_driver_assignment = $conn_pdo->prepare("UPDATE orders SET driver_id = NULL, driver_assignment_status = 'pending', driver_rejections = NULL WHERE id = :order_id");
        $stmt_reset_driver_assignment->execute([
            ':order_id' => $order_id
        ]);
    }

    // Base notification payload for generic status updates; more specific
    // messages are built later once full order data is loaded.
    $notificationMessage = api_push_notification(
        'تم تحديث حالة الطلب',
        'Order status updated',
        "تم تحديث حالة الطلب #{$order_id}",
        "Order #{$order_id} status has been updated",
        ['order_id' => $order_id]
    );
    // send notification to users related to the order category (job_id = order category_id)
    $order_cat_stmt = $conn_pdo->prepare("SELECT category_id FROM orders WHERE id = :oid");
    $order_cat_stmt->execute([':oid' => $order_id]);
    $order_cat_row = $order_cat_stmt->fetch(PDO::FETCH_ASSOC);
    $order_category_id = $order_cat_row && !empty($order_cat_row['category_id']) ? (int)$order_cat_row['category_id'] : 0;
    if ($order_category_id > 0) {
        $cat_users_stmt = $conn_pdo->prepare("SELECT id, mobile_token FROM users WHERE job_id = :cid AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'");
        $cat_users_stmt->execute([':cid' => $order_category_id]);
        while ($cu = $cat_users_stmt->fetch(PDO::FETCH_ASSOC)) {
            $t = trim($cu['mobile_token'] ?? '');
            if ($t) {
                // Use $order_id here because $order is not yet loaded
                sendMobileNotification($notificationMessage, $t, 'order_id', $order_id);
            }
        }
    }

    // If payment_method_id is provided, update the order with it
    if ($payment_method_id !== null) {
        $sql_update_payment = "UPDATE orders SET payment_method_id = :payment_method_id WHERE id = :order_id";
        $stmt_update_payment = $conn_pdo->prepare($sql_update_payment);
        $stmt_update_payment->execute([':payment_method_id' => $payment_method_id, ':order_id' => $order_id]);

        // ✅ Assign serial number when order is approved (status = 1) and paid (payment_method_id provided)
        // Serial number is unique per category_id (each category starts from 1)
        if ($new_status == 1) {
            // Check if order doesn't already have a serial number
            $check_serial = $conn_pdo->prepare("SELECT serial, total, client_id, category_id FROM orders WHERE id = :order_id");
            $check_serial->execute([':order_id' => $order_id]);
            $current_order = $check_serial->fetch(PDO::FETCH_ASSOC);
            
            if (empty($current_order['serial'])) {
                // Get category_id for this order
                $category_id_for_serial = $current_order['category_id'];
                
                // If category_id is not set in order, try to get it from order_details -> products -> categories
                if (!$category_id_for_serial) {
                    $get_category_stmt = $conn_pdo->prepare("
                        SELECT c.parent_id AS category_id 
                        FROM orders o
                        JOIN order_details od ON od.order_id = o.id
                        JOIN products p ON od.product_id = p.id
                        JOIN categories c ON p.category_id = c.id
                        WHERE o.id = :order_id
                        AND od.product_id IS NOT NULL
                        LIMIT 1
                    ");
                    $get_category_stmt->execute([':order_id' => $order_id]);
                    $category_result = $get_category_stmt->fetch(PDO::FETCH_ASSOC);
                    if ($category_result && $category_result['category_id']) {
                        $category_id_for_serial = intval($category_result['category_id']);
                    }
                }
                
                // Get the maximum serial number for this category and add 1
                if ($category_id_for_serial) {
                    $max_serial_stmt = $conn_pdo->prepare("
                        SELECT COALESCE(MAX(serial), 0) + 1 AS next_serial 
                        FROM orders 
                        WHERE category_id = :category_id 
                        AND serial IS NOT NULL
                    ");
                    $max_serial_stmt->execute([':category_id' => $category_id_for_serial]);
                    $max_serial_result = $max_serial_stmt->fetch(PDO::FETCH_ASSOC);
                    $next_serial = $max_serial_result['next_serial'] ?? 1;
                } else {
                    // Fallback: if no category_id found, use global serial (backward compatibility)
                    $max_serial_stmt = $conn_pdo->prepare("SELECT COALESCE(MAX(serial), 0) + 1 AS next_serial FROM orders WHERE serial IS NOT NULL");
                    $max_serial_stmt->execute();
                    $max_serial_result = $max_serial_stmt->fetch(PDO::FETCH_ASSOC);
                    $next_serial = $max_serial_result['next_serial'] ?? 1;
                }
                
                // Update order with serial number
                $update_serial = $conn_pdo->prepare("UPDATE orders SET serial = :serial WHERE id = :order_id");
                $update_serial->execute([':serial' => $next_serial, ':order_id' => $order_id]);
            }
            
            // Add points after successful payment (only for approved and paid orders)
            // Check if points were already added (to avoid duplicate points)
            $check_points_added = $conn_pdo->prepare("SELECT points_balance FROM users WHERE id = :client_id");
            $check_points_added->execute([':client_id' => $current_order['client_id']]);
            $user_before = $check_points_added->fetch(PDO::FETCH_ASSOC);
            $balance_before = (int)($user_before['points_balance'] ?? 0);
            
            if ($payment_method_id && $current_order && $current_order['total'] > 0) {
                $client_id = $current_order['client_id'];
                $order_total = floatval($current_order['total']);
                $expected_points = (int)floor($order_total);
                
                // Only add points if they haven't been added already
                // This prevents duplicate points when order is created with status=1 and then status is updated to 1 again
                $points_result = addPointsAfterPayment($client_id, $order_total, $order_id);
                if ($points_result['success']) {
                    $balance_after = $points_result['new_balance'];
                    $actual_added = $balance_after - $balance_before;
                    
                    // Only log if points were actually added (not already at max or already added)
                    if ($actual_added > 0) {
                        error_log("Points added after order approval: " . $points_result['message']);
                    } else {
                        error_log("Points not added - may have been added already or max limit reached. Expected: $expected_points, Balance before: $balance_before, Balance after: $balance_after");
                    }
                }
            }

            // ✅  When status is 1, create conversation + message
            // Check if message was already sent (to prevent duplicates)
            // Get the previous status to check if this is a new approval
            $check_previous_status = $conn_pdo->prepare("SELECT status_id FROM orders WHERE id = :order_id");
            $check_previous_status->execute([':order_id' => $order_id]);
            $previous_status_row = $check_previous_status->fetch(PDO::FETCH_ASSOC);
            $previous_status = $previous_status_row ? intval($previous_status_row['status_id']) : null;
            
            // Only create message if status is being changed TO 1 (not if it's already 1)
            // This prevents duplicate messages when order is already approved
            $should_create_message = ($previous_status !== 1);
            
            if ($should_create_message) {
                // Get client_id and parent category_id from order details
                $sql_order_details = "
                    SELECT o.client_id, c.parent_id AS category_id, o.user_id
                    FROM orders o
                    JOIN order_details od ON od.order_id = o.id
                    JOIN products p ON p.id = od.product_id
                    JOIN categories c ON p.category_id = c.id
                    WHERE o.id = :order_id
                    LIMIT 1";
                $stmt_details = $conn_pdo->prepare($sql_order_details);
                $stmt_details->execute([':order_id' => $order_id]);
                $order_data = $stmt_details->fetch(PDO::FETCH_ASSOC);

                if ($order_data) {
                $client_id = $order_data['client_id'];
                $category_id = $order_data['category_id'];
                $order_user_id = $order_data['user_id']; // user_id from orders table
                
                // Get the actual user/admin ID who should send the message
                // Priority: 1. POST user_id (if provided and different from client_id), 2. order.user_id, 3. fallback to 1
                $message_sender_id = null;
                if (isset($_POST['user_id']) && intval($_POST['user_id']) > 0) {
                    $post_user_id = intval($_POST['user_id']);
                    // Only use POST user_id if it's different from client_id (to ensure it's admin/employee, not client)
                    if ($post_user_id != $client_id) {
                        $message_sender_id = $post_user_id;
                    }
                }
                
                // If POST user_id is not valid or same as client_id, use order.user_id
                if (!$message_sender_id && $order_user_id && $order_user_id != $client_id) {
                    $message_sender_id = $order_user_id;
                }
                
                // Final fallback: use order.user_id even if same as client_id (for backward compatibility)
                if (!$message_sender_id) {
                    $message_sender_id = $order_user_id ?: 1;
                }
                
                // Ensure message_sender_id is not the client_id (message should be from admin/employee)
                if ($message_sender_id == $client_id) {
                    // If sender_id equals client_id, we need to find an admin/employee for this category
                    $sql_find_admin = "SELECT id FROM users WHERE job_id = :category_id AND user_type_id = 2 LIMIT 1";
                    $stmt_find_admin = $conn_pdo->prepare($sql_find_admin);
                    $stmt_find_admin->execute([':category_id' => $category_id]);
                    $admin_data = $stmt_find_admin->fetch(PDO::FETCH_ASSOC);
                    if ($admin_data) {
                        $message_sender_id = $admin_data['id'];
                    } else {
                        // Last resort: use user_id from POST or default to 1
                        $message_sender_id = isset($_POST['user_id']) && intval($_POST['user_id']) > 0 ? intval($_POST['user_id']) : 1;
                    }
                }

                // 🔎 Check for existing conversation for this client + category
                $sql_check_conv = "SELECT id FROM conversations WHERE client_id = :client_id AND category_id = :category_id";
                $stmt_check_conv = $conn_pdo->prepare($sql_check_conv);
                $stmt_check_conv->execute([
                    ':client_id' => $client_id,
                    ':category_id' => $category_id
                ]);
                $existing_conv = $stmt_check_conv->fetch(PDO::FETCH_ASSOC);

                if ($existing_conv) {
                    $conversation_id = $existing_conv['id'];
                } else {
                    // Create a new conversation
                    $sql_create_conv = "INSERT INTO conversations (client_id, user_id, category_id, created_at) 
                                        VALUES (:client_id, :user_id, :category_id, NOW())";
                    $stmt_create_conv = $conn_pdo->prepare($sql_create_conv);
                    $stmt_create_conv->execute([
                        ':client_id' => $client_id,
                        ':user_id' => $message_sender_id, // Use message sender (admin/employee)
                        ':category_id' => $category_id
                    ]);
                    $conversation_id = $conn_pdo->lastInsertId();
                }

                // Check if this message was already sent (to prevent duplicates)
                $check_existing_message = $conn_pdo->prepare("
                    SELECT id FROM conversation_replies 
                    WHERE conversation_id = :conversation_id 
                    AND message = :message 
                    AND sender_id = :sender_id
                    AND created_at > DATE_SUB(NOW(), INTERVAL 5 MINUTE)
                    LIMIT 1
                ");
                $check_existing_message->execute([
                    ':conversation_id' => $conversation_id,
                    ':message' => "شكرا لك تم استلام طلبك",
                    ':sender_id' => $message_sender_id
                ]);
                $existing_message = $check_existing_message->fetch(PDO::FETCH_ASSOC);
                
                // Only insert message if it doesn't already exist (within last 5 minutes)
                if (!$existing_message) {
                    // Insert the short confirmation message FROM ADMIN/EMPLOYEE (not client)
                    $sql_insert_reply = "
                        INSERT INTO conversation_replies (conversation_id, sender_id, created_by, message_type, message, created_at)
                        VALUES (:conversation_id, :sender_id, :created_by, 'text', :message, NOW())";
                    $stmt_insert_reply = $conn_pdo->prepare($sql_insert_reply);
                    $stmt_insert_reply->execute([
                        ':conversation_id' => $conversation_id,
                        ':sender_id' => $message_sender_id, // Admin/Employee ID (NOT client_id)
                        ':created_by' => $message_sender_id, // Admin/Employee ID (NOT client_id)
                        ':message' => "شكرا لك تم استلام طلبك"
                    ]);
                }
                }
            }
            // send notification to users related to the order category (job_id = order category_id)
            $order_cat_stmt = $conn_pdo->prepare("SELECT category_id FROM orders WHERE id = :oid");
            $order_cat_stmt->execute([':oid' => $order_id]);
            $order_cat_row = $order_cat_stmt->fetch(PDO::FETCH_ASSOC);
            $order_category_id = $order_cat_row && !empty($order_cat_row['category_id']) ? (int)$order_cat_row['category_id'] : 0;
            if ($order_category_id > 0) {
                $cat_users_stmt = $conn_pdo->prepare("SELECT id, mobile_token FROM users WHERE job_id = :cid AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'");
                $cat_users_stmt->execute([':cid' => $order_category_id]);
                while ($cu = $cat_users_stmt->fetch(PDO::FETCH_ASSOC)) {
                    $t = trim($cu['mobile_token'] ?? '');
                    if ($t) {
                        // Use $order_id here as well to avoid undefined $order warnings in this branch
                        sendMobileNotification($notificationMessage, $t, 'order_id', $order_id);
                    }
                }
            }
        }

    }

    // If the new status is 1 (قيد العمل - Accepted/In Progress), deduct product quantities and sync chat
    // This applies to baby (parent_id = 5) and events (parent_id = 2) categories
    // For events, quantities are temporary and will be restored the next day via cron job
    // For baby, quantities are permanently deducted
    if ($new_status == 1) {
        error_log("DEBUG accepted status deduction check: order_id={$order_id}, new_status={$new_status}");
        $ded_check = $conn_pdo->prepare('SELECT 1 FROM product_quantity_deductions WHERE order_id = :order_id LIMIT 1');
        $ded_check->execute([':order_id' => $order_id]);
        if (!$ded_check->fetch()) {
            $deduction_result = deductProductQuantities($order_id);
            if ($deduction_result['success']) {
                error_log("Product quantities deducted for accepted order #$order_id: " . $deduction_result['message']);
            } else {
                error_log("Warning: Failed to deduct product quantities for order #$order_id: " . $deduction_result['message']);
            }
        } else {
            error_log("DEBUG accepted status deduction skipped (already deducted): order_id={$order_id}");
        }
        // So client chat shows "Approved" and hides Pay Now: set conversation_replies.order_status = 1 for this order
        $upd_reply = $conn_pdo->prepare("UPDATE conversation_replies SET order_status = 1 WHERE (message_type IN ('client_order', 'order') AND (JSON_UNQUOTE(JSON_EXTRACT(message, '$.order_id')) = :oid_str OR JSON_EXTRACT(message, '$.order_id') = :oid_num))");
        $upd_reply->execute([':oid_str' => (string)$order_id, ':oid_num' => (int)$order_id]);
    }

    // If the new status is 5 (ملغي), update the reject_reason and deduct points
    if ($new_status == 5 && $reject_reason !== null) {
        $conn_pdo->prepare("UPDATE orders SET reject_reason = :reject_reason WHERE id = :order_id")->execute([':reject_reason' => $reject_reason, ':order_id' => $order_id]);
        $sql_order = "SELECT o.id, o.serial, o.client_id, o.total, o.status_id, o.payment_method_id, u.name AS client_name 
                      FROM orders o
                      JOIN users u ON o.client_id = u.id
                      WHERE o.id = :order_id";
        $stmt_order = $conn_pdo->prepare($sql_order);
        $stmt_order->execute([':order_id' => $order_id]);
        $order = $stmt_order->fetch(PDO::FETCH_ASSOC);

        if ($order) {
            // Deduct points if order was approved and paid (had points added)
            // Check if order was previously approved (status = 1) and had payment_method_id
            if ($order['status_id'] == 1 && $order['payment_method_id']) {
                $order_total = floatval($order['total']);
                $points_to_deduct = (int)floor($order_total);
                
                if ($points_to_deduct > 0) {
                    $deduct_result = deductPoints($order['client_id'], $points_to_deduct, $order_id);
                    if ($deduct_result['success']) {
                        error_log("Points deducted after order cancellation: " . $deduct_result['message']);
                    }
                }
            }
            // send notification about the cancellation to client and all admins
            $order_number = !empty($order['serial']) ? $order['serial'] : $order['id'];
            $cancel_reason = $reject_reason ?? 'غير محدد';
            $cancel_reason_en = $reject_reason ?? 'Not specified';
            $notificationMessage = api_push_notification(
                'تم الغاء الطلب #' . $order_number,
                'Order #' . $order_number . ' cancelled',
                'تم الغاء الطلب. السبب: ' . $cancel_reason,
                'Order cancelled. Reason: ' . $cancel_reason_en,
                ['order_id' => $order['id']]
            );
            $cancel_tokens_sql = "SELECT mobile_token FROM users WHERE (user_type_id = 1 OR id = :client_id) AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'";
            $cancel_stmt = $conn_pdo->prepare($cancel_tokens_sql);
            $cancel_stmt->execute([':client_id' => $order['client_id']]);
            while ($cancel_row = $cancel_stmt->fetch(PDO::FETCH_ASSOC)) {
                $device_id = trim($cancel_row['mobile_token'] ?? '');
                if ($device_id) {
                    sendMobileNotification($notificationMessage, $device_id, 'order_id', $order['id']);
                }
            }
            // Notify user(s) related to the order category (job_id = order category_id)
            $order_cat_stmt = $conn_pdo->prepare("SELECT category_id FROM orders WHERE id = :oid");
            $order_cat_stmt->execute([':oid' => $order_id]);
            $order_cat_row = $order_cat_stmt->fetch(PDO::FETCH_ASSOC);
            $order_category_id = $order_cat_row && !empty($order_cat_row['category_id']) ? (int)$order_cat_row['category_id'] : 0;
            if (!$order_category_id) {
                $od_cat_stmt = $conn_pdo->prepare("SELECT c.parent_id AS category_id FROM orders o JOIN order_details od ON od.order_id = o.id JOIN products p ON od.product_id = p.id JOIN categories c ON p.category_id = c.id WHERE o.id = :oid AND od.product_id IS NOT NULL LIMIT 1");
                $od_cat_stmt->execute([':oid' => $order_id]);
                $od_cat = $od_cat_stmt->fetch(PDO::FETCH_ASSOC);
                $order_category_id = ($od_cat && isset($od_cat['category_id']) && $od_cat['category_id'] !== null) ? (int)$od_cat['category_id'] : 0;
            }
            if ($order_category_id > 0) {
                $cat_users_stmt = $conn_pdo->prepare("SELECT id, mobile_token FROM users WHERE job_id = :cid AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'");
                $cat_users_stmt->execute([':cid' => $order_category_id]);
                while ($cu = $cat_users_stmt->fetch(PDO::FETCH_ASSOC)) {
                    $t = trim($cu['mobile_token'] ?? '');
                    if ($t) {
                        sendMobileNotification($notificationMessage, $t, 'order_id', $order['id']);
                    }
                }
            }
        }
    } elseif ($new_status == 7 && $reject_reason !== null) {

        $conn_pdo->prepare("UPDATE orders SET reject_reason = :reject_reason WHERE id = :order_id")->execute([':reject_reason' => $reject_reason, ':order_id' => $order_id]);

        $sql_conversation = "SELECT * FROM conversation_replies WHERE message LIKE '{\"order_id\":\"" . $order_id . "\"%'";
        $stmt_conversation = $conn_pdo->prepare($sql_conversation);
        $stmt_conversation->execute();
        $conversation = $stmt_conversation->fetch(PDO::FETCH_ASSOC);
        $conversation_id = $conversation['id'] ?? null;

        if ($conversation) {
            $message_data = json_decode($conversation['message'], true);

            $message_data['reject_reason'] = $reject_reason;

            $updated_message = json_encode($message_data);
            $sql_update_conversation = "UPDATE conversation_replies SET message = :message WHERE id = :id";
            $stmt_update_conversation = $conn_pdo->prepare($sql_update_conversation);
            $stmt_update_conversation->execute([
                ':message' => $updated_message,
                ':id' => $conversation['id']
            ]);

            $sql_order = "SELECT o.id, o.serial, o.user_id, u.name AS user_name
                          FROM orders o
                          JOIN users u ON o.user_id = u.id
                          WHERE o.id = :order_id";
            $stmt_order = $conn_pdo->prepare($sql_order);
            $stmt_order->execute([':order_id' => $order_id]);
            $order = $stmt_order->fetch(PDO::FETCH_ASSOC);

            if ($order) {
                $order_number = !empty($order['serial']) ? $order['serial'] : $order['id'];
                $rejectNotifyStaff = api_push_notification(
                    'تم رفض الطلب #' . $order_number,
                    'Order #' . $order_number . ' rejected',
                    'تم رفض الطلب بسبب: ' . $reject_reason,
                    'Order rejected. Reason: ' . $reject_reason,
                    ['conversation_id' => $conversation_id, 'reject_reason' => $reject_reason]
                );
                $rejectNotifyClient = api_push_notification(
                    'تم رفض الطلب #' . $order_number,
                    'Order #' . $order_number . ' rejected',
                    'تم رفض طلبك. السبب: ' . $reject_reason,
                    'Your order was rejected. Reason: ' . $reject_reason,
                    ['conversation_id' => $conversation_id, 'reject_reason' => $reject_reason]
                );

                $user_id = $order['user_id'];
                $device_ids = [];
                $res = mysqli_query($conn, "SELECT mobile_token FROM users WHERE id = " . intval($user_id));
                while ($row = mysqli_fetch_assoc($res)) {
                    $t = trim($row['mobile_token'] ?? '');
                    if ($t) $device_ids[] = $t;
                }

                foreach ($device_ids as $device_id) {
                    sendMobileNotification($rejectNotifyStaff, $device_id, 'conversation_id', $conversation_id);
                }

                $client_id_order = $conn_pdo->prepare("SELECT client_id FROM orders WHERE id = :oid");
                $client_id_order->execute([':oid' => $order_id]);
                $order_client_row = $client_id_order->fetch(PDO::FETCH_ASSOC);
                if ($order_client_row) {
                    $client_tok_stmt = $conn_pdo->prepare("SELECT mobile_token FROM users WHERE id = :cid AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'");
                    $client_tok_stmt->execute([':cid' => $order_client_row['client_id']]);
                    $client_tok_row = $client_tok_stmt->fetch(PDO::FETCH_ASSOC);
                    if ($client_tok_row && !empty(trim($client_tok_row['mobile_token'] ?? ''))) {
                        sendMobileNotification($rejectNotifyClient, trim($client_tok_row['mobile_token']), 'conversation_id', $conversation_id);
                    }
                }
            }
        }
    } else {
        // For other status updates, just fetch the order to get user_id and category_id for response
        $sql_order = "SELECT o.id, o.serial, o.client_id, o.user_id, o.category_id, o.status_id, s.name as status_name, s.color as status_color, u.name AS client_name 
                     FROM orders o JOIN statuses s ON o.status_id = s.id 
                     JOIN users u ON o.client_id = u.id WHERE o.id = :order_id";
        $stmt_order = $conn_pdo->prepare($sql_order);
        $stmt_order->execute([':order_id' => $order_id]);
        $order = $stmt_order->fetch(PDO::FETCH_ASSOC);

        // send notification about the status update to client, to assigned user (admin/employee), and to user(s) related to the order category
        if ($order) {
            $order_number = !empty($order['serial']) ? $order['serial'] : $order['id'];
            $status_labels = api_order_status_labels((int)($order['status_id'] ?? 0), (string)($order['status_name'] ?? ''));
            $notificationMessage = api_push_notification(
                'تحديث حالة الطلب #' . $order_number,
                'Order #' . $order_number . ' status updated',
                'تم تحديث حالة طلبك إلى ' . $status_labels['ar'],
                'Your order status was updated to ' . $status_labels['en'],
                ['order_id' => $order['id']]
            );
            $staffNotificationMessage = api_push_notification(
                'تحديث حالة الطلب #' . $order_number,
                'Order #' . $order_number . ' status updated',
                'تم تحديث حالة الطلب #' . $order_number . ' إلى ' . $status_labels['ar'],
                'Order #' . $order_number . ' status was updated to ' . $status_labels['en'],
                ['order_id' => $order['id']]
            );
            $stmtClientDeviceId = $conn_pdo->prepare("SELECT mobile_token FROM users WHERE id = :client_id AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'");
            $stmtClientDeviceId->execute([':client_id' => $order['client_id']]);
            $clientDeviceId = $stmtClientDeviceId->fetch(PDO::FETCH_ASSOC);
            $device_id = $clientDeviceId ? trim($clientDeviceId['mobile_token'] ?? '') : null;
            if ($device_id) {
                sendMobileNotification($notificationMessage, $device_id, 'order_id', $order['id']);
            }
            if (!empty($order['user_id']) && (int)$order['user_id'] !== (int)$order['client_id']) {
                $stmtUserDeviceId = $conn_pdo->prepare("SELECT mobile_token FROM users WHERE id = :user_id AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'");
                $stmtUserDeviceId->execute([':user_id' => $order['user_id']]);
                $userDeviceRow = $stmtUserDeviceId->fetch(PDO::FETCH_ASSOC);
                if ($userDeviceRow && !empty(trim($userDeviceRow['mobile_token'] ?? ''))) {
                    $staffNotify = $staffNotificationMessage;
                    sendMobileNotification($staffNotify, trim($userDeviceRow['mobile_token']), 'order_id', $order['id']);
                }
            }
            // Notify user(s) related to the order category (job_id = order category_id), excluding assigned user to avoid duplicate
            $order_category_id_else = isset($order['category_id']) && $order['category_id'] !== null && $order['category_id'] !== '' ? (int)$order['category_id'] : 0;
            if (!$order_category_id_else) {
                $od_cat_else = $conn_pdo->prepare("SELECT c.parent_id AS category_id FROM orders o JOIN order_details od ON od.order_id = o.id JOIN products p ON od.product_id = p.id JOIN categories c ON p.category_id = c.id WHERE o.id = :oid AND od.product_id IS NOT NULL LIMIT 1");
                $od_cat_else->execute([':oid' => $order_id]);
                $od_cat_row_else = $od_cat_else->fetch(PDO::FETCH_ASSOC);
                $order_category_id_else = ($od_cat_row_else && isset($od_cat_row_else['category_id']) && $od_cat_row_else['category_id'] !== null) ? (int)$od_cat_row_else['category_id'] : 0;
            }
            if ($order_category_id_else > 0) {
                $cat_users_else = $conn_pdo->prepare("SELECT id, mobile_token FROM users WHERE job_id = :cid AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'");
                $cat_users_else->bindValue(':cid', $order_category_id_else, PDO::PARAM_INT);
                $cat_users_else->execute();
                $exclude_uid_else = !empty($order['user_id']) ? (int)$order['user_id'] : -1;
                while ($cu_else = $cat_users_else->fetch(PDO::FETCH_ASSOC)) {
                    if ($exclude_uid_else > 0 && (int)$cu_else['id'] === $exclude_uid_else) {
                        continue;
                    }
                    $t_else = trim($cu_else['mobile_token'] ?? '');
                    if ($t_else) {
                        $staffNotifyCat = $staffNotificationMessage;
                        sendMobileNotification($staffNotifyCat, $t_else, 'order_id', $order['id']);
                    }
                }
            }
        }
    }

    if (in_array($new_status, [9, 10], true) && !empty($potential_driver_ids)) {
        if (!$order) {
            $driver_order_stmt = $conn_pdo->prepare("SELECT id, serial FROM orders WHERE id = :order_id");
            $driver_order_stmt->execute([':order_id' => $order_id]);
            $order = $driver_order_stmt->fetch(PDO::FETCH_ASSOC);
        }

        if ($order) {
            $order_number = !empty($order['serial']) ? $order['serial'] : $order['id'];
            $driver_notification = api_push_notification(
                'طلب توصيل جديد',
                'New delivery order',
                'يوجد طلب جديد يحتاج إلى التوصيل برقم #' . $order_number,
                'A new order needs delivery. Order #' . $order_number,
                ['order_id' => $order['id']]
            );

            $driver_notify_placeholders = implode(',', array_fill(0, count($potential_driver_ids), '?'));
            $driver_notify_sql = "SELECT id, mobile_token FROM users WHERE user_type_id = 5 AND id IN ($driver_notify_placeholders) AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'";
            $driver_notify_stmt = $conn_pdo->prepare($driver_notify_sql);
            $driver_notify_stmt->execute($potential_driver_ids);

            while ($driver_row = $driver_notify_stmt->fetch(PDO::FETCH_ASSOC)) {
                $driver_token = trim($driver_row['mobile_token'] ?? '');
                $driver_user_id = (int)($driver_row['id'] ?? 0);
                if ($driver_token !== '' && $driver_user_id > 0) {
                    $driver_notify_payload = $driver_notification;
                    $driver_notify_payload['data']['driver_id'] = (string)$driver_user_id;
                    sendMobileNotification($driver_notify_payload, $driver_token, 'driver_id', $driver_user_id);
                }
            }
        }
    }

    // Website toast is shown by polling order_status_changes_fetch_api (no notification table)

    $conn_pdo->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Order status updated successfully.',
        'conversation_id' => $conversation_id,
        'user_id' => $order['user_id'] ?? null
    ]);
} catch (PDOException $e) {
    $conn_pdo->rollBack();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
