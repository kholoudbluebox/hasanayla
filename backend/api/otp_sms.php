<?php
header('Content-Type: application/json');
include "../includes/functions.php";

global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

// Remove spaces from phone to match database format (same as login/signup APIs)
$phone = isset($_POST['phone']) ? str_replace(' ', '', trim($_POST['phone'])) : '';
$code = isset($_POST['code']) ? str_replace(' ', '', trim($_POST['code'])) : '';
$new_user = isset($_POST['new_user']) ? $_POST['new_user'] : null;
$client_name = isset($_POST['client_name']) ? $_POST['client_name'] : null;

if (empty($phone)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'رقم الهاتف مطلوب.']);
    exit;
}


if (strpos($code, '962') !== 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'يرجى إدخال رقم هاتف أردني صحيح.']);
    exit;
}

try {
    // Check if the client exists
    $stmt = $conn_pdo->prepare("SELECT id FROM users WHERE phone = ?");
    $stmt->execute([$phone]);
    $client = $stmt->fetch(PDO::FETCH_ASSOC);


    // Check if name already exists with another user (not deleted)
    $stmt_name = $conn_pdo->prepare("SELECT id, phone FROM users WHERE name = :name AND (is_deleted = 0 OR is_deleted IS NULL)");
    $stmt_name->bindParam(':name', $client_name);
    $stmt_name->execute();
    $existing_user = $stmt_name->fetch(PDO::FETCH_ASSOC);
    if ($existing_user) {
        echo json_encode(['status' => 'exists', 'message' => 'هذا الاسم مستخدم من قبل مستخدم آخر.']);
        exit;
    }

    // Generate a 6-digit OTP
    $otp = rand(100000, 999999);
    $message = "رمز التحقق الخاص بك: " . $otp;

    if(!$client && $new_user == 'true') { // signup flow
        // Send OTP via SMS
        $sms_response = send_sms($phone, $message);

        echo json_encode([
            'status' => 'success',
            'message' => 'تم إرسال رمز التحقق إلى هاتفك.',
            'otp' => $otp, // For testing purposes, remove in production
            'sms_response' => $sms_response, // For debugging
        ]);
    } elseif ($client && $new_user == 'false') { // reset password flow
        // Send OTP via SMS
        $sms_response = send_sms($phone, $message);

        echo json_encode([
            'status' => 'success',
            'message' => 'تم إرسال رمز التحقق إلى هاتفك.',
            'otp' => $otp, // For testing purposes, remove in production
            'sms_response' => $sms_response, // For debugging
            'client_id' => $client['id'] // Return client ID for further processing
        ]);
    } elseif ($client && $new_user == 'true') {
        // If the user is new, we can't store the OTP in the users table yet.
        // A better approach would be a separate table for OTPs: `otp_verifications` (phone, otp, created_at)
        // For now, to proceed, I will assume we only send OTPs to existing users.
        // This can be changed based on requirements for the signup flow.
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'رقم الهاتف مسجل مسبقاً. يرجى تسجيل الدخول.']);
        exit;
    }else{
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'لا يوجد حساب بهذا الرقم. يرجى إنشاء حساب جديد.']);
        exit;
    }


    

} catch (PDOException $e) {
    error_log("OTP SMS حدث خطأ غير متوقع. " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
?>