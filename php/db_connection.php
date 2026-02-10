<?php
// db_connection.php
$host = 'localhost';
$username = 'root'; // Default XAMPP username
$password = '';     // Default XAMPP password (empty)
$database = 'books'; // Your database name

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    // Don't echo errors - they'll be caught by try/catch
    error_log("Database connection failed: " . $conn->connect_error);
    // Return false, let calling code handle it
    $conn = false;
}
?>