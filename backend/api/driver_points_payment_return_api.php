<?php
/**
 * مسار عودة المتصفح بعد الدفع — يعيد التوجيه فقط؛ التسوية الفعلية مشتركة مع الـ callback
 * وتكون idempotent (لا تكرار للحركة إذا سبق تأكيد الدفع من البوابة).
 */
session_start();
include '../includes/functions.php';
require_once __DIR__ . '/../includes/driver_points_payment_settlement.php';

global $conn_pdo;

$tranRef = $_GET['tranRef'] ?? $_POST['tranRef'] ?? $_GET['transaction_id'] ?? $_POST['transaction_id'] ?? null;
$respStatus = $_GET['respStatus'] ?? $_POST['respStatus'] ?? $_GET['status'] ?? $_POST['status'] ?? null;

if (!$tranRef || !isset($_SESSION['pending_driver_points_payment'])) {
    header('Location: ../chat.php');
    exit;
}

$payment_data = $_SESSION['pending_driver_points_payment'];
$payment_id = (int)($payment_data['payment_id'] ?? 0);
$driver_id = (int)($payment_data['driver_id'] ?? 0);
$requested_points_to_pay = (int)($payment_data['points_to_pay'] ?? 0);

if ($payment_id <= 0 || $driver_id <= 0 || $requested_points_to_pay <= 0) {
    unset($_SESSION['pending_driver_points_payment']);
    header('Location: ../chat.php?driver_points_payment=failed');
    exit;
}

try {
    $verify = $conn_pdo->prepare(
        'SELECT driver_id FROM driver_points_payment_history WHERE id = :pid LIMIT 1'
    );
    $verify->execute([':pid' => $payment_id]);
    $payRow = $verify->fetch(PDO::FETCH_ASSOC);
    if (!$payRow || (int)$payRow['driver_id'] !== $driver_id) {
        unset($_SESSION['pending_driver_points_payment']);
        header('Location: ../chat.php?driver_points_payment=error');
        exit;
    }
} catch (PDOException $e) {
    unset($_SESSION['pending_driver_points_payment']);
    header('Location: ../chat.php?driver_points_payment=error');
    exit;
}

$gateway_success = ($respStatus === 'A');
$payload = json_encode(array_merge($_GET, $_POST), JSON_UNESCAPED_UNICODE);

$result = driver_points_payment_settle(
    $conn_pdo,
    $payment_id,
    is_string($tranRef) ? $tranRef : null,
    $gateway_success,
    $payload
);

unset($_SESSION['pending_driver_points_payment']);

if ($gateway_success && !empty($result['ok'])) {
    header('Location: ../chat.php?driver_points_payment=success');
    exit;
}
if (!$gateway_success && !empty($result['ok'])) {
    header('Location: ../chat.php?driver_points_payment=failed');
    exit;
}

header('Location: ../chat.php?driver_points_payment=error');
exit;
