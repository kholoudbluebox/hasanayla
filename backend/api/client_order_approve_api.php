<?php
header('Content-Type: application/json');
include "../includes/functions.php";
include('../includes/libs/phpqrcode/qrlib.php'); 

global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

$reply_id = isset($_POST['reply_id']) ? intval($_POST['reply_id']) : 0;
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0; // Admin/Employee who approves

if ($reply_id <= 0 || $user_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'بيانات الرد والمستخدم مطلوبة.']);
    exit;
}

try {
    // Get the client_order message
    $get_reply = "SELECT conversation_id, sender_id, message, message_type FROM conversation_replies  WHERE id = $reply_id";
    $reply_result = mysqli_query($conn, $get_reply);
    
    if (!$reply_result || mysqli_num_rows($reply_result) == 0) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'لم يتم العثور على الرسالة.']);
        exit;
    }
    
    $reply_row = mysqli_fetch_assoc($reply_result);
    
    // Verify it's a client_order (check both message_type and content)
    $is_client_order = false;
    if ($reply_row['message_type'] === 'client_order') {
        $is_client_order = true;
    } else {
        // Check by content if message_type is not set correctly
        $message_content = $reply_row['message'] ?? '';
        if ($message_content && $message_content[0] === '{') {
            $test_data = json_decode($message_content, true);
            if ($test_data && is_array($test_data)) {
                // If it has products, total, order_date but no order_id, it's likely a client_order
                if (isset($test_data['products']) && is_array($test_data['products']) && 
                    isset($test_data['total']) && isset($test_data['order_date']) && 
                    !isset($test_data['order_id']) && isset($test_data['client_id'])) {
                    $is_client_order = true;
                }
            }
        }
    }
    
    if (!$is_client_order) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'هذا الطلب لا يخص عميلاً.']);
        exit;
    }
    
    // Parse order data from message JSON
    $orderData = json_decode($reply_row['message'], true);
    if (!$orderData || !is_array($orderData)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'بيانات الطلب غير صالحة.']);
        exit;
    }
    
    $client_id = intval($orderData['client_id'] ?? 0);
    $category_id = intval($orderData['category_id'] ?? 0);
    $phone = $orderData['phone'] ?? '';
    $address = $orderData['address'] ?? '';
    $order_date = $orderData['order_date'] ?? date('Y-m-d');
    $total = floatval($orderData['total'] ?? 0);
    $products = $orderData['products'] ?? [];
    $existing_order_id = isset($orderData['order_id']) ? intval($orderData['order_id']) : 0;
    $latitude = isset($orderData['latitude']) && $orderData['latitude'] !== '' ? floatval($orderData['latitude']) : null;
    $longitude = isset($orderData['longitude']) && $orderData['longitude'] !== '' ? floatval($orderData['longitude']) : null;
    $period = isset($orderData['period']) && $orderData['period'] !== '' ? intval($orderData['period']) : null;
    $period_date = isset($orderData['period_date']) && $orderData['period_date'] !== '' ? $orderData['period_date'] : null;
    
    $is_farm_category = ((int)$category_id === 3);

    if ($client_id <= 0 || $category_id <= 0 || empty($phone) || empty($products)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'بيانات الطلب غير مكتملة.']);
        exit;
    }
    // Non-farm orders require address; farm bookings store empty address
    if (!$is_farm_category && trim((string)$address) === '') {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'بيانات الطلب غير مكتملة.']);
        exit;
    }
    if ($is_farm_category && ($period === null || $period <= 0 || $period_date === null || $period_date === '')) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'يرجى اختيار الفترة وتاريخ الحجز.']);
        exit;
    }
    
    // Verify user is admin or employee
    $user_check = "SELECT user_type_id, job_id FROM users WHERE id = $user_id";
    $user_result = mysqli_query($conn, $user_check);
    if (!$user_result || mysqli_num_rows($user_result) == 0) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'لم يتم العثور على المستخدم.']);
        exit;
    }
    
    $user_row = mysqli_fetch_assoc($user_result);
    $user_type_id = intval($user_row['user_type_id'] ?? 0);
    
    // Only admin (1) or employee (2) can approve
    if ($user_type_id != 1 && $user_type_id != 2) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'ليس لديك صلاحية للموافقة على الطلبات.']);
        exit;
    }
    
    // If employee, verify they have access to this category
    if ($user_type_id == 2) {
        $employee_job_id = intval($user_row['job_id'] ?? 0);
        if ($employee_job_id != $category_id) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'ليس لديك صلاحية على هذا القسم.']);
            exit;
        }
    }
    
    $conn_pdo->beginTransaction();
    
    // Get client name
    $client_name = '';
    $client_sql = "SELECT name FROM users WHERE id = $client_id";
    $client_result = mysqli_query($conn, $client_sql);
    if ($client_result && mysqli_num_rows($client_result) > 0) {
        $client_row = mysqli_fetch_assoc($client_result);
        $client_name = $client_row['name'] ?? '';
    }

    $order_id = 0;
    $serial = null;
    $qr_token = '';
    $qr_filename = '';

    if ($existing_order_id > 0) {
        // Order was already created when client submitted it – just approve/update it
        $order_id = $existing_order_id;

        // Fetch existing serial/QR so we keep them in sync with JSON
        $order_info_stmt = $conn_pdo->prepare("SELECT serial, qr_token, qr_image FROM orders WHERE id = :order_id LIMIT 1");
        $order_info_stmt->execute([':order_id' => $order_id]);
        $order_info = $order_info_stmt->fetch(PDO::FETCH_ASSOC);

        if ($order_info) {
            $serial = $order_info['serial'] ?? null;
            $qr_token = $order_info['qr_token'] ?? '';
            $qr_filename = $order_info['qr_image'] ?? '';

            // Set status to approved and assign approver as user_id
            $status_id = 1;        // Approved
            $payment_method_id = 1; // Cash
            $upd = $conn_pdo->prepare("
                UPDATE orders
                SET user_id = :user_id,
                    status_id = :status_id,
                    payment_method_id = :payment_method_id,
                    updated_at = NOW()
                WHERE id = :order_id
            ");
            $upd->execute([
                ':user_id' => $user_id,
                ':status_id' => $status_id,
                ':payment_method_id' => $payment_method_id,
                ':order_id' => $order_id
            ]);
        } else {
            // Fallback: if order record not found for some reason, recreate it like legacy flow
            $existing_order_id = 0;
        }
    }

    if ($existing_order_id === 0) {
        // Legacy/backup flow: create order + details now (for old messages that don't have order_id)
        // Generate serial number based on category_id
        if ($category_id > 0) {
            $max_serial_stmt = $conn_pdo->prepare("
                SELECT COALESCE(MAX(serial), 0) + 1 AS next_serial 
                FROM orders 
                WHERE category_id = :category_id 
                  AND serial IS NOT NULL
            ");
            $max_serial_stmt->execute([':category_id' => $category_id]);
            $max_serial_result = $max_serial_stmt->fetch(PDO::FETCH_ASSOC);
            $serial = $max_serial_result['next_serial'] ?? 1;
        } else {
            $max_serial_stmt = $conn_pdo->prepare("SELECT COALESCE(MAX(serial), 0) + 1 AS next_serial FROM orders WHERE serial IS NOT NULL");
            $max_serial_stmt->execute();
            $max_serial_result = $max_serial_stmt->fetch(PDO::FETCH_ASSOC);
            $serial = $max_serial_result['next_serial'] ?? 1;
        }
        
        // Generate QR token and image
        $qr_token = bin2hex(random_bytes(16));
        $qr_filename = 'qr_' . time() . '_' . uniqid() . '.png';
        $qr_path = '../uploads/' . $qr_filename;
        
        if (!file_exists('../uploads/')) {
            mkdir('../uploads/', 0777, true);
        }
        
        QRcode::png($qr_token, $qr_path, QR_ECLEVEL_L, 10, 2);
        
        // Insert order now with approved status
        $status_id = 1;       // Approved
        $payment_method_id = 1; // Cash on delivery
        $order_insert = "INSERT INTO orders 
                         (client_id, client_name, user_id, category_id, phone, address, note, order_date, period, period_date, total, status_id, payment_method_id, serial, qr_token, qr_image, latitude, longitude, created_at, updated_at) 
                         VALUES 
                         (:client_id, :client_name, :user_id, :category_id, :phone, :address, :note, :order_date, :period, :period_date, :total, :status_id, :payment_method_id, :serial, :qr_token, :qr_image, :latitude, :longitude, NOW(), NOW())";
        
        $stmt_order = $conn_pdo->prepare($order_insert);
        $stmt_order->execute([
            ':client_id' => $client_id,
            ':client_name' => $client_name,
            ':user_id' => $user_id,
            ':category_id' => $category_id,
            ':phone' => $phone,
            ':address' => $address,
            ':note' => '',
            ':order_date' => $order_date,
            ':period' => $period,
            ':period_date' => $period_date,
            ':total' => $total,
            ':status_id' => $status_id,
            ':payment_method_id' => $payment_method_id,
            ':serial' => $serial,
            ':qr_token' => $qr_token,
            ':qr_image' => $qr_filename,
            ':latitude' => $latitude,
            ':longitude' => $longitude
        ]);
        
        $order_id = $conn_pdo->lastInsertId();
        
        // Insert order details
        $sql_details = "INSERT INTO order_details (order_id, product_id, product_name_custom, price, note, attachment, created_at, updated_at) 
                         VALUES (:order_id, :product_id, :product_name_custom, :price, :note, :attachment, NOW(), NOW())";
        $stmt_details = $conn_pdo->prepare($sql_details);
        
        // Prepare statement to check if product exists
        $check_product_stmt = $conn_pdo->prepare("SELECT id FROM products WHERE id = :product_id LIMIT 1");
        
        $valid_products_count = 0;
        foreach ($products as $product) {
            $product_id = isset($product['product_id']) && !empty($product['product_id']) ? intval($product['product_id']) : null;
            $product_name_custom = isset($product['product_name_custom']) ? trim($product['product_name_custom']) : '';
            $price = floatval($product['price'] ?? 0);
            $note = isset($product['note']) ? trim($product['note']) : '';

            // Validate product_id exists in products table if provided
            if ($product_id !== null) {
                $check_product_stmt->execute([':product_id' => $product_id]);
                $product_exists = $check_product_stmt->fetch(PDO::FETCH_ASSOC);
                if (!$product_exists) {
                    $product_id = null;
                } elseif ($product_name_custom === '') {
                    $pn_stmt = $conn_pdo->prepare('SELECT name FROM products WHERE id = :pid LIMIT 1');
                    $pn_stmt->execute([':pid' => $product_id]);
                    $pn_row = $pn_stmt->fetch(PDO::FETCH_ASSOC);
                    if ($pn_row && !empty($pn_row['name'])) {
                        $product_name_custom = trim($pn_row['name']);
                    }
                }
            }
            
            // Get first attachment if exists
            $attachment = null;
            if (isset($product['attachments']) && is_array($product['attachments']) && !empty($product['attachments'])) {
                $attachment = $product['attachments'][0];
            }
            
            $stmt_details->execute([
                ':order_id' => $order_id,
                ':product_id' => $product_id,
                ':product_name_custom' => $product_name_custom,
                ':price' => $price,
                ':note' => $note,
                ':attachment' => $attachment
            ]);
            
            $order_detail_id = $conn_pdo->lastInsertId();
            
            // Insert multiple attachments into order_detail_attachments if table exists
            if (isset($product['attachments']) && is_array($product['attachments']) && !empty($product['attachments']) && $order_detail_id) {
                $check_table = $conn_pdo->query("SHOW TABLES LIKE 'order_detail_attachments'");
                if ($check_table->rowCount() > 0) {
                    $sql_attachments = "INSERT INTO order_detail_attachments (order_detail_id, attachment, created_at, updated_at)
                                        VALUES (:order_detail_id, :attachment, NOW(), NOW())";
                    $stmt_attachments = $conn_pdo->prepare($sql_attachments);
                    
                    foreach ($product['attachments'] as $attachment_file) {
                        $stmt_attachments->execute([
                            ':order_detail_id' => $order_detail_id,
                            ':attachment' => $attachment_file
                        ]);
                    }
                }
            }
            
            $valid_products_count++;
        }
        
        if ($valid_products_count == 0) {
            $conn_pdo->rollBack();
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'الطلب لا يحتوي على منتجات صالحة.']);
            exit;
        }
    }
    
    // Update conversation_replies: change message_type to 'order', ensure order info, set order_status to 1 (approved)
    $orderData['order_id'] = (string)$order_id;
    $orderData['serial'] = $serial;
    $orderData['qr_token'] = $qr_token;
    $orderData['qr_image'] = $qr_filename;

    if ($order_id > 0 && !empty($orderData['products']) && is_array($orderData['products'])) {
        $det_stmt = $conn_pdo->prepare("
            SELECT od.product_id, od.product_name_custom, p.name AS product_table_name
            FROM order_details od
            LEFT JOIN products p ON p.id = od.product_id
            WHERE od.order_id = :order_id
            ORDER BY od.id ASC
        ");
        $det_stmt->execute([':order_id' => $order_id]);
        $detail_rows = $det_stmt->fetchAll(PDO::FETCH_ASSOC);
        $idx = 0;
        foreach ($orderData['products'] as &$prod) {
            if (!is_array($prod)) {
                $idx++;
                continue;
            }
            if (isset($detail_rows[$idx])) {
                $row = $detail_rows[$idx];
                $resolved = isset($row['product_name_custom']) ? trim((string)$row['product_name_custom']) : '';
                if ($resolved === '' && !empty($row['product_table_name'])) {
                    $resolved = trim((string)$row['product_table_name']);
                }
                if ($resolved !== '') {
                    $prod['product_name_custom'] = $resolved;
                }
            }
            $idx++;
        }
        unset($prod);
    }

    $updated_message = json_encode($orderData);
    $safe_message = mysqli_real_escape_string($conn, $updated_message);
    $new_message_type = ($reply_row['message_type'] === 'client_order') ? 'client_order' : 'order';
    $safe_message_type = mysqli_real_escape_string($conn, $new_message_type);
    
    $update_reply = "UPDATE conversation_replies 
                     SET message_type = '$safe_message_type', 
                         message = '$safe_message', 
                         order_status = 1 
                     WHERE id = $reply_id";
    
    if (!mysqli_query($conn, $update_reply)) {
        $conn_pdo->rollBack();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'تعذر تحديث الرسالة. يرجى المحاولة مرة أخرى.']);
        exit;
    }
    
    $conn_pdo->commit();
    
    // Add points to customer after approval (order is paid by cash)
    $points_result = addPointsAfterPayment($client_id, $total, $order_id);
    if ($points_result['success'] && ($points_result['points_added'] ?? 0) > 0) {
        error_log("Client order approve: Points added for user $client_id, order $order_id: " . ($points_result['points_added'] ?? 0) . " points, new balance: " . ($points_result['new_balance'] ?? 0));
    }
    
    // Get conversation_id for notification
    $conversation_id = intval($reply_row['conversation_id'] ?? 0);
    $is_fav = 0;
    if ($conversation_id > 0) {
        $conv_check = "SELECT is_favorite FROM conversations WHERE id = $conversation_id";
        $conv_result = mysqli_query($conn, $conv_check);
        if ($conv_result && mysqli_num_rows($conv_result) > 0) {
            $conv_row = mysqli_fetch_assoc($conv_result);
            $is_fav = intval($conv_row['is_favorite'] ?? 0);
        }
    }
    
    // Send notification to client
    $device_ids = [];
    $client_sql = "SELECT mobile_token FROM users WHERE id = $client_id AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'";
    $client_result = mysqli_query($conn, $client_sql);
    if ($client_result) {
        while ($row = mysqli_fetch_assoc($client_result)) {
            $mobile_token = trim($row['mobile_token'] ?? '');
            if (!empty($mobile_token)) {
                $device_ids[] = $mobile_token;
            }
        }
    }
    
    // Get approver info
    $approver_sql = "SELECT name, image FROM users WHERE id = $user_id";
    $approver_result = mysqli_query($conn, $approver_sql);
    $approver_info = mysqli_fetch_assoc($approver_result);
    $approver_name = $approver_info['name'] ?? '';
    $approver_image = $approver_info['image'] ?? '';
    
    // Send response first
    echo json_encode([
        'status' => 'success',
        'order_id' => $order_id,
        'serial' => $serial,
        'conversation_id' => $conversation_id,
        'reply_id' => $reply_id
    ]);
    
    // Flush output
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } else {
        if (ob_get_level() > 0) {
            ob_end_flush();
        }
        flush();
    }
    
    // Send notifications to client (non-blocking)
    foreach ($device_ids as $device_id) {
        if ($device_id) {
            $notificationMessage = api_push_notification(
                'تمت الموافقة على الطلب',
                'Order approved',
                'تمت الموافقة على طلبك من قبل ' . $approver_name,
                'Your order was approved by ' . $approver_name,
                [
                    'conversation_id' => $conversation_id,
                    'is_fav' => $is_fav ? 'true' : 'false',
                    'name' => $approver_name,
                    'image' => $approver_image,
                ]
            );
            sendMobileNotification($notificationMessage, $device_id, 'conversation_id', $conversation_id);
        }
    }

    // Notify the user (conversations.user_id) assigned to this conversation
    if ($conversation_id > 0) {
        $conv_user_id = get_col('conversations', 'user_id', 'id', $conversation_id);
        if ($conv_user_id) {
            $user_token_sql = "SELECT mobile_token FROM users WHERE id = " . intval($conv_user_id) . " AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'";
            $user_token_res = mysqli_query($conn, $user_token_sql);
            if ($user_token_res && $user_row = mysqli_fetch_assoc($user_token_res)) {
                $user_token = trim($user_row['mobile_token'] ?? '');
                if ($user_token) {
                    $userNotification = api_push_notification(
                        'تمت الموافقة على الطلب',
                        'Order approved',
                        'تمت الموافقة على طلب العميل من قبل ' . $approver_name,
                        'The client order was approved by ' . $approver_name,
                        [
                            'conversation_id' => $conversation_id,
                            'is_fav' => $is_fav ? 'true' : 'false',
                            'name' => $approver_name,
                            'image' => $approver_image,
                        ]
                    );
                    sendMobileNotification($userNotification, $user_token, 'conversation_id', $conversation_id);
                }
            }
        }
        // Notify all admins (user_type_id = 1) about the approved order
        $admin_tokens_sql = "SELECT mobile_token FROM users WHERE user_type_id = 1 AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null' AND (is_deleted = 0 OR is_deleted IS NULL) AND (is_blocked = 0 OR is_blocked IS NULL)";
        $admin_tokens_res = mysqli_query($conn, $admin_tokens_sql);
        if ($admin_tokens_res) {
            $admin_notify = api_push_notification(
                'تمت الموافقة على الطلب',
                'Order approved',
                'تمت الموافقة على طلب العميل من قبل ' . $approver_name,
                'The client order was approved by ' . $approver_name,
                [
                    'conversation_id' => $conversation_id,
                    'is_fav' => $is_fav ? 'true' : 'false',
                    'name' => $approver_name,
                    'image' => $approver_image,
                ]
            );
            while ($admin_row = mysqli_fetch_assoc($admin_tokens_res)) {
                $admin_token = trim($admin_row['mobile_token'] ?? '');
                if ($admin_token) {
                    sendMobileNotification($admin_notify, $admin_token, 'conversation_id', $conversation_id);
                }
            }
        }
    }
    
} catch (PDOException $e) {
    if ($conn_pdo->inTransaction()) {
        $conn_pdo->rollBack();
    }
    error_log("Client Order Approve PDO حدث خطأ غير متوقع. " . $e->getMessage() . "\nTrace: " . $e->getTraceAsString());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
    exit;
} catch (Exception $e) {
    if (isset($conn_pdo) && $conn_pdo->inTransaction()) {
        $conn_pdo->rollBack();
    }
    error_log("Client Order Approve حدث خطأ غير متوقع. " . $e->getMessage() . "\nTrace: " . $e->getTraceAsString());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ في الخادم. يرجى المحاولة لاحقاً. يرجى المحاولة لاحقاً.']);
    exit;
}
?>
