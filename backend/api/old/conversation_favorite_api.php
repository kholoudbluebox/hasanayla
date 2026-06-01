<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST allowed.']);
    exit;
}

$conversation_id = isset($_POST['conversation_id']) ? intval($_POST['conversation_id']) : 0;
$favorite        = isset($_POST['favorite']) ? intval($_POST['favorite']) : null;

if ($conversation_id <= 0 || $favorite === null) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid input.']);
    exit;
}

try {
    $sql = "UPDATE conversations SET is_favorite = :favorite WHERE id = :conversation_id";
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute([':favorite' => $favorite, ':conversation_id' => $conversation_id]);

    echo json_encode([
        'status' => 'success',
        'message' => $favorite ? 'Conversation marked as favorite.' : 'Conversation unmarked as favorite.'
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error.']);
}
?>
