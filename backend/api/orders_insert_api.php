<?php
header('Content-Type: application/json');
include "../includes/functions.php";
include('../includes/libs/phpqrcode/qrlib.php'); 

global $conn_pdo;

/**
 * Farm reservations (category 3): period 1 = morning, 2 = evening, 3 = full day.
 * Returns whether a new booking for $wantPeriod is allowed given existing periods that day.
 */
function farm_booking_allowed_for_period(array $reservedPeriods, int $wantPeriod): bool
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

$client_id = isset($_POST['client_id']) ? intval($_POST['client_id']) : 0;
$user_id   = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0; // who created the order (admin or employee)
$category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;
$phone     = $_POST['phone'] ?? '';
$address   = $_POST['address'] ?? '';
$note      = $_POST['note'] ?? '';
$request_client_name = isset($_POST['client_name']) ? trim((string)$_POST['client_name']) : '';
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

$farm_category_request = category_is_farm_related($conn_pdo, (int)$category_id);
if ($user_id <= 0 || empty(trim((string)$phone)) || (!$farm_category_request && trim((string)$address) === '')) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'الهاتف والعنوان مطلوبان.']);
    exit;
}

// For manual orders (client_id = 0 or not provided), client_name is required
if ($client_id <= 0 && empty(trim((string)$request_client_name))) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'اسم العميل مطلوب عند إنشاء طلب يدوي.']);
    exit;
}

