<?php
session_start();

// Environment detection
$is_production = !in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1', '::1']) && !preg_match('/\.local$/', $_SERVER['HTTP_HOST']);

// Error reporting based on environment
if ($is_production) {
    // Production: Log errors, don't display them
    error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
} else {
    // Development: Show all errors
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
}

// Application timezone
date_default_timezone_set('Asia/Kolkata');

// Database configuration
if ($is_production) {
    // Production database settings (update these when deploying)
    define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
    define('DB_PORT', getenv('DB_PORT') ?: 3306);
    define('DB_USER', getenv('DB_USER') ?: 'your_db_user');
    define('DB_PASS', getenv('DB_PASS') ?: 'your_db_password');
    define('DB_NAME', getenv('DB_NAME') ?: 'your_db_name');
} else {
    // Local development settings
    define('DB_HOST', 'localhost');
    define('DB_PORT', 3306);
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'uit_college');
}

define('APP_NAME', 'UIT Information System');
define('BASE_PATH', __DIR__);

function get_db_connection()
{
    static $conn;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        if ($conn->connect_error) {
            // More explicit message for local debugging
            die('Database connection failed: ' . $conn->connect_error);
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}

function sanitize_input($value)
{
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

function redirect($location)
{
    if (!headers_sent()) {
        header('Location: ' . $location);
        exit;
    }
}

function is_admin_logged_in()
{
    return !empty($_SESSION['admin_id']);
}

function is_student_logged_in()
{
    return !empty($_SESSION['student_id']);
}

function is_faculty_logged_in()
{
    return !empty($_SESSION['faculty_id']);
}

function is_any_user_logged_in()
{
    return is_admin_logged_in() || is_student_logged_in() || is_faculty_logged_in();
}

function require_any_login($redirectTo = 'index.php')
{
    if (!is_any_user_logged_in()) {
        redirect($redirectTo);
    }
}
?>
