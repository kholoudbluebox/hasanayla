<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'Only POST method is allowed.']);
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : null;
$complaint_text = isset($_POST['complaint_text']) ? trim($_POST['complaint_text']) : null;

if (!$id || !$complaint_text) {
    http_response_code(400);
    echo json_encode(['status'=>'error','message'=>'Complaint ID and text are required.']);
    exit;
}

try {
    $stmt = $conn_pdo->prepare("UPDATE customer_complaints SET complaint_text = :complaint_text, updated_at = NOW() WHERE id = :id");
    $stmt->execute([
        ':complaint_text' => $complaint_text,
        ':id' => $id
    ]);

    echo json_encode(['status'=>'success','message'=>'Complaint updated successfully.']);
} catch(PDOException $e){
    error_log("Update Complaint Error: ".$e->getMessage());
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>'Database error occurred.']);
}
