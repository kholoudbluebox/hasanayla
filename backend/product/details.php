<?php
// Detect device type
$userAgent = strtolower($_SERVER['HTTP_USER_AGENT']);

if (strpos($userAgent, 'android') !== false) {
    // Redirect to Google Play
    header("Location: https://play.google.com/store/apps/details?id=com.arevents.com");
    exit;
} elseif (strpos($userAgent, 'iphone') !== false || strpos($userAgent, 'ipad') !== false) {
    // Redirect to iOS App Store
    header("Location: https://apps.apple.com/us/app/arevents/id6740217041");
    exit;
} else {
    // Optional fallback landing page
    echo "<h2>Download our app to view this property</h2>";
    echo '<a href="https://play.google.com/store/apps/details?id=com.bluebox.arevent_app">Download on Android</a><br>';
    echo '<a href="https://apps.apple.com/us/app/123">Download on iOS</a>';
    exit;
}
