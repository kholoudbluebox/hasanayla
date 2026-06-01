<?php
$allowedOrigins = [
  'https://areventsjo.com',
  'https://arevents.mrballoon-jo.com'
];

if (isset($_SERVER['HTTP_ORIGIN']) && in_array($_SERVER['HTTP_ORIGIN'], $allowedOrigins)) {
  header("Access-Control-Allow-Origin: " . $_SERVER['HTTP_ORIGIN']);
}

header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(200);
  exit;
}

include("db_function.php");
include_once __DIR__ . '/api_notifications.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
ini_set('memory_limit', '-1');
error_reporting(E_ALL);
mysqli_query($conn, "SET time_zone = '+03:00'");


function TableList($table)
{
  global $conn;
  $array = array();
  $check = mysqli_query($conn, "SHOW COLUMNS FROM $table LIKE 'is_deleted'");
  $check2 = mysqli_query($conn, "SHOW COLUMNS FROM $table LIKE 'isDeleted'");
  $check3 = mysqli_query($conn, "SHOW COLUMNS FROM $table LIKE 'handover'");
  $check4 = mysqli_query($conn, "SHOW COLUMNS FROM $table LIKE 'is_standby'");

  $exists = (mysqli_num_rows($check)) ? " Where is_deleted='0' " : "";
  $exists2 = (mysqli_num_rows($check2)) ? " Where isDeleted='0' " : "";
  $exists3 = (mysqli_num_rows($check3)) ? " Where handover='1' " : "";
  $exists4 = (mysqli_num_rows($check4)) ? " Where is_standby='0' " : "";

  $query = "SELECT * FROM $table $exists $exists2  $exists3 $exists4 Order By id ASC ";
  // echo $query;
  $result = mysqli_query($conn, $query);
  while ($row = mysqli_fetch_object($result)) {
    $array[] = $row;
  }
  return $array;
}

function get_SpecificList($tbl, $colWhere, $value)
{
  global $conn;
  $array = array();
  $check = mysqli_query($conn, "SHOW COLUMNS FROM $tbl LIKE 'is_deleted'");
  $exists = (mysqli_num_rows($check)) ? " AND is_deleted='0' " : "";
  $query = "SELECT * from $tbl  where $colWhere='$value'  $exists ";
  // echo $query;
  $result = mysqli_query($conn, $query);
  while ($row = mysqli_fetch_object($result)) {
    $array[] = $row;
  }
  return $array;
}

function get_SpecificList2($tbl, $colWhere, $value, $colWhere2, $value2)
{
  global $conn;
  $array = array();
  $check = mysqli_query($conn, "SHOW COLUMNS FROM $tbl LIKE 'is_deleted'");
  $exists = (mysqli_num_rows($check)) ? " AND is_deleted='0' " : "";
  $query = "SELECT * from $tbl  where $colWhere='$value' and $colWhere2='$value2'  $exists ";
  // echo $query;
  $result = mysqli_query($conn, $query);
  while ($row = mysqli_fetch_object($result)) {
    $array[] = $row;
  }
  return $array;
}

function get_information($tbl, $id)
{
  global $conn;
  $sql = "SELECT * from $tbl  where id='$id'";
  // echo $sql;
  $result = mysqli_query($conn, $sql);
  $row = mysqli_fetch_assoc($result);
  return $row;
}

function get_information_by_column($tbl,$col, $id)
{
  global $conn;
  $sql = "SELECT * from $tbl  where $col='$id'";
  // echo $sql;
  $result = mysqli_query($conn, $sql);
  $row = mysqli_fetch_assoc($result);
  return $row;
}


function get_col($tbl, $col, $colWhere, $where)
{
  global $conn;
  $query = "select $col as col from $tbl  where $colWhere='$where' ";
  //  echo $query;
  $result = mysqli_query($conn, $query);
  $row = mysqli_fetch_assoc($result);
  if (isset($row['col'])) {
    return $row['col'];
  } else {
    return '';
  }
}




function get_column($tbl, $col, $id)
{
    global $conn;
  $query = "select $col as col from $tbl  where id='$id' ";
  //  echo '<br>'.$query.'<br>';
  $result = mysqli_query($conn, $query);
  $row = mysqli_fetch_assoc($result);
  return $row['col'];
}
function format_phone_number($number) {
    // Remove spaces, dashes, and parentheses
    $number = preg_replace('/[\s\-\(\)]/', '', $number);

    // Remove leading '+'
    if (strpos($number, '+') === 0) {
        $number = substr($number, 1);
    }

    // If starts with '00962', replace with '962'
    if (strpos($number, '00962') === 0) {
        $number = '962' . substr($number, 5);
    }
    // If starts with '962', do nothing
    else if (strpos($number, '962') === 0) {
        // already correct
    }
    // If starts with '0', replace with '962'
    else if (strpos($number, '0') === 0) {
        $number = '962' . substr($number, 1);
    }
    return $number;
}
function send_sms($mobile, $message)
{
  $user = "AREvents";
  $pass = "Events@25";
  $sid = "AREvents";
  $type = "4";
  $mobile = format_phone_number($mobile);
  $message = urlencode($message);
  $url = "http://82.212.81.40:8080/websmpp/websms?user={$user}&pass={$pass}&sid={$sid}&mno={$mobile}&type={$type}&text={$message}";
  $ch = curl_init($url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $response = curl_exec($ch);
  if (curl_errno($ch)) {
    echo 'Curl error: ' . curl_error($ch);
  }
  curl_close($ch);
  return $response;
}

function getConversationReplies($conversation_id) {
    global $conn;

    $conversation_id = (int)$conversation_id;

    $sql = "
       SELECT conversation_replies.id, conversation_replies.message, conversation_replies.created_at,
       conversation_replies.sender_id, clients.name AS client_name,
       conversation_replies.created_by, users.name AS user_name,
       conversation_replies.message_type, conversation_replies.attachment_path
      FROM conversation_replies
      LEFT JOIN clients ON conversation_replies.sender_id = clients.id
      LEFT JOIN users ON conversation_replies.created_by = users.id
      WHERE conversation_replies.conversation_id = $conversation_id
      ORDER BY conversation_replies.created_at ASC

    ";

    $result = mysqli_query($conn, $sql);
    $replies = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $replies[] = $row;
        }
        mysqli_free_result($result);
    }

    return $replies;
}

/**
 * Count unread messages in a single conversation for a given viewer (client, user, or admin).
 * Logic aligned with conversation_unread_count.php:
 * - Client (3): count messages from admin/employee (1,2), exclude own (sender_id != viewer).
 * - Admin (1): count messages from client (3); no sender exclusion (same as conversation_unread_count when no user_id).
 * - User (2): count messages from client (3), exclude own (sender_id != viewer).
 *
 * @param int $conversation_id Conversation ID
 * @param int $viewer_user_id  Current user ID (for client/employee; for admin can be 0 = no exclusion)
 * @param int $viewer_user_type_id 1 = admin, 2 = user/employee, 3 = client
 * @return int Unread message count for this conversation
 */
