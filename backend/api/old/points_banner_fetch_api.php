<?php
header('Content-Type: application/json');
include "../includes/functions.php";
global $conn_pdo;

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only GET method is allowed.']);
    exit;
}

try {
    $stmt = $conn_pdo->prepare("SELECT * FROM points_banner WHERE is_active = 1 LIMIT 1");
    $stmt->execute();
    $media = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$media) {
        echo json_encode([
            'status' => 'success',
            'data' => null,
            'message' => 'No points banner found.'
        ]);
        exit;
    }

    // Single image and video for all languages
    $image_url = $media['image'] ? IMG . $media['image'] : null;
    $video_url = $media['video'] ? IMG . $media['video'] : null;

    // Debug logging
    error_log("Points Banner Fetch - ID: " . $media['id'] . ", Image: " . $media['image'] . ", Video: " . $media['video'] . ", Active: " . $media['is_active']);
    error_log("Points Banner Fetch - Image URL: " . $image_url . ", Video URL: " . $video_url);

    echo json_encode([
        'status' => 'success',
        'data' => [
            'id' => intval($media['id']),
            'image_url' => $image_url,
            'video_url' => $video_url,
            'is_active' => intval($media['is_active']),
            'image' => $media['image'],
            'video' => $media['video']
        ]
    ]);
} catch (PDOException $e) {
    error_log("Points Banner Fetch Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error occurred.']);
}

