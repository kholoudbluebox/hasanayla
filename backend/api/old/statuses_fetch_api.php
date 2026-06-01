<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'Only POST method is allowed.']);
    exit;
}

try {
    $sql = "SELECT 
                id,
                name,
                color
            FROM statuses
            WHERE id NOT IN (6, 7)
            ORDER BY id ASC";
    
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute();
    $statuses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['status'=>'success','data'=>$statuses]);
} catch(PDOException $e){
    error_log("Fetch Statuses Error: ".$e->getMessage());
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>'Database error occurred.']);
}

