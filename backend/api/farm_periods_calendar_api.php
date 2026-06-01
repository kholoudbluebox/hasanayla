<?php
/**
 * Periods list + monthly reservation map for farm category (category_id = 3).
 * Used by chat create-order flow for availability UI.
 */
header('Content-Type: application/json; charset=utf-8');
include "../includes/functions.php";

global $conn_pdo;

$action = isset($_POST['action']) ? trim((string)$_POST['action']) : (isset($_GET['action']) ? trim((string)$_GET['action']) : 'periods');

if ($action === 'periods') {
    try {
        $stmt = $conn_pdo->query("SELECT id, name_ar, color_hex FROM periods ORDER BY id ASC");
        $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
        echo json_encode(['status' => 'ok', 'periods' => $rows]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'تعذر تحميل الفترات. يرجى المحاولة لاحقاً.']);
    }
    exit;
}

if ($action === 'calendar') {
    $category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : (isset($_GET['category_id']) ? intval($_GET['category_id']) : 0);
    $year = isset($_POST['year']) ? intval($_POST['year']) : (isset($_GET['year']) ? intval($_GET['year']) : 0);
    $month = isset($_POST['month']) ? intval($_POST['month']) : (isset($_GET['month']) ? intval($_GET['month']) : 0);
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : (isset($_GET['product_id']) ? intval($_GET['product_id']) : 0);

    if ($category_id !== 3 || $year < 2000 || $month < 1 || $month > 12) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'القسم أو التاريخ المحدد غير صحيح.']);
        exit;
    }

    $start = sprintf('%04d-%02d-01', $year, $month);
    $end = date('Y-m-t', strtotime($start));
    $days = [];

    try {
        // Only confirmed/active reservations block the calendar — not rejected (7) or cancelled (5).
        // If product_id is passed, availability becomes product-specific for farm bookings.
        if ($product_id > 0) {
            $stmt = $conn_pdo->prepare(
                "SELECT o.period_date, o.period
                 FROM orders o
                 WHERE o.category_id = :cid
                 AND o.period_date IS NOT NULL AND o.period IS NOT NULL
                 AND o.period_date BETWEEN :start AND :end
                 AND o.status_id NOT IN (5, 7)
                 AND EXISTS (
                    SELECT 1
                    FROM order_details od
                    WHERE od.order_id = o.id
                      AND od.product_id = :product_id
                 )"
            );
            $stmt->execute([':cid' => $category_id, ':start' => $start, ':end' => $end, ':product_id' => $product_id]);
        } else {
            $stmt = $conn_pdo->prepare(
                "SELECT period_date, period FROM orders
                 WHERE category_id = :cid
                 AND period_date IS NOT NULL AND period IS NOT NULL
                 AND period_date BETWEEN :start AND :end
                 AND status_id NOT IN (5, 7)"
            );
            $stmt->execute([':cid' => $category_id, ':start' => $start, ':end' => $end]);
        }
        $byDate = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $d = $row['period_date'];
            $p = (int)$row['period'];
            if ($p <= 0) {
                continue;
            }
            if (!isset($byDate[$d])) {
                $byDate[$d] = [];
            }
            $byDate[$d][] = $p;
        }

        $colorStmt = $conn_pdo->query("SELECT id, color_hex FROM periods ORDER BY id ASC");
        $idToColor = [];
        while ($c = $colorStmt->fetch(PDO::FETCH_ASSOC)) {
            $idToColor[(int)$c['id']] = $c['color_hex'] ?? '#999';
        }

        foreach ($byDate as $dateStr => $plist) {
            $periods = array_values(array_unique(array_map('intval', $plist)));
            sort($periods);
            $highlight = '#e0e0e0';
            $full = false;
            if (in_array(3, $periods, true)) {
                $highlight = $idToColor[3] ?? '#F44336';
                $full = true;
            } elseif (in_array(1, $periods, true) && in_array(2, $periods, true)) {
                $highlight = $idToColor[3] ?? '#F44336';
                $full = true;
            } elseif (in_array(1, $periods, true)) {
                $highlight = $idToColor[1] ?? '#4CAF50';
            } elseif (in_array(2, $periods, true)) {
                $highlight = $idToColor[2] ?? '#FFC107';
            }
            $days[$dateStr] = [
                'periods' => $periods,
                'highlight' => $highlight,
                'full' => $full,
            ];
        }
        echo json_encode(['status' => 'ok', 'days' => $days]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'تعذر تحميل التقويم. يرجى المحاولة لاحقاً.']);
    }
    exit;
}

http_response_code(400);
echo json_encode(['status' => 'error', 'message' => 'الإجراء المطلوب غير مدعوم.']);
