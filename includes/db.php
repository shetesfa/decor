<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'dan_decor';

$conn = mysqli_connect($host, $user, $password, $database);

if(!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset (utf8mb4, not the legacy 3-byte "utf8", so emoji and full
// Unicode save correctly — the tables themselves are already utf8mb4)
mysqli_set_charset($conn, "utf8mb4");
?>