function get_conversation_unread_count($conversation_id, $viewer_user_id, $viewer_user_type_id)
{
    global $conn;
    $conversation_id = (int) $conversation_id;
    $viewer_user_id = (int) $viewer_user_id;
    $viewer_user_type_id = (int) $viewer_user_type_id;

    // Admin (1): don't exclude by sender (match conversation_unread_count.php when user_id is null)
    $exclude_own = ($viewer_user_type_id !== 1 && $viewer_user_id > 0)
        ? " AND cr.sender_id != " . $viewer_user_id
        : "";

    $sql = "SELECT COUNT(*) AS cnt
            FROM conversation_replies cr
            INNER JOIN users u_sender ON u_sender.id = cr.sender_id
            WHERE cr.conversation_id = ?
              AND cr.is_read = 0
              $exclude_own
              AND (
                  (? = 3 AND u_sender.user_type_id IN (1, 2))
                  OR (? IN (1, 2) AND u_sender.user_type_id = 3)
              )";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return 0;
    }
    mysqli_stmt_bind_param($stmt, 'iii', $conversation_id, $viewer_user_type_id, $viewer_user_type_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $row ? (int) $row['cnt'] : 0;
}

/**
 * Get unread message counts for multiple conversations in one query (for list views).
 * Logic aligned with conversation_unread_count.php: admin (1) does not exclude by sender; client (3) and user (2) exclude own.
 *
 * @param int[] $conversation_ids  Array of conversation IDs
 * @param int   $viewer_user_id    Current user ID (for client/employee; for admin can be 0 = no exclusion)
 * @param int   $viewer_user_type_id 1 = admin, 2 = user/employee, 3 = client
 * @return array Associative array [ conversation_id => unread_count ]. Missing conversations get 0.
 */
function get_conversations_unread_counts($conversation_ids, $viewer_user_id, $viewer_user_type_id)
{
    global $conn;
    $viewer_user_id = (int) $viewer_user_id;
    $viewer_user_type_id = (int) $viewer_user_type_id;

    $out = [];
    foreach ($conversation_ids as $cid) {
        $out[(int) $cid] = 0;
    }
    if (empty($conversation_ids)) {
        return $out;
    }

    $ids = array_map('intval', array_values($conversation_ids));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    // Admin (1): don't exclude by sender (match conversation_unread_count.php when user_id is null)
    $exclude_own = ($viewer_user_type_id !== 1 && $viewer_user_id > 0)
        ? " AND cr.sender_id != ?"
        : "";

    $sql = "SELECT cr.conversation_id, COUNT(*) AS cnt
            FROM conversation_replies cr
            INNER JOIN users u_sender ON u_sender.id = cr.sender_id
            WHERE cr.conversation_id IN ($placeholders)
              AND cr.is_read = 0
              $exclude_own
              AND (
                  (? = 3 AND u_sender.user_type_id IN (1, 2))
                  OR (? IN (1, 2) AND u_sender.user_type_id = 3)
              )
            GROUP BY cr.conversation_id";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return $out;
    }
    if ($viewer_user_type_id !== 1 && $viewer_user_id > 0) {
        $types = str_repeat('i', count($ids)) . 'iii';
        $params = array_merge($ids, [$viewer_user_id, $viewer_user_type_id, $viewer_user_type_id]);
    } else {
        $types = str_repeat('i', count($ids)) . 'ii';
        $params = array_merge($ids, [$viewer_user_type_id, $viewer_user_type_id]);
    }
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $out[(int) $row['conversation_id']] = (int) $row['cnt'];
    }
    mysqli_stmt_close($stmt);
    return $out;
}

function check_to_delete($tbl, $col, $id)
{
  global $conn;
  $sql = " SELECT * FROM $tbl where $col= '$id' ";
  $result = mysqli_query($conn, $sql);
  $num_rows = mysqli_num_rows($result);
  if ($num_rows == 0) {
    return true;
  } else {
    return false;
  }
}

function get_temp()
{
    $url = 'http://api.openweathermap.org/data/2.5/forecast?id=250441&APPID=6e9ef3d1330677e5e997c46fc1d76a0f';
   $raw_geocode = json_decode( file_get_contents( $url) );
   $temp = (int)$raw_geocode->list[0]->main->temp;
   $temp = $temp - 273;
     if($temp !=""){
       return($temp);
     }
     else {
  return ("");
     }

}

function get_country()
{
  $content = file_get_contents('http://api.openweathermap.org/data/2.5/forecast?id=250441&APPID=6e9ef3d1330677e5e997c46fc1d76a0f');
  $content_array=json_decode($content);
  if($content_array->city->name !=""){
    return($content_array->city->name);
  }
  else {
  return ("Jordan");
  }
}

function get_report($sql)
{
  global $conn;
  $array = array();
  $query = $sql;
  $result = mysqli_query($conn, $query);
  while ($row = mysqli_fetch_object($result)) {
    $array[] = $row;
  }
  return $array;
}


function fetch_query($sql) {
  global $conn; // Assuming $conn is your database connection

  $result = mysqli_query($conn, $sql);
  
  if ($result) {
      return mysqli_fetch_assoc($result); // Fetch one row as an associative array
  }
  
  return null; // Return null if query fails or no data found
}
function checkContent($tbl, $col, $val)
{
  global $conn;
  $query = "select * from $tbl  where $col='$val' ";
  if (check_existance($query)) {
    $row = get_record($query);
    $id = $row['id'];
  } else {
    $insert = "Insert INTO $tbl (`$col`) VALUES ('$val')";
    $id = insert_query($insert);
  }
  return $id;
}


function randomPassword()
{
  $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
  $pass = array();
  $alphaLength = strlen($alphabet) - 1;
  for ($i = 0; $i < 8; $i++) {
    $n = rand(0, $alphaLength);
    $pass[] = $alphabet[$n];
  }
  return implode($pass);
}



function check_old_password($id, $old_pass)
{
  global $conn;
  $query = "SELECT * FROM users WHERE id='$id' AND password='$old_pass'";

  $result = mysqli_query($conn, $query);
  if (mysqli_num_rows($result) > 0) {

    return true;
  } else {
    return false;
  }
}

