<?php
header('Content-Type: application/json');
include "../includes/functions.php";
include('../includes/libs/phpqrcode/qrlib.php'); 

global $conn_pdo;

/**
 * Farm reservations (category 3): period 1 = morning, 2 = evening, 3 = full day.
 * Same rules as orders_insert_api.php.
 */
function farm_booking_allowed_for_period_direct(array $reservedPeriods, int $wantPeriod): bool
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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

$user_id   = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0; // who created the order (admin or employee)
$category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0; // For filtering products
$order_category_id = isset($_POST['order_category_id']) && !empty($_POST['order_category_id']) ? intval($_POST['order_category_id']) : null; // Category ID to store in orders table
$client_name = $_POST['client_name'] ?? '';
$phone     = $_POST['phone'] ?? '';
$address   = $_POST['address'] ?? '';
$note      = $_POST['note'] ?? '';
$order_date = $_POST['order_date'] ?? date('Y-m-d H:i:s');
$total     = isset($_POST['total']) ? floatval($_POST['total']) : 0;
$order_details = isset($_POST['order_details']) ? json_decode($_POST['order_details'], true) : [];
$latitude  = isset($_POST['latitude']) && $_POST['latitude'] !== '' ? floatval($_POST['latitude']) : null;
$longitude = isset($_POST['longitude']) && $_POST['longitude'] !== '' ? floatval($_POST['longitude']) : null;
$period = isset($_POST['period']) && $_POST['period'] !== '' ? intval($_POST['period']) : null;
$period_date = isset($_POST['period_date']) && $_POST['period_date'] !== '' ? $_POST['period_date'] : null;

// Normalize to datetime when frontend sends date-only.
if (is_string($order_date) && preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($order_date))) {
    $order_date = trim($order_date) . ' ' . date('H:i:s');
}
// If time is explicitly midnight (00:00[:00]), replace with current time to keep actual creation time.
if (is_string($order_date) && preg_match('/^\d{4}-\d{2}-\d{2}\s+00:00(?::00)?$/', trim($order_date))) {
    $order_date = substr(trim($order_date), 0, 10) . ' ' . date('H:i:s');
}

$farm_cat_candidate = ($order_category_id !== null && (int)$order_category_id > 0) ? (int)$order_category_id : (int)$category_id;
$farm_category_request = category_is_farm_related($conn_pdo, $farm_cat_candidate);
if ($user_id <= 0 || empty(trim((string)$client_name)) || empty(trim((string)$phone)) || (!$farm_category_request && trim((string)$address) === '')) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'اسم العميل والهاتف والعنوان مطلوبة.', 'error_key' => 'order_fields_required']);
    exit;
}

