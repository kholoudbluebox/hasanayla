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

// Collect input
$user_id      = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$name         = isset($_POST['name']) ? trim($_POST['name']) : null;
$phone        = isset($_POST['phone']) ? str_replace(' ', '', trim($_POST['phone'])) : null;
$password_raw = isset($_POST['password']) ? trim($_POST['password']) : null;
$job_id       = isset($_POST['job_id']) ? intval($_POST['job_id']) : null;
$user_type_id = isset($_POST['user_type_id']) ? intval($_POST['user_type_id']) : null;
$has_car_number = array_key_exists('car_number', $_POST);
$car_number     = $has_car_number ? trim($_POST['car_number']) : null;
$has_car_type   = array_key_exists('car_type', $_POST);
$car_type       = $has_car_type ? trim($_POST['car_type']) : null;
$is_active    = isset($_POST['is_active']) ? intval($_POST['is_active']) : 1;
$mobile_token = isset($_POST['mobile_token']) ? trim($_POST['mobile_token']) : null;

if ($user_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'بيانات المستخدم غير صحيحة.']);
    exit;
}

$image_name = null;

// Handle image upload if provided
if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {
    $file_tmp  = $_FILES["image"]["tmp_name"];
    $ext       = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    $unique    = time() . "_" . uniqid() . "." . $ext;
    $target    = UPLOAD . $unique;

    $image_info = getimagesize($file_tmp);
    $width  = $image_info[0] ?? 0;
    $height = $image_info[1] ?? 0;
    $size   = filesize($file_tmp);

    if ($width >= 50 && $height >= 50) {
        if ($size < 102400) {
            move_uploaded_file($file_tmp, $target);
        } else {
            resize_and_compress($file_tmp, $target, $image_info['mime'], 1200, 80);
        }
        $image_name = $unique;
    }
}

try {
    $stmt_existing = $conn_pdo->prepare("SELECT id, user_type_id, car_number, car_type FROM users WHERE id = :id LIMIT 1");
    $stmt_existing->execute([':id' => $user_id]);
    $existing_user = $stmt_existing->fetch(PDO::FETCH_ASSOC);

    if (!$existing_user) {
        echo json_encode(['status' => 'error', 'message' => 'لم يتم العثور على المستخدم أو لم يتم إجراء تغييرات.']);
        exit;
    }

    $effective_user_type_id = $user_type_id !== null && $user_type_id > 0
        ? $user_type_id
        : intval($existing_user['user_type_id'] ?? 0);

    $is_driver = ($effective_user_type_id === 5);

    $effective_car_number = $has_car_number ? $car_number : ($existing_user['car_number'] ?? null);
    $effective_car_type = $has_car_type ? $car_type : ($existing_user['car_type'] ?? null);

    if ($is_driver && (empty($effective_car_number) || empty($effective_car_type))) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'رقم السيارة ونوعها مطلوبان للسائق.']);
        exit;
    }

    $fields = [];
    $params = [];

    if ($name !== null) {
        $fields[] = "name = :name";
        $params[':name'] = $name;
    }
    if ($phone !== null) {
        $fields[] = "phone = :phone";
        $params[':phone'] = $phone;
    }
    if ($password_raw !== null && $password_raw !== '') {
        $fields[] = "password = :password";
        $params[':password'] = password_hash($password_raw, PASSWORD_DEFAULT);
    }
    if ($job_id !== null) {
        $fields[] = "job_id = :job_id";
        $params[':job_id'] = $job_id;
    }
    if ($user_type_id !== null && $user_type_id > 0) {
        $fields[] = "user_type_id = :user_type_id";
        $params[':user_type_id'] = $user_type_id;
    }
    if ($has_car_number) {
        $fields[] = "car_number = :car_number";
        $params[':car_number'] = $car_number !== '' ? $car_number : null;
    }
    if ($has_car_type) {
        $fields[] = "car_type = :car_type";
        $params[':car_type'] = $car_type !== '' ? $car_type : null;
    }
    if ($is_active !== null) {
        $fields[] = "is_active = :is_active";
        $params[':is_active'] = $is_active;
    }
    if ($mobile_token !== null) {
        $fields[] = "mobile_token = :mobile_token";
        $params[':mobile_token'] = $mobile_token;
    }
    if ($image_name !== null) {
        $fields[] = "image = :image";
        $params[':image'] = $image_name;
    }

    if (empty($fields)) {
        echo json_encode(['status' => 'error', 'message' => 'لم يتم إدخال أي تغييرات.']);
        exit;
    }

    // Check if phone already exists with another user (not deleted, not current user)
    if ($phone !== null) {
        $stmt_check_phone = $conn_pdo->prepare("SELECT id FROM users WHERE phone = :phone AND id != :user_id AND (is_deleted = 0 OR is_deleted IS NULL)");
        $stmt_check_phone->execute([':phone' => $phone, ':user_id' => $user_id]);
        if ($stmt_check_phone->fetch()) {
            echo json_encode(['status' => 'exists', 'message' => 'رقم الهاتف هذا مستخدم من قبل.']);
            exit;
        }
    }
    
    // Skip name-uniqueness check when editing user (allowed in users.php edit flow)
    // Name check is only enforced on insert (users_insert_api.php).

    if (!$is_driver && $user_type_id !== null && $user_type_id > 0) {
        if ($has_car_number) {
            $params[':car_number'] = null;
        } else {
            $fields[] = "car_number = :reset_car_number";
            $params[':reset_car_number'] = null;
        }

        if ($has_car_type) {
            $params[':car_type'] = null;
        } else {
            $fields[] = "car_type = :reset_car_type";
            $params[':reset_car_type'] = null;
        }
    }

    $params[':user_id'] = $user_id;

    $sql = "UPDATE users SET " . implode(", ", $fields) . ", updated_at = NOW() WHERE id = :user_id";
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute($params);

    if ($stmt->rowCount() === 0) {
        echo json_encode(['status' => 'error', 'message' => 'لم يتم العثور على المستخدم أو لم يتم إجراء تغييرات.']);
        exit;
    }

    // Fetch updated record
    $stmt_user = $conn_pdo->prepare("SELECT id, name, phone, job_id, image, mobile_token FROM users WHERE id = :id");
    $stmt_user->execute([':id' => $user_id]);
    $updated_user = $stmt_user->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'status'  => 'success',
        'message' => 'تم تحديث بيانات المستخدم بنجاح.',
        'data'    => $updated_user
    ]);

} catch (PDOException $e) {
    error_log("User Update حدث خطأ غير متوقع. " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
?>
