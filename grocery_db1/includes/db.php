<?php
// Start session
session_start();

// Database connection details
$host = "localhost";
$username = "root";
$password = ""; // default in XAMPP
$database = "grocery_db1"; // ✅ UPDATED NAME

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>