function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function getAccessToken($serviceAccountFile) {
    // Check if service account file exists
    if (!file_exists($serviceAccountFile)) {
        error_log("Service account file not found: " . $serviceAccountFile);
        return null;
    }

    $now = time();
    $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);

    // Check if service account data is valid
    if (!$serviceAccount || !isset($serviceAccount['client_email']) || !isset($serviceAccount['private_key'])) {
        error_log("Invalid service account file format");
        return null;
    }

    $header = [
        'alg' => 'RS256',
        'typ' => 'JWT'
    ];

    $payload = [
        'iss' => $serviceAccount['client_email'],
        'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
        'aud' => 'https://oauth2.googleapis.com/token',
        'iat' => $now,
        'exp' => $now + 3600
    ];

    $jwtHeader = base64url_encode(json_encode($header));
    $jwtPayload = base64url_encode(json_encode($payload));
    $jwt = $jwtHeader . '.' . $jwtPayload;

    // Sign JWT
    $privateKey = openssl_pkey_get_private($serviceAccount['private_key']);
    if (!$privateKey) {
        error_log("Failed to load private key");
        return null;
    }

    $signature = '';
    if (!openssl_sign($jwt, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
        error_log("Failed to sign JWT");
        openssl_free_key($privateKey);
        return null;
    }

    openssl_free_key($privateKey);
    $jwt .= '.' . base64url_encode($signature);

    // Get access token
    $postFields = http_build_query([
        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
        'assertion' => $jwt
    ]);

    $ch = curl_init('https://oauth2.googleapis.com/token');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/x-www-form-urlencoded'
    ]);
    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    return $result['access_token'] ?? null;
}
// Helper function to resize and compress image
function resize_and_compress($src, $dest, $mime, $max_dim = 1200, $quality = 80) {
    if ($mime === 'image/jpeg' || $mime === 'image/jpg') {
        $image = imagecreatefromjpeg($src);

        // Handle EXIF orientation (php-exif optional on server)
        $exif = null;
        if (function_exists('exif_read_data')) {
            $exif = @exif_read_data($src);
        }
        if (!empty($exif['Orientation'])) {
            switch ($exif['Orientation']) {
                case 3:
                    $image = imagerotate($image, 180, 0);
                    break;
                case 6:
                    $image = imagerotate($image, -90, 0);
                    break;
                case 8:
                    $image = imagerotate($image, 90, 0);
                    break;
            }
        }

    } elseif ($mime === 'image/png') {
        $image = imagecreatefrompng($src);
        // Convert PNG to JPEG (removes transparency)
        $bg = imagecreatetruecolor(imagesx($image), imagesy($image));
        $white = imagecolorallocate($bg, 255, 255, 255);
        imagefill($bg, 0, 0, $white);
        imagecopy($bg, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
        imagedestroy($image);
        $image = $bg;
    } else {
        return false;
    }

    $width = imagesx($image);
    $height = imagesy($image);

    // Resize if needed
    if ($width > $max_dim || $height > $max_dim) {
        if ($width > $height) {
            $new_width = $max_dim;
            $new_height = intval($height * $max_dim / $width);
        } else {
            $new_height = $max_dim;
            $new_width = intval($width * $max_dim / $height);
        }
        $resized = imagecreatetruecolor($new_width, $new_height);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
        imagedestroy($image);
        $image = $resized;
    }

    // Save as JPEG
    imagejpeg($image, $dest, $quality);
    imagedestroy($image);
    return true;
}

function sendMobileNotification($message, $deviceToken, $tag = '', $id = '', $badge = null, $silent = false, $lang = null)
{
    global $conn;

    if (!$silent && is_array($message)) {
        $message = api_normalize_push_message($message, $lang);
    }

    $serviceAccountFile = "../arevents-fb311-2c41430f5824.json";
    $projectId = 'arevents-fb311';

    // -------------------------------
    // 1) GET ACCESS TOKEN
    // -------------------------------
    $accessToken = getAccessToken($serviceAccountFile);
    if (!$accessToken) {
        error_log("Failed to obtain FCM token");
        return;
    }

    // -------------------------------
    // 2) CALCULATE BADGE IF NULL
    // -------------------------------
    if ($badge === null) {

        // Get user by device token
        $sql = "SELECT id, user_type_id, job_id FROM users WHERE mobile_token = ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $deviceToken);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        if (!$user) {
            $badge = 0; // no user found
        } else {
            $user_id = (int)$user["id"];
            $user_type_id = (int)$user["user_type_id"];
            $user_job_id = !empty($user["job_id"]) ? (int)$user["job_id"] : null;

            // Exclude own messages
            if ($user_type_id == 3 || $user_type_id == 1) {
                $exclude = "cr.sender_id != {$user_id}";
            } else if ($user_type_id == 2 && $user_job_id) {
                $exclude = "NOT (cr.sender_id = {$user_id} AND c.category_id = {$user_job_id})";
            } else {
                $exclude = "1=0"; // no results
            }

            // Sender type filter (who counts as \"other side\" of the chat)
            if ($user_type_id == 3) {
                // Client: count messages from admin/employee (1,2)
                $sender_condition = " AND u_sender.user_type_id IN (1,2) ";
            } else if ($user_type_id == 1 || $user_type_id == 2) {
                // Admin/user: count messages from client (3)
                $sender_condition = " AND u_sender.user_type_id = 3 ";
            } else {
                $sender_condition = " AND 1=0 ";
            }

            // Badge should match unread \"replies\": number of messages with is_read = 0 (same logic as conversation_unread_count.php main counter)
            // --------------------------
            // ADMIN TYPE 1
            // --------------------------
            if ($user_type_id == 1) {
                $badge_sql = "
                    SELECT COUNT(cr.id) AS unread_count
                    FROM conversations c
                    JOIN users u_client ON u_client.id = c.client_id
                    JOIN categories cat ON cat.id = c.category_id
                    JOIN conversation_replies cr ON cr.conversation_id = c.id
                    JOIN users u_sender ON u_sender.id = cr.sender_id
                    WHERE u_client.is_blocked = 0
                    AND cat.parent_id IS NULL
                    AND cr.is_read = 0
                    AND ($exclude)
                    $sender_condition
                ";
                $res = mysqli_query($conn, $badge_sql);
                $row = mysqli_fetch_assoc($res);
                $badge = (int)($row["unread_count"] ?? 0);
            }

            // --------------------------
            // USER TYPE 2
            // --------------------------
            else if ($user_type_id == 2 && $user_job_id) {
                $badge_sql = "
                    SELECT COUNT(cr.id) AS unread_count
                    FROM conversations c
                    JOIN users u_client ON u_client.id = c.client_id
                    JOIN conversation_replies cr ON cr.conversation_id = c.id
                    JOIN users u_sender ON u_sender.id = cr.sender_id
                    WHERE u_client.is_blocked = 0
                    AND c.category_id = {$user_job_id}
                    AND cr.is_read = 0
                    AND ($exclude)
                    $sender_condition
                ";
                $res = mysqli_query($conn, $badge_sql);
                $row = mysqli_fetch_assoc($res);
                $badge = (int)($row["unread_count"] ?? 0);
            }

            // --------------------------
            // CLIENT TYPE 3
            // --------------------------
            else if ($user_type_id == 3) {
                $badge_sql = "
                    SELECT COUNT(cr.id) AS unread_count
                    FROM conversations c
                    JOIN users u_client ON u_client.id = c.client_id
                    JOIN categories cat ON cat.id = c.category_id
                    JOIN conversation_replies cr ON cr.conversation_id = c.id
                    JOIN users u_sender ON u_sender.id = cr.sender_id
                    WHERE u_client.is_blocked = 0
                    AND cat.parent_id IS NULL
                    AND c.client_id = {$user_id}
                    AND cr.is_read = 0
                    AND ($exclude)
                    $sender_condition
                ";
                $res = mysqli_query($conn, $badge_sql);
                $row = mysqli_fetch_assoc($res);
                $badge = (int)($row["unread_count"] ?? 0);
            }

            else {
                $badge = 0;
            }
        }
    }

    // Make sure badge is integer
    $badge = (int)$badge;

    // -----------------------------------
    // 3) BUILD FCM v1 MESSAGE PAYLOAD
    // -----------------------------------
    $fields = [
        "message" => [
            "token" => $deviceToken,
            "data" => is_array($message["data"] ?? []) ? $message["data"] : [],
            "apns" => [
                "headers" => [
                    "apns-priority" => $silent ? "5" : "10"
                ],
                "payload" => [
                    "aps" => []
                ]
            ],
            "android" => [
                "priority" => "high"
            ]
        ]
    ];

    // --------------------------
    // NORMAL NOTIFICATION
    // --------------------------
    if (!$silent) {
        $fields["message"]["notification"] = [
            "title" => $message["title"] ?? "",
            "body"  => $message["message"] ?? ""
        ];

        if (!empty($message["image"])) {
            $fields["message"]["notification"]["image"] = $message["image"];
        }

        $fields["message"]["apns"]["payload"]["aps"] = [
            "alert" => [
                "title" => $message["title"] ?? "",
                "body"  => $message["message"] ?? ""
            ],
            "badge" => $badge,
            "sound" => "default",
            "category" => $tag,
            "thread-id" => $tag
        ];
    }

    // --------------------------
    // SILENT BADGE UPDATE
    // --------------------------
    else {
        $fields["message"]["apns"]["payload"]["aps"] = [
            "badge" => $badge,
            "content-available" => 1
        ];

        unset($fields["message"]["notification"]);
        unset($fields["message"]["android"]["notification"]);
    }

    // Always send badge inside data
    $fields["message"]["data"]["badge"] = (string)$badge;

    if (!empty($message["image"])) {
        $fields["message"]["data"]["image_url"] = $message["image"];
    }

    // --------------------------
    // SEND TO FCM
    // --------------------------
    $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";
    $headers = [
        "Authorization: Bearer {$accessToken}",
        "Content-Type: application/json"
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 7);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);

    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    // Log errors for debugging
    if ($curlError) {
        error_log("FCM cURL Error: " . $curlError);
    }
    if ($httpCode !== 200) {
        error_log("FCM HTTP Error ($httpCode): " . $result);
    }
    // Uncomment for full debugging:
    // error_log("FCM Response: " . $result);
}

