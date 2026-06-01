<?php
header('Content-Type: application/json');
include "../includes/functions.php"; // assumes $conn and insert_query() are available
include('../includes/libs/phpqrcode/qrlib.php');

// Enable mysqli exceptions so we can catch errors in try/catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

global $conn_pdo;

/**
 * Farm reservations (category 3): period 1 = morning, 2 = evening, 3 = full day.
 * Same logic as backend/api/orders_insert_api.php
 */
function farm_booking_allowed_for_period_client(array $reservedPeriods, int $wantPeriod): bool
{
    $r = array_values(array_unique(array_map('intval', $reservedPeriods)));
    if (in_array(3, $r, true)) {
        return false;
    }
    if (in_array(1, $r, true) && in_array(2, $r, true)) {
        return false;
    }
    if ($wantPeriod === 3) {
        return empty($r);
    }
    if ($wantPeriod === 1) {
        if (in_array(1, $r, true)) {
            return false;
        }
        return empty($r) || (count($r) === 1 && in_array(2, $r, true));
    }
    if ($wantPeriod === 2) {
        if (in_array(2, $r, true)) {
            return false;
        }
        return empty($r) || (count($r) === 1 && in_array(1, $r, true));
    }
    return false;
}

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
        exit;
    }

    $client_id   = isset($_POST['client_id']) ? intval($_POST['client_id']) : 0;
    $category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;
    $phone       = trim($_POST['phone'] ?? '');
    $address     = trim($_POST['address'] ?? '');
    $order_date  = $_POST['order_date'] ?? date('Y-m-d');
    $total       = isset($_POST['total']) ? floatval($_POST['total']) : 0;
    $order_details = isset($_POST['order_details']) ? json_decode($_POST['order_details'], true) : [];
    $latitude    = isset($_POST['latitude']) && $_POST['latitude'] !== '' ? floatval($_POST['latitude']) : null;
    $longitude   = isset($_POST['longitude']) && $_POST['longitude'] !== '' ? floatval($_POST['longitude']) : null;
    $period      = isset($_POST['period']) && $_POST['period'] !== '' ? intval($_POST['period']) : null;
    $period_date = isset($_POST['period_date']) && $_POST['period_date'] !== '' ? $_POST['period_date'] : null;

    $is_farm_category = ((int)$category_id === 3);
    if ($is_farm_category) {
        $address   = '';
        $latitude  = null;
        $longitude = null;
    }

    // Validate required fields (farm orders: no address/location)
    if (!$client_id || !$category_id || !$phone || !$order_date || empty($order_details)) {
        echo json_encode(['status' => 'error', 'message' => 'يرجى تعبئة جميع الحقول المطلوبة.']);
        exit;
    }
    if (!$is_farm_category && trim($address) === '') {
        echo json_encode(['status' => 'error', 'message' => 'يرجى تعبئة جميع الحقول المطلوبة.']);
        exit;
    }

    // Verify client exists and is a client (user_type_id = 3)
    $client_check = "SELECT id, user_type_id FROM users WHERE id = $client_id AND user_type_id = 3 LIMIT 1";
    $client_result = mysqli_query($conn, $client_check);
    if (!$client_result || mysqli_num_rows($client_result) == 0) {
        echo json_encode(['status' => 'error', 'message' => 'لا يمكن إنشاء الطلب. يرجى تسجيل الدخول.']);
        exit;
    }

    // Check if conversation exists, create if not
    $conv_sql = "SELECT id, is_favorite FROM conversations WHERE client_id = $client_id AND category_id = $category_id LIMIT 1";
    $conv_result = mysqli_query($conn, $conv_sql);

    if ($conv_result && mysqli_num_rows($conv_result) > 0) {
        $conv_row = mysqli_fetch_assoc($conv_result);
        $conversation_id = $conv_row['id'];
        $is_fav = $conv_row['is_favorite'] ?? 0;
    } else {
        // Create new conversation
        $conv_insert = "INSERT INTO conversations (client_id, user_id, replied, category_id) VALUES ($client_id, 0, 0, $category_id)";
        if (mysqli_query($conn, $conv_insert)) {
            $conversation_id = mysqli_insert_id($conn);
            $is_fav = 0;
        } else {
            echo json_encode(['status' => 'error', 'message' => 'تعذر بدء المحادثة. يرجى المحاولة مرة أخرى.']);
            exit;
        }
    }

    // Prepare order data as JSON (similar to manual order structure)
    $orderData = [
        'client_id' => $client_id,
        'category_id' => $category_id,
        'phone' => $phone,
        'address' => $address,
        'order_date' => $order_date,
        'total' => number_format($total, 2, '.', ''),
        'products' => []
    ];
    if ($latitude !== null) {
        $orderData['latitude'] = $latitude;
    }
    if ($longitude !== null) {
        $orderData['longitude'] = $longitude;
    }
    if ($period !== null) {
        $orderData['period'] = $period;
    }
    if ($period_date !== null) {
        $orderData['period_date'] = $period_date;
    }

    // Process order details and attachments
    $target_dir = "../uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    foreach ($order_details as $index => $detail) {
        $lineQty = (isset($detail['quantity']) && $detail['quantity'] !== '') ? max(1, intval($detail['quantity'])) : 1;
        $product = [
            'product_id' => isset($detail['product_id']) && !empty($detail['product_id']) ? intval($detail['product_id']) : null,
            'product_name_custom' => isset($detail['product_name_custom']) ? trim($detail['product_name_custom']) : '',
            'price' => isset($detail['price']) ? number_format(floatval($detail['price']), 2, '.', '') : '0.00',
            'note' => isset($detail['note']) ? trim($detail['note']) : '',
            'quantity' => $lineQty
        ];
        if (isset($detail['main_category_id']) && $detail['main_category_id'] !== '') {
            $product['main_category_id'] = intval($detail['main_category_id']);
        }

        if (!empty($product['product_id']) && $product['product_name_custom'] === '') {
            $pn_stmt = $conn_pdo->prepare('SELECT name FROM products WHERE id = :pid LIMIT 1');
            $pn_stmt->execute([':pid' => $product['product_id']]);
            $pn_row = $pn_stmt->fetch(PDO::FETCH_ASSOC);
            if ($pn_row && !empty(trim((string)($pn_row['name'] ?? '')))) {
                $product['product_name_custom'] = trim($pn_row['name']);
            }
        }

        // Handle attachments for this product
        $attachments = [];
        if (isset($_FILES['attachment'])) {
            // Check for multiple attachments format: attachment[index][fileIndex]
            if (isset($_FILES['attachment']['name'][$index]) && is_array($_FILES['attachment']['name'][$index])) {
                foreach ($_FILES['attachment']['name'][$index] as $fileIndex => $fileName) {
                    if (!empty($fileName) && 
                        isset($_FILES['attachment']['tmp_name'][$index][$fileIndex]) &&
                        $_FILES['attachment']['error'][$index][$fileIndex] === UPLOAD_ERR_OK) {
                        
                        $file_extension = pathinfo($fileName, PATHINFO_EXTENSION);
                        $new_file_name = 'client_order_' . uniqid() . '_' . time() . '_' . $fileIndex . '.' . $file_extension;
                        $target_file = $target_dir . $new_file_name;
                        
                        if (move_uploaded_file($_FILES["attachment"]["tmp_name"][$index][$fileIndex], $target_file)) {
                            $attachments[] = $new_file_name;
                        }
                    }
                }
            } 
            // Check for single attachment format: attachment[index] (backward compatibility)
            else if (isset($_FILES['attachment']['name'][$index]) && 
                     !is_array($_FILES['attachment']['name'][$index]) &&
                     isset($_FILES['attachment']['tmp_name'][$index]) &&
                     $_FILES['attachment']['error'][$index] === UPLOAD_ERR_OK) {
                
                $file_extension = pathinfo($_FILES['attachment']['name'][$index], PATHINFO_EXTENSION);
                $new_file_name = 'client_order_' . uniqid() . '_' . time() . '.' . $file_extension;
                $target_file = $target_dir . $new_file_name;
                
                if (move_uploaded_file($_FILES["attachment"]["tmp_name"][$index], $target_file)) {
                    $attachments[] = $new_file_name;
                }
            }
        }
        
        if (!empty($attachments)) {
            $product['attachments'] = $attachments;
        }

        $orderData['products'][] = $product;
    }

    // Farm (category 3): require reservation slot + availability (same rules as orders_insert_api.php)
    if ($is_farm_category) {
        if ($period === null || $period <= 0 || $period_date === null || $period_date === '') {
            echo json_encode(['status' => 'error', 'message' => 'يرجى اختيار الفترة وتاريخ الحجز.']);
            exit;
        }
        $chk_farm = $conn_pdo->prepare(
            "SELECT period FROM orders WHERE category_id = 3 AND period_date = :d AND period IS NOT NULL
             AND status_id NOT IN (5, 7)"
        );
        $chk_farm->execute([':d' => $period_date]);
        $existing_periods = $chk_farm->fetchAll(PDO::FETCH_COLUMN);
        if (!farm_booking_allowed_for_period_client($existing_periods, (int)$period)) {
            echo json_encode(['status' => 'error', 'message' => 'الفترة المختارة غير متاحة في هذا التاريخ.']);
            exit;
        }
    }

    /**
     * Insert order into orders + order_details tables immediately
     * so client orders appear in orders table like user orders.
     * Later, when approved, status/user_id can be updated.
     */
    // Get client name:
    // 1) Prefer explicit client_name from request (e.g. edited in client order modal)
    // 2) Fallback to users.name when client_id is set
    $client_name = '';
    if (!empty($_POST['client_name'])) {
        $client_name = trim($_POST['client_name']);
    } elseif ($client_id > 0) {
        $client_sql = "SELECT name FROM users WHERE id = $client_id";
        $client_res = mysqli_query($conn, $client_sql);
        if ($client_res && mysqli_num_rows($client_res) > 0) {
            $client_row = mysqli_fetch_assoc($client_res);
            if (!empty(trim($client_row['name'] ?? ''))) {
                $client_name = trim($client_row['name']);
            }
        }
    }

    // Generate serial number based on category (same style as manual approval)
    $serial = null;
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

    // When client adds order:
    // - Farm category starts as status_id = 8 (تم الحجز)
    // - Non-farm remains pending status_id = 6
    $status_id = $is_farm_category ? 8 : 6;
    $payment_method_id = 1;  // Default cash until changed
    $reject_reason = '';     // Default empty string to satisfy NOT NULL constraint

    $order_insert = "INSERT INTO orders 
                     (client_id, client_name, user_id, category_id, phone, address, note, order_date, period, period_date, total, status_id, payment_method_id, reject_reason, serial, qr_token, qr_image, latitude, longitude, created_at, updated_at) 
                     VALUES 
                     (:client_id, :client_name, :user_id, :category_id, :phone, :address, :note, :order_date, :period, :period_date, :total, :status_id, :payment_method_id, :reject_reason, :serial, :qr_token, :qr_image, :latitude, :longitude, NOW(), NOW())";

    $stmt_order = $conn_pdo->prepare($order_insert);
    $stmt_order->execute([
        ':client_id' => $client_id,
        ':client_name' => $client_name,
        ':user_id' => $client_id, // initially created by client; can be reassigned on approval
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
        ':reject_reason' => $reject_reason,
        ':serial' => $serial,
        ':qr_token' => $qr_token,
        ':qr_image' => $qr_filename,
        ':latitude' => $latitude,
        ':longitude' => $longitude
    ]);

    $order_id = $conn_pdo->lastInsertId();

    // Insert order details and attachments for this order
    $sql_details = "INSERT INTO order_details (order_id, product_id, product_name_custom, price, quantity, note, attachment, created_at, updated_at) 
                    VALUES (:order_id, :product_id, :product_name_custom, :price, :quantity, :note, :attachment, NOW(), NOW())";
    $stmt_details = $conn_pdo->prepare($sql_details);

    // Prepare statement to check if product exists
    $check_product_stmt = $conn_pdo->prepare("SELECT id FROM products WHERE id = :product_id LIMIT 1");

    $products_for_db = $orderData['products'];
    foreach ($products_for_db as $product_row) {
        $product_id = isset($product_row['product_id']) && !empty($product_row['product_id']) ? intval($product_row['product_id']) : null;
        $product_name_custom = isset($product_row['product_name_custom']) ? trim($product_row['product_name_custom']) : '';
        $price = floatval($product_row['price'] ?? 0);
        $note = isset($product_row['note']) ? trim($product_row['note']) : '';
        $quantity = isset($product_row['quantity']) ? max(1, intval($product_row['quantity'])) : 1;

        // Validate product_id exists in products table if provided
        if ($product_id !== null) {
            $check_product_stmt->execute([':product_id' => $product_id]);
            $product_exists = $check_product_stmt->fetch(PDO::FETCH_ASSOC);
            if (!$product_exists) {
                $product_id = null;
            }
        }

        // Use first attachment (backward compatibility) and insert all into order_detail_attachments
        $attachment = null;
        if (isset($product_row['attachments']) && is_array($product_row['attachments']) && !empty($product_row['attachments'])) {
            $attachment = $product_row['attachments'][0];
        }

        $stmt_details->execute([
            ':order_id' => $order_id,
            ':product_id' => $product_id,
            ':product_name_custom' => $product_name_custom,
            ':price' => $price,
            ':quantity' => $quantity,
            ':note' => $note,
            ':attachment' => $attachment
        ]);

        $order_detail_id = $conn_pdo->lastInsertId();

        if (isset($product_row['attachments']) && is_array($product_row['attachments']) && !empty($product_row['attachments']) && $order_detail_id) {
            $check_table = $conn_pdo->query("SHOW TABLES LIKE 'order_detail_attachments'");
            if ($check_table && $check_table->rowCount() > 0) {
                $sql_attachments = "INSERT INTO order_detail_attachments (order_detail_id, attachment, created_at, updated_at)
                                    VALUES (:order_detail_id, :attachment, NOW(), NOW())";
                $stmt_attachments = $conn_pdo->prepare($sql_attachments);

                foreach ($product_row['attachments'] as $attachment_file) {
                    $stmt_attachments->execute([
                        ':order_detail_id' => $order_detail_id,
                        ':attachment' => $attachment_file
                    ]);
                }
            }
        }
    }

    // Enrich JSON with created order info so approval API can just update status
    $orderData['order_id'] = (string)$order_id;
    $orderData['serial'] = $serial;
    $orderData['qr_token'] = $qr_token;
    $orderData['qr_image'] = $qr_filename;

    // Insert client_order message into conversation_replies
    $message_json = json_encode($orderData);
    $safe_message = mysqli_real_escape_string($conn, $message_json);
    
    $reply_insert = "INSERT INTO conversation_replies 
                     (conversation_id, sender_id, created_by, message_type, message, order_status) 
                     VALUES 
                     ($conversation_id, $client_id, $client_id, 'client_order', '$safe_message', 0)";
    
    if (mysqli_query($conn, $reply_insert)) {
        $reply_id = mysqli_insert_id($conn);
        
        // Mark conversation as not replied
        $update = "UPDATE conversations SET `replied` = 0 WHERE id = $conversation_id";
        mysqli_query($conn, $update);

        // Send notifications to admins and employees
        $category_name = get_col('categories', 'name', 'id', $category_id);
        $message = "لديك طلب جديد من العميل في محادثة " . $category_name;
        $message_en = "You have a new client order in " . $category_name . " conversation";
        
        // Fetch recipients (admins and employees for this category)
        $device_ids = [];
        $user_sql = "SELECT id, mobile_token, user_type_id, job_id FROM users 
                    WHERE ((user_type_id = 2 AND job_id = $category_id) OR (user_type_id = 1))
                    AND mobile_token IS NOT NULL 
                    AND mobile_token != ''
                    AND mobile_token != 'null'
                    AND (is_deleted = 0 OR is_deleted IS NULL)
                    AND (is_blocked = 0 OR is_blocked IS NULL)";
        $user_result = mysqli_query($conn, $user_sql);
        
        if ($user_result) {
            while ($row = mysqli_fetch_assoc($user_result)) {
                $mobile_token = trim($row['mobile_token'] ?? '');
                if (empty($mobile_token) || $mobile_token === 'null') {
                    continue;
                }
                
                if ($row['user_type_id'] == 1) {
                    // Check if admin wants notifications for this category
                    $cat_check_sql = "SELECT notify_admin FROM categories WHERE id = '$category_id' LIMIT 1";
                    $cat_check_res = mysqli_query($conn, $cat_check_sql);
                    if ($cat_check_res) {
                        $cat_row = mysqli_fetch_assoc($cat_check_res);
                        if ($cat_row && $cat_row['notify_admin'] == 1) {
                            $device_ids[] = $mobile_token;
                        }
                    }
                } else {
                    // user_type_id = 2, always send
                    $device_ids[] = $mobile_token;
                }
            }
        }

        // Get client info for notification
        $user_info_sql = "SELECT name, image FROM users WHERE id = $client_id";
        $user_info_res = mysqli_query($conn, $user_info_sql);
        $user_info = mysqli_fetch_assoc($user_info_res);
        $user_name = $user_info['name'] ?? '';
        $user_image = $user_info['image'] ?? '';

        // Send response first
        echo json_encode([
            'status' => 'success', 
            'conversation_id' => $conversation_id,
            'reply_id' => $reply_id
        ]);
        
        // Flush output to send response to client immediately
        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request();
        } else {
            if (ob_get_level() > 0) {
                ob_end_flush();
            }
            flush();
        }

        // Send notifications (non-blocking)
        foreach ($device_ids as $device_id) {
            if ($device_id) {
                $notificationMessage = api_push_notification(
                    'لديك طلب جديد',
                    'You have a new order',
                    $message,
                    $message_en,
                    [
                        'conversation_id' => $conversation_id,
                        'is_fav' => $is_fav ? 'true' : 'false',
                        'name' => $user_name,
                        'image' => $user_image,
                    ]
                );
                sendMobileNotification($notificationMessage, $device_id, 'conversation_id', $conversation_id);
            }
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'تعذر إرسال طلب العميل. يرجى المحاولة مرة أخرى.']);
    }
} catch (mysqli_sql_exception $e) {
    error_log("Client Order Insert حدث خطأ غير متوقع. " . $e->getMessage() . " Code: " . $e->getCode() . "\nTrace: " . $e->getTraceAsString());
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.',
        'code' => $e->getCode()
    ]);
    exit;
} catch (Exception $e) {
    if (isset($conn_pdo) && $conn_pdo instanceof PDO && $conn_pdo->inTransaction()) {
        $conn_pdo->rollBack();
    }
    error_log("Client Order Insert حدث خطأ غير متوقع. " . $e->getMessage() . "\nTrace: " . $e->getTraceAsString());
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.',
        'code' => $e->getCode()
    ]);
    exit;
}
?>
