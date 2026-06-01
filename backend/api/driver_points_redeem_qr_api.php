<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

define('MOBILE_APP_TOKEN', 'AREvents_Mobile_App_Token_2024_Secure');

if ($_SERVER['REQUEST_METHOD'] !== 'GET' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

$token = isset($_GET['token']) ? trim($_GET['token']) : (isset($_POST['token']) ? trim($_POST['token']) : '');
if (empty($token) || $token !== MOBILE_APP_TOKEN) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'انتهت صلاحية الجلسة. يرجى تسجيل الدخول مرة أخرى.']);
    exit;
}

$redemption_id = isset($_GET['redemption_id']) ? intval($_GET['redemption_id']) : (isset($_POST['redemption_id']) ? intval($_POST['redemption_id']) : 0);
$driver_id = isset($_GET['driver_id']) ? intval($_GET['driver_id']) : (isset($_POST['driver_id']) ? intval($_POST['driver_id']) : 0);
$points = isset($_GET['points']) ? intval($_GET['points']) : (isset($_POST['points']) ? intval($_POST['points']) : 0);

if ($redemption_id <= 0 || $driver_id <= 0 || $points <= 0) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'بيانات طلب الاستبدال غير صحيحة.']);
    exit;
}

try {
    $check_redemption_table = $conn_pdo->query("SHOW TABLES LIKE 'driver_points_redemption_history'");
    $check_movements_table = $conn_pdo->query("SHOW TABLES LIKE 'driver_points_movements'");
    if (!$check_redemption_table || $check_redemption_table->rowCount() === 0 || !$check_movements_table || $check_movements_table->rowCount() === 0) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'تعذر إتمام العملية. يرجى المحاولة لاحقاً.']);
        exit;
    }

    $conn_pdo->beginTransaction();

    $stmt = $conn_pdo->prepare("
        SELECT id, driver_id, redeemed_points, cash_value, status
        FROM driver_points_redemption_history
        WHERE id = :redemption_id AND driver_id = :driver_id
        FOR UPDATE
    ");
    $stmt->execute([
        ':redemption_id' => $redemption_id,
        ':driver_id' => $driver_id
    ]);
    $redemption = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$redemption) {
        $conn_pdo->rollBack();
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'لم يتم العثور على طلب الاستبدال.']);
        exit;
    }

    if ($redemption['status'] === 'completed') {
        $conn_pdo->rollBack();
        echo json_encode([
            'status' => 'success',
            'message' => 'تم استبدال هذه النقاط مسبقاً.'
        ]);
        exit;
    }

    if ((int)$redemption['redeemed_points'] !== $points) {
        $conn_pdo->rollBack();
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'عدد النقاط لا يطابق طلب الاستبدال.']);
        exit;
    }

    $user_stmt = $conn_pdo->prepare("SELECT points_balance, user_type_id FROM users WHERE id = :driver_id FOR UPDATE");
    $user_stmt->execute([':driver_id' => $driver_id]);
    $driver = $user_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$driver || (int)$driver['user_type_id'] !== 5) {
        $conn_pdo->rollBack();
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'لم يتم العثور على السائق.']);
        exit;
    }

    $balance_before = (int)($driver['points_balance'] ?? 0);
    if ($balance_before < $points) {
        $conn_pdo->rollBack();
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'رصيدك من النقاط غير كافٍ لإتمام هذه العملية.']);
        exit;
    }

    $balance_after = $balance_before - $points;

    $update_user = $conn_pdo->prepare("UPDATE users SET points_balance = :points_balance WHERE id = :driver_id");
    $update_user->execute([
        ':points_balance' => $balance_after,
        ':driver_id' => $driver_id
    ]);

    $update_redemption = $conn_pdo->prepare("
        UPDATE driver_points_redemption_history
        SET status = 'completed', updated_at = NOW()
        WHERE id = :redemption_id
    ");
    $update_redemption->execute([':redemption_id' => $redemption_id]);

    $movement_stmt = $conn_pdo->prepare("
        INSERT INTO driver_points_movements
        (driver_id, order_id, setting_id, movement_type, points_delta, balance_before, balance_after, movement_note, created_at)
        VALUES
        (:driver_id, NULL, NULL, 'positive_balance_redemption', :points_delta, :balance_before, :balance_after, :movement_note, NOW())
    ");
    $movement_stmt->execute([
        ':driver_id' => $driver_id,
        ':points_delta' => -$points,
        ':balance_before' => $balance_before,
        ':balance_after' => $balance_after,
        ':movement_note' => 'استبدال نقاط السائق رقم #' . $redemption_id
    ]);

    $conn_pdo->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'تم استبدال نقاط السائق بنجاح.',
        'data' => [
            'redemption_id' => $redemption_id,
            'points_redeemed' => $points,
            'cash_value' => number_format((float)$redemption['cash_value'], 2, '.', ''),
            'new_balance' => $balance_after
        ]
    ]);
} catch (PDOException $e) {
    if ($conn_pdo->inTransaction()) {
        $conn_pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
?>
