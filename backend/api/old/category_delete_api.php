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

if ($category_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid category ID.']);
    exit;
}

try {
    // Start transaction
    $conn_pdo->beginTransaction();

    // Check if category exists and get its image
    $check_stmt = $conn_pdo->prepare("SELECT id, image, name FROM categories WHERE id = :category_id");
    $check_stmt->execute([':category_id' => $category_id]);
    $category = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$category) {
        $conn_pdo->rollBack();
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Category not found.']);
        exit;
    }

    $deleted_items = [
        'category' => $category['name'],
        'products' => 0,
        'product_images' => 0,
        'subcategories' => 0,
        'conversations' => 0,
        'favourites' => 0
    ];

    // 1. Get all product IDs in this category to delete related data
    $products_stmt = $conn_pdo->prepare("SELECT id FROM products WHERE category_id = :category_id");
    $products_stmt->execute([':category_id' => $category_id]);
    $product_ids = $products_stmt->fetchAll(PDO::FETCH_COLUMN);

    if (!empty($product_ids)) {
        $deleted_items['products'] = count($product_ids);
        
        // Get product image counts before deletion (products will cascade delete product_images)
        $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
        $images_count_stmt = $conn_pdo->prepare("SELECT COUNT(*) FROM product_images WHERE product_id IN ($placeholders)");
        $images_count_stmt->execute($product_ids);
        $deleted_items['product_images'] = $images_count_stmt->fetchColumn();

        // Delete physical files for products
        foreach ($product_ids as $product_id) {
            // Get product main image and video
            $product_stmt = $conn_pdo->prepare("SELECT main_image, video FROM products WHERE id = ?");
            $product_stmt->execute([$product_id]);
            $product = $product_stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($product) {
                // Delete main image
                if (!empty($product['main_image'])) {
                    $main_image_path = "../uploads/" . $product['main_image'];
                    if (file_exists($main_image_path)) {
                        unlink($main_image_path);
                    }
                }
                // Delete video
                if (!empty($product['video'])) {
                    $video_path = "../uploads/" . $product['video'];
                    if (file_exists($video_path)) {
                        unlink($video_path);
                    }
                }
            }

            // Get and delete product additional images
            $product_images_stmt = $conn_pdo->prepare("SELECT image FROM product_images WHERE product_id = ?");
            $product_images_stmt->execute([$product_id]);
            $product_images = $product_images_stmt->fetchAll(PDO::FETCH_COLUMN);
            
            foreach ($product_images as $img) {
                if (!empty($img)) {
                    $img_path = "../uploads/" . $img;
                    if (file_exists($img_path)) {
                        unlink($img_path);
                    }
                }
            }
        }

        // Delete favourites related to these products
        if (!empty($product_ids)) {
            $fav_placeholders = implode(',', array_fill(0, count($product_ids), '?'));
            $fav_count_stmt = $conn_pdo->prepare("SELECT COUNT(*) FROM favourites WHERE product_id IN ($fav_placeholders)");
            $fav_count_stmt->execute($product_ids);
            $deleted_items['favourites'] = $fav_count_stmt->fetchColumn();
            
            $delete_fav_stmt = $conn_pdo->prepare("DELETE FROM favourites WHERE product_id IN ($fav_placeholders)");
            $delete_fav_stmt->execute($product_ids);
        }

        // Delete products (this will cascade delete product_images due to foreign key)
        $delete_products_stmt = $conn_pdo->prepare("DELETE FROM products WHERE category_id = :category_id");
        $delete_products_stmt->execute([':category_id' => $category_id]);
    }

    // 2. Get and delete subcategories (categories with this category as parent)
    $subcategories_stmt = $conn_pdo->prepare("SELECT id, image FROM categories WHERE parent_id = :category_id");
    $subcategories_stmt->execute([':category_id' => $category_id]);
    $subcategories = $subcategories_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($subcategories)) {
        $deleted_items['subcategories'] = count($subcategories);
        
        // Delete subcategory images
        foreach ($subcategories as $subcat) {
            if (!empty($subcat['image'])) {
                $subcat_image_path = "../uploads/" . $subcat['image'];
                if (file_exists($subcat_image_path)) {
                    unlink($subcat_image_path);
                }
            }
        }
        
        // Delete subcategories (cascade will handle if they have their own children)
        $delete_subcats_stmt = $conn_pdo->prepare("DELETE FROM categories WHERE parent_id = :category_id");
        $delete_subcats_stmt->execute([':category_id' => $category_id]);
    }

    // 3. Handle conversations - delete conversations in this category
    $conv_count_stmt = $conn_pdo->prepare("SELECT COUNT(*) FROM conversations WHERE category_id = :category_id");
    $conv_count_stmt->execute([':category_id' => $category_id]);
    $deleted_items['conversations'] = $conv_count_stmt->fetchColumn();
    
    // Delete conversations (this will cascade delete conversation_replies due to foreign key)
    $delete_conv_stmt = $conn_pdo->prepare("DELETE FROM conversations WHERE category_id = :category_id");
    $delete_conv_stmt->execute([':category_id' => $category_id]);

    // 4. Delete category image file
    if (!empty($category['image'])) {
        $category_image_path = "../uploads/" . $category['image'];
        if (file_exists($category_image_path)) {
            unlink($category_image_path);
        }
    }

    // 5. Delete the category itself
    $delete_category_stmt = $conn_pdo->prepare("DELETE FROM categories WHERE id = :category_id");
    $delete_category_stmt->execute([':category_id' => $category_id]);

    // Commit transaction
    $conn_pdo->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Category and all related data deleted successfully.',
        'data' => $deleted_items
    ]);

} catch (PDOException $e) {
    $conn_pdo->rollBack();
    error_log("Delete Category Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
} catch (Exception $e) {
    $conn_pdo->rollBack();
    error_log("Delete Category Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'An error occurred while deleting the category.']);
}
?>

