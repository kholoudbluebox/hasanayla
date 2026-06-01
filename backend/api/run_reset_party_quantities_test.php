<?php
header('Content-Type: text/plain; charset=utf-8');

// Local testing only: allow localhost access.
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($ip, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit("Forbidden\n");
}

// Local testing key (change if needed).
$expected_key = 'my_local_test_key_123';
$provided_key = $_GET['key'] ?? '';
if (!hash_equals($expected_key, $provided_key)) {
    http_response_code(401);
    exit("Unauthorized\n");
}

require_once __DIR__ . '/../cron/reset_party_quantities.php';
