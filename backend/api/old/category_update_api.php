<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.']);
    exit;
}

$category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;
$name        = isset($_POST['name']) ? trim($_POST['name']) : null;
$parent_id   = isset($_POST['parent_id']) ? intval($_POST['parent_id']) : null;
$image_name  = null;
// notify_admin 0 for not want and 1 for want
$notify_admin = isset($_POST['notify_admin']) ? intval($_POST['notify_admin']) : 0;

if ($category_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid category ID.']);
    exit;
}

// Handle image upload if provided
if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {
    $file_tmp = $_FILES["image"]["tmp_name"];
    $unique_name = time() . "_" . preg_replace('/\.(png)$/i', '.jpg', basename($_FILES["image"]["name"]));
    $target_main = "../uploads/" . $unique_name;

    $image_info = getimagesize($file_tmp);
    $mime = $image_info['mime'] ?? '';
    $width = $image_info[0] ?? 0;
    $height = $image_info[1] ?? 0;
    $file_size = filesize($file_tmp);

    // Check if it's a real image and meets minimum size (e.g. 50x50)
    if ($width >= 50 && $height >= 50) {
        if ($file_size < 102400) {
            // If image is already less than 100KB, just move it
            move_uploaded_file($file_tmp, $target_main);
        } else {
            resize_and_compress($file_tmp, $target_main, $mime, 1200, 80);
        }
        $image_name = $unique_name;
    }
}

try {
    $fields = [];
    $params = [];

    if ($name !== null) {
        $fields[] = "name = :name";
        $params[':name'] = $name;
    }
    if ($parent_id !== null) {
        $fields[] = "parent_id = :parent_id";
        $params[':parent_id'] = $parent_id;
    }
    if ($image_name !== null) {
        $fields[] = "image = :image";
        $params[':image'] = $image_name;
    }
    if ($notify_admin !== null) {
        $fields[] = "notify_admin = :notify_admin";
        $params[':notify_admin'] = $notify_admin;
    }

    if (empty($fields)) {
        echo json_encode(['status' => 'error', 'message' => 'No fields to update.']);
        exit;
    }

    $params[':id'] = $category_id;
    $sql = "UPDATE categories SET " . implode(", ", $fields) . ", updated_at = NOW() WHERE id = :id";
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute($params);

    echo json_encode([
        'status' => 'success',
        'message' => 'Category updated successfully.'
    ]);

} catch (PDOException $e) {
    error_log("Update Category Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
}
