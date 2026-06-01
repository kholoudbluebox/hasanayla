<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.']);
    exit;
}

// Collect input
$title       = isset($_POST['title']) ? trim($_POST['title']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$product_id  = isset($_POST['product_id']) ? intval($_POST['product_id']) : null;
$category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : null;

if (empty($title)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Title is required.']);
    exit;
}

// Handle image upload if provided
$image_name = null;
if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {
    $file_tmp = $_FILES["image"]["tmp_name"];
    $unique_name = time() . "_" . preg_replace('/\.(png)$/i', '.jpg', basename($_FILES["image"]["name"]));
    $target_main = "../uploads/" . $unique_name;

    $image_info = getimagesize($file_tmp);
    if ($image_info !== false) {
        $mime = $image_info['mime'] ?? '';
        $width = $image_info[0] ?? 0;
        $height = $image_info[1] ?? 0;
        $file_size = filesize($file_tmp);

        if ($width >= 50 && $height >= 50) {
            if ($file_size < 102400) {
                move_uploaded_file($file_tmp, $target_main);
            } else {
                resize_and_compress($file_tmp, $target_main, $mime, 1200, 80);
            }
            $image_name = $unique_name;
        }
    }
}
// Initialize variables
$tag_id = null;
$type = 'text';
$type_id = 1; // default: text notification with custom image or no image

// Determine type_id automatically
if (!empty($product_id)) {
    $type_id = 2; // product notification with product image
    $tag_id = $product_id;
    $type = 'product';
    // get product image
    $image_name = get_col('products', 'main_image', 'id', $product_id);
} elseif (!empty($category_id)) {
    $type_id = 3; // category notification with category image
    $tag_id = $category_id;
    $type = 'category';
    // get category image
    $image_name = get_col('categories', 'image', 'id', $category_id);
}
try {
    $sql = "INSERT INTO notifications (type_id, title, description, image, product_id, category_id, created_at, updated_at)
            VALUES (:type_id, :title, :description, :image, :product_id, :category_id, NOW(), NOW())";

    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute([
        ':type_id'     => $type_id,
        ':title'       => $title,
        ':description' => $description,
        ':image'       => $image_name,
        ':product_id'  => $product_id,
        ':category_id' => $category_id
    ]);

    // send notifications to all users
    $sqlClientDeviceId = "SELECT mobile_token FROM users WHERE 1"; // all users
    $device_ids = [];
    $res = mysqli_query($conn, $sqlClientDeviceId);
    while ($row = mysqli_fetch_assoc($res)) {
        $device_ids[] = $row['mobile_token'];
    }

    // Send notifications with image
    foreach ($device_ids as $device_id) {
        if ($device_id !== null && $device_id !== '') {
            // Prepare image URL only if image exists
            $image_url = (!empty($image_name)) ? UPLOAD . $image_name : null;
            
            $notificationMessage = [
                'message' => $description,
                'title'   => $title,
                'image'   => $image_url, // Full URL for the notification image
                'data' => [
                    'type' => (string)$type,
                    'type_id' => (string)$type_id,
                    'id' => $tag_id !== null ? (string)$tag_id : '',
                    'image' => $image_url, // Full URL for the data image
                ]
            ];
            // echo json_encode($notificationMessage);
            sendMobileNotification($notificationMessage, $device_id, 'type_id', $type_id, 'id', $tag_id);
        }
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'Notification added successfully.',
        'notification_id' => $conn_pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
