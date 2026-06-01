<?php
// Start output buffering FIRST to catch any unwanted output (including from includes)
ob_start();

// Suppress any warnings/notices that might output before JSON
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
ini_set('log_errors', 1);

// Include functions.php first (may output errors)
include "../includes/functions.php";

// Re-disable display_errors after functions.php (which may enable it)
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);

// Clear any output that might have been generated from includes
ob_clean();

// Now set header after clearing any output
header('Content-Type: application/json; charset=utf-8');

global $conn_pdo;

define('MOBILE_APP_TOKEN', 'AREvents_Mobile_App_Token_2024_Secure');

// Validate token from mobile app - check Authorization header first, then GET/POST
$token = '';

// Try to get Authorization header (check multiple possible locations)
$auth_header = null;
if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
    $auth_header = $_SERVER['HTTP_AUTHORIZATION'];
} elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
    $auth_header = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
} elseif (function_exists('apache_request_headers')) {
    $headers = apache_request_headers();
    if (isset($headers['Authorization'])) {
        $auth_header = $headers['Authorization'];
    } elseif (isset($headers['authorization'])) {
        $auth_header = $headers['authorization'];
    }
}

// Extract token from Authorization header
if ($auth_header) {
    // Handle "Bearer TOKEN" format
    if (preg_match('/Bearer\s+(.*)$/i', $auth_header, $matches)) {
        $token = trim($matches[1]);
    } else {
        $token = trim($auth_header);
    }
}

// Fallback to GET/POST parameters
if (empty($token)) {
    if (isset($_GET['token'])) {
        $token = trim($_GET['token']);
    } elseif (isset($_POST['token'])) {
        $token = trim($_POST['token']);
    }
}

if (empty($token) || $token !== MOBILE_APP_TOKEN) {
    ob_clean();
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Invalid or missing authentication token.']);
    ob_end_flush();
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_clean();
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed.']);
    ob_end_flush();
    exit;
}

$client_id = isset($_POST['client_id']) ? intval($_POST['client_id']) : 0;
$points_to_redeem = isset($_POST['points']) ? intval($_POST['points']) : 0;

if ($client_id <= 0) {
    ob_clean();
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Client ID is required.']);
    ob_end_flush();
    exit;
}

if ($points_to_redeem < 100) {
    ob_clean();
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Minimum withdrawal is 100 points.']);
    ob_end_flush();
    exit;
}

// Check if points is multiple of 100
if ($points_to_redeem % 100 !== 0) {
    ob_clean();
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Points must be multiple of 100 (100, 200, 300, etc.).']);
    ob_end_flush();
    exit;
}

