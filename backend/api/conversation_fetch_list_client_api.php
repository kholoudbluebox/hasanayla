<?php
/**
 * Client chat list — delegates to conversation_fetch_list_api_v3.php (list-first).
 * Preserves blocked-client check, legacy top-level JSON array response, and post-response flush.
 */
header('Content-Type: application/json');
include_once __DIR__ . '/../includes/functions.php';
global $conn;

$client_id = isset($_POST['client_id']) ? intval($_POST['client_id']) : 0;
if ($client_id === 0) {
    echo json_encode(['status' => 'error', 'message' => 'لم يتم التعرف على العميل.']);
    exit;
}

$block_check = mysqli_query($conn, 'SELECT is_blocked FROM users WHERE id = ' . intval($client_id) . ' LIMIT 1');
$row = $block_check ? mysqli_fetch_assoc($block_check) : null;
if ($row && isset($row['is_blocked']) && (int)$row['is_blocked'] === 1) {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['status' => 'error', 'message' => 'تم حظر حسابك. يرجى التواصل مع الدعم.', 'is_blocked' => 1]);
    exit;
}

ob_start();
require __DIR__ . '/conversation_fetch_list_api_v3.php';
$raw = ob_get_clean();
$decoded = json_decode($raw, true);
if (is_array($decoded) && isset($decoded['conversations']) && is_array($decoded['conversations'])) {
    echo json_encode($decoded['conversations']);
} else {
    echo $raw;
}

if (function_exists('fastcgi_finish_request')) {
    fastcgi_finish_request();
} else {
    if (ob_get_level() > 0) {
        ob_end_flush();
    }
    flush();
}

$device_ids = [];
$is_deleted = 0;
$is_blocked = 0;
$sqlClientDeviceId = 'SELECT mobile_token FROM users WHERE is_deleted = ? AND is_blocked = ? AND mobile_token IS NOT NULL AND mobile_token != \'\'';
$stmtClientDeviceId = mysqli_prepare($conn, $sqlClientDeviceId);
if ($stmtClientDeviceId) {
    mysqli_stmt_bind_param($stmtClientDeviceId, 'ii', $is_deleted, $is_blocked);
    mysqli_stmt_execute($stmtClientDeviceId);
    $resClientDeviceId = mysqli_stmt_get_result($stmtClientDeviceId);
    while ($rowDevice = mysqli_fetch_assoc($resClientDeviceId)) {
        if (!empty($rowDevice['mobile_token'])) {
            $device_ids[] = $rowDevice['mobile_token'];
        }
    }
    mysqli_free_result($resClientDeviceId);
    mysqli_stmt_close($stmtClientDeviceId);
}
