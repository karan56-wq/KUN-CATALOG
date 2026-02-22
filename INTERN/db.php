<?php
$host = "localhost";      // MySQL host
$user = "root";           // MySQL username (default in XAMPP)
$pass = "";               // MySQL password (default in XAMPP is empty)
$dbname = "catalog";   // Your database name

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
