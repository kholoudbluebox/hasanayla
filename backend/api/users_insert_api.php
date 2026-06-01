<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

// Get and sanitize inputs
$name         = trim($_POST['name'] ?? '');
$phone        = str_replace(' ', '', trim($_POST['phone'] ?? ''));
$password_raw = trim($_POST['password'] ?? '');
$mobile_token = trim($_POST['mobile_token'] ?? '');
$user_type_id = !empty($_POST['user_type_id']) ? intval($_POST['user_type_id']) : 2;
$job_id       = !empty($_POST['job_id']) ? intval($_POST['job_id']) : null;
$car_number   = trim($_POST['car_number'] ?? '');
$car_type     = trim($_POST['car_type'] ?? '');
$is_active    = 1;
$created_by   = $_SESSION['id'] ?? null;

// Validate required fields
if (empty($name) || empty($phone) || empty($password_raw) || empty($job_id)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'الاسم والهاتف وكلمة المرور والوظيفة مطلوبة.']);
    exit;
}

// Handle image upload if provided
$image_file_name = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $image_file_name = upload_img($_FILES['image']['name'], $_FILES['image']['tmp_name']);
}

// Hash the password before storing
$password = password_hash($password_raw, PASSWORD_DEFAULT);

try {
    $is_driver = ($user_type_id === 5);

    if ($is_driver && (empty($car_number) || empty($car_type))) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'رقم السيارة ونوعها مطلوبان للسائق.']);
        exit;
    }

    // Check if phone already exists (not deleted)
    $stmt = $conn_pdo->prepare("SELECT id FROM users WHERE phone = :phone AND (is_deleted = 0 OR is_deleted IS NULL)");
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();
    if ($stmt->fetch()) {
        echo json_encode(['status' => 'exists', 'message' => 'رقم الهاتف هذا مستخدم من قبل.']);
        exit;
    }
    
    // Check if name already exists with another user (not deleted)
    $stmt_name = $conn_pdo->prepare("SELECT id, phone FROM users WHERE name = :name AND (is_deleted = 0 OR is_deleted IS NULL)");
    $stmt_name->bindParam(':name', $name);
    $stmt_name->execute();
    $existing_user = $stmt_name->fetch(PDO::FETCH_ASSOC);
    if ($existing_user) {
        echo json_encode(['status' => 'exists', 'message' => 'هذا الاسم مستخدم من قبل مستخدم آخر.']);
        exit;
    }

    // Insert the new user
    $stmt = $conn_pdo->prepare("
        INSERT INTO users (name, phone, password, image, mobile_token, user_type_id, job_id, car_number, car_type, created_by, is_active)
        VALUES (:name, :phone, :password, :image, :mobile_token, :user_type_id, :job_id, :car_number, :car_type, :created_by, :is_active)
    ");
    $stmt->execute([
        ':name'         => $name,
        ':phone'        => $phone,
        ':password'     => $password,
        ':image'        => $image_file_name,
        ':mobile_token' => $mobile_token,
        ':user_type_id' => $user_type_id,
        ':job_id'       => $job_id,
        ':car_number'   => $is_driver ? $car_number : null,
        ':car_type'     => $is_driver ? $car_type : null,
        ':created_by'   => $created_by,
        ':is_active'    => $is_active
    ]);

    $new_id = $conn_pdo->lastInsertId();

    echo json_encode([
        'status' => 'success',
        'data' => [
            'id'           => $new_id,
            'name'         => $name,
            'phone'        => $phone,
            'job_id'       => $job_id,
            'user_type_id' => $user_type_id,
            'image'        => $image_file_name,
            'is_active'    => $is_active
        ]
    ]);

} catch (PDOException $e) {
    error_log("Register User حدث خطأ غير متوقع. " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
?>
