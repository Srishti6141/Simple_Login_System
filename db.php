<?php
$servername = "127.0.0.1";  // Use IP instead of 'localhost'
$username = "root";
$password = "";             // Leave blank for XAMPP
$dbname = "login_demo";     // Make sure this DB exists in phpMyAdmin
$port = 3309;               // Confirmed from phpMyAdmin

$conn = mysqli_connect($servername, $username, $password, $dbname, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "✅ Connection successful!";
}
?>
