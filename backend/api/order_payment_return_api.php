<?php
// Return API - User is redirected here after payment
session_start();
include "../includes/functions.php";
global $conn_pdo;

// PayTabs redirects user here with payment status
$tranRef = $_GET['tranRef'] ?? $_POST['tranRef'] ?? $_GET['transaction_id'] ?? $_POST['transaction_id'] ?? null;
$respStatus = $_GET['respStatus'] ?? $_POST['respStatus'] ?? $_GET['status'] ?? $_POST['status'] ?? null;
$respMessage = $_GET['respMessage'] ?? $_POST['respMessage'] ?? $_GET['message'] ?? $_POST['message'] ?? null;

error_log("PayTabs Return - tranRef: $tranRef, respStatus: $respStatus");

if (!$tranRef) {
    // No transaction reference - redirect to chat
    header("Location: ../chat.php");
    exit;
}

// Check if we have pending order payment in session
if (isset($_SESSION['pending_order_payment'])) {
    $order_data = $_SESSION['pending_order_payment'];
    $client_id = $order_data['client_id'] ?? null;
    
    // Determine payment status
    $payment_success = false;
    if ($respStatus === 'A') {
        $payment_success = true;
    } elseif (in_array($respStatus, ['D', 'E', 'H', 'R'])) {
        $payment_success = false;
    }
    
    // If payment successful, create order using orders_insert_api.php logic
    if ($payment_success && $client_id) {
        try {
            $conn_pdo->beginTransaction();

            // Resolve client_name and category_id so order always has them (from client/conversation)
            $order_client_name = '';
            $order_category_id = isset($order_data['category_id']) && (int)$order_data['category_id'] > 0 ? (int)$order_data['category_id'] : null;
            $client_row = $conn_pdo->prepare("SELECT name, job_id FROM users WHERE id = ? LIMIT 1");
            $client_row->execute([$client_id]);
            $client_info = $client_row->fetch(PDO::FETCH_ASSOC);
            if ($client_info) {
                if (!empty(trim($client_info['name'] ?? ''))) {
                    $order_client_name = trim($client_info['name']);
                }
                if ($order_category_id === null && isset($client_info['job_id']) && (int)$client_info['job_id'] > 0) {
                    $order_category_id = (int)$client_info['job_id'];
                }
            }

            // Insert order (include client_name and category_id)
            $payment_method_id = $order_data['payment_method_id'] ?? 1;
            $period = isset($order_data['period']) && $order_data['period'] !== '' ? intval($order_data['period']) : null;
            $period_date = isset($order_data['period_date']) && $order_data['period_date'] !== '' ? $order_data['period_date'] : null;
            $sql = "INSERT INTO orders (client_id, client_name, category_id, user_id, phone, address, note, total, status_id, payment_method_id, order_date, period, period_date, created_at, updated_at)
                    VALUES (:client_id, :client_name, :category_id, :user_id, :phone, :address, :note, :total, 1, :payment_method_id, :order_date, :period, :period_date, NOW(), NOW())";
            $stmt = $conn_pdo->prepare($sql);
            $stmt->execute([
                ':client_id' => $client_id,
                ':client_name' => $order_client_name,
                ':category_id' => $order_category_id,
                ':user_id'   => $order_data['user_id'] ?? $client_id,
                ':phone'     => $order_data['phone'] ?? '',
                ':address'   => $order_data['address'] ?? '',
                ':note'      => $order_data['note'] ?? '',
                ':total'     => $order_data['total'] ?? 0,
                ':payment_method_id' => $payment_method_id,
                ':order_date' => $order_data['order_date'] ?? date('Y-m-d H:i:s'),
                ':period' => $period,
                ':period_date' => $period_date
            ]);
            $order_id = $conn_pdo->lastInsertId();
            
            // Insert order details
            if (!empty($order_data['order_details']) && is_array($order_data['order_details'])) {
                $sql_details = "INSERT INTO order_details (order_id, product_id, price, note, created_at, updated_at)
                                VALUES (:order_id, :product_id, :price, :note, NOW(), NOW())";
                $stmt_details = $conn_pdo->prepare($sql_details);
                
                foreach ($order_data['order_details'] as $detail) {
                    $stmt_details->execute([
                        ':order_id'   => $order_id,
                        ':product_id' => intval($detail['product_id']),
                        ':price'      => floatval($detail['price']),
                        ':note'       => $detail['note'] ?? null
                    ]);
                }
            }
            
            // Assign serial number for cash payments
            if ($payment_method_id == 1) {
                $check_serial = $conn_pdo->prepare("SELECT serial FROM orders WHERE id = :order_id");
                $check_serial->execute([':order_id' => $order_id]);
                $current_order = $check_serial->fetch(PDO::FETCH_ASSOC);
                
                if (empty($current_order['serial'])) {
                    $max_serial_stmt = $conn_pdo->prepare("SELECT COALESCE(MAX(serial), 0) + 1 AS next_serial FROM orders WHERE serial IS NOT NULL");
                    $max_serial_stmt->execute();
                    $max_serial_result = $max_serial_stmt->fetch(PDO::FETCH_ASSOC);
                    $next_serial = $max_serial_result['next_serial'] ?? 1;
                    
                    $update_serial = $conn_pdo->prepare("UPDATE orders SET serial = :serial WHERE id = :order_id");
                    $update_serial->execute([':serial' => $next_serial, ':order_id' => $order_id]);
                }
            }
            
            $conn_pdo->commit();
            
            // Visa/Apple Pay: order is inserted with status_id = 1 (no orders_status_api call) — run same deduction as cash when moving to 1
            if (in_array((int) $payment_method_id, [2, 3], true)) {
                error_log('DEBUG payment success deduction check: order_id=' . $order_id . ', payment_method_id=' . (int)$payment_method_id);
                $ded_check = $conn_pdo->prepare('SELECT 1 FROM product_quantity_deductions WHERE order_id = :order_id LIMIT 1');
                $ded_check->execute([':order_id' => $order_id]);
                if (!$ded_check->fetch()) {
                    $deduction_result = deductProductQuantities($order_id);
                    if ($deduction_result['success']) {
                        error_log('Product quantities deducted for online payment order #' . $order_id . ': ' . $deduction_result['message']);
                    } else {
                        error_log('Warning: Failed to deduct product quantities for order #' . $order_id . ': ' . ($deduction_result['message'] ?? ''));
                    }
                } else {
                    error_log('DEBUG payment success deduction skipped (already deducted): order_id=' . $order_id);
                }
            }
            
            // Add points after successful payment (only for approved and paid orders)
            // Status 1 = approved, payment_method_id exists = paid
            if ($payment_method_id && $order_data['total'] > 0) {
                $points_result = addPointsAfterPayment($client_id, $order_data['total'], $order_id);
                if ($points_result['success']) {
                    error_log("Points added after payment: " . $points_result['message']);
                }
            }
            
            // Update conversation reply status
            if (isset($order_data['reply_id']) && $order_data['reply_id']) {
                $update_reply = $conn_pdo->prepare("UPDATE conversation_replies SET order_status = 1 WHERE id = :reply_id");
                $update_reply->execute([':reply_id' => $order_data['reply_id']]);
            }
            
            // Clear session
            unset($_SESSION['pending_order_payment']);
            
            error_log("Return: Created order $order_id after payment success for transaction $tranRef");
            
            // Mobile notifications: client + admin/user (chat-related action)
            $order_number = $order_id;
            $client_token_stmt = $conn_pdo->prepare("SELECT mobile_token FROM users WHERE id = :client_id AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'");
            $client_token_stmt->execute([':client_id' => $client_id]);
            $client_row = $client_token_stmt->fetch(PDO::FETCH_ASSOC);
            if ($client_row && !empty(trim($client_row['mobile_token'] ?? ''))) {
                $clientNotify = api_push_notification(
                    'تم الدفع بنجاح',
                    'Payment successful',
                    'تم دفع الطلب بنجاح. رقم الطلب: ' . $order_number,
                    'Order payment was successful. Order number: ' . $order_number,
                    ['order_id' => (int)$order_id]
                );
                sendMobileNotification($clientNotify, trim($client_row['mobile_token']), 'order_id', $order_id);
            }
            $category_id_notify = isset($order_category_id) && (int)$order_category_id > 0 ? (int)$order_category_id : null;
            if ($category_id_notify) {
                $admin_user_sql = "SELECT u.mobile_token FROM users u
                    WHERE (u.user_type_id = 1 OR (u.user_type_id = 2 AND u.job_id = :cat_id))
                    AND u.mobile_token IS NOT NULL AND u.mobile_token != '' AND u.mobile_token != 'null'
                    AND (u.is_deleted = 0 OR u.is_deleted IS NULL) AND (u.is_blocked = 0 OR u.is_blocked IS NULL)";
                $admin_user_stmt = $conn_pdo->prepare($admin_user_sql);
                $admin_user_stmt->execute([':cat_id' => $category_id_notify]);
                while ($staff = $admin_user_stmt->fetch(PDO::FETCH_ASSOC)) {
                    $tok = trim($staff['mobile_token'] ?? '');
                    if ($tok) {
                        $staffNotify = api_push_notification(
                            'تم دفع طلب',
                            'Order paid',
                            'تم دفع الطلب من العميل. رقم الطلب: ' . $order_number,
                            'The client paid for the order. Order number: ' . $order_number,
                            ['order_id' => (int)$order_id]
                        );
                        sendMobileNotification($staffNotify, $tok, 'order_id', $order_id);
                    }
                }
            }
            
            // Redirect to chat page with success message
            header("Location: ../chat.php?payment=success&order_id=$order_id");
            exit;
        } catch (PDOException $e) {
            $conn_pdo->rollBack();
            error_log("Return Create Order حدث خطأ غير متوقع. " . $e->getMessage());
            header("Location: ../chat.php?payment=error");
            exit;
        }
    } else {
        // تعذر إتمام الدفع.
        unset($_SESSION['pending_order_payment']);
        header("Location: ../chat.php?payment=failed");
        exit;
    }
}

// Fallback redirect
header("Location: ../chat.php");
exit;
?>

