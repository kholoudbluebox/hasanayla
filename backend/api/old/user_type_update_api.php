<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.']);
    exit;
}

// Get current user from session/token (you may need to adjust this based on your auth system)
$current_user_id = isset($_POST['current_user_id']) ? intval($_POST['current_user_id']) : 0;
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$new_user_type_id = isset($_POST['user_type_id']) ? intval($_POST['user_type_id']) : 0;
$job_id = isset($_POST['job_id']) ? intval($_POST['job_id']) : null;

if ($current_user_id <= 0) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Authentication required.']);
    exit;
}

if ($user_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid user ID.']);
    exit;
}

if ($new_user_type_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid user type ID.']);
    exit;
}

try {
    // Check if current user is admin (user_type_id = 1)
    $stmt_check_admin = $conn_pdo->prepare("SELECT user_type_id FROM users WHERE id = :user_id");
    $stmt_check_admin->execute([':user_id' => $current_user_id]);
    $current_user = $stmt_check_admin->fetch(PDO::FETCH_ASSOC);
    
    if (!$current_user || intval($current_user['user_type_id']) != 1) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Only administrators can change user types.']);
        exit;
    }
    
    // Check if target user exists
    $stmt_check_user = $conn_pdo->prepare("SELECT id, user_type_id, name FROM users WHERE id = :user_id");
    $stmt_check_user->execute([':user_id' => $user_id]);
    $target_user = $stmt_check_user->fetch(PDO::FETCH_ASSOC);
    
    if (!$target_user) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'User not found.']);
        exit;
    }
    
    // Prevent changing admin user type (user_type_id = 1)
    if (intval($target_user['user_type_id']) == 1) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Cannot change administrator user type.']);
        exit;
    }
    
    // Prevent changing to admin (user_type_id = 1)
    if ($new_user_type_id == 1) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Cannot set user type to administrator.']);
        exit;
    }
    
    // If converting to employee (user_type_id = 2), job_id is required
    if ($new_user_type_id == 2 && ($job_id === null || $job_id <= 0)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Job ID (category) is required when converting to employee.']);
        exit;
    }
    
    // If job_id is provided, validate it exists
    if ($job_id !== null && $job_id > 0) {
        $stmt_check_job = $conn_pdo->prepare("SELECT id FROM jobs WHERE id = :job_id");
        $stmt_check_job->execute([':job_id' => $job_id]);
        $job = $stmt_check_job->fetch(PDO::FETCH_ASSOC);
        
        if (!$job) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Invalid job ID (category).']);
            exit;
        }
    }
    
    // Check if new user type exists
    $stmt_check_type = $conn_pdo->prepare("SELECT id, type_name FROM user_types WHERE id = :type_id");
    $stmt_check_type->execute([':type_id' => $new_user_type_id]);
    $user_type = $stmt_check_type->fetch(PDO::FETCH_ASSOC);
    
    if (!$user_type) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid user type ID.']);
        exit;
    }
    
    // Update user type and job_id if provided
    if ($job_id !== null && $job_id > 0) {
        $stmt_update = $conn_pdo->prepare("UPDATE users SET user_type_id = :user_type_id, job_id = :job_id, updated_at = NOW() WHERE id = :user_id");
        $stmt_update->execute([
            ':user_type_id' => $new_user_type_id,
            ':job_id' => $job_id,
            ':user_id' => $user_id
        ]);
    } else {
        // If not converting to employee, clear job_id
        $stmt_update = $conn_pdo->prepare("UPDATE users SET user_type_id = :user_type_id, job_id = NULL, updated_at = NOW() WHERE id = :user_id");
        $stmt_update->execute([
            ':user_type_id' => $new_user_type_id,
            ':user_id' => $user_id
        ]);
    }
    
    if ($stmt_update->rowCount() === 0) {
        echo json_encode(['status' => 'error', 'message' => 'No changes made.']);
        exit;
    }
    
    // Fetch updated user
    $stmt_user = $conn_pdo->prepare("
        SELECT u.id, u.name, u.phone, u.user_type_id, ut.type_name AS user_type_name, u.job_id, u.is_active 
        FROM users u 
        LEFT JOIN user_types ut ON u.user_type_id = ut.id 
        WHERE u.id = :user_id
    ");
    $stmt_user->execute([':user_id' => $user_id]);
    $updated_user = $stmt_user->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'status' => 'success',
        'message' => 'User type updated successfully.',
        'data' => $updated_user
    ]);
    
} catch (PDOException $e) {
    error_log("User Type Update Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
}
?>