function getUserName($id) {
    global $conn;
    $sql = "SELECT name FROM users WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['name'] ?? '';
}
// Helper
function select_row($sql) {
    global $conn;
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

function upload_img($file_org_name, $file_tmp_name)
{
  $target_dir =  PROJECT_ROOT . "uploads/";
  if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
  }
  $file_name = basename($file_org_name);
  $ext = pathinfo($file_name, PATHINFO_EXTENSION);
  $target_file_name = uniqid(PROJECT_NAME, true) . '.' . $ext;
  $target_file = $target_dir . $target_file_name;

  move_uploaded_file($file_tmp_name, $target_file);
  return $target_file_name;
}

function get_file_extension($file_org_name)
{
  $file_name = basename($file_org_name);
  $ext = pathinfo($file_name, PATHINFO_EXTENSION);
  if ($ext == 'pdf') {

    return "pdf.png";
  }

  if ($ext == 'docx' || $ext == 'doc') {

    return "word.png";
  }
  if ($ext == 'xlsx' ||  $ext == 'xls') {

    return "excel.png";
  }
  if ($ext == 'png' || $ext == 'jpg' || $ext == 'jpeg' || $ext == 'gif' || $ext == 'PNG' || $ext == 'JPG' || $ext == 'JPEG' || $ext == 'GIF') {

    return  $file_org_name;
  }
}



function check_current_password($id, $password)
{
  global $conn;

  $query = "SELECT name FROM users WHERE id = $id AND password = $password";
  $result = mysqli_query($conn, $query);
  while ($row = mysqli_fetch_object($result)) {
    $array[] = $row;
  }
}

