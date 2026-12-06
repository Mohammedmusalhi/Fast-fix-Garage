<?php
// Database connection for the Fast Fix Garage project.
// Change these values if your XAMPP MariaDB credentials are different.
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'fast_fix_garage';

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    http_response_code(500);
    die('Database connection failed. Please check db.php and make sure MySQL is running.');
}
$conn->set_charset('utf8mb4');
?>
