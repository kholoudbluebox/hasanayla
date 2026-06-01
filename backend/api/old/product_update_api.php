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
    echo json_encode(['status'=>'error','message'=>'Only POST method is allowed.']);
    exit;
}

$product_id     = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$name           = $_POST['name'] ?? null;
$category_id    = isset($_POST['category_id']) ? intval($_POST['category_id']) : null;
$description    = $_POST['description'] ?? null;
$price          = isset($_POST['price']) ? floatval($_POST['price']) : null;
$qty            = isset($_POST['qty']) && $_POST['qty'] !== '' ? intval($_POST['qty']) : null;

// Handle options - can be array (from mobile) or JSON string (from web)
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
    } else {
        // If it's already an array, convert to literal format
        $options = build_options_literal_from_array($_POST['options']);
    }
}

$is_best_seller = isset($_POST['is_best_seller']) ? intval($_POST['is_best_seller']) : null;
$is_weekly_offer= isset($_POST['is_weekly_offer']) ? intval($_POST['is_weekly_offer']) : null;
$sort_order     = isset($_POST['sort_order']) && $_POST['sort_order'] !== '' ? intval($_POST['sort_order']) : null;

$main_image_name = null;
$video_name = null;
$additional_images = [];
$performed_changes = false;

if ($product_id <= 0) {
    http_response_code(400);
    echo json_encode(['status'=>'error','message'=>'Invalid product ID.']);
    exit;
}

