<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

$user_id  = isset($_POST['user_id']) ? trim($_POST['user_id']) : '';
$client_id = isset($_POST['client_id']) ? trim($_POST['client_id']) : '';
$job_id   = isset($_POST['job_id']) ? trim($_POST['job_id']) : '';
$order_id = isset($_POST['order_id']) ? trim($_POST['order_id']) : '';
$status_id = isset($_POST['status_id']) ? trim($_POST['status_id']) : '';
$category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : null;
// if ($job_id == null && !empty($user_id)) { // admin
//     $job_id = get_col('users', 'job_id', 'id', $user_id);
// }


try {
    // Check if is_scanned and scanned_by columns exist
    $check_cols_sql = "SELECT COUNT(*) as col_count FROM INFORMATION_SCHEMA.COLUMNS 
                       WHERE TABLE_SCHEMA = DATABASE() 
                       AND TABLE_NAME = 'orders' 
                       AND COLUMN_NAME IN ('is_scanned', 'scanned_by')";
    $check_stmt = $conn_pdo->query($check_cols_sql);
    $col_check = $check_stmt->fetch(PDO::FETCH_ASSOC);
    $has_qr_columns = ($col_check['col_count'] == 2);
    
    // Get filter parameters
    $order_date_from = isset($_POST['order_date_from']) ? trim($_POST['order_date_from']) : '';
    $order_date_to = isset($_POST['order_date_to']) ? trim($_POST['order_date_to']) : '';
    $user_id_filter = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $client_name = isset($_POST['client_name']) ? trim($_POST['client_name']) : '';
    $sort_order = isset($_POST['sort_order']) ? trim($_POST['sort_order']) : '';
    $order_number = isset($_POST['order_number']) ? trim($_POST['order_number']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $is_scanned = isset($_POST['is_scanned']) ? trim($_POST['is_scanned']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    
    // Debug: Log sort_order if needed
    // error_log("Sort Order Parameter: " . $sort_order);
    
    // Base query - conditionally include QR columns
    $qr_columns = $has_qr_columns ? "o.is_scanned, o.scanned_by, " : "";
    $sql = "SELECT DISTINCT o.id AS order_id,
                   o.client_id,
                   COALESCE(o.client_name, u.name) AS client_name,
                   o.category_id,
                   cat.name AS category_name,
                   u.job_id AS client_job_id,
                   o.user_id,
                   us.name AS created_by,
                   o.phone,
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
                   " . $qr_columns . "o.reject_reason,
                   o.created_at,
                   o.updated_at
            FROM orders o
            LEFT JOIN users u ON o.client_id = u.id
            LEFT JOIN users us ON o.user_id = us.id
            LEFT JOIN statuses s ON o.status_id = s.id
            LEFT JOIN payment_methods pm ON o.payment_method_id = pm.id
            LEFT JOIN categories cat ON o.category_id = cat.id";
    
    // Add category filter if provided
    // Filter by: 1) orders.category_id directly, OR 2) through order_details -> products -> categories
    if ($category_id !== null && $category_id > 0) {
        $sql .= " LEFT JOIN order_details od ON o.id = od.order_id
                  LEFT JOIN products p ON od.product_id = p.id
                  LEFT JOIN categories c ON p.category_id = c.id
                  WHERE (o.category_id = :category_id OR c.id = :category_id OR c.parent_id = :category_id)";
    } else {
        $sql .= " WHERE 1=1";
    }
    
    $sql .= " AND s.id NOT IN (6, 7)"; // Exclude "معلق" and "مرفوض" statuses

    // Add filters
    if (!empty($client_id)) {
        $sql .= " AND o.client_id = :client_id";
    }
    if (!empty($job_id)) {
        // Filter by order's category (job_id = category_id on the order)
        $sql .= " AND o.category_id = :job_id";
    }
    if (!empty($order_id)) {
        $sql .= " AND o.id = :order_id";
    }
    if (!empty($status_id)) {
        $sql .= " AND o.status_id = :status_id";
    }
    
    // New filters
    if (!empty($order_date_from)) {
        $sql .= " AND DATE(o.order_date) >= :order_date_from";
    }
    if (!empty($order_date_to)) {
        $sql .= " AND DATE(o.order_date) <= :order_date_to";
    }
    if ($user_id_filter > 0) {
        $sql .= " AND o.user_id = :user_id_filter";
    }
    if (!empty($client_name)) {
        $sql .= " AND (o.client_name LIKE :client_name OR u.name LIKE :client_name)";
    }
    if (!empty($order_number)) {
        $sql .= " AND (o.serial LIKE :order_number OR o.id LIKE :order_number)";
    }
    if (!empty($address)) {
        $sql .= " AND o.address LIKE :address";
    }
    if ($is_scanned !== '' && $has_qr_columns) {
        $is_scanned_int = intval($is_scanned);
        $sql .= " AND o.is_scanned = :is_scanned";
    }
    if (!empty($phone)) {
        $sql .= " AND o.phone LIKE :phone";
    }
    
    // Sort order
    if (!empty($sort_order) && $sort_order !== '') {
        switch ($sort_order) {
            case 'id_desc':
                $sql .= " ORDER BY o.id DESC";
                break;
            case 'id_asc':
                $sql .= " ORDER BY o.id ASC";
                break;
            case 'date_desc':
                $sql .= " ORDER BY o.order_date DESC";
                break;
            case 'date_asc':
                $sql .= " ORDER BY o.order_date ASC";
                break;
            case 'total_desc':
                $sql .= " ORDER BY o.total DESC";
                break;
            case 'total_asc':
                $sql .= " ORDER BY o.total ASC";
                break;
            default:
                $sql .= " ORDER BY o.id DESC";
        }
    } else {
        // Default sort: newest first (id DESC)
        $sql .= " ORDER BY o.id DESC";
    }


    $stmt = $conn_pdo->prepare($sql);

    // if (!empty($user_id)) {
    //     $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    // }
    if (!empty($client_id)) {
        $stmt->bindParam(':client_id', $client_id, PDO::PARAM_INT);
    }
    if (!empty($job_id)) {
        $stmt->bindParam(':job_id', $job_id, PDO::PARAM_INT);
    }
    if (!empty($order_id)) {
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
    }
    if (!empty($status_id)) {
        $stmt->bindParam(':status_id', $status_id, PDO::PARAM_INT);
    }
    if ($category_id !== null && $category_id > 0) {
        $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
    }
    
    // Bind new filter parameters
    if (!empty($order_date_from)) {
        $stmt->bindParam(':order_date_from', $order_date_from, PDO::PARAM_STR);
    }
    if (!empty($order_date_to)) {
        $stmt->bindParam(':order_date_to', $order_date_to, PDO::PARAM_STR);
    }
    if ($user_id_filter > 0) {
        $stmt->bindParam(':user_id_filter', $user_id_filter, PDO::PARAM_INT);
    }
    if (!empty($client_name)) {
        $client_name_like = '%' . $client_name . '%';
        $stmt->bindParam(':client_name', $client_name_like, PDO::PARAM_STR);
    }
    if (!empty($order_number)) {
        $order_number_like = '%' . $order_number . '%';
        $stmt->bindParam(':order_number', $order_number_like, PDO::PARAM_STR);
    }
    if (!empty($address)) {
        $address_like = '%' . $address . '%';
        $stmt->bindParam(':address', $address_like, PDO::PARAM_STR);
    }
    if ($is_scanned !== '' && $has_qr_columns) {
        $is_scanned_int = intval($is_scanned);
        $stmt->bindParam(':is_scanned', $is_scanned_int, PDO::PARAM_INT);
    }
    if (!empty($phone)) {
        $phone_like = '%' . $phone . '%';
        $stmt->bindParam(':phone', $phone_like, PDO::PARAM_STR);
    }

    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch details for each order
    if (!empty($orders)) {
        $order_ids = array_column($orders, 'order_id');
        $placeholders = implode(',', array_fill(0, count($order_ids), '?'));

        $details_sql = "SELECT od.id, od.order_id, od.product_id, od.product_name_custom, COALESCE(p.name, od.product_name_custom) AS product_name, od.price, p.main_image ,od.note, od.attachment
                        FROM order_details od
                        LEFT JOIN products p ON od.product_id = p.id
                        WHERE od.order_id IN ($placeholders)";
        $details_stmt = $conn_pdo->prepare($details_sql);
        $details_stmt->execute($order_ids);
        $all_details = $details_stmt->fetchAll(PDO::FETCH_ASSOC);

        // Attachments: read from order_detail_attachments when table exists; otherwise old behavior (order_details.attachment only)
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
            // Set default values for QR columns if they don't exist
            if (!$has_qr_columns) {
                $order['is_scanned'] = 0;
                $order['scanned_by'] = null;
            }
        }
    }

    echo json_encode([
        'status' => 'success',
        'data'   => $orders
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
