<?php
header('Content-Type: application/json');
include "../includes/functions.php"; // assumes $conn and insert_query() are available

// Enable mysqli exceptions so we can catch errors in try/catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
        exit;
    }

    $client_id   = isset($_POST['client_id']) ? intval($_POST['client_id']) : 0;
    $user_id     = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0; // optional right now
    $message     = trim($_POST['message'] ?? '');
    $created_by  = isset($_POST['created_by']) ? intval($_POST['created_by']) : null; // who created the message ( user/admin)
    $sender_id   = isset($_POST['sender_id']) ? intval($_POST['sender_id']) : null; // who is sending the message (client or user/admin)
    $category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : null; // required

    $message_type = trim($_POST['message_type'] ?? 'text');
    // Ensure message_type is never empty - default to 'text' if empty
    if (empty($message_type)) {
        $message_type = 'text';
    }
    
    $order_status = isset($_POST['order_status']) ? intval($_POST['order_status']) : null;
    $reply_to_message_id_in = isset($_POST['reply_to_message_id']) ? intval($_POST['reply_to_message_id']) : 0;
    
    // If sender_id is 0 or not set, use client_id as sender_id
    if (empty($sender_id) || $sender_id == 0) {
        $sender_id = $client_id;
    }
    
    // Log for debugging
    error_log("conversation_reply_mobile_api - client_id: $client_id, sender_id: $sender_id, created_by: " . ($created_by ?? 'NULL') . ", message_type: $message_type");
    $attachment_path = null;
    $attachment_files = []; // For storing file info before processing
    $latitude = null;
    $longitude = null;

    // Handle attachments - support single or multiple images
    if (in_array($message_type, ['voice', 'image', 'pdf', 'video']) && isset($_FILES['attachment'])) {
        $target_dir = "../uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        // Check if multiple files are uploaded (array format)
        if (is_array($_FILES['attachment']['name'])) {
            // Multiple images - collect file info
            $file_count = count($_FILES['attachment']['name']);
            for ($i = 0; $i < $file_count; $i++) {
                if ($_FILES['attachment']['error'][$i] == 0) {
                    $file_extension = pathinfo($_FILES["attachment"]["name"][$i], PATHINFO_EXTENSION);
                    $new_file_name = $message_type . '_' . uniqid() . '_' . time() . '_' . $i . '.' . $file_extension;
                    $target_file = $target_dir . $new_file_name;
                    
                    if (move_uploaded_file($_FILES["attachment"]["tmp_name"][$i], $target_file)) {
                        $attachment_files[] = $new_file_name;
                    }
                }
            }
        } else {
            // Single file (backward compatible)
            if ($_FILES['attachment']['error'] == 0) {
                $file_extension = pathinfo($_FILES["attachment"]["name"], PATHINFO_EXTENSION);
                $new_file_name = $message_type . '_' . uniqid() . '_' . time() . '.' . $file_extension;
                $target_file = $target_dir . $new_file_name;

                if (move_uploaded_file($_FILES["attachment"]["tmp_name"], $target_file)) {
                    $attachment_files[] = $new_file_name;
                }
            }
        }
        
        // If only one file, set attachment_path for backward compatibility
        if (count($attachment_files) == 1) {
            $attachment_path = $attachment_files[0];
            $message = ''; // no text if file present
        } elseif (count($attachment_files) > 1) {
            $message = ''; // no text if files present
        }
    } elseif ($message_type === 'location') {
        // Check if latitude and longitude are provided
        if (isset($_POST['latitude']) && isset($_POST['longitude'])) {
            $latitude = floatval($_POST['latitude']);
            $longitude = floatval($_POST['longitude']);
            // Keep message text if address is provided, otherwise use coordinates
            if (empty($message)) {
                $message = $latitude . ', ' . $longitude;
            }
        } else {
            // If location type but no coordinates, return error
            echo json_encode(['status' => 'error', 'message' => 'يرجى تحديد الموقع على الخريطة.']);
            exit;
        }
    }

    // Validate required fields
    if (!$client_id) {
        echo json_encode(['status' => 'error', 'message' => 'بيانات المحادثة غير مكتملة.']);
        exit;
    }

    // Check if conversation already exists
    $conv_sql = "SELECT id, is_favorite FROM conversations WHERE client_id = $client_id AND category_id = $category_id LIMIT 1";
    $conv_result = mysqli_query($conn, $conv_sql);

    if ($conv_result && mysqli_num_rows($conv_result) > 0) {
        $conv_row = mysqli_fetch_assoc($conv_result);
        $conversation_id = $conv_row['id'];
    } else {
        // Insert new conversation
        $conv_insert = "INSERT INTO conversations (client_id, user_id, replied, category_id) VALUES ($client_id, $user_id, 0, $category_id)";
        if (mysqli_query($conn, $conv_insert)) {
            $conversation_id = mysqli_insert_id($conn);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'تعذر بدء المحادثة. يرجى المحاولة مرة أخرى.']);
            exit;
        }
    }

    // Validate reply_to_message_id: must belong to the same conversation
    $valid_reply_to_message_id = null;
    if ($reply_to_message_id_in > 0) {
        $chk_sql = "SELECT id, conversation_id FROM conversation_replies WHERE id = " . intval($reply_to_message_id_in) . " LIMIT 1";
        $chk_res = mysqli_query($conn, $chk_sql);
        if ($chk_res && mysqli_num_rows($chk_res) > 0) {
            $chk_row = mysqli_fetch_assoc($chk_res);
            if (intval($chk_row['conversation_id']) === intval($conversation_id)) {
                $valid_reply_to_message_id = intval($reply_to_message_id_in);
            }
        }
    }

    // Insert replies - create separate reply for each image
    $replies_inserted = 0;
    $insert_error = false;
    
    // If multiple images, create a separate reply for each
    if (!empty($attachment_files) && count($attachment_files) > 1) {
        // Multiple images - create separate reply for each
        foreach ($attachment_files as $file_name) {
            $columns = "`conversation_id`, `sender_id`, `created_by`, `message_type`, `message`, `attachment_path`";
            $safe_message = mysqli_real_escape_string($conn, ''); // Empty message for image-only replies
            $values = "$conversation_id, " . ($sender_id ?? 'NULL') . ", " . ($created_by ?? 'NULL') . ", '" . mysqli_real_escape_string($conn, $message_type) . "', '" . $safe_message . "', '" . mysqli_real_escape_string($conn, $file_name) . "'";
            
            $reply_insert = "INSERT INTO conversation_replies ($columns) VALUES ($values)";
            if (mysqli_query($conn, $reply_insert)) {
                $replies_inserted++;
            } else {
                $insert_error = true;
                break;
            }
        }
    } else {
        // Single reply (text message, single image, location, etc.)
        $columns = "`conversation_id`";
        $values = "$conversation_id";
        if ($valid_reply_to_message_id !== null) {
            $columns .= ", `reply_to_message_id`";
            $values .= ", " . $valid_reply_to_message_id;
        }
        $columns .= ", `sender_id`, `created_by`, `message_type`, `message`";
        $safe_message = mysqli_real_escape_string($conn, $message ?? '');
        $values .= ", " . ($sender_id ?? 'NULL') . ", " . ($created_by ?? 'NULL') . ", '" . mysqli_real_escape_string($conn, $message_type) . "', '" . $safe_message . "'";

        if ($attachment_path) {
            $columns .= ", `attachment_path`";
            $values .= ", '" . mysqli_real_escape_string($conn, $attachment_path) . "'";
        }
        if ($latitude !== null && $longitude !== null) {
            $columns .= ", `latitude`, `longitude`";
            $values .= ", '$latitude', '$longitude'";
        }
        if ($order_status !== null && $message_type === 'order') {
            $columns .= ", `order_status`";
            $values .= ", $order_status";
        }

        $reply_insert = "INSERT INTO conversation_replies ($columns) VALUES ($values)";
        $last_reply_id = null;
        if (mysqli_query($conn, $reply_insert)) {
            $replies_inserted = 1;
            $last_reply_id = mysqli_insert_id($conn);
        } else {
            $insert_error = true;
        }
    }

    if (!$insert_error && $replies_inserted > 0) {
        // Mark conversation as not replied yet
        $update = "UPDATE conversations SET `replied` = 0 WHERE id = $conversation_id";
        $is_fav_conv = 0;
        if (isset($conv_row)) {
            $is_fav_conv = $conv_row['is_favorite'];
        }
        if ($is_fav_conv == 1) {
            $is_fav = "true";
        } else {
            $is_fav = "false";
        }
        mysqli_query($conn, $update);

        if($message_type == 'product'){
            $category_name_notify = get_col('categories', 'name','id', $category_id);
            $client_name_notify = get_col('users', 'name','id', $client_id);
            $message = "لديك طلب منتج جديد في محادثة " . $category_name_notify . " من العميل " . $client_name_notify;
            $message_en = "You have a new product order in " . $category_name_notify . " conversation from client " . $client_name_notify;
            $static_message = "سيقوم فريق AREvents بالتواصل معك بأسرع وقت
أوقات الدوام الرسمي من الساعة 9 صباحا حتى الساعة 9 مساءا
للاستفسار يمكنك الاتصال على الارقام التالية
مركز الافراح ( 0777606010 )
البالونات ( 0777606024 )
المزارع ( 0777606028 )
الازهار ( 0777050809 )
الطباعة ( 0777050409 )";
            $reply_insert_for_product = "INSERT INTO conversation_replies (`conversation_id`, `sender_id`, `created_by`, `message_type`, `message`) VALUES ($conversation_id, " . ($user_id ?? 'NULL') . ", " . ($user_id ?? 'NULL') . ", 'text', '$static_message')";
            mysqli_query($conn, $reply_insert_for_product);
        } elseif ($message_type == 'order') {
            $category_name_notify = get_col('categories', 'name','id', $category_id);
            $message = "لديك طلب جديد في محادثة " . $category_name_notify;
            $message_en = "You have a new order in " . $category_name_notify . " conversation";
        } else if ($message_type == 'location') {
            $category_name_notify = get_col('categories', 'name','id', $category_id);
            $message = "لديك موقع جديد في محادثة " . $category_name_notify;
            $message_en = "You have a new location in " . $category_name_notify . " conversation";
        }

        // Send response FIRST to prevent blocking
        $response = ['status' => 'success', 'conversation_id' => $conversation_id];
        // Include reply_id for order messages so frontend can display immediately
        if ($message_type === 'order' && $last_reply_id) {
            $response['reply_id'] = $last_reply_id;
        }
        echo json_encode($response);
        
        // Flush output to send response to client immediately
        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request();
        } else {
            if (ob_get_level() > 0) {
                ob_end_flush();
            }
            flush();
        }

        /*** Mobile Notification Part - Now non-blocking since response already sent ***/
        if ($sender_id == $client_id) { // client is sender
            $send_to = 'user';
            
            // Fetch recipients
            $device_ids = [];
            $user_sql = "SELECT id, mobile_token, user_type_id, job_id FROM users 
                        WHERE ((user_type_id = 2 AND job_id = $category_id) OR (user_type_id = 1))
                        AND mobile_token IS NOT NULL 
                        AND mobile_token != ''
                        AND mobile_token != 'null'
                        AND (is_deleted = 0 OR is_deleted IS NULL)
                        AND (is_blocked = 0 OR is_blocked IS NULL)"; // include admins and users
            $user_result = mysqli_query($conn, $user_sql);
            
            if (!$user_result) {
                error_log("SQL Error in notification query: " . mysqli_error($conn));
            }

            $found_users = 0;
            while ($row = mysqli_fetch_assoc($user_result)) {
                $found_users++;
                $mobile_token = trim($row['mobile_token'] ?? '');
                if (empty($mobile_token) || $mobile_token === 'null') {
                    continue; // Skip if token is empty
                }
                
                if ($row['user_type_id'] == 1) {
                    // Check if admin wants notifications for this category(1 wants, 0 doesn't want)
                    $cat_check_sql = "SELECT notify_admin FROM categories 
                                    WHERE id = '$category_id' LIMIT 1";
                    $cat_check_res = mysqli_query($conn, $cat_check_sql);
                    $cat_row = mysqli_fetch_assoc($cat_check_res);
                    if ($cat_row && $cat_row['notify_admin'] == 1) {
                        $device_ids[] = $mobile_token;
                        error_log("Added admin device token for user_id: " . $row['id']);
                    } else {
                        error_log("Admin user_id " . $row['id'] . " has notify_admin = 0 for category $category_id");
                    }
                } else {
                    // user_type_id = 2, always send
                    $device_ids[] = $mobile_token;
                    error_log("Added user device token for user_id: " . $row['id'] . ", job_id: " . $row['job_id']);
                }
            }
            
            error_log("Found $found_users users with mobile_token for category $category_id, " . count($device_ids) . " will receive notifications");

            // Get sender info
            $user_info_sql = "SELECT name, image FROM users WHERE id = $client_id";
            $user_info_res = mysqli_query($conn, $user_info_sql);
            $user_info = mysqli_fetch_assoc($user_info_res);
            $user_name = $user_info['name'] ?? '';
            $user_image = $user_info['image'] ?? '';

        } else { // user/admin is sender
            $send_to = 'client';
            $notify_id = $client_id;
            $sqlClientDeviceId = "SELECT mobile_token FROM users WHERE id='$client_id'";
            
            $user_sql = "SELECT jobs.job_name as name, image 
                        FROM users 
                        INNER JOIN jobs ON users.job_id = jobs.id 
                        WHERE users.id = $sender_id";
            $user_result = mysqli_query($conn, $user_sql);
            $user_row = mysqli_fetch_assoc($user_result);
            $user_name = $user_row['name'] ?? '';
            $user_image = $user_row['image'] ?? '';

            $device_ids = [];
            $res = mysqli_query($conn, $sqlClientDeviceId);
            while ($row = mysqli_fetch_assoc($res)) {
                $mobile_token = trim($row['mobile_token'] ?? '');
                if (!empty($mobile_token)) {
                    $device_ids[] = $mobile_token;
                }
            }
        }

        // Send notifications (non-blocking with short timeout)
        if (empty($device_ids)) {
            error_log("No device tokens found for notification. Sender: $sender_id, Client: $client_id, Category: $category_id");
        } else {
            error_log("Sending notifications to " . count($device_ids) . " devices. Sender: $sender_id, Client: $client_id");
        }
        
        foreach ($device_ids as $device_id) {
            if ($device_id) {
                if (in_array($message_type, ['product', 'order', 'location'], true)) {
                    $notificationMessage = api_push_notification(
                        'لديك رسالة جديدة',
                        'You have a new message',
                        $message,
                        $message_en,
                        [
                            'conversation_id' => $conversation_id,
                            'is_fav' => $is_fav,
                            'name' => $user_name,
                            'image' => $user_image,
                        ]
                    );
                } else {
                    $notificationMessage = api_push_chat_notification(
                        $message,
                        [
                            'conversation_id' => $conversation_id,
                            'is_fav' => $is_fav,
                            'name' => $user_name,
                            'image' => $user_image,
                        ]
                    );
                }
                error_log("Sending notification to device: " . substr($device_id, 0, 20) . "...");
                sendMobileNotification($notificationMessage, $device_id, 'conversation_id', $conversation_id);
            }
        }
        /*** End Mobile Notification Part ***/
        
        // BADGE UPDATES DISABLED - They were causing infinite loops and server overload
        // Badge counts are fetched by the app when needed via conversation_unread_count.php
    } else {
        echo json_encode(['status' => 'error', 'message' => 'تعذر إرسال الرسالة. يرجى المحاولة مرة أخرى.']);
    }
} catch (mysqli_sql_exception $e) {
    // mysqli_sql_exception doesn't implement getSQLState(); use getCode() and include trace for diagnostics
    error_log("Conversation Reply حدث خطأ غير متوقع. " . $e->getMessage() . " Code: " . $e->getCode() . "\nTrace: " . $e->getTraceAsString());
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.',
        'code' => $e->getCode()
    ]);
    exit;
} catch (Exception $e) {
    error_log("Conversation Reply حدث خطأ غير متوقع. " . $e->getMessage() . "\nTrace: " . $e->getTraceAsString());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ في الخادم. يرجى المحاولة لاحقاً. يرجى المحاولة لاحقاً.']);
    exit;
}
?>
