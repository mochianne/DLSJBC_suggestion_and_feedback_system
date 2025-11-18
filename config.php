<?php
// config.php - DB connection and common settings
session_start();

$DB_HOST = 'localhost';
$DB_NAME = 'dsjbc_feedback';
$DB_USER = 'root';
$DB_PASS = ''; // XAMPP default: empty. Change if needed.

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    // For production, don't echo full error.
    die('Database connection error: ' . $e->getMessage());
}

// config.php (add below $pdo setup)
function status_class(string $status): string {
    // replace non-alphanum with hyphens and trim multiple hyphens
    $cls = preg_replace('/[^A-Za-z0-9]+/', '-', trim($status));
    $cls = trim($cls, '-');
    return 'status-' . $cls;
}


// Helper: require admin login
function require_admin() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: admin_login.php');
        exit;
    }
    
}
