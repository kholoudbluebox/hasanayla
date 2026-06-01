<?php
/**
 * PayTabs server callback — لا تعتمد على جلسة المتصفح.
 * التسوية (الرصيد + الحركة) تتم هنا فقط عند نجاح الدفع (respStatus = A).
 */
header('Content-Type: application/json');
include '../includes/functions.php';
require_once __DIR__ . '/../includes/driver_points_payment_settlement.php';

global $conn_pdo;

$tranRef = $_POST['tranRef'] ?? $_POST['tran_ref'] ?? $_POST['transaction_id'] ?? null;
$respStatus = $_POST['respStatus'] ?? $_POST['resp_status'] ?? $_POST['status'] ?? null;

$gateway_success = ($respStatus === 'A');

$payment_id = 0;
if ($tranRef) {
    try {
        $stmt = $conn_pdo->prepare(
            'SELECT id FROM driver_points_payment_history WHERE tran_ref = :t ORDER BY id DESC LIMIT 1'
        );
        $stmt->execute([':t' => $tranRef]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $payment_id = (int)$row['id'];
        }
    } catch (PDOException $e) {
        error_log('driver_points_payment_callback lookup: ' . $e->getMessage());
    }
}

if ($payment_id > 0) {
    $payload = json_encode($_POST, JSON_UNESCAPED_UNICODE);
    driver_points_payment_settle(
        $conn_pdo,
        $payment_id,
        is_string($tranRef) ? $tranRef : null,
        $gateway_success,
        $payload
    );
}

echo json_encode(['status' => 'success']);
