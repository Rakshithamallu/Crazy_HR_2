<?php
$host = "localhost";      // Your database host (XAMPP default: localhost)
$user = "root";           // Your MySQL username (XAMPP default: root)
$pass = "RAKSHITHA";               // Your MySQL password (XAMPP default: empty)
$dbname = "crazy_hr";     // Your database name

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