function show_messages()
{
  if (isset($_SESSION['check_form'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>' . check_form . '</strong>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
    </div>';
  }
  unset($_SESSION['check_form']);


  if (isset($_SESSION['wrong_password'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>' . wrong_password . '</strong>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
    </div>';
  }
  unset($_SESSION['wrong_password']);

  if (isset($_SESSION['exist_name'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>' . exist_name . '</strong>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
    </div>';
  }
  unset($_SESSION['exist_name']);

  if (isset($_SESSION['exist_field'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>' . exist_field . '</strong>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
    </div>';
  }
  unset($_SESSION['exist_field']);


  if (isset($_SESSION['exist_ssid'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>' . exist_ssid . '</strong>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
    </div>';
  }
  unset($_SESSION['exist_ssid']);

  if (isset($_SESSION['exist_car'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>' . exist_car . '</strong>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
    </div>';
  }
  unset($_SESSION['exist_car']);

  if (isset($_SESSION['exist_user'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>' . exist_user . '</strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>';
  }
  unset($_SESSION['exist_user']);

  if (isset($_SESSION['password_wrong'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>' . wrong_password . '</strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>';
  }
  unset($_SESSION['password_wrong']);

  if (isset($_SESSION['passwords_not_match'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>' . passwords_not_match . '</strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>';
  }
  unset($_SESSION['passwords_not_match']);

  if (isset($_SESSION['no_user'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>' . no_user . '</strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>';
  }
  unset($_SESSION['no_user']);

  if (isset($_SESSION['exist_email'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>' . exist_email . '</strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>';
  }
  unset($_SESSION['exist_email']);

  if (isset($_SESSION['exist_phone'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>' . exist_phone . '</strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>';
  }
  unset($_SESSION['exist_phone']);

  if (isset($_SESSION['deactivate'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>' . deactivate . '</strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>';
  }
  unset($_SESSION['deactivate']);

  if (isset($_SESSION['success_user'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>' . success_user . '</strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>';
  }
  unset($_SESSION['success_user']);

  if (isset($_SESSION['success_add'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>' . success_add . '</strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>';
  }
  unset($_SESSION['success_add']);

  if (isset($_SESSION['success_edit'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>' . success_edit . '</strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>';
  }
  unset($_SESSION['success_edit']);

  if (isset($_SESSION['success_delete'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>' . success_delete . '</strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>';
  }
  unset($_SESSION['success_delete']);

  if (isset($_SESSION['yes_email_user'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>' . yes_email_user . '</strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>';
  }
  unset($_SESSION['yes_email_user']);

  if (isset($_SESSION['no_email_user'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>' . no_email_user . '</strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>';
  }
  unset($_SESSION['no_email_user']);


  if (isset($_SESSION['email_send_fail'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>' . email_send_fail . '</strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>';
  }
  unset($_SESSION['email_send_fail']);

  // unset($_SESSION['sql_appo']);

  if (isset($_SESSION['true'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>' . send_email . '</strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
  </div>';
  }
  unset($_SESSION['true']);
}

/**
 * Add points to user after successful payment
 * Rules:
 * - 1 JOD = 1 AREPoint
 * - Decimal values are ignored (6.5 JOD → 6 points)
 * - Maximum balance: 1000 points
 * - Only for customers (user_type_id = 3)
 * 
 * @param int $client_id User ID
 * @param float $order_total Order total in JOD
 * @param int $order_id Order ID for logging
 * @return array ['success' => bool, 'points_added' => int, 'new_balance' => int, 'message' => string]
 */
function addPointsAfterPayment($client_id, $order_total, $order_id = null) {
    global $conn, $conn_pdo;
    
    try {
        // Check if user is a customer
        $user_check = $conn_pdo->prepare("SELECT id, user_type_id, points_balance FROM users WHERE id = :client_id");
        $user_check->execute([':client_id' => $client_id]);
        $user = $user_check->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            return ['success' => false, 'points_added' => 0, 'new_balance' => 0, 'message' => 'User not found'];
        }
        
        // Only add points for customers (user_type_id = 3)
        if ($user['user_type_id'] != 3) {
            return ['success' => false, 'points_added' => 0, 'new_balance' => $user['points_balance'] ?? 0, 'message' => 'Points only apply to customers'];
        }
        
        // Calculate points (1 JOD = 1 point, ignore decimals)
        $points_to_add = (int)floor($order_total);
        
        if ($points_to_add <= 0) {
            return ['success' => false, 'points_added' => 0, 'new_balance' => $user['points_balance'] ?? 0, 'message' => 'No points to add'];
        }
        
        $current_balance = (int)($user['points_balance'] ?? 0);
        $max_balance = 1000;
        
        // Check if already at max
        if ($current_balance >= $max_balance) {
            return ['success' => false, 'points_added' => 0, 'new_balance' => $current_balance, 'message' => 'Maximum balance reached (1000 points)'];
        }
        
        // Calculate new balance (don't exceed max)
        $new_balance = min($current_balance + $points_to_add, $max_balance);
        $actual_points_added = $new_balance - $current_balance;
        
        // Update user points
        $update_stmt = $conn_pdo->prepare("UPDATE users SET points_balance = :points_balance WHERE id = :client_id");
        $update_stmt->execute([
            ':points_balance' => $new_balance,
            ':client_id' => $client_id
        ]);
        
        // Log the transaction
        if ($order_id) {
            error_log("Points added: User $client_id, Order $order_id, Amount: $order_total JOD, Points: $actual_points_added, New Balance: $new_balance");
        }
        
        return [
            'success' => true,
            'points_added' => $actual_points_added,
            'new_balance' => $new_balance,
            'message' => "Added $actual_points_added points. New balance: $new_balance"
        ];
        
    } catch (PDOException $e) {
        error_log("Error adding points: " . $e->getMessage());
        return ['success' => false, 'points_added' => 0, 'new_balance' => 0, 'message' => 'Database error'];
    }
}

/**
 * Deduct points from user (e.g., when order is cancelled)
 * 
 * @param int $client_id User ID
 * @param int $points_to_deduct Points to deduct
 * @param int $order_id Order ID for logging
 * @return array ['success' => bool, 'points_deducted' => int, 'new_balance' => int, 'message' => string]
 */
/**
 * Deduct product quantities when order is delivered (status = 4)
 * For party products (parent_id = 2): Creates temporary deduction records (resets next day)
 * For children products (parent_id = 5): Permanently updates product options quantity
 * 
 * @param int $order_id The order ID
 * @return array Result with success status and message
 */
if (!function_exists('parseProductOptionsToArray')) {
    function parseProductOptionsToArray($raw_options) {
        if ($raw_options === null) {
            return [];
        }
        $raw = trim((string)$raw_options);
        if ($raw === '' || $raw === '[]') {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        // Normalize legacy literal style: [{name: 100, price: 7.0, type: quantity}]
        $normalized = preg_replace('/([{,]\s*)([A-Za-z_][A-Za-z0-9_]*)\s*:/', '$1"$2":', $raw);
        $normalized = preg_replace_callback(
            '/:\s*([A-Za-z_][A-Za-z0-9_]*)(\s*[,}])/',
            function ($m) {
                $word = strtolower($m[1]);
                if (in_array($word, ['true', 'false', 'null'], true)) {
                    return ': ' . $word . $m[2];
                }
                return ': "' . $m[1] . '"' . $m[2];
            },
            $normalized
        );

        $decoded = json_decode($normalized, true);
        return is_array($decoded) ? $decoded : [];
    }
}

if (!function_exists('serializeProductOptionsLiteral')) {
    function serializeProductOptionsLiteral($options) {
        if (!is_array($options) || empty($options)) {
            return '[]';
        }
        $items = [];
        foreach ($options as $opt) {
            if (!is_array($opt)) {
                continue;
            }
            $pairs = [];
            foreach ($opt as $key => $value) {
                if (is_numeric($value)) {
                    $value_literal = (string)(0 + $value);
                } elseif ($value === null) {
                    $value_literal = 'null';
                } elseif (is_bool($value)) {
                    $value_literal = $value ? 'true' : 'false';
                } else {
                    $val = trim((string)$value);
                    $value_literal = preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $val) ? $val : '"' . addslashes($val) . '"';
                }
                $pairs[] = $key . ': ' . $value_literal;
            }
            if (!empty($pairs)) {
                $items[] = '{' . implode(', ', $pairs) . '}';
            }
        }
        return '[' . implode(', ', $items) . ']';
    }
}

if (!function_exists('findQuantityOptionIndexByPrice')) {
    function findQuantityOptionIndexByPrice($options, $target_price) {
        if (!is_array($options) || empty($options)) {
            return null;
        }

        $quantity_indices = [];
        $target = floatval($target_price);
        foreach ($options as $idx => $opt) {
            if (!is_array($opt)) {
                continue;
            }
            $type = strtolower(trim((string)($opt['type'] ?? '')));
            if ($type !== 'quantity') {
                continue;
            }
            $quantity_indices[] = $idx;
            $price = floatval($opt['price'] ?? 0);
            if (abs($price - $target) < 0.0001) {
                return $idx;
            }
        }

        return count($quantity_indices) === 1 ? $quantity_indices[0] : null;
    }
}

function deductProductQuantities($order_id) {
    global $conn_pdo;
    
    try {
        // Get all order details with product qty and category / order payment information
        $sql = "SELECT 
                    od.id AS order_detail_id,
                    od.product_id,
                    od.order_id,
                    COALESCE(od.quantity, 1) AS ordered_quantity,
                    p.qty AS current_qty,
                    o.status_id AS order_status_id,
                    o.payment_method_id AS payment_method_id,
                    DATE(o.order_date) AS order_date_only,
                    c.parent_id AS category_parent_id
                FROM order_details od
                JOIN orders o ON od.order_id = o.id
                JOIN products p ON od.product_id = p.id
                JOIN categories c ON p.category_id = c.id
                WHERE od.order_id = :order_id
                AND od.product_id IS NOT NULL
                AND c.parent_id IN (2, 5)";
        
        $stmt = $conn_pdo->prepare($sql);
        $stmt->execute([':order_id' => $order_id]);
        $order_details = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($order_details)) {
            return ['success' => true, 'message' => 'No products to deduct quantities for.'];
        }
        
        // Group by product_id and sum stored ordered quantity
        $products_ordered = [];
        foreach ($order_details as $detail) {
            $product_id = intval($detail['product_id']);
            $category_parent_id = intval($detail['category_parent_id']);
            $order_detail_id = intval($detail['order_detail_id']);
            $ordered_quantity = max(1, intval($detail['ordered_quantity'] ?? 1));
            $current_qty = max(0, intval($detail['current_qty'] ?? 0));
            $order_status_id = intval($detail['order_status_id'] ?? 0);
            $payment_method_id = intval($detail['payment_method_id'] ?? 0);
            $order_date_only = !empty($detail['order_date_only']) ? $detail['order_date_only'] : date('Y-m-d');
            if ($category_parent_id === 5 && !($order_status_id === 1 && $payment_method_id > 0)) {
                continue;
            }
            error_log("DEBUG qty deduct prepare: order_id={$order_id}, order_detail_id={$order_detail_id}, product_id={$product_id}, ordered_quantity={$ordered_quantity}, category_parent_id={$category_parent_id}, stock_before={$current_qty}");
            if (!isset($products_ordered[$product_id])) {
                $products_ordered[$product_id] = [
                    'category_parent_id' => $category_parent_id,
                    'current_qty' => $current_qty,
                    'deduction_date' => $order_date_only,
                    'total_quantity' => 0,
                    'details' => []
                ];
            }

            $products_ordered[$product_id]['total_quantity'] += $ordered_quantity;
            $products_ordered[$product_id]['details'][] = [
                'order_detail_id' => $order_detail_id,
                'quantity' => $ordered_quantity
            ];
        }
        
        // Process each product
        foreach ($products_ordered as $product_id => $product_data) {
            $category_parent_id = $product_data['category_parent_id'];
            $deduction_date = !empty($product_data['deduction_date']) ? $product_data['deduction_date'] : date('Y-m-d');
            $quantity_ordered = intval($product_data['total_quantity'] ?? 0);
            $current_qty = max(0, intval($product_data['current_qty'] ?? 0));
            $original_qty = $current_qty;
            $new_qty = max(0, $current_qty - $quantity_ordered);
            $order_detail_rows = $product_data['details'] ?? [];

            if ($quantity_ordered <= 0 || empty($order_detail_rows)) {
                continue;
            }
            
            $sql_update = "UPDATE products SET qty = :qty WHERE id = :product_id";
            $stmt_update = $conn_pdo->prepare($sql_update);
            $stmt_update->execute([
                ':qty' => $new_qty,
                ':product_id' => $product_id
            ]);

            $is_temporary = ($category_parent_id == 2) ? 1 : 0;
            error_log("DEBUG qty deduct apply: order_id={$order_id}, product_id={$product_id}, category_parent_id={$category_parent_id}, is_temporary={$is_temporary}, ordered_quantity_total={$quantity_ordered}, stock_before={$current_qty}, stock_after={$new_qty}, deduction_date={$deduction_date}");
            foreach ($order_detail_rows as $detail_row) {
                $sql_insert = "INSERT INTO product_quantity_deductions 
                              (product_id, order_id, order_detail_id, quantity_deducted, category_parent_id, is_temporary, deduction_date, original_qty, created_at)
                              VALUES (:product_id, :order_id, :order_detail_id, :quantity_deducted, :category_parent_id, :is_temporary, :deduction_date, :original_qty, NOW())";
                $stmt_insert = $conn_pdo->prepare($sql_insert);
                $stmt_insert->execute([
                    ':product_id' => $product_id,
                    ':order_id' => $order_id,
                    ':order_detail_id' => $detail_row['order_detail_id'],
                    ':quantity_deducted' => max(1, intval($detail_row['quantity'] ?? 1)),
                    ':category_parent_id' => $category_parent_id,
                    ':is_temporary' => $is_temporary,
                    ':deduction_date' => $deduction_date,
                    ':original_qty' => $original_qty
                ]);
            }

            if ($category_parent_id == 2) {
                error_log("Temporary quantity deduction for events product ID $product_id: $quantity_ordered units (from $current_qty to $new_qty)");
            } elseif ($category_parent_id == 5) {
                error_log("Permanent quantity deduction for baby product ID $product_id: $quantity_ordered units (from $current_qty to $new_qty)");
            }
        }
        
        return ['success' => true, 'message' => 'Product quantities deducted successfully.'];
        
    } catch (PDOException $e) {
        error_log("Error deducting product quantities: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error deducting product quantities: ' . $e->getMessage()];
    }
}

function deductPoints($client_id, $points_to_deduct, $order_id = null) {
    global $conn_pdo;
    
    try {
        $user_check = $conn_pdo->prepare("SELECT points_balance FROM users WHERE id = :client_id");
        $user_check->execute([':client_id' => $client_id]);
        $user = $user_check->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            return ['success' => false, 'points_deducted' => 0, 'new_balance' => 0, 'message' => 'User not found'];
        }
        
        $current_balance = (int)($user['points_balance'] ?? 0);
        $new_balance = max(0, $current_balance - $points_to_deduct);
        $actual_deducted = $current_balance - $new_balance;
        
        $update_stmt = $conn_pdo->prepare("UPDATE users SET points_balance = :points_balance WHERE id = :client_id");
        $update_stmt->execute([
            ':points_balance' => $new_balance,
            ':client_id' => $client_id
        ]);
        
        if ($order_id) {
            error_log("Points deducted: User $client_id, Order $order_id, Points: $actual_deducted, New Balance: $new_balance");
        }
        
        return [
            'success' => true,
            'points_deducted' => $actual_deducted,
            'new_balance' => $new_balance,
            'message' => "Deducted $actual_deducted points. New balance: $new_balance"
        ];
        
    } catch (PDOException $e) {
        error_log("Error deducting points: " . $e->getMessage());
        return ['success' => false, 'points_deducted' => 0, 'new_balance' => 0, 'message' => 'Database error'];
    }
}

/**
 * Format product options array to mobile app format (unquoted keys and string values)
 * Mobile format: [{name: value, price: value, color: value, type: value}]
 * 
 * @param array $options Array of option objects
 * @return string Formatted string matching mobile app format
 */
function formatOptionsForMobile($options) {
    if (!is_array($options) || empty($options)) {
        return '[]';
    }
    
    $formatted = [];
    foreach ($options as $option) {
        $parts = [];
        
        // Handle name - always unquoted
        if (isset($option['name'])) {
            $name = $option['name'];
            $parts[] = 'name: ' . $name;
        }
        
        // Handle price - format to match mobile app (always one decimal place, e.g., 10.0, 5.0)
        if (isset($option['price'])) {
            $price = $option['price'];
            if (is_numeric($price)) {
                // Always format with one decimal place to match mobile format
                $priceFloat = floatval($price);
                $parts[] = 'price: ' . number_format($priceFloat, 1, '.', '');
            } else {
                $parts[] = 'price: ' . $price;
            }
        }
        
        // Handle color (if exists and not null/empty) - unquoted hex value
        // Only include color field if it has a value (mobile app doesn't include color:null)
        if (isset($option['color']) && $option['color'] !== null && $option['color'] !== '') {
            $parts[] = 'color: ' . $option['color'];
        }
        
        // Handle type - always unquoted
        if (isset($option['type'])) {
            $type = $option['type'];
            $parts[] = 'type: ' . $type;
        }
        
        $formatted[] = '{' . implode(', ', $parts) . '}';
    }
    
    return '[' . implode(', ', $formatted) . ']';
}

/**
 * True if category is farm (id 3) or a subcategory whose parent is farm (3).
 * Used to skip mandatory address on farm orders while keeping API messages unchanged for mobile.
 */
function category_is_farm_related(PDO $conn_pdo, int $category_id): bool
{
    if ($category_id <= 0) {
        return false;
    }
    if ($category_id === 3) {
        return true;
    }
    $st = $conn_pdo->prepare('SELECT parent_id FROM categories WHERE id = :id LIMIT 1');
    $st->execute([':id' => $category_id]);
    $row = $st->fetch(PDO::FETCH_ASSOC);
    return $row && (int)($row['parent_id'] ?? 0) === 3;
}

/**
 * True if category is parties (id 2) or a subcategory whose parent is parties (2).
 */
function category_is_party_related(PDO $conn_pdo, int $category_id): bool
{
    if ($category_id <= 0) {
        return false;
    }
    if ($category_id === 2) {
        return true;
    }
    $st = $conn_pdo->prepare('SELECT parent_id FROM categories WHERE id = :id LIMIT 1');
    $st->execute([':id' => $category_id]);
    $row = $st->fetch(PDO::FETCH_ASSOC);
    return $row && (int)($row['parent_id'] ?? 0) === 2;
}

/**
 * Chat fetch responses: replace only the value of message JSON `order_id` with orders.serial when
 * the reply row is approved (conversation_replies.order_status = 1). No new keys; unchanged if skipped.
 */
function reply_message_order_id_value_use_serial_when_approved($messageJson, $replyOrderStatus, $serialFromJoin)
{
    if ($messageJson === null || $messageJson === '') {
        return $messageJson;
    }
    $approved = (int) $replyOrderStatus === 1 || (string) $replyOrderStatus === '1';
    if (!$approved) {
        return $messageJson;
    }
    if ($serialFromJoin === null || $serialFromJoin === '') {
        return $messageJson;
    }
    $decoded = json_decode($messageJson, true);
    if (!is_array($decoded) || !array_key_exists('order_id', $decoded)) {
        return $messageJson;
    }
    $serialStr = trim((string) $serialFromJoin);
    if ($serialStr === '') {
        return $messageJson;
    }
    $decoded['order_id'] = ctype_digit($serialStr) ? (int) $serialStr : $serialStr;
    return json_encode($decoded);
}

/**
 * Load internal/external driver job ids from the jobs table.
 *
 * @return array{internal:int,external:int}
 */
function load_driver_delivery_job_ids(PDO $conn_pdo): array
{
    static $internal_job_id = null;
    static $external_job_id = null;

    if ($internal_job_id === null && $external_job_id === null) {
        $internal_job_id = 0;
        $external_job_id = 0;
        try {
            $jobs_stmt = $conn_pdo->query("SELECT id, job_name FROM jobs ORDER BY id ASC");
            $driver_job_ids = [];
            while ($row = $jobs_stmt->fetch(PDO::FETCH_ASSOC)) {
                $id = (int)($row['id'] ?? 0);
                if ($id <= 0) {
                    continue;
                }
                $name = mb_strtolower(trim((string)($row['job_name'] ?? '')));
                if (strpos($name, 'داخلي') !== false || strpos($name, 'internal') !== false) {
                    if (!$internal_job_id) {
                        $internal_job_id = $id;
                    }
                }
                if (strpos($name, 'خارجي') !== false || strpos($name, 'external') !== false) {
                    if (!$external_job_id) {
                        $external_job_id = $id;
                    }
                }
                if (strpos($name, 'سائق') !== false || strpos($name, 'driver') !== false) {
                    $driver_job_ids[] = $id;
                }
            }
            if (!$internal_job_id && isset($driver_job_ids[0])) {
                $internal_job_id = (int)$driver_job_ids[0];
            }
            if (!$external_job_id && isset($driver_job_ids[1])) {
                $external_job_id = (int)$driver_job_ids[1];
            }
        } catch (Exception $e) {
            // Non-fatal: fall back to defaults below.
        }
    }

    return [
        'internal' => (int)$internal_job_id,
        'external' => (int)$external_job_id,
    ];
}

/**
 * Map driver job id to delivery status (9 internal / 10 external).
 */
function resolve_delivery_status_id_for_driver(PDO $conn_pdo, int $driver_job_id = 0): int
{
    $job_ids = load_driver_delivery_job_ids($conn_pdo);
    $internal = $job_ids['internal'];
    $external = $job_ids['external'];

    if ($driver_job_id > 0) {
        if ($internal > 0 && $driver_job_id === $internal) {
            return 9;
        }
        if ($external > 0 && $driver_job_id === $external) {
            return 10;
        }

        try {
            $stmt = $conn_pdo->prepare("SELECT job_name FROM jobs WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $driver_job_id]);
            $name = mb_strtolower(trim((string)($stmt->fetchColumn() ?: '')));
            if (strpos($name, 'خارجي') !== false || strpos($name, 'external') !== false) {
                return 10;
            }
            if (strpos($name, 'داخلي') !== false || strpos($name, 'internal') !== false) {
                return 9;
            }
        } catch (Exception $e) {
            // Fall through to defaults.
        }
    }

    if ($internal > 0) {
        return 9;
    }
    if ($external > 0) {
        return 10;
    }

    return 9;
}

/**
 * Resolve which driver job id should be used for driver_points_settings lookup.
 * Order delivery status (9 internal / 10 external) takes priority over the driver's job_id.
 */
function resolve_driver_points_settings_job_id(PDO $conn_pdo, int $driver_job_id = 0, int $order_status_id = 0): int
{
    $job_ids = load_driver_delivery_job_ids($conn_pdo);
    $internal_job_id = $job_ids['internal'];
    $external_job_id = $job_ids['external'];

    if ($driver_job_id > 0) {
        return $driver_job_id;
    }
    if ($order_status_id === 9 && $internal_job_id > 0) {
        return $internal_job_id;
    }
    if ($order_status_id === 10 && $external_job_id > 0) {
        return $external_job_id;
    }
    if ($internal_job_id > 0) {
        return $internal_job_id;
    }
    if ($external_job_id > 0) {
        return $external_job_id;
    }

    return 0;
}

/**
 * Fetch the active driver points setting for a job id, with fallback to any active setting.
 */
function fetch_active_driver_points_setting(PDO $conn_pdo, int $driver_job_id): ?array
{
    try {
        $check_table = $conn_pdo->query("SHOW TABLES LIKE 'driver_points_settings'");
        if (!$check_table || $check_table->rowCount() === 0) {
            return null;
        }
    } catch (Exception $e) {
        return null;
    }

    $today = date('Y-m-d');
    $setting_row = null;

    if ($driver_job_id > 0) {
        $setting_stmt = $conn_pdo->prepare("
            SELECT id, driver_job_id, valid_from, valid_to, points_effect, points_value, redeem_limit_points, payment_limit_points
            FROM driver_points_settings
            WHERE driver_job_id = :driver_job_id
              AND :today BETWEEN valid_from AND valid_to
            ORDER BY id DESC
            LIMIT 1
        ");
        $setting_stmt->execute([
            ':driver_job_id' => $driver_job_id,
            ':today' => $today
        ]);
        $setting_row = $setting_stmt->fetch(PDO::FETCH_ASSOC);
    }

    if (!$setting_row) {
        $fallback_stmt = $conn_pdo->prepare("
            SELECT id, driver_job_id, valid_from, valid_to, points_effect, points_value, redeem_limit_points, payment_limit_points
            FROM driver_points_settings
            WHERE :today BETWEEN valid_from AND valid_to
            ORDER BY id DESC
            LIMIT 1
        ");
        $fallback_stmt->execute([':today' => $today]);
        $setting_row = $fallback_stmt->fetch(PDO::FETCH_ASSOC);
    }

    if (!$setting_row) {
        return null;
    }

    return [
        'id' => (int)$setting_row['id'],
        'driver_job_id' => (int)$setting_row['driver_job_id'],
        'valid_from' => $setting_row['valid_from'],
        'valid_to' => $setting_row['valid_to'],
        'points_effect' => normalize_driver_points_effect($setting_row['points_effect'] ?? 1),
        'points_value' => (int)$setting_row['points_value'],
        'redeem_limit_points' => (int)$setting_row['redeem_limit_points'],
        'payment_limit_points' => (int)$setting_row['payment_limit_points'],
    ];
}

/**
 * Normalize points_effect from DB (handles signed/unsigned tinyint edge cases).
 */
function normalize_driver_points_effect($points_effect): int
{
    $effect = (int)$points_effect;
    if ($effect === -1 || $effect === 255) {
        return -1;
    }
    return 1;
}

/**
 * Calculate driver points delta after delivery based on active settings.
 * points_value is always the per-delivery amount; redeem/payment limits are caps only.
 */
function calculate_driver_delivery_points_delta(array $setting, int $balance_before): array
{
    $points_value = max(0, (int)($setting['points_value'] ?? 0));
    $points_effect = normalize_driver_points_effect($setting['points_effect'] ?? 1);
    $redeem_limit_points = max(0, (int)($setting['redeem_limit_points'] ?? 0));
    $payment_limit_points = max(0, (int)($setting['payment_limit_points'] ?? 0));
    $limit_note = '';
    $points_delta = 0;
    $balance_after = $balance_before;

    if ($points_value === 0) {
        return [
            'points_delta' => 0,
            'balance_after' => $balance_before,
            'limit_note' => '',
            'points_effect' => $points_effect,
            'redeem_limit_points' => $redeem_limit_points,
            'payment_limit_points' => $payment_limit_points,
        ];
    }

    if ($points_effect === -1) {
        if ($payment_limit_points > 0 && $balance_before <= -$payment_limit_points) {
            $limit_note = 'payment limit reached';
        } else {
            $points_delta = -$points_value;
            $balance_after = $balance_before + $points_delta;
            if ($payment_limit_points > 0 && $balance_after < -$payment_limit_points) {
                $balance_after = -$payment_limit_points;
                $points_delta = $balance_after - $balance_before;
                if ($points_delta === 0) {
                    $limit_note = 'payment limit reached';
                }
            }
        }
    } else {
        if ($redeem_limit_points > 0 && $balance_before >= $redeem_limit_points) {
            $limit_note = 'redeem limit reached';
        } else {
            $points_delta = $points_value;
            $balance_after = $balance_before + $points_delta;
            if ($redeem_limit_points > 0 && $balance_after > $redeem_limit_points) {
                $balance_after = $redeem_limit_points;
                $points_delta = $balance_after - $balance_before;
                if ($points_delta === 0) {
                    $limit_note = 'redeem limit reached';
                }
            }
        }
    }

    return [
        'points_delta' => (int)$points_delta,
        'balance_after' => (int)$balance_after,
        'limit_note' => $limit_note,
        'points_effect' => $points_effect,
        'redeem_limit_points' => $redeem_limit_points,
        'payment_limit_points' => $payment_limit_points,
    ];
}

/**
 * Ensure users.points_balance can store negative values (required for decrease mode).
 */
function ensure_driver_points_balance_allows_negative(PDO $conn_pdo): void
{
    try {
        $col_stmt = $conn_pdo->query("
            SELECT COLUMN_TYPE
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'users'
              AND COLUMN_NAME = 'points_balance'
            LIMIT 1
        ");
        $col_row = $col_stmt ? $col_stmt->fetch(PDO::FETCH_ASSOC) : null;
        $col_type = strtolower((string)($col_row['COLUMN_TYPE'] ?? ''));
        if ($col_type !== '' && strpos($col_type, 'unsigned') !== false) {
            $conn_pdo->exec("ALTER TABLE users MODIFY COLUMN points_balance INT(11) NOT NULL DEFAULT 0");
        }
    } catch (Exception $e) {
        // Non-fatal: continue with current schema if ALTER isn't permitted.
    }
}