<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

// Static token for mobile app authentication
define('MOBILE_APP_TOKEN', 'AREvents_Mobile_App_Token_2024_Secure');

// This API is called when QR code is scanned
if ($_SERVER['REQUEST_METHOD'] !== 'GET' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

// Validate token from mobile app
$token = isset($_GET['token']) ? trim($_GET['token']) : (isset($_POST['token']) ? trim($_POST['token']) : '');
if (empty($token) || $token !== MOBILE_APP_TOKEN) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'انتهت صلاحية الجلسة. يرجى تسجيل الدخول مرة أخرى.']);
    exit;
}

$redemption_id = isset($_GET['redemption_id']) ? intval($_GET['redemption_id']) : (isset($_POST['redemption_id']) ? intval($_POST['redemption_id']) : 0);
$client_id = isset($_GET['client_id']) ? intval($_GET['client_id']) : (isset($_POST['client_id']) ? intval($_POST['client_id']) : 0);
$points = isset($_GET['points']) ? intval($_GET['points']) : (isset($_POST['points']) ? intval($_POST['points']) : 0);
$scanned_by_user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : (isset($_POST['user_id']) ? intval($_POST['user_id']) : 0);

if ($redemption_id <= 0 || $client_id <= 0 || $points <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'بيانات طلب الاستبدال غير صحيحة.']);
    exit;
}

