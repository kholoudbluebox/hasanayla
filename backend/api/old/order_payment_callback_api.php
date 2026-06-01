<?php
// Callback API - Called by PayTabs server (not user-facing)
header("Content-Type: application/json");
session_start();
include "../includes/functions.php";
global $conn_pdo;

// Log all incoming data
$log_data = [
    'timestamp' => date('Y-m-d H:i:s'),
    'method' => $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN',
    'post_data' => $_POST,
    'raw_input' => file_get_contents('php://input')
];
error_log("PayTabs Callback - Full Request: " . json_encode($log_data, JSON_PRETTY_PRINT));

// PayTabs sends parameters via POST
$tranRef = $_POST['tranRef'] ?? $_POST['transaction_id'] ?? null;
$respStatus = $_POST['respStatus'] ?? $_POST['status'] ?? null;
$respMessage = $_POST['respMessage'] ?? $_POST['message'] ?? null;
$amount = $_POST['amount'] ?? null;

// Log the PayTabs response
$response_log = [
    'tranRef' => $tranRef,
    'respStatus' => $respStatus,
    'respMessage' => $respMessage,
    'amount' => $amount,
    'full_response' => $_POST
];
error_log("PayTabs Callback Response: " . json_encode($response_log, JSON_PRETTY_PRINT));

// Update order status based on transaction reference
if ($tranRef && isset($_SESSION['pending_order_payment'])) {
    $order_id = $_SESSION['pending_order_payment']['order_id'] ?? null;
    
    if ($order_id) {
        // Determine status
        $status_to_update = 6; // pending
        if ($respStatus === 'A') {
            $status_to_update = 1; // approved/success
        } elseif (in_array($respStatus, ['D', 'E', 'H', 'R'])) {
            $status_to_update = 7; // rejected/failed
        }
        
        try {
            // Update order status
            $stmt = $conn_pdo->prepare("UPDATE orders SET status_id = :status_id, updated_at = NOW() WHERE id = :order_id");
            $stmt->execute([
                ':status_id' => $status_to_update,
                ':order_id' => $order_id
            ]);
            
            // If payment successful, assign serial number
            if ($status_to_update == 1) {
                $check_serial = $conn_pdo->prepare("SELECT serial FROM orders WHERE id = :order_id");
                $check_serial->execute([':order_id' => $order_id]);
                $current_order = $check_serial->fetch(PDO::FETCH_ASSOC);
                
                if (empty($current_order['serial'])) {
                    $max_serial_stmt = $conn_pdo->prepare("SELECT COALESCE(MAX(serial), 0) + 1 AS next_serial FROM orders WHERE serial IS NOT NULL");
                    $max_serial_stmt->execute();
                    $max_serial_result = $max_serial_stmt->fetch(PDO::FETCH_ASSOC);
                    $next_serial = $max_serial_result['next_serial'] ?? 1;
                    
                    $update_serial = $conn_pdo->prepare("UPDATE orders SET serial = :serial WHERE id = :order_id");
                    $update_serial->execute([':serial' => $next_serial, ':order_id' => $order_id]);
                }
            }
            
            error_log("Callback: Updated order $order_id status to $status_to_update for transaction $tranRef");
        } catch (PDOException $e) {
            error_log("Callback Update Error: " . $e->getMessage());
        }
    }
}

// Respond to PayTabs (important: gateways require a response)
echo json_encode(['status' => 'success']);
?>

