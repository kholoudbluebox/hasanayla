<?php
header("Content-Type: application/json");
session_start();
include "../includes/functions.php";
global $conn_pdo;

$driver_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : (isset($_POST['driver_id']) ? intval($_POST['driver_id']) : 0);

if (!$driver_id) {
    echo json_encode(['error' => true, 'message' => 'بيانات السائق مطلوبة.']);
    exit;
}

try {
    $check_table = $conn_pdo->query("SHOW TABLES LIKE 'driver_points_payment_history'");
    if (!$check_table || $check_table->rowCount() === 0) {
        echo json_encode(['error' => true, 'message' => 'تعذر تحميل سجل الدفع. يرجى المحاولة لاحقاً.']);
        exit;
    }

    $stmt = $conn_pdo->prepare("SELECT id, name, phone, user_type_id, points_balance FROM users WHERE id = :driver_id LIMIT 1");
    $stmt->execute([':driver_id' => $driver_id]);
    $driver = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$driver || (int)$driver['user_type_id'] !== 5) {
        echo json_encode(['error' => true, 'message' => 'السائق غير موجود']);
        exit;
    }

    $points_balance = (int)($driver['points_balance'] ?? 0);
    if ($points_balance >= 0) {
        echo json_encode(['error' => true, 'message' => 'لا يوجد مبلغ مستحق للدفع.']);
        exit;
    }

    $points_to_pay = abs($points_balance);
    $amount = round($points_to_pay * 0.05, 2);

    $insert_payment = $conn_pdo->prepare("
        INSERT INTO driver_points_payment_history
        (driver_id, paid_points, cash_value, status, created_at, updated_at)
        VALUES (:driver_id, :paid_points, :cash_value, 'pending', NOW(), NOW())
    ");
    $insert_payment->execute([
        ':driver_id' => $driver_id,
        ':paid_points' => $points_to_pay,
        ':cash_value' => $amount
    ]);
    $payment_id = (int)$conn_pdo->lastInsertId();

    $_SESSION['pending_driver_points_payment'] = [
        'payment_id' => $payment_id,
        'driver_id' => $driver_id,
        'points_to_pay' => $points_to_pay,
        'amount' => $amount
    ];

    $MEPS_SERVER_KEY = "SRJ92ZNTDD-JLRDRJ2JZH-RHHTB9THNB";
    $MEPS_PROFILE_ID = "167417";
    $CURRENCY = "JOD";
    $CALLBACK_URL = Root . "api/driver_points_payment_callback_api.php";
    $RETURN_URL = Root . "api/driver_points_payment_return_api.php";

    $api_request_data = [
        "profile_id" => $MEPS_PROFILE_ID,
        "tran_type" => "sale",
        "tran_class" => "ecom",
        "cart_id" => "DRIVER-POINTS-" . $driver_id . "-" . $payment_id,
        "cart_description" => "Driver Negative Points Payment",
        "cart_currency" => $CURRENCY,
        "cart_amount" => $amount,
        "payment_methods" => ["card"],
        "callback" => $CALLBACK_URL,
        "return" => $RETURN_URL,
        "customer_details" => [
            "name" => $driver['name'] ?? "Driver",
            "email" => ($driver['phone'] ?? 'driver') . "@arevents.com",
            "phone" => $driver['phone'] ?? "",
            "street1" => "Address",
            "city" => "Amman",
            "country" => "JO",
            "ip" => $_SERVER['REMOTE_ADDR']
        ]
    ];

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
        echo json_encode(['error' => true, 'message' => 'تعذر الاتصال ببوابة الدفع: ' . curl_error($ch)]);
        curl_close($ch);
        exit;
    }
    curl_close($ch);

    $response = json_decode($resp, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['error' => true, 'message' => 'تعذر التحقق من عملية الدفع. يرجى المحاولة مرة أخرى.']);
        exit;
    }

    if (isset($response['tran_ref'])) {
        $update_tran_ref = $conn_pdo->prepare("UPDATE driver_points_payment_history SET tran_ref = :tran_ref, payment_response = :payment_response, updated_at = NOW() WHERE id = :payment_id");
        $update_tran_ref->execute([
            ':tran_ref' => $response['tran_ref'],
            ':payment_response' => json_encode($response, JSON_UNESCAPED_UNICODE),
            ':payment_id' => $payment_id
        ]);
        $_SESSION['pending_driver_points_payment']['tran_ref'] = $response['tran_ref'];
    }

    if (isset($response['redirect_url']) && !empty($response['redirect_url'])) {
        echo json_encode([
            'success' => true,
            'redirect_url' => $response['redirect_url'],
            'payment_id' => $payment_id,
            'points_to_pay' => $points_to_pay,
            'cash_value' => number_format($amount, 2, '.', '')
        ]);
    } else {
        echo json_encode(['error' => true, 'message' => 'تعذر إتمام الدفع. يرجى المحاولة مرة أخرى.']);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => true, 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
?>
