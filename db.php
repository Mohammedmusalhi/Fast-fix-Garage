<?php
// Railway MySQL service variables are preferred. Local XAMPP defaults are kept for development.
$host = getenv('MYSQLHOST') ?: 'localhost';
$user = getenv('MYSQLUSER') ?: 'root';
$password = getenv('MYSQLPASSWORD') ?: '';
$database = getenv('MYSQLDATABASE') ?: 'fast_fix_garage';
$port = (int)(getenv('MYSQLPORT') ?: 3306);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($host, $user, $password, $database, $port);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Fast Fix Garage database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check the Railway MySQL service and its environment variables.');
}

function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function q($sql, $types = '', ...$args) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if ($types !== '') $stmt->bind_param($types, ...$args);
    $stmt->execute();
    return $stmt;
}
function money($v) { return number_format((float)$v, 3) . ' OMR'; }