// If user_id not provided, try to find an admin/employee for the conversation
// Otherwise default to 1 (system user)
if ($scanned_by_user_id <= 0) {
    // Try to find an admin/employee for category_id = 1 (general conversation)
    $find_admin_stmt = $conn_pdo->prepare("
        SELECT id FROM users 
        WHERE user_type_id IN (1, 2) 
        ORDER BY id ASC 
        LIMIT 1
    ");
    $find_admin_stmt->execute();
    $admin_data = $find_admin_stmt->fetch(PDO::FETCH_ASSOC);
    $scanned_by_user_id = $admin_data ? intval($admin_data['id']) : 1;
}

try {
    $conn_pdo->beginTransaction();
    
    // Get redemption record
    $stmt = $conn_pdo->prepare("
        SELECT id, client_id, redeemed_points, cash_value, status 
        FROM points_redemption_history 
        WHERE id = :redemption_id AND client_id = :client_id
        FOR UPDATE
    ");
    $stmt->execute([
        ':redemption_id' => $redemption_id,
        ':client_id' => $client_id
    ]);
    $redemption = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$redemption) {
        $conn_pdo->rollBack();
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'لم يتم العثور على طلب الاستبدال.']);
        exit;
    }
    
    // Check if already processed
    if ($redemption['status'] === 'completed') {
        $conn_pdo->rollBack();
        echo json_encode([
            'status' => 'success',
            'message' => 'تم استبدال هذه النقاط مسبقاً.',
            'data' => [
                'redemption_id' => $redemption_id,
                'status' => 'completed',
                'cash_value' => $redemption['cash_value']
            ]
        ]);
        exit;
    }
    
    // Verify points match
    if ($redemption['redeemed_points'] != $points) {
        $conn_pdo->rollBack();
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'عدد النقاط لا يطابق طلب الاستبدال.']);
        exit;
    }
    
    // Get user current balance
    $user_stmt = $conn_pdo->prepare("SELECT points_balance FROM users WHERE id = :client_id FOR UPDATE");
    $user_stmt->execute([':client_id' => $client_id]);
    $user = $user_stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        $conn_pdo->rollBack();
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'لم يتم العثور على المستخدم.']);
        exit;
    }
    
    $current_balance = (int)($user['points_balance'] ?? 0);
    
    // Deduct points
    $new_balance = max(0, $current_balance - $points);
    $update_user = $conn_pdo->prepare("UPDATE users SET points_balance = :points_balance WHERE id = :client_id");
    $update_user->execute([
        ':points_balance' => $new_balance,
        ':client_id' => $client_id
    ]);
    
    // Update redemption status
    $update_redemption = $conn_pdo->prepare("
        UPDATE points_redemption_history 
        SET status = 'completed', updated_at = NOW() 
        WHERE id = :redemption_id
    ");
    $update_redemption->execute([':redemption_id' => $redemption_id]);
    
    // Send confirmation message to user
    $conv_stmt = $conn_pdo->prepare("
        SELECT id FROM conversations 
        WHERE client_id = :client_id AND category_id = 4 
        LIMIT 1
    ");
    $conv_stmt->execute([':client_id' => $client_id]);
    $conversation = $conv_stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($conversation) {
        $conversation_id = $conversation['id'];
        $cash_value = $redemption['cash_value'];
        $confirmation_msg = "تم تحويل المبلغ ({$cash_value} د.أ) بنجاح. تم خصم {$points} نقطة من رصيدك. الرصيد الجديد: {$new_balance} نقطة";
        $confirmation_msg_en = "Amount ({$cash_value} JOD) transferred successfully. {$points} points were deducted. New balance: {$new_balance} points";
        
        $msg_stmt = $conn_pdo->prepare("
            INSERT INTO conversation_replies 
            (conversation_id, sender_id, created_by, message_type, message, created_at)
            VALUES (:conversation_id, :sender_id, :created_by, 'text', :message, NOW())
        ");
        $msg_stmt->execute([
            ':conversation_id' => $conversation_id,
            ':sender_id' => $scanned_by_user_id, // User who scanned the QR code
            ':created_by' => $scanned_by_user_id, // User who scanned the QR code
            ':message' => $confirmation_msg
        ]);
    }
    
    $conn_pdo->commit();
    
    // Mobile notifications: client (confirmation) + admin/user (QR scanned / redemption completed)
    if ($conversation) {
        $conversation_id = (int)$conversation['id'];
        $client_token_stmt = $conn_pdo->prepare("SELECT mobile_token FROM users WHERE id = :client_id AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null'");
        $client_token_stmt->execute([':client_id' => $client_id]);
        $client_tok_row = $client_token_stmt->fetch(PDO::FETCH_ASSOC);
        if ($client_tok_row && !empty(trim($client_tok_row['mobile_token'] ?? ''))) {
            $clientNotify = api_push_notification(
                'تم استبدال النقاط',
                'Points redeemed',
                $confirmation_msg,
                $confirmation_msg_en,
                ['conversation_id' => $conversation_id]
            );
            sendMobileNotification($clientNotify, trim($client_tok_row['mobile_token']), 'conversation_id', $conversation_id);
        }
        $admin_user_sql = "SELECT mobile_token FROM users WHERE (user_type_id = 1 OR (user_type_id = 2 AND job_id = 4)) AND mobile_token IS NOT NULL AND mobile_token != '' AND mobile_token != 'null' AND (is_deleted = 0 OR is_deleted IS NULL) AND (is_blocked = 0 OR is_blocked IS NULL)";
        $admin_user_stmt = $conn_pdo->query($admin_user_sql);
        if ($admin_user_stmt) {
            while ($staff = $admin_user_stmt->fetch(PDO::FETCH_ASSOC)) {
                $tok = trim($staff['mobile_token'] ?? '');
                if ($tok) {
                    $formatted_amount = number_format($redemption['cash_value'], 2, '.', '');
                    $staffNotify = api_push_notification(
                        'استبدال نقاط',
                        'Points redemption',
                        'تم استبدال نقاط العميل بنجاح (مسح QR). المبلغ: ' . $formatted_amount . ' د.أ',
                        'Client points redeemed successfully (QR scan). Amount: ' . $formatted_amount . ' JOD',
                        ['conversation_id' => $conversation_id]
                    );
                    sendMobileNotification($staffNotify, $tok, 'conversation_id', $conversation_id);
                }
            }
        }
    }
    
    echo json_encode([
        'status' => 'success',
        'message' => 'تم استبدال النقاط بنجاح.',
        'data' => [
            'redemption_id' => $redemption_id,
            'points_deducted' => $points,
            'cash_value' => number_format($redemption['cash_value'], 2, '.', ''),
            'new_balance' => $new_balance,
            'confirmation_sent' => $conversation ? true : false
        ]
    ]);
    
} catch (PDOException $e) {
    $conn_pdo->rollBack();
    error_log("Points Redeem QR حدث خطأ غير متوقع. " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}

