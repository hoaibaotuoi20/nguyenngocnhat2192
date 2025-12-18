<?php
// Database connection parameters
$db_host = 'localhost';  // Database host (usually localhost)
$db_user = 'root';       // Database username (default for XAMPP is root)
$db_pass = '';           // Database password (default for XAMPP is empty)
$db_name = 'jewelry_shop'; // Database name

// Create connection
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set character set to utf8
mysqli_set_charset($conn, "utf8");
?> 