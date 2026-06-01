<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

// Allow only POST method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.']);
    exit;
}

// Collect input
$user_id      = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$name         = isset($_POST['name']) ? trim($_POST['name']) : null;
$phone        = isset($_POST['phone']) ? str_replace(' ', '', trim($_POST['phone'])) : null;
$password_raw = isset($_POST['password']) ? trim($_POST['password']) : null;
$job_id       = isset($_POST['job_id']) ? intval($_POST['job_id']) : null;
$is_active    = isset($_POST['is_active']) ? intval($_POST['is_active']) : 1;
$mobile_token = isset($_POST['mobile_token']) ? trim($_POST['mobile_token']) : null;

if ($user_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid user ID.']);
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
        echo json_encode(['status' => 'error', 'message' => 'No fields to update.']);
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

    $params[':user_id'] = $user_id;

    $sql = "UPDATE users SET " . implode(", ", $fields) . ", updated_at = NOW() WHERE id = :user_id";
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute($params);

    if ($stmt->rowCount() === 0) {
        echo json_encode(['status' => 'error', 'message' => 'User not found or no changes made.']);
        exit;
    }

    // Fetch updated record
    $stmt_user = $conn_pdo->prepare("SELECT id, name, phone, job_id, image, mobile_token FROM users WHERE id = :id");
    $stmt_user->execute([':id' => $user_id]);
    $updated_user = $stmt_user->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'status'  => 'success',
        'message' => 'User updated successfully.',
        'data'    => $updated_user
    ]);

} catch (PDOException $e) {
    error_log("User Update Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
}
?>
