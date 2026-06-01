<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

// Use GET for fetching data
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.']);
    exit;
}

// Read from $_GET for a GET request
$parent_id = isset($_POST['parent_id']) ? intval($_POST['parent_id']) : null; // that for the related categories
$category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : null; // for a specific category

try {
    $sql = "SELECT * FROM categories";
    $params = []; // Initialize params array

    if ($parent_id !== null) {
        
        if ($parent_id === 0) {
            $sql .= " WHERE parent_id IS NULL"; // Include top-level categories
        }else {
            // Assuming the column name is 'id'
            $sql .= " WHERE parent_id = :parent_id";
            $params[':parent_id'] = $parent_id;
        }
    }
    if ($category_id !== null) {
        // Assuming the column name is 'id'
        $sql .= " WHERE id = :category_id";
        $params[':category_id'] = $category_id;
    }

    $stmt = $conn_pdo->prepare($sql);
    // Pass the parameters to the execute method
    $stmt->execute($params);
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success',
        'data'   => $categories
    ]);

} catch (PDOException $e) {
    error_log("Fetch Categories Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
}