try {
    // ✅ Check if product exists and get current data
    $check_stmt = $conn_pdo->prepare("SELECT id, main_image, video, sort_order FROM products WHERE id = :product_id");
    $check_stmt->execute(['product_id' => $product_id]);
    $current_product = $check_stmt->fetch(PDO::FETCH_ASSOC);
    if (!$current_product) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Product with the given ID does not exist.']);
        exit;
    }

    /** ---- Handle deletion of existing photos ---- */
    $fields = [];
    $params = [];
    
    // Delete main image if requested (only if no new image is being uploaded)
    if (isset($_POST['delete_main_image']) && ($_POST['delete_main_image'] == '1' || $_POST['delete_main_image'] === 'true')) {
        // Check if a new main image is being uploaded
        $has_new_main_image = isset($_FILES['main_image']) && !empty($_FILES['main_image']['name']);
        
        if (!$has_new_main_image && !empty($current_product['main_image'])) {
            $old_main_image = "../uploads/" . $current_product['main_image'];
            if (file_exists($old_main_image)) {
                unlink($old_main_image);
            }
            $fields[] = 'main_image=NULL';
        }
        // Mark as a performed change even if the image didn't exist
        $performed_changes = true;
    }

    // Delete video if requested (only if no new video is being uploaded)
    if (isset($_POST['delete_video']) && ($_POST['delete_video'] == '1' || $_POST['delete_video'] === 'true')) {
        // Check if a new video is being uploaded
        $has_new_video = isset($_FILES['video']) && !empty($_FILES['video']['name']);
        
        if (!$has_new_video && !empty($current_product['video'])) {
            $old_video = "../uploads/" . $current_product['video'];
            if (file_exists($old_video)) {
                unlink($old_video);
            }
            $fields[] = 'video=NULL';
        }
        // Mark as a performed change even if the video didn't exist
        $performed_changes = true;
    }

    // Delete additional images if requested (supports single NAME or array of NAMES)
    if (isset($_POST['delete_additional_images'])) {
        // Normalize to array of image names
        if (is_array($_POST['delete_additional_images'])) {
            $delete_image_names = array_map(function($name){ return trim((string)$name); }, $_POST['delete_additional_images']);
        } else {
            // Single image name
            $delete_image_names = [ trim((string)$_POST['delete_additional_images']) ];
        }

        // Filter out empty names
        $delete_image_names = array_values(array_filter($delete_image_names, function($n){ return $n !== ''; }));

        if (!empty($delete_image_names)) {
            // Mark as a performed change based on request intent
            $performed_changes = true;
            // Ensure we only touch images belonging to this product
            $placeholders = implode(',', array_fill(0, count($delete_image_names), '?'));
            $get_images_stmt = $conn_pdo->prepare("SELECT image FROM product_images WHERE image IN ($placeholders) AND product_id = ?");
            $get_images_stmt->execute(array_merge($delete_image_names, [$product_id]));
            $images_to_delete = $get_images_stmt->fetchAll(PDO::FETCH_COLUMN);

            // Delete physical files
            foreach ($images_to_delete as $imgName) {
                if (!empty($imgName)) {
                    $old_img_path = "../uploads/" . $imgName;
                    if (file_exists($old_img_path)) {
                        unlink($old_img_path);
                    }
                }
            }

            // Delete from database by image name
            if (!empty($images_to_delete)) {
                $del_placeholders = implode(',', array_fill(0, count($images_to_delete), '?'));
                $delete_images_stmt = $conn_pdo->prepare("DELETE FROM product_images WHERE image IN ($del_placeholders) AND product_id = ?");
                $delete_images_stmt->execute(array_merge($images_to_delete, [$product_id]));
                $performed_changes = true;
            }
        }
    }

    /** ---- Handle main image upload ---- */
    if (isset($_FILES['main_image']) && !empty($_FILES['main_image']['name'])) {
        // Delete old main image if it exists
        if (!empty($current_product['main_image'])) {
            $old_main_image = "../uploads/" . $current_product['main_image'];
            if (file_exists($old_main_image)) {
                unlink($old_main_image);
            }
        }
        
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

    /** ---- Handle video upload ---- */
    if (isset($_FILES['video']) && !empty($_FILES['video']['name'])) {
        // Delete old video if it exists
        if (!empty($current_product['video'])) {
            $old_video = "../uploads/" . $current_product['video'];
            if (file_exists($old_video)) {
                unlink($old_video);
            }
        }
        
        $video_tmp = $_FILES["video"]["tmp_name"];
        $video_ext = pathinfo($_FILES["video"]["name"], PATHINFO_EXTENSION);
        $video_name = time() . "_" . uniqid() . "." . $video_ext;
        $target_video = "../uploads/" . $video_name;

        if (!move_uploaded_file($video_tmp, $target_video)) {
            $video_name = null;
        }
    }

    /** ---- Handle additional images (supports single or multiple) ---- */
    if (isset($_FILES['additional_images'])) {
        // Check if multiple files are uploaded (array format) or single file
        if (is_array($_FILES['additional_images']['name'])) {
            // Multiple images
            foreach ($_FILES['additional_images']['name'] as $key => $filename) {
                if (empty($filename) || $_FILES['additional_images']['error'][$key] !== UPLOAD_ERR_OK) continue;

                $file_tmp = $_FILES['additional_images']['tmp_name'][$key];
                $image_info = getimagesize($file_tmp);
                if ($image_info === false) continue;

                $mime = $image_info['mime'] ?? '';
                if ($mime !== 'image/jpeg' && $mime !== 'image/png') continue;

                $base_name = pathinfo(basename($filename), PATHINFO_FILENAME);
                $unique_nameA = time() . "_" . $base_name . "_" . $key . ".jpg";
                $target_main = "../uploads/" . $unique_nameA;

                $width = $image_info[0] ?? 0;
                $height = $image_info[1] ?? 0;
                $file_size = filesize($file_tmp);

                if ($width >= 50 && $height >= 50) {
                    $success = resize_and_compress($file_tmp, $target_main, $mime, 1200, 80);
                    if ($success) $additional_images[] = $unique_nameA;
                }
            }
        } else {
            // Single image (backward compatible)
            if (!empty($_FILES['additional_images']['name']) && $_FILES['additional_images']['error'] === UPLOAD_ERR_OK) {
                $file_tmp = $_FILES['additional_images']['tmp_name'];
                $image_info = getimagesize($file_tmp);
                
                if ($image_info !== false) {
                    $mime = $image_info['mime'] ?? '';
                    if ($mime === 'image/jpeg' || $mime === 'image/png') {
                        $base_name = pathinfo(basename($_FILES['additional_images']['name']), PATHINFO_FILENAME);
                        $unique_nameA = time() . "_" . $base_name . ".jpg";
                        $target_main = "../uploads/" . $unique_nameA;

                        $width = $image_info[0] ?? 0;
                        $height = $image_info[1] ?? 0;

                        if ($width >= 50 && $height >= 50) {
                            $success = resize_and_compress($file_tmp, $target_main, $mime, 1200, 80);
                            if ($success) $additional_images[] = $unique_nameA;
                        }
                    }
                }
            }
        }
    }

    if ($name !== null)           { $fields[] = 'name=:name'; $params[':name']=$name; }
    if ($category_id !== null)    { $fields[] = 'category_id=:category_id'; $params[':category_id']=$category_id; }
    if ($description !== null)    { $fields[] = 'description=:description'; $params[':description']=$description; }
    if ($price !== null)          { $fields[] = 'price=:price'; $params[':price']=$price; }
    if ($qty !== null)            { $fields[] = 'qty=:qty'; $params[':qty']=$qty; }
    if ($video_name !== null)     { $fields[] = 'video=:video'; $params[':video']=$video_name; }
    if ($options !== null)        { $fields[] = 'options=:options'; $params[':options']=$options; }
    if ($is_best_seller !== null) { $fields[] = 'is_best_seller=:is_best_seller'; $params[':is_best_seller']=$is_best_seller; }
    if ($is_weekly_offer !== null){ $fields[] = 'is_weekly_offer=:is_weekly_offer'; $params[':is_weekly_offer']=$is_weekly_offer; }
    if ($main_image_name !== null){ $fields[] = 'main_image=:main_image'; $params[':main_image']=$main_image_name; }

    // ✅ Unique sort_order handling with swap logic
    if ($sort_order !== null) {
        $current_sort_order = $current_product['sort_order'] !== null ? (int)$current_product['sort_order'] : null;
        $sort_order = (int)$sort_order;
        
        // Check if another product already has the target sort_order
        $check_target_stmt = $conn_pdo->prepare("SELECT id FROM products WHERE sort_order = :sort_order AND id <> :current_id LIMIT 1");
        $check_target_stmt->bindValue(':sort_order', $sort_order, PDO::PARAM_INT);
        $check_target_stmt->bindValue(':current_id', $product_id, PDO::PARAM_INT);
        $check_target_stmt->execute();
        $conflicting_product = $check_target_stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($conflicting_product) {
            // Swap logic: Give the conflicting product the current product's old sort_order
            if ($current_sort_order !== null) {
                $swap_stmt = $conn_pdo->prepare("UPDATE products SET sort_order = :old_sort_order WHERE id = :conflicting_id");
                $swap_stmt->bindValue(':old_sort_order', $current_sort_order, PDO::PARAM_INT);
                $swap_stmt->bindValue(':conflicting_id', $conflicting_product['id'], PDO::PARAM_INT);
                $swap_stmt->execute();
            } else {
                // If current product has NULL, set conflicting product to NULL
                $swap_stmt = $conn_pdo->prepare("UPDATE products SET sort_order = NULL WHERE id = :conflicting_id");
                $swap_stmt->bindValue(':conflicting_id', $conflicting_product['id'], PDO::PARAM_INT);
                $swap_stmt->execute();
            }
        }
        
        $fields[] = 'sort_order=:sort_order';
        $params[':sort_order'] = $sort_order;
    }

    if (empty($fields) && empty($additional_images) && !$performed_changes) {
        echo json_encode(['status'=>'error','message'=>'No fields to update.']);
        exit;
    }

    // ✅ Update product
    if (!empty($fields)) {
        $params[':product_id']=$product_id;
        $sql="UPDATE products SET ".implode(", ",$fields).", updated_at=NOW() WHERE id=:product_id";
        $stmt=$conn_pdo->prepare($sql);
        $stmt->execute($params);
    }

    // ✅ Insert additional images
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
        'status'=>'success',
        'message'=>'Product updated successfully.',
        'data'=>[
            'id'=>$product_id,
            'main_image'=>$main_image_name,
            'video'=>$video_name,
            'sort_order'=>$sort_order,
            'additional_images'=>$additional_images
        ]
    ]);

} catch(PDOException $e){
    error_log("Edit Product Error: ".$e->getMessage());
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>"Database error occurred."]);
}
?>