try {
    $conn_pdo->beginTransaction();
    
    // Get user current balance
    $stmt = $conn_pdo->prepare("SELECT points_balance FROM users WHERE id = :client_id FOR UPDATE");
    $stmt->execute([':client_id' => $client_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        $conn_pdo->rollBack();
        ob_clean();
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'User not found.']);
        ob_end_flush();
        exit;
    }
    
    $current_balance = (int)($user['points_balance'] ?? 0);
    
    if ($current_balance < $points_to_redeem) {
        $conn_pdo->rollBack();
        ob_clean();
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Insufficient points balance.']);
        ob_end_flush();
        exit;
    }
    
    // Calculate cash value (100 points = 5 JOD)
    $cash_value = ($points_to_redeem / 100) * 5;
    
    // Create redemption request
    $redemption_date = date('Y-m-d H:i:s');
    $qr_data = json_encode([
        'client_id' => $client_id,
        'points' => $points_to_redeem,
        'redemption_date' => $redemption_date
    ]);
    
    $insert_stmt = $conn_pdo->prepare("
        INSERT INTO points_redemption_history 
        (client_id, redeemed_points, cash_value, redemption_date, status, qr_code_data, created_at, updated_at)
        VALUES (:client_id, :redeemed_points, :cash_value, :redemption_date, 'pending', :qr_code_data, NOW(), NOW())
    ");
    $insert_stmt->execute([
        ':client_id' => $client_id,
        ':redeemed_points' => $points_to_redeem,
        ':cash_value' => $cash_value,
        ':redemption_date' => $redemption_date,
        ':qr_code_data' => $qr_data
    ]);
    
    $redemption_id = $conn_pdo->lastInsertId();
    
    // Generate QR code URL (full URL for scanning)
    $base_url = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $base_url .= '://' . $_SERVER['HTTP_HOST'];
    // Extract relative path from API_BASE (remove Root URL prefix)
    $api_path = str_replace(Root, '', API_BASE);
    $qr_api_url = $base_url . '/' . $api_path . "points_redeem_qr_api.php?redemption_id=$redemption_id&client_id=$client_id&points=$points_to_redeem&date=" . urlencode($redemption_date);
    
    // Generate QR code image URL using Google Charts API
    $qr_image_external_url = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($qr_api_url);
    
    // Download QR code image and save to upload folder
    // Use UPLOAD constant directly (it's already a filesystem path: PROJECT_ROOT . "backend/uploads/")
    $target_dir = UPLOAD;
    if (!file_exists($target_dir)) {
        @mkdir($target_dir, 0777, true);
    }
    
    $qr_file_name = 'qr_redemption_' . $redemption_id . '_' . time() . '.png';
    $qr_file_path = $target_dir . $qr_file_name;
    
    // Download QR code image from external API
    $qr_image_data = @file_get_contents($qr_image_external_url);
    if ($qr_image_data === false) {
        error_log("Failed to download QR code image from: $qr_image_external_url");
        // Try alternative method: use cURL if available
        if (function_exists('curl_init')) {
            $ch = curl_init($qr_image_external_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            $qr_image_data = @curl_exec($ch);
            $curl_error = curl_error($ch);
            curl_close($ch);
            
            if ($qr_image_data === false || !empty($curl_error)) {
                error_log("Failed to download QR code via cURL: $curl_error");
                // Fallback: use external URL if download fails
                $qr_file_name = null;
                $qr_image_url = $qr_image_external_url;
            } else {
                // Save QR code image to upload folder
                if (file_put_contents($qr_file_path, $qr_image_data) === false) {
                    error_log("Failed to save QR code image to: $qr_file_path");
                    $qr_file_name = null;
                    $qr_image_url = $qr_image_external_url;
                } else {
                    // Successfully saved, use local file name
                    $qr_image_url = $qr_file_name;
                    error_log("QR code saved successfully via cURL: $qr_file_name");
                }
            }
        } else {
            // Fallback: use external URL if download fails
            $qr_file_name = null;
            $qr_image_url = $qr_image_external_url;
        }
    } else {
        // Save QR code image to upload folder
        if (file_put_contents($qr_file_path, $qr_image_data) === false) {
            error_log("Failed to save QR code image to: $qr_file_path");
            $qr_file_name = null;
            $qr_image_url = $qr_image_external_url;
        } else {
            // Successfully saved, use local file name
            $qr_image_url = $qr_file_name;
            error_log("QR code saved successfully: $qr_file_name");
        }
    }
    
    // Update redemption record with QR code data (store both URL and file name)
    $qr_storage_data = json_encode([
        'qr_api_url' => $qr_api_url,
        'qr_image_url' => $qr_image_url,
        'qr_file_name' => $qr_file_name
    ]);
    
    $update_qr = $conn_pdo->prepare("
        UPDATE points_redemption_history 
        SET qr_code_data = :qr_data 
        WHERE id = :redemption_id
    ");
    $update_qr->execute([
        ':qr_data' => $qr_storage_data,
        ':redemption_id' => $redemption_id
    ]);
    
    // Send message to chat system
    // Find conversation for this client with category_id = 4 (points redemption category)
    $conv_stmt = $conn_pdo->prepare("
        SELECT id FROM conversations 
        WHERE client_id = :client_id AND category_id = 4 
        LIMIT 1
    ");
    $conv_stmt->execute([':client_id' => $client_id]);
    $conversation = $conv_stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$conversation) {
        // Find admin/employee user for category_id = 4 to assign as user_id
        $find_admin = $conn_pdo->prepare("
            SELECT id FROM users 
            WHERE job_id = 4 AND user_type_id = 2 
            LIMIT 1
        ");
        $find_admin->execute();
        $admin_data = $find_admin->fetch(PDO::FETCH_ASSOC);
        $admin_user_id = $admin_data ? $admin_data['id'] : 1; // Default to 1 if no admin found
        
        // Create conversation if doesn't exist
        $create_conv = $conn_pdo->prepare("
            INSERT INTO conversations (client_id, user_id, category_id, created_at)
            VALUES (:client_id, :user_id, 4, NOW())
        ");
        $create_conv->execute([
            ':client_id' => $client_id,
            ':user_id' => $admin_user_id
        ]);
        $conversation_id = $conn_pdo->lastInsertId();
    } else {
        $conversation_id = $conversation['id'];
    }
    
    if ($conversation_id) {
        // Send redemption request message with QR code FROM CLIENT (client_id is the sender)
        $message_text = "طلب استرداد نقاط\nالنقاط: $points_to_redeem AREPoints\nالقيمة: $cash_value JOD\n\nيرجى مسح QR Code لإتمام العملية:";
        
        // Use file name if saved locally, otherwise try to use external URL
        // But for database, we need to store the file name or a reference
        // If external URL, we'll store it in a special format that chat.php can handle
        $attachment_path = null;
        if ($qr_file_name) {
            // Local file saved successfully
            $attachment_path = $qr_file_name;
        } elseif ($qr_image_external_url) {
            // Store external URL in a way that chat.php can recognize
            // We'll store it as a special marker that chat.php can detect
            $attachment_path = 'external:' . $qr_image_external_url;
        }
        
        // Send message with both text and image (use 'text' type so text appears, attachment will show as image)
        $msg_stmt = $conn_pdo->prepare("
            INSERT INTO conversation_replies 
            (conversation_id, sender_id, created_by, message_type, message, attachment_path, created_at)
            VALUES (:conversation_id, :sender_id, :created_by, 'text', :message, :qr_image, NOW())
        ");
        $msg_stmt->execute([
            ':conversation_id' => $conversation_id,
            ':sender_id' => $client_id, // CLIENT ID (who requested the redemption)
            ':created_by' => $client_id, // CLIENT ID (who requested the redemption)
            ':message' => $message_text,
            ':qr_image' => $attachment_path
        ]);
        
        error_log("Points redemption message sent - conversation_id: $conversation_id, sender_id: $client_id, attachment: $attachment_path");
    } else {
        error_log("Failed to find or create conversation for client_id: $client_id, category_id: 4");
    }
    
    $conn_pdo->commit();
    
    // Clear any output buffer before sending JSON
    ob_clean();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Redemption request created successfully.',
        'data' => [
            'redemption_id' => $redemption_id,
            'points_redeemed' => $points_to_redeem,
            'cash_value' => number_format($cash_value, 2, '.', ''),
            'qr_url' => $qr_api_url,
            'qr_image_url' => $qr_image_url,
            'new_balance' => $current_balance - $points_to_redeem
        ]
    ]);
    
    // End output buffering and send output
    ob_end_flush();
    exit;
    
} catch (PDOException $e) {
    if (isset($conn_pdo)) {
        $conn_pdo->rollBack();
    }
    error_log("Points Redeem Error: " . $e->getMessage());
    
    // Clear any output buffer before sending error JSON
    ob_clean();
    
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
    
    // End output buffering and send output
    ob_end_flush();
    exit;
} catch (Exception $e) {
    if (isset($conn_pdo)) {
        $conn_pdo->rollBack();
    }
    error_log("Points Redeem Error: " . $e->getMessage());
    
    // Clear any output buffer before sending error JSON
    ob_clean();
    
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'An error occurred while processing your request.']);
    
    // End output buffering and send output
    ob_end_flush();
    exit;
}

