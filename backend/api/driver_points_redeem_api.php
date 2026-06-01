<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
ini_set('log_errors', 1);

include "../includes/functions.php";
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
ob_clean();

header('Content-Type: application/json; charset=utf-8');
global $conn_pdo;

$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$points_to_redeem = isset($_POST['points']) ? intval($_POST['points']) : 0;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

if ($user_id <= 0 || $points_to_redeem <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'عدد النقاط مطلوب.']);
    exit;
}

if ($points_to_redeem < 100) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'الحد الأدنى لاستبدال النقاط هو 100 نقطة.']);
    exit;
}

if ($points_to_redeem % 100 !== 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'يجب أن يكون عدد النقاط من مضاعفات 100.']);
    exit;
}

try {
    $check_table = $conn_pdo->query("SHOW TABLES LIKE 'driver_points_redemption_history'");
    if (!$check_table || $check_table->rowCount() === 0) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'تعذر تحميل سجل الاستبدال. يرجى المحاولة لاحقاً.']);
        exit;
    }

    $conn_pdo->beginTransaction();

    $stmt = $conn_pdo->prepare("SELECT id, user_type_id, points_balance FROM users WHERE id = :user_id FOR UPDATE");
    $stmt->execute([':user_id' => $user_id]);
    $driver = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$driver || (int)$driver['user_type_id'] !== 5) {
        $conn_pdo->rollBack();
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'بيانات السائق غير صحيحة.']);
        exit;
    }

    $current_balance = (int)($driver['points_balance'] ?? 0);
    if ($current_balance <= 0) {
        $conn_pdo->rollBack();
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'لا يوجد رصيد نقاط كافٍ للاستبدال.']);
        exit;
    }

    if ($points_to_redeem > $current_balance) {
        $conn_pdo->rollBack();
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'رصيدك من النقاط غير كافٍ لإتمام هذه العملية.']);
        exit;
    }

    $cash_value = ($points_to_redeem / 100) * 5;
    $redemption_date = date('Y-m-d H:i:s');

    $insert_stmt = $conn_pdo->prepare("
        INSERT INTO driver_points_redemption_history
        (driver_id, redeemed_points, cash_value, redemption_date, status, qr_code_data, created_at, updated_at)
        VALUES (:driver_id, :redeemed_points, :cash_value, :redemption_date, 'pending', :qr_code_data, NOW(), NOW())
    ");
    $insert_stmt->execute([
        ':driver_id' => $user_id,
        ':redeemed_points' => $points_to_redeem,
        ':cash_value' => $cash_value,
        ':redemption_date' => $redemption_date,
        ':qr_code_data' => json_encode([
            'driver_id' => $user_id,
            'points' => $points_to_redeem,
            'redemption_date' => $redemption_date
        ], JSON_UNESCAPED_UNICODE)
    ]);

    $redemption_id = (int)$conn_pdo->lastInsertId();

    $base_url = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $base_url .= '://' . $_SERVER['HTTP_HOST'];
    $api_path = str_replace(Root, '', API_BASE);
    $qr_api_url = $base_url . '/' . $api_path . "driver_points_redeem_qr_api.php?redemption_id=$redemption_id&driver_id=$user_id&points=$points_to_redeem";
    $qr_image_external_url = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($qr_api_url);

    $target_dir = UPLOAD;
    if (!file_exists($target_dir)) {
        @mkdir($target_dir, 0777, true);
    }

    $qr_file_name = 'driver_qr_redemption_' . $redemption_id . '_' . time() . '.png';
    $qr_file_path = $target_dir . $qr_file_name;
    $qr_image_data = @file_get_contents($qr_image_external_url);
    $qr_image_url = $qr_image_external_url;

    if ($qr_image_data !== false && @file_put_contents($qr_file_path, $qr_image_data) !== false) {
        $qr_image_url = $qr_file_name;
    } else {
        $qr_file_name = null;
    }

    $update_qr = $conn_pdo->prepare("
        UPDATE driver_points_redemption_history
        SET qr_code_data = :qr_code_data, updated_at = NOW()
        WHERE id = :redemption_id
    ");
    $update_qr->execute([
        ':qr_code_data' => json_encode([
            'qr_api_url' => $qr_api_url,
            'qr_image_url' => $qr_image_url,
            'qr_file_name' => $qr_file_name
        ], JSON_UNESCAPED_UNICODE),
        ':redemption_id' => $redemption_id
    ]);

    // Send redemption request into chat like client flow (category_id = 4)
    $conv_stmt = $conn_pdo->prepare("
        SELECT id
        FROM conversations
        WHERE client_id = :driver_id AND category_id = 4
        LIMIT 1
    ");
    $conv_stmt->execute([':driver_id' => $user_id]);
    $conversation = $conv_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$conversation) {
        $find_admin = $conn_pdo->prepare("
            SELECT id
            FROM users
            WHERE job_id = 4 AND user_type_id = 2
            LIMIT 1
        ");
        $find_admin->execute();
        $admin_data = $find_admin->fetch(PDO::FETCH_ASSOC);
        $admin_user_id = $admin_data ? (int)$admin_data['id'] : 1;

        $create_conv = $conn_pdo->prepare("
            INSERT INTO conversations (client_id, user_id, category_id, created_at)
            VALUES (:client_id, :user_id, 4, NOW())
        ");
        $create_conv->execute([
            ':client_id' => $user_id,
            ':user_id' => $admin_user_id
        ]);
        $conversation_id = (int)$conn_pdo->lastInsertId();
    } else {
        $conversation_id = (int)$conversation['id'];
    }

    if ($conversation_id > 0) {
        $message_text = "طلب استرداد نقاط\nالنقاط: {$points_to_redeem} نقطة\nالقيمة: {$cash_value} د.أ\n\nيرجى مسح رمز QR لإتمام العملية:";
        $attachment_path = $qr_file_name ? $qr_file_name : ('external:' . $qr_image_external_url);

        $msg_stmt = $conn_pdo->prepare("
            INSERT INTO conversation_replies
            (conversation_id, sender_id, created_by, message_type, message, attachment_path, created_at)
            VALUES (:conversation_id, :sender_id, :created_by, 'text', :message, :attachment_path, NOW())
        ");
        $msg_stmt->execute([
            ':conversation_id' => $conversation_id,
            ':sender_id' => $user_id,
            ':created_by' => $user_id,
            ':message' => $message_text,
            ':attachment_path' => $attachment_path
        ]);
    }

    $conn_pdo->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'تم إنشاء طلب استبدال السائق بنجاح.',
        'data' => [
            'redemption_id' => $redemption_id,
            'points_redeemed' => $points_to_redeem,
            'cash_value' => number_format($cash_value, 2, '.', ''),
            'qr_url' => $qr_api_url,
            'qr_image_url' => $qr_image_url
        ]
    ]);
} catch (PDOException $e) {
    if ($conn_pdo->inTransaction()) {
        $conn_pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
?>
