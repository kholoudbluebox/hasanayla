<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

try {
    $sql = "SELECT 
                id,
                name,
                color
            FROM statuses
            WHERE id NOT IN (3, 6, 7)
            ORDER BY id ASC";
    
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute();
    $statuses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['status'=>'success','data'=>$statuses]);
} catch(PDOException $e){
    error_log("Fetch Statuses حدث خطأ غير متوقع. ".$e->getMessage());
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}

