<?php
header("Content-Type: application/json");
session_start();
include "../includes/functions.php";
global $conn_pdo;

$payment_method_id = isset($_POST['payment_method_id']) ? intval($_POST['payment_method_id']) : 0;
$client_id = isset($_POST['client_id']) ? intval($_POST['client_id']) : 0;
$amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
$order_data_json = $_POST['order_data'] ?? '';
$card_token = $_POST['paylib_token'] ?? null; // Optional - if not provided, will redirect to payment gateway

if (!$client_id || !$amount || !$order_data_json) {
    echo json_encode(['error' => true, 'message' => 'Missing required fields']);
    exit;
}

try {
    // Parse order data
    $order_data = json_decode($order_data_json, true);
    if (!$order_data) {
        echo json_encode(['error' => true, 'message' => 'Invalid order data']);
        exit;
    }
    
    // Get client info
    $stmt = $conn_pdo->prepare("SELECT name, phone FROM users WHERE id = :client_id");
    $stmt->execute([':client_id' => $client_id]);
    $client = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$client) {
        echo json_encode(['error' => true, 'message' => 'Client not found']);
        exit;
    }
    
    // Store order data in session (for return.php to create order after payment success)
    $_SESSION['pending_order_payment'] = [
        'client_id' => $client_id,
        'user_id' => $order_data['user_id'] ?? $client_id,
        'category_id' => $order_data['category_id'] ?? 0,
        'phone' => $order_data['phone'] ?? $client['phone'],
        'address' => $order_data['address'] ?? '',
        'note' => $order_data['note'] ?? '',
        'order_date' => $order_data['order_date'] ?? date('Y-m-d H:i:s'),
        'total' => $amount,
        'payment_method' => 'visa',
        'payment_method_id' => $payment_method_id,
        'order_details' => $order_data['order_details'] ?? [],
        'reply_id' => $order_data['reply_id'] ?? 0
    ];
    
    // Add card_token only if provided (for saved cards)
    if ($card_token) {
        $_SESSION['pending_order_payment']['card_token'] = $card_token;
    }
    
    // ---------- SETTINGS ----------
    $MEPS_SERVER_KEY = "SRJ92ZNTDD-JLRDRJ2JZH-RHHTB9THNB";
    $MEPS_PROFILE_ID = "167417";
    $CURRENCY = "JOD";
    // Use full absolute URLs for PayTabs callbacks
    $CALLBACK_URL = Root . "api/order_payment_callback_api.php";
    $RETURN_URL = Root . "api/order_payment_return_api.php";
    
    $api_request_data = [
        "profile_id" => $MEPS_PROFILE_ID,
        "tran_type" => "sale",
        "tran_class" => "ecom",
        "cart_id" => "ORDER-VISA-" . $client_id . "-" . uniqid(),
        "cart_description" => "Order Payment",
        "cart_currency" => $CURRENCY,
        "cart_amount" => round($amount, 2),
        "payment_methods" => ["card"],
        "callback" => $CALLBACK_URL,
        "return" => $RETURN_URL,
        "customer_details" => [
            "name" => $client['name'] ?? "Guest",
            "email" => $client['phone'] . "@arevents.com",
            "phone" => $client['phone'] ?? "",
            "street1" => "Address",
            "city" => "Amman",
            "country" => "JO",
            "ip" => $_SERVER['REMOTE_ADDR']
        ]
    ];
    
    // Add payment_token only if provided (for saved cards or tokenized cards)
    if ($card_token) {
        $api_request_data["payment_token"] = $card_token;
    }
    
    // Call MEPS API
    $ch = curl_init("https://secure-jordan.paytabs.com/payment/request");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "authorization: $MEPS_SERVER_KEY",
        "content-type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($api_request_data));
    
    $resp = curl_exec($ch);
    if (curl_errno($ch)) {
        echo json_encode(['error' => true, 'message' => 'Payment gateway error: ' . curl_error($ch)]);
        curl_close($ch);
        exit;
    }
    curl_close($ch);
    
    $response = json_decode($resp, true);
    
    // Check if response is valid JSON
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("PayTabs API Response JSON Error: " . json_last_error_msg() . " - Response: " . $resp);
        echo json_encode(['error' => true, 'message' => 'Invalid response from payment gateway']);
        exit;
    }
    
    // Check for errors in response
    if (isset($response['error'])) {
        $error_message = is_array($response['error']) ? json_encode($response['error']) : $response['error'];
        error_log("PayTabs API Error: " . $error_message);
        echo json_encode(['error' => true, 'message' => $error_message]);
        exit;
    }
    
    // Check for payment_code (PayTabs error codes)
    if (isset($response['payment_result']['response_code']) && $response['payment_result']['response_code'] !== 'AUTHENTICATED') {
        $response_message = $response['payment_result']['response_message'] ?? 'Payment failed';
        error_log("PayTabs Payment Error: " . $response_message);
        echo json_encode(['error' => true, 'message' => $response_message]);
        exit;
    }
    
    // Store tran_ref in session
    if (isset($response['tran_ref'])) {
        $_SESSION['pending_order_payment']['tran_ref'] = $response['tran_ref'];
    }
    
    // If redirect URL, return it
    if (isset($response['redirect_url']) && !empty($response['redirect_url'])) {
        echo json_encode([
            'success' => true,
            'redirect_url' => $response['redirect_url']
        ]);
    } else {
        // Check if payment was processed directly (unlikely for card payments)
        if (isset($response['payment_result']['response_code']) && $response['payment_result']['response_code'] === 'AUTHENTICATED') {
            echo json_encode([
                'status' => 'success',
                'message' => 'Payment processed',
                'response' => $response
            ]);
        } else {
            // No redirect URL and no direct payment - this is an error
            error_log("PayTabs API: No redirect_url and no direct payment. Response: " . json_encode($response));
            echo json_encode([
                'error' => true,
                'message' => 'Payment gateway did not return a redirect URL. Please try again.'
            ]);
        }
    }
} catch (PDOException $e) {
    echo json_encode(['error' => true, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>

