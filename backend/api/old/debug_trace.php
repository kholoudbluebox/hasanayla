<?php
// Debug trace file to log execution flow
function debug_log($message, $data = null) {
    $log_file = __DIR__ . '/../debug_trace.log';
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] $message";
    if ($data !== null) {
        $log_message .= " | Data: " . json_encode($data);
    }
    $log_message .= "\n";
    file_put_contents($log_file, $log_message, FILE_APPEND);
}

// Clear log on each request for testing
if (isset($_GET['clear'])) {
    file_put_contents(__DIR__ . '/../debug_trace.log', '');
    echo "Log cleared";
    exit;
}
?>

