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
    echo json_encode(['status' => 'error', 'message' => 'Only POST allowed']);
    exit;
}

// Get and sanitize inputs
$name         = trim($_POST['name'] ?? '');
$phone        = str_replace(' ', '', trim($_POST['phone'] ?? ''));
$password_raw = trim($_POST['password'] ?? '');
$mobile_token = trim($_POST['mobile_token'] ?? '');
$user_type_id = trim($_POST['user_type_id'] ?? 3); // Default: client
$job_id       = !empty($_POST['job_id']) ? intval($_POST['job_id']) : null;
$is_active    = 1;
$created_by   = $_SESSION['id'] ?? null;

// Validate required fields
if (empty($name) || empty($phone) || empty($password_raw)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Name, phone, and password are required']);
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
        echo json_encode(['status' => 'exists', 'message' => 'اسم العميل هذا مستخدم من قبل عميل آخر.']);
        exit;
    }
    
    // If phone exists but account is deleted, restore it instead of creating new
    $stmt_deleted = $conn_pdo->prepare("SELECT id FROM users WHERE phone = :phone AND is_deleted = 1");
    $stmt_deleted->bindParam(':phone', $phone);
    $stmt_deleted->execute();
    $deleted_user = $stmt_deleted->fetch(PDO::FETCH_ASSOC);
    
    if ($deleted_user) {
        // Restore deleted account
        $restore_stmt = $conn_pdo->prepare("
            UPDATE users 
            SET name = :name, password = :password, image = :image, mobile_token = :mobile_token, 
                user_type_id = :user_type_id, job_id = :job_id, created_by = :created_by, 
                blocked_by = :blocked_by, is_active = :is_active, is_deleted = 0, updated_at = NOW()
            WHERE id = :id
        ");
        $restore_stmt->execute([
            ':name'         => $name,
            ':password'     => $password,
            ':image'        => $image_file_name,
            ':mobile_token' => $mobile_token,
            ':user_type_id' => $user_type_id,
            ':job_id'       => $job_id,
            ':created_by'   => $created_by,
            ':blocked_by'   => 0,
            ':is_active'    => $is_active,
            ':id'           => $deleted_user['id']
        ]);
        $new_id = $deleted_user['id'];
        
        // Continue with conversation creation below
        goto create_conversations;
    }

    // Insert the new user
    $stmt = $conn_pdo->prepare("
        INSERT INTO users (name, phone, password, image, mobile_token, user_type_id, job_id, created_by, blocked_by, is_active)
        VALUES (:name, :phone, :password, :image, :mobile_token, :user_type_id, :job_id, :created_by, :blocked_by, :is_active)
    ");
    $stmt->execute([
        ':name'         => $name,
        ':phone'        => $phone,
        ':password'     => $password,
        ':image'        => $image_file_name,
        ':mobile_token' => $mobile_token,
        ':user_type_id' => $user_type_id,
        ':job_id'       => $job_id,
        ':created_by'   => $created_by,
        ':blocked_by'   => 0,  // Set to 0
        ':is_active'    => $is_active
    ]);

    $new_id = $conn_pdo->lastInsertId();
    
    create_conversations:
    // Add default conversations for categories 1-6
    for ($cat = 1; $cat <= 6; $cat++) {
        // Get support user that matches this category
        $stmtUser = $conn_pdo->prepare("SELECT id FROM users WHERE job_id = :job_id LIMIT 1");
        $stmtUser->execute([':job_id' => $cat]);
        $supportUser = $stmtUser->fetch(PDO::FETCH_ASSOC);

        // if user type is not client, skip
        if ($user_type_id != 3) {
            continue;
        }
        if ($supportUser) {
            $support_id = $supportUser['id'];

            // Insert conversation
            $stmtConv = $conn_pdo->prepare("
                INSERT INTO conversations (client_id, user_id, category_id, replied) 
                VALUES (:client_id, :user_id, :category_id, 1)
            ");
            $stmtConv->execute([
                ':client_id'   => $new_id,
                ':user_id'     => $support_id,
                ':category_id' => $cat
            ]);
            $conv_id = $conn_pdo->lastInsertId();

            // Insert welcome reply
            $welcome_msg = "مرحبا بك، كيف يمكنني مساعدتك؟";
            $stmtReply = $conn_pdo->prepare("
                INSERT INTO conversation_replies 
                (conversation_id, sender_id, message, created_by, message_type, is_read) 
                VALUES (:conversation_id, :sender_id, :message, :created_by, 'text', 1)
            ");
            $stmtReply->execute([
                ':conversation_id' => $conv_id,
                ':sender_id'       => $support_id,
                ':message'         => $welcome_msg,
                ':created_by'      => $support_id
            ]);
        }
    }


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
    error_log("Register Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => "Database error" . $e->getMessage()]);
}
?>
