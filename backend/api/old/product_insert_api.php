<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if (!function_exists('build_options_literal_from_array')) {
    function format_option_literal_value($value) {
        if ($value === null || $value === 'null') {
            return 'null';
        }
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        // Cast to string and trim
        $str = is_string($value) ? trim($value) : (string)$value;
        // Remove wrapping quotes if any
        if ((strlen($str) >= 2) && (
            ($str[0] === '"' && $str[strlen($str) - 1] === '"') ||
            ($str[0] === "'" && $str[strlen($str) - 1] === "'")
        )) {
            $str = substr($str, 1, -1);
        }
        // Basic cleanup of newlines
        $str = str_replace(["\r", "\n"], '', $str);
        return $str;
    }

    function build_options_literal_from_array($decoded) {
        if (!is_array($decoded)) {
            return '[]';
        }
        $items = [];
        foreach ($decoded as $opt) {
            if (!is_array($opt)) {
                continue;
            }
            $pairs = [];
            if (array_key_exists('name', $opt)) {
                $pairs[] = 'name: ' . format_option_literal_value($opt['name']);
            }
            if (array_key_exists('price', $opt)) {
                $pairs[] = 'price: ' . format_option_literal_value($opt['price']);
            }
            if (array_key_exists('type', $opt)) {
                $pairs[] = 'type: ' . format_option_literal_value($opt['type']);
            }
            if (array_key_exists('color', $opt)) {
                $pairs[] = 'color: ' . format_option_literal_value($opt['color']);
            }
            if (!empty($pairs)) {
                $items[] = '{ ' . implode(', ', $pairs) . ' }';
            }
        }
        if (empty($items)) {
            return '[]';
        }
        return '[' . implode(', ', $items) . ']';
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.']);
    exit;
}

// Collect input
$name           = isset($_POST['name']) ? trim($_POST['name']) : '';
$category_id    = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;
$description    = isset($_POST['description']) ? trim($_POST['description']) : '';
$price          = isset($_POST['price']) ? floatval($_POST['price']) : 0;
$options = null;
if (isset($_POST['options'])) {
    if (is_string($_POST['options'])) {
        $raw = trim($_POST['options']);
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            // Convert to legacy literal format: [{name: 100, price: 10, type: quantity, color: null}]
            $options = build_options_literal_from_array($decoded);
        } else {
            // Already in literal / non-JSON format – store as-is
            $options = $raw !== '' ? $raw : '[]';
        }
    } else if (is_array($_POST['options'])) {
        // Array from mobile: convert to literal format
        $options = build_options_literal_from_array($_POST['options']);
    }
}

$is_best_seller = isset($_POST['is_best_seller']) ? intval($_POST['is_best_seller']) : 0;
$is_weekly_offer = isset($_POST['is_weekly_offer']) ? intval($_POST['is_weekly_offer']) : 0;

$main_image_name = null;
$video_name = null;
$additional_images = [];

// Validate required fields
if (empty($name) || $category_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Name and category_id are required.']);
    exit;
}

// Handle main image upload
if (isset($_FILES['main_image']) && !empty($_FILES['main_image']['name'])) {
    $file_tmp = $_FILES["main_image"]["tmp_name"];
    $unique_name = time() . "_" . preg_replace('/\.(png)$/i', '.jpg', basename($_FILES["main_image"]["name"]));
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
            $main_image_name = $unique_name;
        }
    }
}

// Handle video upload
if (isset($_FILES['video']) && !empty($_FILES['video']['name'])) {
    $video_tmp = $_FILES["video"]["tmp_name"];
    $video_ext = pathinfo($_FILES["video"]["name"], PATHINFO_EXTENSION);
    $video_name = time() . "_" . uniqid() . "." . $video_ext;
    $target_video = "../uploads/" . $video_name;

    if (move_uploaded_file($video_tmp, $target_video)) {
        // stored in $video_name
    } else {
        $video_name = null;
    }
}

if (isset($_FILES['additional_images']) && is_array($_FILES['additional_images']['name'])) {
    foreach ($_FILES['additional_images']['name'] as $key => $filename) {
        // Skip if no file is selected or if there's an error
        if (empty($filename) || $_FILES['additional_images']['error'][$key] !== UPLOAD_ERR_OK) {
            continue;
        }

        $file_tmp = $_FILES['additional_images']['tmp_name'][$key];

        // Basic validation
        $image_info = getimagesize($file_tmp);
        if ($image_info === false) {
            // Not a valid image, skip
            continue;
        }

        $mime = $image_info['mime'] ?? '';

        // Ensure it's a supported image type (jpeg or png)
        if ($mime !== 'image/jpeg' && $mime !== 'image/png') {
            continue;
        }

        // Create a new, reliable filename that always ends with .jpg
        $base_name = pathinfo(basename($filename), PATHINFO_FILENAME);
        $unique_nameA = time() . "_" . $base_name . ".jpg";
        $target_main = "../uploads/" . $unique_nameA;

        $width = $image_info[0] ?? 0;
        $height = $image_info[1] ?? 0;
        $file_size = filesize($file_tmp);

        // Check dimensions
        if ($width >= 50 && $height >= 50) {
            $success = false;
            if ($file_size < 102400) {
                // Even small files should be processed to ensure they are valid JPEGs
                $success = resize_and_compress($file_tmp, $target_main, $mime, 1200, 80);
            } else {
                $success = resize_and_compress($file_tmp, $target_main, $mime, 1200, 80);
            }

            if ($success) {
                $additional_images[] = $unique_nameA;
            }
        }
    }
}
// error_log('Additional images processed: ' . print_r($additional_images, true));

try {
    // Insert product
    $sql = "INSERT INTO products 
            (name, category_id, description, price, main_image, video, options, is_best_seller, is_weekly_offer, created_at) 
            VALUES 
            (:name, :category_id, :description, :price, :main_image, :video, :options, :is_best_seller, :is_weekly_offer, NOW())";

    $stmt = $conn_pdo->prepare($sql);
    $stmt->execute([
        ':name'            => $name,
        ':category_id'     => $category_id,
        ':description'     => $description,
        ':price'           => $price,
        ':main_image'      => $main_image_name,
        ':video'           => $video_name,
        ':options'         => $options,
        ':is_best_seller'  => $is_best_seller,
        ':is_weekly_offer' => $is_weekly_offer
    ]);

    $product_id = $conn_pdo->lastInsertId();

    // Insert additional images into product_images table
    if (!empty($additional_images)) {
        $sql_img = "INSERT INTO product_images (product_id, image, created_at) VALUES (:product_id, :image, NOW())";
        $stmt_img = $conn_pdo->prepare($sql_img);

        foreach ($additional_images as $img) {
            $stmt_img->execute([
                ':product_id' => $product_id,
                ':image'      => $img
            ]);
        }
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'Product added successfully.',
        'data'   => [
            'id'              => $product_id,
            'name'            => $name,
            'category_id'     => $category_id,
            'description'     => $description,
            'price'           => $price,
            'main_image'      => $main_image_name,
            'video'           => $video_name,
            'options'         => $options,
            'is_best_seller'  => $is_best_seller,
            'is_weekly_offer' => $is_weekly_offer,
            'additional_images' => $additional_images
        ]
    ]);
} catch (PDOException $e) {
    error_log("Add Product Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
}
