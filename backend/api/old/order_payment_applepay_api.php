<?php
header("Content-Type: application/json");
session_start();
include "../includes/functions.php";
global $conn_pdo;

$input = json_decode(file_get_contents("php://input"), true);
$amount = isset($input['amount']) ? floatval($input['amount']) : 0;
$client_id = isset($input['client_id']) ? intval($input['client_id']) : 0;
$order_data = isset($input['order_data']) ? $input['order_data'] : [];

// Check if user is logged in
if (!$client_id) {
    echo json_encode(['error' => true, 'message' => 'User not logged in']);
    exit;
}

if (!$amount || empty($order_data)) {
    echo json_encode(['error' => true, 'message' => 'Amount and order data are required']);
    exit;
}

// Get client info
try {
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
        'payment_method' => 'applepay',
        'payment_method_id' => 3,
        'order_details' => $order_data['order_details'] ?? [],
        'reply_id' => $order_data['reply_id'] ?? 0
    ];
    
    // ---------- SETTINGS (Use your MEPS credentials) ----------
    $MEPS_SERVER_KEY = "SRJ92ZNTDD-JLRDRJ2JZH-RHHTB9THNB";
    $MEPS_PROFILE_ID = "167417";
    $CURRENCY = "JOD";
    $CALLBACK_URL = API_BASE . "order_payment_callback_api.php";
    $RETURN_URL = API_BASE . "order_payment_return_api.php";
    
    $fields = [
        "profile_id" => $MEPS_PROFILE_ID,
        "tran_type" => "sale",
        "tran_class" => "ecom",
        "cart_id" => "ORDER-APPLEPAY-" . $client_id . "-" . uniqid(),
        "cart_currency" => $CURRENCY,
        "cart_amount" => round($amount, 2),
        "cart_description" => "Order Payment",
        "payment_methods" => ["applepay"],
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
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://secure-jordan.paytabs.com/payment/request");
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "authorization: $MEPS_SERVER_KEY",
        "content-type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);
    
    if ($curl_error) {
        echo json_encode(['error' => true, 'message' => 'Payment gateway error: ' . $curl_error]);
        exit;
    }
    
    $responseData = json_decode($result, true);
    
    if (isset($responseData['redirect_url'])) {
        echo json_encode([
            'success' => true,
            'redirect_url' => $responseData['redirect_url']
        ]);
    } else if (isset($responseData['tran_ref'])) {
        echo json_encode(['session_id' => $responseData['tran_ref']]);
    } else {
        $errorMessage = isset($responseData['message']) ? $responseData['message'] : "Unknown error";
        echo json_encode([
            'error' => true,
            'message' => $errorMessage,
            'details' => $responseData
        ]);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => true, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>

