<?php
header('Content-Type: application/json');
include "../includes/functions.php"; // assumes $conn is initialized

$payment_methods = [];

$is_active = isset($_POST['is_active']) ? intval($_POST['is_active']) : null;
if ($is_active !== null) {
    $sql = "SELECT * FROM payment_methods WHERE is_active = $is_active ORDER BY id ASC";
} else {
    $sql = "SELECT * FROM payment_methods ORDER BY id ASC";
}

$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $payment_methods[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'name_en' => $row['name_en'],
            'is_active' => $row['is_active'],
        ];
    }
}

// Don't close connection here as it might be used elsewhere
// mysqli_close($conn);
echo json_encode($payment_methods);
