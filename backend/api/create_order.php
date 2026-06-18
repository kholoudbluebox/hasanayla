<?php

header('Content-Type: application/json');

include __DIR__ . '/../includes/functions.php';
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid Request',
    ]);
    exit;
}

$client_id_post = intval($_POST['client_id'] ?? 0);
$client_name    = trim($_POST['client_name'] ?? '');
$phone          = trim($_POST['phone'] ?? '');
$country        = trim($_POST['country'] ?? 'Jordan');
$city           = trim($_POST['city'] ?? '');
$address        = trim($_POST['address'] ?? '');
$note           = trim($_POST['note'] ?? '');
$total          = floatval($_POST['total'] ?? 0);
$payment_method_id = intval($_POST['payment_method_id'] ?? 1);

$order_details = json_decode($_POST['order_details'] ?? '[]', true);

if (!is_array($order_details)) {
    $order_details = [];
}

if (
    empty($client_name) ||
    empty($phone) ||
    empty($country) ||
    empty($city) ||
    empty($address)
) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Please fill all required fields',
    ]);
    exit;
}

if (empty($order_details)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Cart is empty',
    ]);
    exit;
}

try {
    $client_id = null;

    if ($client_id_post > 0) {
        $stmt = $conn_pdo->prepare('SELECT id FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$client_id_post]);
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existingUser) {
            $client_id = (int) $existingUser['id'];
        }
    }

    if (!$client_id) {
        $stmt = $conn_pdo->prepare('SELECT id FROM users WHERE phone = ? LIMIT 1');
        $stmt->execute([$phone]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $client_id = (int) $user['id'];
        } else {
            $password = password_hash('123456', PASSWORD_DEFAULT);

            $stmt = $conn_pdo->prepare('
                INSERT INTO users (name, phone, password, user_type_id, is_active)
                VALUES (?, ?, ?, 3, 1)
            ');

            $stmt->execute([$client_name, $phone, $password]);
            $client_id = (int) $conn_pdo->lastInsertId();
        }
    }

    $full_address = $country . ' - ' . $city . ' - ' . $address;

    // Derive category_id from the first product in the cart (if available)
    $category_id = null;
    foreach ($order_details as $item) {
        $product_id = intval($item['product_id'] ?? 0);
        if ($product_id <= 0) {
            continue;
        }
        $catStmt = $conn_pdo->prepare('
            SELECT COALESCE(NULLIF(c.parent_id, 0), c.id) AS category_id
            FROM products p
            JOIN categories c ON p.category_id = c.id
            WHERE p.id = ?
            LIMIT 1
        ');
        $catStmt->execute([$product_id]);
        $catRow = $catStmt->fetch(PDO::FETCH_ASSOC);
        if ($catRow && !empty($catRow['category_id'])) {
            $category_id = (int) $catRow['category_id'];
            break;
        }
    }

    $stmt = $conn_pdo->prepare('
        INSERT INTO orders (
            client_id,
            user_id,
            client_name,
            category_id,
            phone,
            address,
            note,
            total,
            payment_method_id,
            status_id,
            order_date,
            created_at,
            updated_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, NOW(), NOW(), NOW())
    ');

    $stmt->execute([
        $client_id,
        $client_id,
        $client_name,
        $category_id,
        $phone,
        $full_address,
        $note,
        $total,
        $payment_method_id,
    ]);

    $order_id = (int) $conn_pdo->lastInsertId();

    $detailStmt = $conn_pdo->prepare('
        INSERT INTO order_details (order_id, product_id, price, quantity, created_at, updated_at)
        VALUES (?, ?, ?, ?, NOW(), NOW())
    ');

    foreach ($order_details as $item) {
        $product_id = intval($item['product_id'] ?? 0);
        $price      = floatval($item['price'] ?? 0);
        $quantity   = intval($item['quantity'] ?? 0);

        if ($product_id <= 0 || $quantity <= 0) {
            continue;
        }

        $detailStmt->execute([$order_id, $product_id, $price, $quantity]);
    }

    echo json_encode([
        'status'    => 'success',
        'order_id'  => $order_id,
        'client_id' => $client_id,
        'total'     => $total,
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status'  => 'error',
        'message' => $e->getMessage(),
    ]);
}
