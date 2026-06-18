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
                                           AND COLUMN_NAME IN ('driver_id', 'driver_assignment_status', 'driver_rejections', 'driver_returns')";
    $check_driver_assignment_stmt = $conn_pdo->query($check_driver_assignment_cols_sql);
    $driver_assignment_col_check = $check_driver_assignment_stmt->fetch(PDO::FETCH_ASSOC);
    $has_driver_assignment_columns = (($driver_assignment_col_check['col_count'] ?? 0) == 4);

    $check_driver_car_cols_sql = "SELECT COUNT(*) as col_count
                                  FROM INFORMATION_SCHEMA.COLUMNS
                                  WHERE TABLE_SCHEMA = DATABASE()
                                    AND TABLE_NAME = 'users'
                                    AND COLUMN_NAME IN ('car_number', 'car_type')";
    $check_driver_car_stmt = $conn_pdo->query($check_driver_car_cols_sql);
    $driver_car_col_check = $check_driver_car_stmt->fetch(PDO::FETCH_ASSOC);
    $has_driver_car_columns = (($driver_car_col_check['col_count'] ?? 0) == 2);
    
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
    $driver_id_filter = isset($_POST['driver_id']) ? intval($_POST['driver_id']) : 0;
    $driver_car_number = isset($_POST['driver_car_number']) ? trim($_POST['driver_car_number']) : '';
    $driver_car_type = isset($_POST['driver_car_type']) ? trim($_POST['driver_car_type']) : '';
    
    // Debug: Log sort_order if needed
    // error_log("Sort Order Parameter: " . $sort_order);
    
    // Base query - conditionally include QR columns
    $qr_columns = $has_qr_columns ? "o.is_scanned, o.scanned_by, " : "";
    $potential_driver_ids_column = $has_potential_driver_ids ? "o.potential_driver_ids, " : "";
    $driver_assignment_columns = $has_driver_assignment_columns ? "o.driver_id, o.driver_assignment_status, o.driver_rejections, o.driver_returns, " : "";
    $driver_profile_columns = $has_driver_car_columns
        ? "ud.phone AS driver_phone, ud.car_type AS driver_car_type, ud.car_number AS driver_car_number, "
        : "ud.phone AS driver_phone, NULL AS driver_car_type, NULL AS driver_car_number, ";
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
                   o.period,
                   o.period_date,
                   s.name AS status_name,
                   s.color AS status_color,
                   ud.name AS driver_name,
                   o.status_id,
                   o.payment_method_id,
                   pm.name AS payment_method_name,
                   o.serial,
                   o.qr_image,
                   o.latitude,
                   o.longitude,
                   " . $qr_columns . $potential_driver_ids_column . $driver_assignment_columns . $driver_profile_columns . "o.reject_reason,
                   o.created_at,
                   o.updated_at
            FROM orders o
            LEFT JOIN users u ON o.client_id = u.id
            LEFT JOIN users us ON o.user_id = us.id
            LEFT JOIN users ud ON o.driver_id = ud.id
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
    
    // Staff/admin lists hide pending/rejected by default; clients and admin dashboard can include them
    $include_pending = isset($_POST['include_pending']) ? intval($_POST['include_pending']) : 0;
    if (empty($client_id)) {
        if ($include_pending === 1) {
            $sql .= " AND s.id NOT IN (7)"; // Admin dashboard: show pending shop/chat orders, hide rejected
        } else {
            $sql .= " AND s.id NOT IN (6, 7)"; // Exclude "معلق" and "مرفوض" statuses
        }
    }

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
        // Order number exact search with serial priority:
        // if serial exists, match serial only; otherwise fallback to order id.
        $sql .= " AND (
                    CAST(o.serial AS CHAR) = :order_number_exact
                    OR (
                        CAST(o.id AS CHAR) = :order_number_exact
                        AND NOT EXISTS (
                            SELECT 1
                            FROM orders o2
                            WHERE CAST(o2.serial AS CHAR) = :order_number_exact
                        )
                    )
                 )";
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
    if ($driver_id_filter > 0) {
        $sql .= " AND o.driver_id = :driver_id_filter";
    }
    if ($has_driver_car_columns && !empty($driver_car_number)) {
        $sql .= " AND ud.car_number LIKE :driver_car_number";
    }
    if ($has_driver_car_columns && !empty($driver_car_type)) {
        $sql .= " AND ud.car_type LIKE :driver_car_type";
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
        $stmt->bindParam(':order_number_exact', $order_number, PDO::PARAM_STR);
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
    if ($driver_id_filter > 0) {
        $stmt->bindParam(':driver_id_filter', $driver_id_filter, PDO::PARAM_INT);
    }
    if ($has_driver_car_columns && !empty($driver_car_number)) {
        $driver_car_number_like = '%' . $driver_car_number . '%';
        $stmt->bindParam(':driver_car_number', $driver_car_number_like, PDO::PARAM_STR);
    }
    if ($has_driver_car_columns && !empty($driver_car_type)) {
        $driver_car_type_like = '%' . $driver_car_type . '%';
        $stmt->bindParam(':driver_car_type', $driver_car_type_like, PDO::PARAM_STR);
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

        $driver_names_by_id = [];
        if ($has_driver_assignment_columns) {
            $driver_history_ids = [];
            foreach ($orders as $order_row) {
                if (!empty($order_row['driver_rejections'])) {
                    $decoded_rejections = json_decode($order_row['driver_rejections'], true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_rejections)) {
                        foreach ($decoded_rejections as $rejection_entry) {
                            $rejection_driver_id = (int)($rejection_entry['driver_id'] ?? 0);
                            if ($rejection_driver_id > 0) {
                                $driver_history_ids[] = $rejection_driver_id;
                            }
                        }
                    }
                }

                if (!empty($order_row['driver_returns'])) {
                    $decoded_returns = json_decode($order_row['driver_returns'], true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_returns)) {
                        foreach ($decoded_returns as $return_entry) {
                            $return_driver_id = (int)($return_entry['driver_id'] ?? 0);
                            if ($return_driver_id > 0) {
                                $driver_history_ids[] = $return_driver_id;
                            }
                        }
                    }
                }
            }

            $driver_history_ids = array_values(array_unique($driver_history_ids));
            if (!empty($driver_history_ids)) {
                $driver_name_placeholders = implode(',', array_fill(0, count($driver_history_ids), '?'));
                $driver_names_stmt = $conn_pdo->prepare("SELECT id, name FROM users WHERE id IN ($driver_name_placeholders)");
                $driver_names_stmt->execute($driver_history_ids);
                while ($driver_name_row = $driver_names_stmt->fetch(PDO::FETCH_ASSOC)) {
                    $driver_names_by_id[(int)$driver_name_row['id']] = $driver_name_row['name'];
                }
            }
        }

        foreach ($orders as &$order) {
            $order['details'] = $details_by_order[$order['order_id']] ?? [];
            $status_id_value = isset($order['status_id']) ? intval($order['status_id']) : 0;
            if ($status_id_value === 1) {
                $order['status_name'] = 'جاري العمل';
            } elseif ($status_id_value === 2) {
                $order['status_name'] = 'جاهز';
            } elseif ($status_id_value === 4) {
                $order['status_name'] = 'تم الاستلام';
            } elseif ($status_id_value === 5) {
                $order['status_name'] = 'ملغي';
            } elseif ($status_id_value === 6) {
                $order['status_name'] = 'معلق';
            } elseif ($status_id_value === 7) {
                $order['status_name'] = 'مرفوض';
            } elseif ($status_id_value === 8) {
                $order['status_name'] = 'تم الحجز';
            } elseif ($status_id_value === 9) {
                $order['status_name'] = 'جاري التوصيل داخلي';
            } elseif ($status_id_value === 10) {
                $order['status_name'] = 'جاري التوصيل خارجي';
            }
            $period_value = isset($order['period']) ? intval($order['period']) : 0;
            if ($period_value === 1) {
                $order['period_name'] = 'صباحي';
            } elseif ($period_value === 2) {
                $order['period_name'] = 'مسائي';
            } elseif ($period_value === 3) {
                $order['period_name'] = 'صباحا + مساءا';
            } else {
                $order['period_name'] = null;
            }
            // Set default values for QR columns if they don't exist
            if (!$has_qr_columns) {
                $order['is_scanned'] = 0;
                $order['scanned_by'] = null;
            }
            if ($has_potential_driver_ids) {
                $decoded_potential_driver_ids = [];
                if (!empty($order['potential_driver_ids'])) {
                    $decoded_value = json_decode($order['potential_driver_ids'], true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_value)) {
                        $decoded_potential_driver_ids = array_values($decoded_value);
                    }
                }
                $order['potential_driver_ids'] = $decoded_potential_driver_ids;
            } else {
                $order['potential_driver_ids'] = [];
            }

            if ($has_driver_assignment_columns) {
                $decoded_driver_rejections = [];
                if (!empty($order['driver_rejections'])) {
                    $decoded_rejections = json_decode($order['driver_rejections'], true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_rejections)) {
                        foreach ($decoded_rejections as $rejection_entry) {
                            $rejection_driver_id = (int)($rejection_entry['driver_id'] ?? 0);
                            $rejection_entry['driver_name'] = $driver_names_by_id[$rejection_driver_id] ?? null;
                            $decoded_driver_rejections[] = $rejection_entry;
                        }
                    }
                }

                $decoded_driver_returns = [];
                if (!empty($order['driver_returns'])) {
                    $decoded_returns = json_decode($order['driver_returns'], true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_returns)) {
                        foreach ($decoded_returns as $return_entry) {
                            $return_driver_id = (int)($return_entry['driver_id'] ?? 0);
                            $return_entry['driver_name'] = $driver_names_by_id[$return_driver_id] ?? null;
                            $decoded_driver_returns[] = $return_entry;
                        }
                    }
                }

                $order['driver_id'] = $order['driver_id'] !== null ? (int)$order['driver_id'] : null;
                $order['driver_assignment_status'] = $order['driver_assignment_status'] ?? 'pending';
                $order['driver_rejections'] = $decoded_driver_rejections;
                $order['driver_returns'] = $decoded_driver_returns;
            } else {
                $order['driver_id'] = null;
                $order['driver_assignment_status'] = 'pending';
                $order['driver_rejections'] = [];
                $order['driver_returns'] = [];
            }
        }
    }

    echo json_encode([
        'status' => 'success',
        'data'   => $orders
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
