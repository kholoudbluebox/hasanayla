<?php
header('Content-Type: application/json; charset=utf-8');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

$name      = isset($_POST['name']) ? trim($_POST['name']) : '';
$parent_id = isset($_POST['parent_id']) ? intval($_POST['parent_id']) : 0;
if ($parent_id === 0) {
    $parent_id = null; // top-level categories use NULL, not 0
}
$image_name = null;

if (empty($name)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'اسم القسم مطلوب.']);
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
    $sql = "INSERT INTO categories (name, parent_id, image, created_at) VALUES (:name, :parent_id, :image, NOW())";
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute([
        ':name'      => $name,
        ':parent_id' => $parent_id,
        ':image'     => $image_name
    ]);

    echo json_encode([
        'status' => 'success',
        'message' => 'تمت إضافة القسم بنجاح.',
        'data' => [
            'id'        => $conn_pdo->lastInsertId(),
            'name'      => $name,
            'parent_id' => $parent_id,
            'image'     => $image_name
        ]
    ]);

} catch (PDOException $e) {
    error_log("Add Category حدث خطأ غير متوقع. " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
