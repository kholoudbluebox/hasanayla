<?php
if (!defined('GLOBALS_LOADED')) {
    include("globals.php");
}
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1️⃣ Detect and set PHP timezone automatically
$php_timezone = date_default_timezone_get();

// ✅ If your app should *always* use Amman, force it:
$php_timezone = 'Asia/Amman';
date_default_timezone_set($php_timezone);

// 2️⃣ Get timezone offset in +HH:MM format (for MySQL)
$offset = (new DateTime())->format('P'); // e.g. +03:00

// 3️⃣ MySQLi Connection
$conn = mysqli_connect(server, username, password, db_name);
mysqli_set_charset($conn, "utf8mb4");

if (!$conn) {
    die("MySQLi connection failed: " . mysqli_connect_error());
}

// Apply MySQLi timezone
mysqli_query($conn, "SET time_zone = '$offset'");

// 4️⃣ PDO Connection
try {
    $conn_pdo = new PDO(
        "mysql:host=" . server . ";dbname=" . db_name . ";charset=utf8mb4",
        username,
        password,
        [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4; SET time_zone = '$offset';",
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );
} catch (PDOException $e) {
    die("PDO connection failed: " . $e->getMessage());
}
