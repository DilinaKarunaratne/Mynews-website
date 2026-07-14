<?php
// Database configuration
$host = "localhost";
$username = "root";      // XAMPP එකේ default
$password = "";          // XAMPP එකේ default (හිස්)
$database = "news_db";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// (Optional) Set charset to UTF-8 for Sinhala support
$conn->set_charset("utf8");
?>
