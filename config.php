<?php
// Configuration file for website pages
// Includes all necessary backend functions, translations, and global constants
// ******************** this file on the server has been changed ************************
// Include globals first to ensure path constants are available
include "backend/includes/globals.php";

// Include backend functions (this also includes db_function.php and connect.php)
include "backend/includes/functions.php";

// Include translations
include "includes/translations.php";

// Image and Upload paths (read from globals.php)
// Available constants:
// - IMG: Image upload path (e.g., 'https://arevents.mrballoon-jo.com/uploads/')
// - UPLOAD: Upload directory path (e.g., 'http://localhost/arevents_app/uploads/')
// - IMAGES: Images directory path (e.g., 'http://localhost/arevents_app/images/')
// - API_BASE: Backend API base path (e.g., 'backend/api/')

// Handle language switching
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'])) {
    setLanguage($_GET['lang']);
    // Redirect to same page preserving all query parameters except lang
    $query_params = $_GET;
    unset($query_params['lang']); // Remove lang parameter
    $url = strtok($_SERVER["REQUEST_URI"], '?'); // Get base URL without query string
    if (!empty($query_params)) {
        $url .= '?' . http_build_query($query_params); // Rebuild query string without lang
    }
    header("Location: " . $url);
    exit;
}
?>

