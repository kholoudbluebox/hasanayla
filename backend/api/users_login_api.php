<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

// Allow only POST method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

// Collect input - remove spaces from phone to match signup API format
$phone = isset($_POST['phone']) ? str_replace(' ', '', trim($_POST['phone'])) : '';
$password_raw   = isset($_POST['password']) ? trim($_POST['password']) : '';
$mobile_token   = isset($_POST['mobile_token']) ? trim($_POST['mobile_token']) : '';

if (empty($phone)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'ادخل رقم الهاتف.']);
    exit;
}

try {
    // Find user by phone only, exclude deleted accounts
    $sql = "SELECT id, name, phone, password, notification_password, image, job_id, mobile_token, is_blocked, user_type_id, is_active
            FROM users
            WHERE phone = :phone AND (is_deleted = 0 OR is_deleted IS NULL)
            LIMIT 1";
    $stmt = $conn_pdo->prepare($sql);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // If no account found
    if (!$user) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'لم يتم العثور على حسابك قم بانشاء حساب جديد.']);
        exit;
    }

    // Check if user is active
    if (isset($user['is_active']) && $user['is_active'] == 0) {
        http_response_code(403);
        echo json_encode([
            'status' => 'error',
            'message' => 'تم إلغاء تفعيل حسابك. يرجى الاتصال بالمسؤول.'
        ]);
        exit;
    }

    // If password not set yet
    if (empty($user['password'])) {
        echo json_encode([
            'status' => 'need_password',
            'message' => 'ادخل كلمة مرور لحسابك.',
            'data' => [
                'id'                     => $user['id'],
                'name'                   => $user['name'],
                'phone'                  => $user['phone'],
                'image'                  => $user['image'],
                'job_id'                 => $user['job_id'],
                'user_type_id'           => $user['user_type_id'],
                'token'                  => $user['mobile_token'] ?? '',
                'is_blocked'             => $user['is_blocked'] ?? 0,
                'notification_password'  => $user['notification_password'] ?? null,
                'is_active'              => $user['is_active'] ?? 1
            ]
        ]);
        exit;
    }

    // Require password entry
    if (empty($password_raw)) {
        echo json_encode([
            'status' => 'need_password_entry',
            'message' => 'الرجاء ادخل كلمة المرور الخاصة بك.'
        ]);
        exit;
    }

    // Verify password
    if (password_verify($password_raw, $user['password'])) {
        // Double check is_active before allowing login
        if (isset($user['is_active']) && $user['is_active'] == 0) {
            http_response_code(403);
            echo json_encode([
                'status' => 'error',
                'message' => 'تم إلغاء تفعيل حسابك. يرجى الاتصال بالمسؤول.'
            ]);
            exit;
        }
        
        // Successful login
        //fetch conversation id where user_id = user id and category id = 4 and user_type_id = 3
        $conv_stmt = $conn_pdo->prepare("SELECT conversations.id FROM conversations inner join users on conversations.client_id = users.id WHERE conversations.client_id = :user_id AND conversations.category_id = 4 AND users.user_type_id = 3 LIMIT 1");
        $conv_stmt->bindParam(':user_id', $user['id']);
        $conv_stmt->execute();
        $conv_data = $conv_stmt->fetch(PDO::FETCH_ASSOC);
        $conv_id = ($conv_data && isset($conv_data['id'])) ? $conv_data['id'] : null;
        echo json_encode([
            'status' => 'success',
            'message' => 'تم تسجيل الدخول بنجاح.',
            'data' => [
                'id'                     => $user['id'],
                'name'                   => $user['name'],
                'phone'                  => $user['phone'],
                'image'                  => $user['image'],
                'job_id'                 => $user['job_id'],
                'user_type_id'           => $user['user_type_id'],
                'token'                  => $user['mobile_token'] ?? '',
                'is_blocked'             => $user['is_blocked'] ?? 0,
                'notification_password'  => $user['notification_password'] ?? null,
                'is_active'              => $user['is_active'] ?? 1,
                'print_conversation_id'  => $conv_id
            ]
        ]);

        // Optionally update mobile token
        if (!empty($mobile_token)) {
            $update_sql = "UPDATE users SET mobile_token = :mobile_token WHERE id = :id";
            $update_stmt = $conn_pdo->prepare($update_sql);
            $update_stmt->bindParam(':mobile_token', $mobile_token);
            $update_stmt->bindParam(':id', $user['id']);
            $update_stmt->execute();
        }

    } else {
        http_response_code(401);
        echo json_encode([
            'status' => 'error',
            'message' => 'كلمة المرور غير صحيحة. حاول مرة اخرى.'
        ]);
        exit;
    }

} catch (PDOException $e) {
    error_log("Login حدث خطأ غير متوقع. " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى. حاول مرة اخرى.']);
}
?>