try {
    $conn_pdo->beginTransaction();

    // Check for duplicate order (same client name, phone, total, and created within last 10 seconds)
    // This prevents duplicate orders from double-clicks or rapid API calls
    $check_duplicate = $conn_pdo->prepare("
        SELECT id FROM orders 
        WHERE phone = :phone 
        AND total = :total 
        AND ABS(TIMESTAMPDIFF(SECOND, created_at, NOW())) < 10
        ORDER BY id DESC 
        LIMIT 1
    ");
    $check_duplicate->execute([
        ':phone' => $phone,
        ':total' => $total
    ]);
    $duplicate_order = $check_duplicate->fetch(PDO::FETCH_ASSOC);
    
    if ($duplicate_order) {
        // Duplicate order found, return existing order_id instead of creating new one
        $conn_pdo->rollBack();
        $order_id = $duplicate_order['id'];
        error_log("Duplicate order detected, returning existing order_id: $order_id");
        
        // Return the existing order
        $sql = "SELECT o.id AS order_id,
                       o.serial,
                       o.client_id,
                       COALESCE(o.client_name, u.name) AS client_name,
                       o.category_id,
                       o.user_id,
                       us.name AS created_by,
                       o.phone,
                       o.address,
                       o.note,
                       o.total,
                       o.order_date as order_date,
                       o.qr_token,
                       o.qr_image,
                       o.latitude,
                       o.longitude,
                       s.name AS status_name,
                       s.color AS status_color,
                       o.reject_reason,
                       o.created_at,
                       o.updated_at
                FROM orders o
                LEFT JOIN users u ON o.client_id = u.id
                LEFT JOIN users us ON o.user_id = us.id
                JOIN statuses s ON o.status_id = s.id
                WHERE o.id = :order_id";
        $stmt = $conn_pdo->prepare($sql);
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt->execute();
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Fetch details for the order
        if (!empty($orders)) {
            $order_ids = array_column($orders, 'order_id');
            $placeholders = implode(',', array_fill(0, count($order_ids), '?'));
            $details_sql = "SELECT od.id, od.order_id, od.product_id, od.product_name_custom, p.name AS product_name, od.price, p.main_image ,od.note, od.attachment
                            FROM order_details od
                            LEFT JOIN products p ON od.product_id = p.id
                            WHERE od.order_id IN ($placeholders)";
            $details_stmt = $conn_pdo->prepare($details_sql);
            $details_stmt->execute($order_ids);
            $all_details = $details_stmt->fetchAll(PDO::FETCH_ASSOC);
            $details_by_order = [];
            foreach ($all_details as $detail) {
                if ($detail['product_id']) {
                    $stmt_img = $conn_pdo->prepare("SELECT image FROM product_images WHERE product_id=:pid");
                    $stmt_img->execute([':pid' => $detail['product_id']]);
                    $additional_images = $stmt_img->fetchAll(PDO::FETCH_COLUMN);
                    $detail['additional_images'] = $additional_images;
                } else {
                    $detail['additional_images'] = [];
                }
                
                // Fetch multiple attachments from order_detail_attachments table
                $detail_id = $detail['id'] ?? null;
                if ($detail_id) {
                    // Check if table exists
                    $check_table = $conn_pdo->query("SHOW TABLES LIKE 'order_detail_attachments'");
                    if ($check_table->rowCount() > 0) {
                        $stmt_attachments = $conn_pdo->prepare("SELECT attachment FROM order_detail_attachments WHERE order_detail_id = :detail_id ORDER BY id ASC");
                        $stmt_attachments->execute([':detail_id' => $detail_id]);
                        $attachments = $stmt_attachments->fetchAll(PDO::FETCH_COLUMN);
                        
                        // If multiple attachments exist, use them; otherwise use single attachment from order_details
                        if (!empty($attachments)) {
                            $detail['attachments'] = $attachments;
                            $detail['attachment'] = $attachments[0]; // Keep first for backward compatibility
                        } else if ($detail['attachment']) {
                            // Single attachment from order_details.attachment column
                            $detail['attachments'] = [$detail['attachment']];
                        } else {
                            $detail['attachments'] = [];
                        }
                    } else {
                        // Table doesn't exist, use single attachment from order_details
                        if ($detail['attachment']) {
                            $detail['attachments'] = [$detail['attachment']];
                        } else {
                            $detail['attachments'] = [];
                        }
                    }
                } else {
                    // Fallback: use single attachment
                    if ($detail['attachment']) {
                        $detail['attachments'] = [$detail['attachment']];
                    } else {
                        $detail['attachments'] = [];
                    }
                }
                
                $details_by_order[$detail['order_id']][] = $detail;
            }
            foreach ($orders as &$order) {
                $order['details'] = $details_by_order[$order['order_id']] ?? [];
            }
        }
        
        echo json_encode([
            'status' => 'success',
            'message' => 'تم إرسال هذا الطلب مسبقاً.',
            'order_id' => $order_id,
            'order_details' => $orders,
            'duplicate' => true
        ]);
        exit;
    }

    // Ensure order_category_id is set: use POST value, else first product's category, else creator's job_id
    if (!$order_category_id && !empty($order_details)) {
        foreach ($order_details as $detail) {
            $pid = isset($detail['product_id']) ? intval($detail['product_id']) : 0;
            if ($pid <= 0) continue;
            $get_category_stmt = $conn_pdo->prepare("
                SELECT COALESCE(NULLIF(c.parent_id, 0), c.id) AS category_id 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.id = :product_id 
                LIMIT 1
            ");
            $get_category_stmt->execute([':product_id' => $pid]);
            $category_result = $get_category_stmt->fetch(PDO::FETCH_ASSOC);
            if ($category_result && !empty($category_result['category_id'])) {
                $order_category_id = intval($category_result['category_id']);
                break;
            }
        }
    }
    if (!$order_category_id && $user_id > 0) {
        $job_stmt = $conn_pdo->prepare("SELECT job_id FROM users WHERE id = :user_id LIMIT 1");
        $job_stmt->execute([':user_id' => $user_id]);
        $job_row = $job_stmt->fetch(PDO::FETCH_ASSOC);
        if ($job_row && isset($job_row['job_id']) && $job_row['job_id'] !== null && intval($job_row['job_id']) > 0) {
            $order_category_id = intval($job_row['job_id']);
        }
    }
    // Fallback: use category_id from POST (filter/context) so order always has a category when available
    if (!$order_category_id && $category_id > 0) {
        $order_category_id = intval($category_id);
    }

    $is_farm_order = category_is_farm_related($conn_pdo, (int)$order_category_id);
    if ($is_farm_order && trim((string)$address) === '') {
        $address = '';
    }

    // Farm: require period + reservation date; enforce slot availability
    if ($is_farm_order) {
        if ($period === null || $period <= 0 || $period_date === null || $period_date === '') {
            $conn_pdo->rollBack();
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'يرجى اختيار الفترة وتاريخ الحجز.']);
            exit;
        }
        // Product-aware farm validation:
        // if a specific farm product is selected, block only against reservations of the SAME product.
        $farm_product_id = 0;
        if (!empty($order_details) && is_array($order_details)) {
            foreach ($order_details as $detail) {
                $pid = isset($detail['product_id']) ? intval($detail['product_id']) : 0;
                if ($pid > 0) {
                    $farm_product_id = $pid;
                    break;
                }
            }
        }

        if ($farm_product_id > 0) {
            $chk = $conn_pdo->prepare(
                "SELECT DISTINCT o.period
                 FROM orders o
                 WHERE o.category_id = 3
                   AND o.period_date = :d
                   AND o.period IS NOT NULL
                   AND o.status_id NOT IN (5, 7)
                   AND EXISTS (
                        SELECT 1
                        FROM order_details od
                        WHERE od.order_id = o.id
                          AND od.product_id = :product_id
                   )"
            );
            $chk->execute([':d' => $period_date, ':product_id' => $farm_product_id]);
        } else {
            $chk = $conn_pdo->prepare(
                "SELECT period
                 FROM orders
                 WHERE category_id = 3
                   AND period_date = :d
                   AND period IS NOT NULL
                   AND status_id NOT IN (5, 7)"
            );
            $chk->execute([':d' => $period_date]);
        }
        $existing = $chk->fetchAll(PDO::FETCH_COLUMN);
        if (!farm_booking_allowed_for_period_direct($existing, (int)$period)) {
            $conn_pdo->rollBack();
            http_response_code(409);
            echo json_encode(['status' => 'error', 'message' => 'الفترة المختارة غير متاحة في هذا التاريخ.']);
            exit;
        }
    }

    // Generate QR code token and image
    $qr_code = bin2hex(random_bytes(16)); // Generate unique token (32 character hex string)
    $target_dir = UPLOAD;
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $target_file_name = uniqid(PROJECT_NAME, true) . '.png';
    $codeContents = $qr_code;
    QRcode::png($codeContents, $target_dir . $target_file_name, QR_ECLEVEL_L, 5);
    
    // Insert order:
    // - Farm category starts as status_id = 8 (تم الحجز)
    // - Non-farm keeps status_id = 1 (جاري العمل)
    $payment_method_id = 1; // Cash on delivery
    $status_id = $is_farm_order ? 8 : 1;
    $reject_reason = '';
    
    // Insert order directly without creating a client user - client_id will be NULL, client_name will be stored directly
    $sql = "INSERT INTO orders (client_id, client_name, category_id, user_id, phone, address, note, total, status_id, payment_method_id, reject_reason, order_date, period, period_date, qr_token, qr_image, latitude, longitude, created_at, updated_at)
            VALUES (:client_id, :client_name, :category_id, :user_id, :phone, :address, :note, :total, :status_id, :payment_method_id, :reject_reason, :order_date, :period, :period_date, :qr_token, :qr_image, :latitude, :longitude, NOW(), NOW())";
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute([
        ':client_id' => null,
        ':client_name' => $client_name,
        ':category_id' => $order_category_id ?: null,
        ':user_id'   => $user_id,
        ':phone'     => $phone,
        ':address'   => $address,
        ':note'      => $note,
        ':total'     => $total,
        ':status_id' => $status_id,
        ':payment_method_id' => $payment_method_id,
        ':reject_reason' => $reject_reason,
        ':order_date' => $order_date,
        ':period' => $period,
        ':period_date' => $period_date,
        ':qr_token' => $qr_code,
        ':qr_image' => $target_file_name,
        ':latitude' => $latitude,
        ':longitude' => $longitude
    ]);
    $order_id = $conn_pdo->lastInsertId();

    // ✅ Assign serial number when order is approved (status = 1) and paid (payment_method_id provided)
    // Serial number is unique per category_id (each category starts from 1)
    if ($status_id == 1 && $payment_method_id) {
        // Get category_id for this order (use order_category_id if available, otherwise get from order_details)
        $category_id_for_serial = $order_category_id;
        
        // If category_id is not set in order, try to get it from order_details -> products -> categories
        if (!$category_id_for_serial && !empty($order_details)) {
            // Get first product's category parent_id
            foreach ($order_details as $detail) {
                if (isset($detail['product_id']) && !empty($detail['product_id']) && intval($detail['product_id']) > 0) {
                    $get_category_stmt = $conn_pdo->prepare("
                        SELECT c.parent_id AS category_id 
                        FROM products p 
                        JOIN categories c ON p.category_id = c.id 
                        WHERE p.id = :product_id 
                        LIMIT 1
                    ");
                    $get_category_stmt->execute([':product_id' => intval($detail['product_id'])]);
                    $category_result = $get_category_stmt->fetch(PDO::FETCH_ASSOC);
                    if ($category_result && $category_result['category_id']) {
                        $category_id_for_serial = intval($category_result['category_id']);
                        break;
                    }
                }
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

    // Insert order details (each with ONE attachment)
    $valid_products_count = 0;
    if (!empty($order_details) && is_array($order_details)) {
        $sql_details = "INSERT INTO order_details (order_id, product_id, product_name_custom, price, note, attachment, created_at, updated_at)
                        VALUES (:order_id, :product_id, :product_name_custom, :price, :note, :attachment, NOW(), NOW())";
        $stmt_details = $conn_pdo->prepare($sql_details);
        
        // Prepare statement to check if product exists (only for dropdown products)
        $check_product_stmt = $conn_pdo->prepare("SELECT id FROM products WHERE id = :product_id");

        foreach ($order_details as $index => $detail) {
            $product_id = isset($detail['product_id']) && !empty($detail['product_id']) && intval($detail['product_id']) > 0 ? intval($detail['product_id']) : null;
            $product_name_custom = isset($detail['product_name_custom']) && !empty(trim($detail['product_name_custom'])) ? trim($detail['product_name_custom']) : null;
            
            // For text field products (balloons, printing, flowers), product_id will be null and product_name_custom will have the value
            // For dropdown products, product_id will be set and product_name_custom will be null
            
            if ($product_id) {
                // Validate product_id for dropdown products
                $check_product_stmt->execute([':product_id' => $product_id]);
                $product_exists = $check_product_stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$product_exists) {
                    error_log("Product ID $product_id does not exist in products table. Skipping order detail at index $index.");
                    continue; // Skip this product
                }
            } else if (empty($product_name_custom)) {
                // If no product_id and no custom name, skip
                error_log("No product_id or product_name_custom provided for order detail at index $index. Skipping.");
                continue;
            }
            
            // Handle attachments - support both single and multiple attachments
            // Format 1: attachment[index] (single file, backward compatibility)
            // Format 2: attachment[index][fileIndex] (multiple files)
            $attachment_files = [];
            $target_dir = UPLOAD;
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            if (isset($_FILES['attachment'])) {
                // Check for multiple attachments format: attachment[index][fileIndex]
                if (isset($_FILES['attachment']['name'][$index]) && is_array($_FILES['attachment']['name'][$index])) {
                    // Multiple attachments for this product
                    foreach ($_FILES['attachment']['name'][$index] as $fileIndex => $fileName) {
                        if (!empty($fileName) && 
                            isset($_FILES['attachment']['tmp_name'][$index][$fileIndex]) &&
                            $_FILES['attachment']['error'][$index][$fileIndex] === UPLOAD_ERR_OK) {
                            
                            $file_extension = pathinfo($fileName, PATHINFO_EXTENSION);
                            $new_file_name = 'order_attachment' . '_' . uniqid() . '_' . time() . '_' . $fileIndex . '.' . $file_extension;
                            $target_file = $target_dir . $new_file_name;
                            
                            if (move_uploaded_file($_FILES["attachment"]["tmp_name"][$index][$fileIndex], $target_file)) {
                                $attachment_files[] = $new_file_name;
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
                    $new_file_name = 'order_attachment' . '_' . uniqid() . '_' . time() . '.' . $file_extension;
                    $target_file = $target_dir . $new_file_name;
                    
                    if (move_uploaded_file($_FILES["attachment"]["tmp_name"][$index], $target_file)) {
                        $attachment_files[] = $new_file_name;
                    }
                }
            }
            
            // Use first attachment for backward compatibility with order_details.attachment column
            $attachment_name = !empty($attachment_files) ? $attachment_files[0] : null;

            $stmt_details->execute([
                ':order_id'   => $order_id,
                ':product_id' => $product_id,
                ':product_name_custom' => $product_name_custom,
                ':price'      => floatval($detail['price'] ?? 0),
                ':note'       => $detail['note'] ?? null,
                ':attachment' => $attachment_name
            ]);
            
            $order_detail_id = $conn_pdo->lastInsertId();
            
            // Insert multiple attachments into order_detail_attachments table
            if (!empty($attachment_files) && $order_detail_id) {
                // Check if table exists before inserting
                $check_table = $conn_pdo->query("SHOW TABLES LIKE 'order_detail_attachments'");
                if ($check_table->rowCount() > 0) {
                    $sql_attachments = "INSERT INTO order_detail_attachments (order_detail_id, attachment, created_at, updated_at)
                                        VALUES (:order_detail_id, :attachment, NOW(), NOW())";
                    $stmt_attachments = $conn_pdo->prepare($sql_attachments);
                    
                    foreach ($attachment_files as $attachment_file) {
                        $stmt_attachments->execute([
                            ':order_detail_id' => $order_detail_id,
                            ':attachment' => $attachment_file
                        ]);
                    }
                }
            }
            
            $valid_products_count++;
        }
        
        // Check if at least one valid product was inserted
        if ($valid_products_count == 0 && !empty($order_details)) {
            $conn_pdo->rollBack();
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'لا يمكن إنشاء الطلب: جميع المنتجات غير صالحة أو غير موجودة.']);
            exit;
        }
    }

    $conn_pdo->commit();
    
    // If order is created with status = 4 (Delivered), deduct product quantities
    if ($status_id == 4) {
        $deduction_result = deductProductQuantities($order_id);
        if ($deduction_result['success']) {
            error_log("Product quantities deducted for delivered order #$order_id: " . $deduction_result['message']);
        } else {
            error_log("Warning: Failed to deduct product quantities for order #$order_id: " . $deduction_result['message']);
        }
    }
    
    // Note: Points are not added for direct orders since client_id is NULL
    // Points are only added for orders with registered clients (client_id is not NULL)

    $sql = "SELECT o.id AS order_id,
                   o.serial,
                   o.client_id,
                   COALESCE(o.client_name, u.name) AS client_name,
                   o.category_id,
                   u.job_id AS client_job_id,
                   o.user_id,
                   us.name AS created_by,
                   o.phone,
                   o.address,
                   o.note,
                   o.total,
                   o.order_date as order_date,
                   o.qr_token,
                   o.qr_image,
                   o.latitude,
                   o.longitude,
                   s.name AS status_name,
                   s.color AS status_color,
                   o.reject_reason,
                   o.created_at,
                   o.updated_at
            FROM orders o
            LEFT JOIN users u ON o.client_id = u.id
            LEFT JOIN users us ON o.user_id = us.id
            JOIN statuses s ON o.status_id = s.id
            WHERE o.id = :order_id";

    $stmt = $conn_pdo->prepare($sql);
    $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch details for each order
    if (!empty($orders)) {
        $order_ids = array_column($orders, 'order_id');
        $placeholders = implode(',', array_fill(0, count($order_ids), '?'));

        $details_sql = "SELECT od.id, od.order_id, od.product_id, od.product_name_custom, p.name AS product_name, od.price, p.main_image ,od.note, od.attachment
                        FROM order_details od
                        LEFT JOIN products p ON od.product_id = p.id
                        WHERE od.order_id IN ($placeholders)";
        $details_stmt = $conn_pdo->prepare($details_sql);
        $details_stmt->execute($order_ids);
        $all_details = $details_stmt->fetchAll(PDO::FETCH_ASSOC);

        // Map details to orders
        $details_by_order = [];
        foreach ($all_details as $detail) {
            // Fetch additional images for each product in the order details (only if product_id exists)
            if ($detail['product_id']) {
                $stmt_img = $conn_pdo->prepare("SELECT image FROM product_images WHERE product_id=:pid");
                $stmt_img->execute([':pid' => $detail['product_id']]);
                $additional_images = $stmt_img->fetchAll(PDO::FETCH_COLUMN);
                $detail['additional_images'] = $additional_images;
            } else {
                $detail['additional_images'] = [];
            }
            
            // Fetch multiple attachments from order_detail_attachments table
            $detail_id = $detail['id'] ?? null;
            if ($detail_id) {
                // Check if table exists
                $check_table = $conn_pdo->query("SHOW TABLES LIKE 'order_detail_attachments'");
                if ($check_table->rowCount() > 0) {
                    $stmt_attachments = $conn_pdo->prepare("SELECT attachment FROM order_detail_attachments WHERE order_detail_id = :detail_id ORDER BY id ASC");
                    $stmt_attachments->execute([':detail_id' => $detail_id]);
                    $attachments = $stmt_attachments->fetchAll(PDO::FETCH_COLUMN);
                    
                    // If multiple attachments exist, use them; otherwise use single attachment from order_details
                    if (!empty($attachments)) {
                        $detail['attachments'] = $attachments;
                        $detail['attachment'] = $attachments[0]; // Keep first for backward compatibility
                    } else if ($detail['attachment']) {
                        // Single attachment from order_details.attachment column
                        $detail['attachments'] = [$detail['attachment']];
                    } else {
                        $detail['attachments'] = [];
                    }
                } else {
                    // Table doesn't exist, use single attachment from order_details
                    if ($detail['attachment']) {
                        $detail['attachments'] = [$detail['attachment']];
                    } else {
                        $detail['attachments'] = [];
                    }
                }
            } else {
                // Fallback: use single attachment
                if ($detail['attachment']) {
                    $detail['attachments'] = [$detail['attachment']];
                } else {
                    $detail['attachments'] = [];
                }
            }

            $details_by_order[$detail['order_id']][] = $detail;
        }

        foreach ($orders as &$order) {
            $order['details'] = $details_by_order[$order['order_id']] ?? [];
        }
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'تم إرسال الطلب بنجاح.',
        'order_id' => $order_id,
        'order_details' => $orders
    ]);

} catch (PDOException $e) {
    if (isset($conn_pdo)) {
        $conn_pdo->rollBack();
    }
    http_response_code(500);
    error_log("Order creation error: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    echo json_encode([
        'status' => 'error', 
        'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.',
        'code' => $e->getCode()
    ]);
} catch (Exception $e) {
    if (isset($conn_pdo)) {
        $conn_pdo->rollBack();
    }
    http_response_code(500);
    error_log("Order creation error: " . $e->getMessage());
    echo json_encode([
        'status' => 'error', 
        'message' => 'حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى.'
    ]);
}

