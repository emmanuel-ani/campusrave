<?php
// Error reporting for development
// In production, you might want to turn this off and log errors to a file instead
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
$host = "localhost";
$user = "root";      // Default XAMPP username
$pass = "";          // Default XAMPP password is empty
$dbname = "campusrave";

// Create connection with error handling
try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    
    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset to utf8mb4 for full Unicode support
    if (!$conn->set_charset("utf8mb4")) {
        throw new Exception("Error loading character set utf8mb4: " . $conn->error);
    }
    
} catch (Exception $e) {
    // Log the error
    error_log("Database connection error: " . $e->getMessage());
    
    // Don't expose database errors to users in production
    die("We're experiencing technical difficulties. Please try again later.");
}
?>