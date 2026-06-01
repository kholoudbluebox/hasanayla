<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

// Check if user is admin (user_type_id = 1)
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
if ($user_id <= 0) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'يجب تسجيل الدخول أولاً.']);
    exit;
}

// Verify user is admin
$user_check = $conn_pdo->prepare("SELECT user_type_id FROM users WHERE id = :user_id");
$user_check->execute([':user_id' => $user_id]);
$user_data = $user_check->fetch(PDO::FETCH_ASSOC);

if (!$user_data || intval($user_data['user_type_id']) !== 1) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'ليس لديك صلاحية لتنفيذ هذا الإجراء.']);
    exit;
}

$media_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if ($media_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'الصورة أو الوسائط مطلوبة.']);
    exit;
}

// Get existing record
$get_existing = $conn_pdo->prepare("SELECT * FROM points_banner WHERE id = :id");
$get_existing->execute([':id' => $media_id]);
$existing = $get_existing->fetch(PDO::FETCH_ASSOC);

if (!$existing) {
    http_response_code(404);
    echo json_encode(['status' => 'error', 'message' => 'بانر النقاط غير موجود.']);
    exit;
}

// Initialize with existing values
$image = $existing['image'];
$video = $existing['video'];

// Handle image upload (if provided)
if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {
    // Delete old image if exists
    if ($image && file_exists("../uploads/" . $image)) {
        @unlink("../uploads/" . $image);
    }
    
    $file_tmp = $_FILES["image"]["tmp_name"];
    
    $image_info = getimagesize($file_tmp);
    if ($image_info !== false) {
        $mime = $image_info['mime'] ?? '';
        $width = $image_info[0] ?? 0;
        $height = $image_info[1] ?? 0;
        $file_size = filesize($file_tmp);
        
        // Determine file extension based on MIME type
        $extension = 'jpg';
        if ($mime === 'image/gif') {
            $extension = 'gif';
        } elseif ($mime === 'image/png') {
            $extension = 'png';
        }
        
        $unique_name = time() . "_points_banner_" . uniqid() . "." . $extension;
        $target_file = "../uploads/" . $unique_name;

        if ($width >= 50 && $height >= 50) {
            // For GIF files, don't compress - just move the file
            if ($mime === 'image/gif') {
                move_uploaded_file($file_tmp, $target_file);
            } elseif ($file_size < 102400) {
                move_uploaded_file($file_tmp, $target_file);
            } else {
                resize_and_compress($file_tmp, $target_file, $mime, 1200, 80);
            }
            $image = $unique_name;
        }
    }
}

// Handle video upload (if provided)
if (isset($_FILES['video']) && !empty($_FILES['video']['name'])) {
    // Delete old video if exists
    if ($video && file_exists("../uploads/" . $video)) {
        @unlink("../uploads/" . $video);
    }
    
    $video_tmp = $_FILES["video"]["tmp_name"];
    $video_ext = pathinfo($_FILES["video"]["name"], PATHINFO_EXTENSION);
    $video_name = time() . "_points_banner_video_" . uniqid() . "." . $video_ext;
    $target_video = "../uploads/" . $video_name;

    if (move_uploaded_file($video_tmp, $target_video)) {
        $video = $video_name;
    }
}

try {
    $sql = "UPDATE points_banner 
            SET image = :image, 
                video = :video, 
                updated_at = NOW() 
            WHERE id = :id";
    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute([
        ':image' => $image,
        ':video' => $video,
        ':id' => $media_id
    ]);

    echo json_encode([
        'status' => 'success',
        'message' => 'تم تحديث بانر النقاط بنجاح.',
        'data' => [
            'id' => $media_id,
            'image' => $image,
            'video' => $video
        ]
    ]);
} catch (PDOException $e) {
    error_log("Points Banner Update حدث خطأ غير متوقع. " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}

