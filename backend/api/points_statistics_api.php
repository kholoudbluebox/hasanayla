<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'طلب غير مدعوم. يرجى تحديث التطبيق والمحاولة مرة أخرى.']);
    exit;
}

$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$action = isset($_POST['action']) ? trim($_POST['action']) : 'dashboard';
$from_date = isset($_POST['from_date']) ? trim($_POST['from_date']) : '';
$to_date = isset($_POST['to_date']) ? trim($_POST['to_date']) : '';
$movement_filter = isset($_POST['movement_filter']) ? trim($_POST['movement_filter']) : 'all';
$client_filter_id = isset($_POST['client_filter_id']) ? intval($_POST['client_filter_id']) : 0;
$driver_filter_id = isset($_POST['driver_filter_id']) ? intval($_POST['driver_filter_id']) : 0;
$target_user_id = isset($_POST['target_user_id']) ? intval($_POST['target_user_id']) : 0;
$target_user_type = isset($_POST['target_user_type']) ? intval($_POST['target_user_type']) : 0;

if ($user_id <= 0) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'لم يتم التعرف على المستخدم. يرجى تسجيل الدخول.']);
    exit;
}

try {
    // Verify user is admin
    $stmt = $conn_pdo->prepare("SELECT user_type_id FROM users WHERE id = :user_id");
    $stmt->execute([':user_id' => $user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user || $user['user_type_id'] != 1) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'ليس لديك صلاحية للوصول إلى هذه الصفحة.']);
        exit;
    }
    
    $tableExists = function($tableName) use ($conn_pdo) {
        $q = $conn_pdo->prepare("SHOW TABLES LIKE :t");
        $q->execute([':t' => $tableName]);
        return $q->rowCount() > 0;
    };

    $normalizeDate = function($d) {
        if ($d === '') return '';
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) ? $d : '';
    };
    $from_date = $normalizeDate($from_date);
    $to_date = $normalizeDate($to_date);

    $getSummaryByType = function($userTypeId) use ($conn_pdo, $tableExists) {
        $remainingStmt = $conn_pdo->prepare("
            SELECT COALESCE(SUM(points_balance), 0) AS total_remaining_points
            FROM users
            WHERE user_type_id = :ut
              AND (is_deleted = 0 OR is_deleted IS NULL)
        ");
        $remainingStmt->execute([':ut' => $userTypeId]);
        $remaining = (int)($remainingStmt->fetch(PDO::FETCH_ASSOC)['total_remaining_points'] ?? 0);

        $redeemed = 0;
        if ($tableExists('points_redemption_history')) {
            if ($userTypeId === 3) {
                $r = $conn_pdo->prepare("
                    SELECT COALESCE(SUM(prh.redeemed_points),0) AS total_redeemed_points
                    FROM points_redemption_history prh
                    JOIN users u ON u.id = prh.client_id
                    WHERE prh.status = 'completed'
                      AND u.user_type_id = 3
                ");
            } else {
                $r = $conn_pdo->prepare("
                    SELECT COALESCE(SUM(prh.redeemed_points),0) AS total_redeemed_points
                    FROM points_redemption_history prh
                    JOIN users u ON u.id = prh.client_id
                    WHERE prh.status = 'completed'
                      AND u.user_type_id = 5
                ");
            }
            $r->execute();
            $redeemed += (int)($r->fetch(PDO::FETCH_ASSOC)['total_redeemed_points'] ?? 0);
        }
        if ($userTypeId === 5 && $tableExists('driver_points_redemption_history')) {
            $r2 = $conn_pdo->prepare("SELECT COALESCE(SUM(redeemed_points),0) AS total_redeemed_points FROM driver_points_redemption_history WHERE status = 'completed'");
            $r2->execute();
            $redeemed += (int)($r2->fetch(PDO::FETCH_ASSOC)['total_redeemed_points'] ?? 0);
        }
        $total = $remaining + $redeemed;
        return [
            'total_points' => $total,
            'total_remaining_points' => $remaining,
            'total_redeemed_points' => $redeemed
        ];
    };

    $movementRowsForUser = function($uid, $ut, $fromDate, $toDate, $movementType) use ($conn_pdo, $tableExists) {
        $items = [];
        $dateCond = "";
        $paramsDate = [];
        if ($fromDate !== '') {
            $dateCond .= " AND created_at >= :from_date";
            $paramsDate[':from_date'] = $fromDate . ' 00:00:00';
        }
        if ($toDate !== '') {
            $dateCond .= " AND created_at <= :to_date";
            $paramsDate[':to_date'] = $toDate . ' 23:59:59';
        }

        if ($ut === 3 || $ut === 5) {
            if ($tableExists('points_redemption_history') && ($movementType === 'all' || $movementType === 'withdraw')) {
                $sql = "SELECT created_at, redeemed_points AS movement_value, status
                        FROM points_redemption_history
                        WHERE client_id = :uid {$dateCond}
                        ORDER BY created_at DESC";
                $st = $conn_pdo->prepare($sql);
                $st->execute(array_merge([':uid' => $uid], $paramsDate));
                while ($r = $st->fetch(PDO::FETCH_ASSOC)) {
                    $items[] = [
                        'date' => $r['created_at'],
                        'movement_type' => 'سحب',
                        'movement_value' => (int)$r['movement_value'],
                        'status' => $r['status']
                    ];
                }
            }
        }

        if ($ut === 5) {
            if ($tableExists('driver_points_movements') && ($movementType === 'all' || $movementType === 'payment')) {
                $sql = "SELECT created_at, points_delta, movement_note
                        FROM driver_points_movements
                        WHERE driver_id = :uid
                          AND points_delta < 0 {$dateCond}
                        ORDER BY created_at DESC";
                $st = $conn_pdo->prepare($sql);
                $st->execute(array_merge([':uid' => $uid], $paramsDate));
                while ($r = $st->fetch(PDO::FETCH_ASSOC)) {
                    $signedDelta = (int)$r['points_delta'];
                    $items[] = [
                        'date' => $r['created_at'],
                        'movement_type' => 'دفع',
                        'movement_value' => abs($signedDelta),
                        'movement_value_signed' => $signedDelta,
                        'status' => 'completed'
                    ];
                }
            }

            if ($tableExists('driver_points_payment_history') && ($movementType === 'all' || $movementType === 'payment')) {
                $sql = "SELECT created_at, paid_points AS movement_value, status
                        FROM driver_points_payment_history
                        WHERE driver_id = :uid {$dateCond}
                        ORDER BY created_at DESC";
                $st = $conn_pdo->prepare($sql);
                $st->execute(array_merge([':uid' => $uid], $paramsDate));
                while ($r = $st->fetch(PDO::FETCH_ASSOC)) {
                    $paidVal = (int)$r['movement_value'];
                    $items[] = [
                        'date' => $r['created_at'],
                        'movement_type' => 'دفع',
                        'movement_value' => $paidVal,
                        'movement_value_signed' => $paidVal,
                        'status' => $r['status']
                    ];
                }
            }

            if ($tableExists('driver_points_redemption_history') && ($movementType === 'all' || $movementType === 'withdraw')) {
                $sql = "SELECT created_at, redeemed_points AS movement_value, status
                        FROM driver_points_redemption_history
                        WHERE driver_id = :uid {$dateCond}
                        ORDER BY created_at DESC";
                $st = $conn_pdo->prepare($sql);
                $st->execute(array_merge([':uid' => $uid], $paramsDate));
                while ($r = $st->fetch(PDO::FETCH_ASSOC)) {
                    $items[] = [
                        'date' => $r['created_at'],
                        'movement_type' => 'سحب',
                        'movement_value' => (int)$r['movement_value'],
                        'status' => $r['status']
                    ];
                }
            }
        }

        usort($items, function($a, $b) {
            return strtotime($b['date']) <=> strtotime($a['date']);
        });
        return $items;
    };

    if ($action === 'details') {
        if ($target_user_id <= 0 || !in_array($target_user_type, [3, 5], true)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'بيانات المستخدم غير صحيحة.']);
            exit;
        }
        $uStmt = $conn_pdo->prepare("SELECT id, name, phone, points_balance, user_type_id FROM users WHERE id = :id LIMIT 1");
        $uStmt->execute([':id' => $target_user_id]);
        $u = $uStmt->fetch(PDO::FETCH_ASSOC);
        if (!$u) {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'لم يتم العثور على المستخدم.']);
            exit;
        }
        $movs = $movementRowsForUser((int)$u['id'], (int)$u['user_type_id'], $from_date, $to_date, $movement_filter);
        echo json_encode([
            'status' => 'success',
            'data' => [
                'user' => [
                    'id' => (int)$u['id'],
                    'name' => $u['name'],
                    'phone' => $u['phone'],
                    'user_type_id' => (int)$u['user_type_id'],
                    'current_points' => (int)$u['points_balance']
                ],
                'movements' => $movs
            ]
        ]);
        exit;
    }

    $summaryClients = $getSummaryByType(3);
    $summaryDrivers = $getSummaryByType(5);
    $summaryAll = [
        'total_points' => $summaryClients['total_points'] + $summaryDrivers['total_points'],
        'total_remaining_points' => $summaryClients['total_remaining_points'] + $summaryDrivers['total_remaining_points'],
        'total_redeemed_points' => $summaryClients['total_redeemed_points'] + $summaryDrivers['total_redeemed_points']
    ];

    $filtersClientsStmt = $conn_pdo->query("SELECT id, name, phone FROM users WHERE user_type_id = 3 AND (is_deleted = 0 OR is_deleted IS NULL) ORDER BY name ASC");
    $filtersClients = $filtersClientsStmt->fetchAll(PDO::FETCH_ASSOC);
    $filtersDriversStmt = $conn_pdo->query("SELECT id, name, phone FROM users WHERE user_type_id = 5 AND (is_deleted = 0 OR is_deleted IS NULL) ORDER BY name ASC");
    $filtersDrivers = $filtersDriversStmt->fetchAll(PDO::FETCH_ASSOC);

    $uSql = "SELECT id, name, phone, user_type_id, points_balance
             FROM users
             WHERE user_type_id IN (3,5)
               AND (is_deleted = 0 OR is_deleted IS NULL)";
    $uParams = [];
    if ($client_filter_id > 0) {
        $uSql .= " AND id = :client_filter_id AND user_type_id = 3";
        $uParams[':client_filter_id'] = $client_filter_id;
    }
    if ($driver_filter_id > 0) {
        $uSql .= " AND id = :driver_filter_id AND user_type_id = 5";
        $uParams[':driver_filter_id'] = $driver_filter_id;
    }
    $uSql .= " ORDER BY user_type_id ASC, name ASC";
    $uStmt = $conn_pdo->prepare($uSql);
    $uStmt->execute($uParams);
    $usersRows = $uStmt->fetchAll(PDO::FETCH_ASSOC);

    $rows = [];
    foreach ($usersRows as $u) {
        $uid = (int)$u['id'];
        $ut = (int)$u['user_type_id'];
        $movs = $movementRowsForUser($uid, $ut, $from_date, $to_date, $movement_filter);
        $totalWithdrawnPoints = 0;
        $totalPaidPoints = 0;
        foreach ($movs as $mv) {
            $mvType = (string)($mv['movement_type'] ?? '');
            $mvValue = (int)($mv['movement_value'] ?? 0);
            $mvSigned = array_key_exists('movement_value_signed', $mv)
                ? (int)$mv['movement_value_signed']
                : $mvValue;
            if ($mvType === 'سحب') {
                $totalWithdrawnPoints += $mvValue;
            } elseif ($mvType === 'دفع') {
                $totalPaidPoints += $mvSigned;
            }
        }
        if (($from_date !== '' || $to_date !== '' || $movement_filter !== 'all') && count($movs) === 0) {
            continue;
        }
        $rows[] = [
            'id' => $uid,
            'name' => $u['name'],
            'phone' => $u['phone'],
            'user_type_id' => $ut,
            'user_type_text' => $ut === 3 ? 'عميل' : 'سائق',
            'current_points' => (int)$u['points_balance'],
            'movements_count' => count($movs),
            'total_withdrawn_points' => $totalWithdrawnPoints,
            'total_paid_points' => $totalPaidPoints
        ];
    }

    echo json_encode([
        'status' => 'success',
        'data' => [
            'summary' => [
                'all' => $summaryAll,
                'clients' => $summaryClients,
                'drivers' => $summaryDrivers
            ],
            'filters' => [
                'clients' => $filtersClients,
                'drivers' => $filtersDrivers
            ],
            'rows' => $rows
        ]
    ]);
    
} catch (PDOException $e) {
    error_log("Points Statistics حدث خطأ غير متوقع. " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.']);
}
?>