try {
    $conn_pdo->beginTransaction();

    // Check for duplicate order (same client, total, and created within last 10 seconds)
    // This prevents duplicate orders from double-clicks or rapid API calls
    if ($client_id > 0) {
        // Order with registered client
        $check_duplicate_sql = "
            SELECT id FROM orders 
            WHERE client_id = :client_id 
            AND total = :total 
            AND ABS(TIMESTAMPDIFF(SECOND, created_at, NOW())) < 10";
        $check_duplicate_params = [
            ':client_id' => $client_id,
            ':total' => $total
        ];
    } else {
        // Manual order (no client_id) - check by phone + client_name
        $check_duplicate_sql = "
            SELECT id FROM orders 
            WHERE client_id IS NULL
            AND phone = :phone
            AND COALESCE(client_name, '') = :client_name
            AND total = :total 
            AND ABS(TIMESTAMPDIFF(SECOND, created_at, NOW())) < 10";
        $check_duplicate_params = [
            ':phone' => $phone,
            ':client_name' => $request_client_name,
            ':total' => $total
        ];
    }
    $check_duplicate_sql .= " ORDER BY id DESC LIMIT 1";
    $check_duplicate = $conn_pdo->prepare($check_duplicate_sql);
    $check_duplicate->execute($check_duplicate_params);
    $duplicate_order = $check_duplicate->fetch(PDO::FETCH_ASSOC);
    
    if ($duplicate_order) {
        // Duplicate order found, return existing order_id instead of creating new one
        $conn_pdo->rollBack();
        $order_id = $duplicate_order['id'];
        error_log("Duplicate order detected, returning existing order_id: $order_id");
        
        // Return the existing order
        $sql = "SELECT o.id AS order_id,
                       COALESCE(o.serial, o.id) AS serial,
                       o.client_id,
                       COALESCE(o.client_name, u.name) AS client_name,
                       u.job_id AS client_job_id,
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
                JOIN users us ON o.user_id = us.id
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
            $details_sql = "SELECT od.id, od.order_id, od.product_id, od.product_name_custom, COALESCE(p.name, od.product_name_custom) AS product_name, od.price, p.main_image ,od.note, od.attachment, p.latitude AS product_latitude, p.longitude AS product_longitude
                            FROM order_details od
                            LEFT JOIN products p ON od.product_id = p.id
                            WHERE od.order_id IN ($placeholders)";
            $details_stmt = $conn_pdo->prepare($details_sql);
            $details_stmt->execute($order_ids);
            $all_details = $details_stmt->fetchAll(PDO::FETCH_ASSOC);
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
                
                // Fetch multiple attachments from order_detail_attachments (only for this order_detail and order)
                $detail_id = isset($detail['id']) ? (int)$detail['id'] : null;
                $detail_order_id = isset($detail['order_id']) ? (int)$detail['order_id'] : null;
                if ($detail_id && $detail_order_id) {
                    $check_table = $conn_pdo->query("SHOW TABLES LIKE 'order_detail_attachments'");
                    if ($check_table->rowCount() > 0) {
                        $stmt_attachments = $conn_pdo->prepare("
                            SELECT oda.attachment 
                            FROM order_detail_attachments oda 
                            INNER JOIN order_details od ON od.id = oda.order_detail_id AND od.order_id = :order_id 
                            WHERE oda.order_detail_id = :detail_id 
                            ORDER BY oda.id ASC
                        ");
                        $stmt_attachments->execute([':detail_id' => $detail_id, ':order_id' => $detail_order_id]);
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

    // Generate QR code token and image
    $qr_code = bin2hex(random_bytes(16)); // Generate unique token (32 character hex string)
    // Use uploads folder in root (same as IMG_BASE points to backend/uploads/, but we'll use root/uploads/ for consistency)
    // Actually, let's use UPLOAD (backend/uploads/) to match IMG_BASE
    $target_dir = UPLOAD;
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $target_file_name = uniqid(PROJECT_NAME, true) . '.png';
    $codeContents = $qr_code;
    QRcode::png($codeContents, $target_dir . $target_file_name, QR_ECLEVEL_L, 5);
    
    // Resolve category_id for orders table: use POST category_id, else creator's job_id, else first product's category
    $order_category_id = ($category_id > 0) ? $category_id : null;
    if ($order_category_id === null && $user_id > 0) {
        $job_stmt = $conn_pdo->prepare("SELECT job_id FROM users WHERE id = :user_id LIMIT 1");
        $job_stmt->execute([':user_id' => $user_id]);
        $job_row = $job_stmt->fetch(PDO::FETCH_ASSOC);
        if ($job_row && isset($job_row['job_id']) && $job_row['job_id'] !== null && intval($job_row['job_id']) > 0) {
            $order_category_id = intval($job_row['job_id']);
        }
    }
    if ($order_category_id === null && !empty($order_details)) {
        foreach ($order_details as $detail) {
            $pid = isset($detail['product_id']) ? intval($detail['product_id']) : 0;
            if ($pid <= 0) continue;
            $cat_stmt = $conn_pdo->prepare("SELECT COALESCE(NULLIF(c.parent_id, 0), c.id) AS category_id FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = :pid LIMIT 1");
            $cat_stmt->execute([':pid' => $pid]);
            $cat_row = $cat_stmt->fetch(PDO::FETCH_ASSOC);
            if ($cat_row && !empty($cat_row['category_id'])) {
                $order_category_id = intval($cat_row['category_id']);
                break;
            }
        }
    }
    // Fallback: use client's job_id (category) from conversation
    if ($order_category_id === null && $client_id > 0) {
        $client_job_stmt = $conn_pdo->prepare("SELECT job_id FROM users WHERE id = :client_id LIMIT 1");
        $client_job_stmt->execute([':client_id' => $client_id]);
        $client_job_row = $client_job_stmt->fetch(PDO::FETCH_ASSOC);
        if ($client_job_row && isset($client_job_row['job_id']) && $client_job_row['job_id'] !== null && intval($client_job_row['job_id']) > 0) {
            $order_category_id = intval($client_job_row['job_id']);
        }
    }

    // Farm (category 3 or subcategory under farm): address / map coordinates are optional; keep POST values when provided
    $is_farm_order = category_is_farm_related($conn_pdo, (int)$order_category_id);
    $is_party_order = category_is_party_related($conn_pdo, (int)$order_category_id);
    if ($is_farm_order && trim((string)$address) === '') {
        $address = '';
    }

    // Get client name:
    // 1) Prefer explicit client_name from request (e.g. edited in chat order modal)
    // 2) Fallback to users.name when client_id is set
    $order_client_name = '';
    if ($request_client_name !== '') {
        $order_client_name = $request_client_name;
    } elseif ($client_id > 0) {
        $name_stmt = $conn_pdo->prepare("SELECT name FROM users WHERE id = :client_id LIMIT 1");
        $name_stmt->execute([':client_id' => $client_id]);
        $name_row = $name_stmt->fetch(PDO::FETCH_ASSOC);
        if ($name_row && !empty(trim($name_row['name'] ?? ''))) {
            $order_client_name = trim($name_row['name']);
        }
    }

    // Farm: require period + reservation date; only enforce slot availability immediately for manual orders.
    if ($is_farm_order) {
        if ($period === null || $period <= 0 || $period_date === null || $period_date === '') {
            $conn_pdo->rollBack();
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'يرجى اختيار الفترة وتاريخ الحجز.']);
            exit;
        }
        if ($client_id == 0) {
            $chk = $conn_pdo->prepare(
                "SELECT period FROM orders WHERE category_id = 3 AND period_date = :d AND period IS NOT NULL
                 AND status_id NOT IN (5, 7)"
            );
            $chk->execute([':d' => $period_date]);
            $existing = $chk->fetchAll(PDO::FETCH_COLUMN);
            if (!farm_booking_allowed_for_period($existing, (int)$period)) {
                $conn_pdo->rollBack();
                http_response_code(409);
                echo json_encode(['status' => 'error', 'message' => 'الفترة المختارة غير متاحة في هذا التاريخ.']);
                exit;
            }
        }
    }

    // Insert order (include client_name, category_id, and optional location)
    $payment_method_id = isset($_POST['payment_method_id']) ? intval($_POST['payment_method_id']) : 1; // Default to 1 if not provided
    $reject_reason = isset($_POST['reject_reason']) ? trim($_POST['reject_reason']) : ''; // Default to empty string if not provided
    // Farm → 8 (تم الحجز). Manual party orders (no client) → 1 (جاري العمل). Else → 6.
    $is_manual_no_client = ($client_id <= 0);
    if ($is_farm_order) {
        $initial_status_id = 8;
    } elseif ($is_manual_no_client && $is_party_order) {
        $initial_status_id = 1;
    } else {
        $initial_status_id = 6;
    }
    $sql = "INSERT INTO orders (client_id, client_name, user_id, category_id, phone, address, note, total, status_id, payment_method_id, reject_reason, order_date, period, period_date, qr_token, qr_image, latitude, longitude, created_at, updated_at)
            VALUES (:client_id, :client_name, :user_id, :category_id, :phone, :address, :note, :total, :status_id, :payment_method_id, :reject_reason, :order_date, :period, :period_date, :qr_token, :qr_image, :latitude, :longitude, NOW(), NOW())";
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute([
        ':client_id' => ($client_id > 0) ? $client_id : null,
        ':client_name' => $order_client_name,
        ':user_id'   => $user_id,
        ':category_id' => $order_category_id,
        ':phone'     => $phone,
        ':address'   => $address,
        ':note'      => $note,
        ':total'     => $total,
        ':status_id' => $initial_status_id,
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

    // Assign a serial number for manual orders if none exists yet.
    if ($order_id && $client_id <= 0) {
        $category_id_for_serial = $order_category_id;
        if (!$category_id_for_serial && !empty($order_details) && is_array($order_details)) {
            foreach ($order_details as $detail) {
                $pid = isset($detail['product_id']) ? intval($detail['product_id']) : 0;
                if ($pid <= 0) {
                    continue;
                }
                $cat_stmt = $conn_pdo->prepare("SELECT COALESCE(NULLIF(c.parent_id, 0), c.id) AS category_id FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = :pid LIMIT 1");
                $cat_stmt->execute([':pid' => $pid]);
                $cat_row = $cat_stmt->fetch(PDO::FETCH_ASSOC);
                if ($cat_row && !empty($cat_row['category_id'])) {
                    $category_id_for_serial = intval($cat_row['category_id']);
                    break;
                }
            }
        }

        if ($category_id_for_serial) {
            $max_serial_stmt = $conn_pdo->prepare("SELECT COALESCE(MAX(serial), 0) + 1 AS next_serial FROM orders WHERE category_id = :category_id AND serial IS NOT NULL");
            $max_serial_stmt->execute([':category_id' => $category_id_for_serial]);
        } else {
            $max_serial_stmt = $conn_pdo->prepare("SELECT COALESCE(MAX(serial), 0) + 1 AS next_serial FROM orders WHERE serial IS NOT NULL");
            $max_serial_stmt->execute();
        }
        $max_serial_result = $max_serial_stmt->fetch(PDO::FETCH_ASSOC);
        $next_serial = $max_serial_result['next_serial'] ?? 1;

        $update_serial = $conn_pdo->prepare("UPDATE orders SET serial = :serial WHERE id = :order_id");
        $update_serial->execute([':serial' => $next_serial, ':order_id' => $order_id]);
    }

    // Insert order details (each with ONE attachment)
    $valid_products_count = 0;
    if (!empty($order_details) && is_array($order_details)) {
        $sql_details = "INSERT INTO order_details (order_id, product_id, product_name_custom, price, quantity, note, attachment, created_at, updated_at)
                        VALUES (:order_id, :product_id, :product_name_custom, :price, :quantity, :note, :attachment, NOW(), NOW())";
        $stmt_details = $conn_pdo->prepare($sql_details);
        
        // Prepare statement to check if product exists (only for dropdown products)
        $check_product_stmt = $conn_pdo->prepare("SELECT id FROM products WHERE id = :product_id");

        foreach ($order_details as $index => $detail) {
            $product_id = isset($detail['product_id']) && !empty($detail['product_id']) && intval($detail['product_id']) > 0 ? intval($detail['product_id']) : null;
            $product_name_custom = isset($detail['product_name_custom']) && !empty(trim($detail['product_name_custom'])) ? trim($detail['product_name_custom']) : null;
            
            // For manual orders (text field products), product_id will be null and product_name_custom will have the value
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
            
            $attachment_name = null;

            // Handle ONE attachment per order_detail
            // if (isset($_FILES['attachment']['name'][$index]) && $_FILES['attachment']['error'][$index] === UPLOAD_ERR_OK) {
            //     $file_tmp = $_FILES['attachment']['tmp_name'][$index];
            //     $filename = $_FILES['attachment']['name'][$index];

            //     $image_info = getimagesize($file_tmp);
            //     if ($image_info !== false) {
            //         $mime = $image_info['mime'] ?? '';
            //         $width = $image_info[0] ?? 0;
            //         $height = $image_info[1] ?? 0;

            //         if ($width >= 50 && $height >= 50) {
            //             $base_name = pathinfo(basename($filename), PATHINFO_FILENAME);
            //             $unique_name = time() . "_" . uniqid() . "_" . $base_name . ".jpg";
            //             $target = "../uploads/" . $unique_name;

            //             resize_and_compress($file_tmp, $target, $mime, 1200, 80);
            //             $attachment_name = $unique_name;
            //         }
            //     }
            // }
            $target_dir = "../uploads/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            // Handle attachments - support both single and multiple attachments
            // Format 1: attachment[index] (single file, backward compatibility)
            // Format 2: attachment[index][fileIndex] (multiple files)
            $attachment_files = [];
            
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
                ':quantity'   => (isset($detail['quantity']) && $detail['quantity'] !== '') ? max(1, intval($detail['quantity'])) : 1,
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
    
    // Check if order was created with status = 4 (Delivered) - deduct product quantities
    $check_status = $conn_pdo->prepare("SELECT status_id FROM orders WHERE id = :order_id");
    $check_status->execute([':order_id' => $order_id]);
    $order_status = $check_status->fetch(PDO::FETCH_ASSOC);
    
    if ($order_status && intval($order_status['status_id']) == 4) {
        $deduction_result = deductProductQuantities($order_id);
        if ($deduction_result['success']) {
            error_log("Product quantities deducted for delivered order #$order_id: " . $deduction_result['message']);
        } else {
            error_log("Warning: Failed to deduct product quantities for order #$order_id: " . $deduction_result['message']);
        }
    }
    
    // Add points after successful payment (only for approved and paid orders)
    // Check if order is approved (status = 1) and has payment_method_id
    $check_order_status = $conn_pdo->prepare("SELECT status_id, payment_method_id, total, client_id FROM orders WHERE id = :order_id");
    $check_order_status->execute([':order_id' => $order_id]);
    $order_status_check = $check_order_status->fetch(PDO::FETCH_ASSOC);
    
    if ($order_status_check && intval($order_status_check['client_id']) > 0 && $order_status_check['status_id'] == 1 && $order_status_check['payment_method_id'] && $order_status_check['total'] > 0) {
        $points_result = addPointsAfterPayment($order_status_check['client_id'], $order_status_check['total'], $order_id);
        if ($points_result['success']) {
            error_log("Points added after order creation (cash payment): " . $points_result['message']);
        }
    }

    $sql = "SELECT o.id AS order_id,
                   COALESCE(o.serial, o.id) AS serial,
                   o.client_id,
                   COALESCE(o.client_name, u.name) AS client_name,
                   u.job_id AS client_job_id,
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
            JOIN users us ON o.user_id = us.id
            JOIN statuses s ON o.status_id = s.id
            WHERE o.id = :order_id"; // This query is specifically for the newly inserted order

    $stmt = $conn_pdo->prepare($sql);

    if (!empty($order_id)) {
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    }

    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch details for each order
    if (!empty($orders)) {
        $order_ids = array_column($orders, 'order_id');
        $placeholders = implode(',', array_fill(0, count($order_ids), '?'));

        $details_sql = "SELECT od.id, od.order_id, od.product_id, od.product_name_custom, COALESCE(p.name, od.product_name_custom) AS product_name, od.price, p.main_image ,od.note, od.attachment, p.latitude AS product_latitude, p.longitude AS product_longitude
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

    // Get serial number if available (for approved orders), otherwise use order_id
    $order_serial = null;
    if (!empty($orders) && isset($orders[0]['serial'])) {
        $order_serial = $orders[0]['serial'];
    }
    $order_number = !empty($order_serial) ? $order_serial : $order_id;
    
    $notify_client_name = $order_client_name !== '' ? $order_client_name : (intval($client_id) > 0 ? getUserName($client_id) : 'عميل يدوي');
    $notify_client_name_en = $order_client_name !== '' ? $order_client_name : (intval($client_id) > 0 ? getUserName($client_id) : 'Manual client');
    $notificationMessage = api_push_notification(
        'طلب جديد',
        'New order',
        'هناك طلب جديد برقم #' . $order_number . ' من ' . $notify_client_name,
        'There is a new order #' . $order_number . ' from ' . $notify_client_name_en,
        ['order_id' => $order_id]
    );
    $sqlClientDeviceId = "SELECT mobile_token FROM users WHERE job_id='$category_id' || user_type_id = 1";
    $sqlClientDeviceIdFetch = $conn_pdo->prepare($sqlClientDeviceId);
    $sqlClientDeviceIdFetch->execute();
    $clientDeviceId = $sqlClientDeviceIdFetch->fetch(PDO::FETCH_ASSOC);
    $device_id = $clientDeviceId['mobile_token'] ?? null;
    if ($device_id) {
        sendMobileNotification($notificationMessage, $device_id, 'order_id', $order_id);
    }
} catch (PDOException $e) {
    $conn_pdo->rollBack();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
