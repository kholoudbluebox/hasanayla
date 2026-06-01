<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'Only POST method is allowed.']);
    exit;
}

// Check if $conn_pdo is available
if (!isset($conn_pdo)) {
    error_log("Fetch Complaints Error: PDO connection not available");
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>'Database connection error.']);
    exit;
}

$job_id = isset($_POST['job_id']) ? intval($_POST['job_id']) : null;
$client_id = isset($_POST['client_id']) ? intval($_POST['client_id']) : null;
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : null;
$user_type_id = isset($_POST['user_type_id']) ? intval($_POST['user_type_id']) : null;

try {
    // Check if table exists
    $check_table = $conn_pdo->query("SHOW TABLES LIKE 'customer_complaints'");
    if ($check_table->rowCount() == 0) {
        // Table doesn't exist, return empty array
        echo json_encode(['status'=>'success','data'=>[]]);
        exit;
    }
    
    $sql = "SELECT cc.id, cc.job_id, cc.client_id, cc.complaint_text, cc.created_at, cc.updated_at, 
                   c.name AS client_name, c.phone AS client_phone, c.image AS client_image,
                   cat.name AS category_name
            FROM customer_complaints cc
            LEFT JOIN users c ON cc.client_id = c.id
            LEFT JOIN categories cat ON cc.job_id = cat.id";
    $params = [];

    $conditions = [];
    if ($job_id !== null && $job_id > 0) {
        $conditions[] = "cc.job_id = :job_id";
        $params[':job_id'] = $job_id;
    }
    if ($client_id !== null && $client_id > 0) {
        $conditions[] = "cc.client_id = :client_id";
        $params[':client_id'] = $client_id;
    }
    // For staff notification: admin (1) sees all; employee (2) sees only their section
    if ($user_id !== null && $user_id > 0 && $user_type_id !== null) {
        if ($user_type_id == 2) {
            $conditions[] = "cc.job_id = (SELECT job_id FROM users WHERE id = :staff_user_id LIMIT 1)";
            $params[':staff_user_id'] = $user_id;
        }
        // user_type_id == 1 (admin): no extra filter, sees all
    }

    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }
    
    $sql .= " ORDER BY cc.created_at DESC";

    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute($params);
    $complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['status'=>'success','data'=>$complaints]);
} catch(PDOException $e){
    error_log("Fetch Complaints Error: ".$e->getMessage());
    error_log("SQL: " . $sql);
    error_log("Params: " . print_r($params, true));
    http_response_code(500);
    echo json_encode([
        'status'=>'error',
        'message'=>'Database error occurred.',
        'error_details' => $e->getMessage()
    ]);
} catch(Exception $e){
    error_log("Fetch Complaints General Error: ".$e->getMessage());
    http_response_code(500);
    echo json_encode([
        'status'=>'error',
        'message'=>'An error occurred.',
        'error_details' => $e->getMessage()
    ]);
}
