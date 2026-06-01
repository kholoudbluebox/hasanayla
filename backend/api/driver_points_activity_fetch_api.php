<?php
header('Content-Type: application/json; charset=utf-8');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

$user_id = isset($_POST['user_id']) ? (int) $_POST['user_id'] : 0;
if ($user_id <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'لم يتم التعرف على المستخدم. يرجى تسجيل الدخول.']);
    exit;
}

try {
    $stmt = $conn_pdo->prepare("SELECT id, user_type_id FROM users WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $user_id]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$u || (int) $u['user_type_id'] !== 5) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'بيانات السائق غير صحيحة.']);
        exit;
    }

    $items = [];

    $movTable = $conn_pdo->query("SHOW TABLES LIKE 'driver_points_movements'");
    if ($movTable && $movTable->rowCount() > 0) {
        $m = $conn_pdo->prepare("
            SELECT id, movement_type, points_delta, balance_before, balance_after, movement_note, created_at
            FROM driver_points_movements
            WHERE driver_id = :driver_id
              AND movement_type IN ('negative_balance_payment', 'positive_balance_redemption')
            ORDER BY created_at DESC
            LIMIT 200
        ");
        $m->execute([':driver_id' => $user_id]);
        while ($row = $m->fetch(PDO::FETCH_ASSOC)) {
            $items[] = [
                'kind' => 'movement',
                'id' => 'm' . (int) $row['id'],
                'created_at' => $row['created_at'],
                'movement_type' => $row['movement_type'],
                'points_delta' => (int) $row['points_delta'],
                'balance_before' => (int) $row['balance_before'],
                'balance_after' => (int) $row['balance_after'],
                'note' => $row['movement_note'],
            ];
        }
    }

    $redTable = $conn_pdo->query("SHOW TABLES LIKE 'driver_points_redemption_history'");
    if ($redTable && $redTable->rowCount() > 0) {
        $r = $conn_pdo->prepare("
            SELECT id, redeemed_points, cash_value, redemption_date, status, qr_code_data, created_at
            FROM driver_points_redemption_history
            WHERE driver_id = :driver_id
            ORDER BY created_at DESC
            LIMIT 100
        ");
        $r->execute([':driver_id' => $user_id]);
        while ($row = $r->fetch(PDO::FETCH_ASSOC)) {
            $qrImageUrl = '';
            if (!empty($row['qr_code_data'])) {
                $qrData = json_decode($row['qr_code_data'], true);
                if (is_array($qrData)) {
                    $qrImageUrl = (string)($qrData['qr_image_url'] ?? '');
                }
            }
            $items[] = [
                'kind' => 'redemption',
                'id' => 'r' . (int) $row['id'],
                'created_at' => $row['created_at'] ?: $row['redemption_date'],
                'redemption_id' => (int) $row['id'],
                'redeemed_points' => (int) $row['redeemed_points'],
                'cash_value' => (string) $row['cash_value'],
                'status' => $row['status'],
                'qr_image_url' => $qrImageUrl,
            ];
        }
    }

    // Also include client-style redemptions when driver is treated as client
    $clientRedTable = $conn_pdo->query("SHOW TABLES LIKE 'points_redemption_history'");
    if ($clientRedTable && $clientRedTable->rowCount() > 0) {
        $cr = $conn_pdo->prepare("
            SELECT id, redeemed_points, cash_value, redemption_date, status, qr_code_data, created_at
            FROM points_redemption_history
            WHERE client_id = :driver_as_client_id
            ORDER BY created_at DESC
            LIMIT 100
        ");
        $cr->execute([':driver_as_client_id' => $user_id]);
        while ($row = $cr->fetch(PDO::FETCH_ASSOC)) {
            $qrImageUrl = '';
            if (!empty($row['qr_code_data'])) {
                $qrData = json_decode($row['qr_code_data'], true);
                if (is_array($qrData)) {
                    $qrImageUrl = (string)($qrData['qr_image_url'] ?? '');
                }
            }
            $items[] = [
                'kind' => 'redemption',
                'id' => 'cr' . (int) $row['id'],
                'created_at' => $row['created_at'] ?: $row['redemption_date'],
                'redemption_id' => (int) $row['id'],
                'redeemed_points' => (int) $row['redeemed_points'],
                'cash_value' => (string) $row['cash_value'],
                'status' => $row['status'],
                'qr_image_url' => $qrImageUrl,
            ];
        }
    }

    $payTable = $conn_pdo->query("SHOW TABLES LIKE 'driver_points_payment_history'");
    if ($payTable && $payTable->rowCount() > 0) {
        $p = $conn_pdo->prepare("
            SELECT id, paid_points, cash_value, status, tran_ref, created_at
            FROM driver_points_payment_history
            WHERE driver_id = :driver_id
            ORDER BY created_at DESC
            LIMIT 100
        ");
        $p->execute([':driver_id' => $user_id]);
        while ($row = $p->fetch(PDO::FETCH_ASSOC)) {
            $items[] = [
                'kind' => 'payment',
                'id' => 'p' . (int) $row['id'],
                'created_at' => $row['created_at'],
                'payment_id' => (int) $row['id'],
                'paid_points' => (int) $row['paid_points'],
                'cash_value' => (string) $row['cash_value'],
                'status' => $row['status'],
                'tran_ref' => $row['tran_ref'],
            ];
        }
    }

    usort($items, function ($a, $b) {
        $ta = strtotime($a['created_at'] ?? '1970-01-01');
        $tb = strtotime($b['created_at'] ?? '1970-01-01');
        return $tb <=> $ta;
    });

    echo json_encode(['status' => 'success', 'data' => ['items' => $items]]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
