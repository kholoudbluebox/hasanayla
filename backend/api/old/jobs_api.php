<?php
header('Content-Type: application/json');
include "../includes/functions.php"; // assumes $conn is initialized

$conversations = [];

$sql = "SELECT * FROM jobs";

$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {

        $conversations[] = [
            'id' => $row['id'],
            'job_name' => $row['job_name'],
        ];
    }
}

echo json_encode($conversations);
