<?php
// Database configuration
$host = 'localhost';        // Database host (usually localhost)
$dbname = 'farm_2_market';  // Your database name
$username = 'root';         // Default XAMPP username
$password = '';             // Default XAMPP password (empty)

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Create PDO instance (connection)
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Se error mode to exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // echo "Database connected successfully!"; // Uncomment for testing
    
} catch(PDOException $e) {
    // Display error message
    die("Database connection failed: " . $e->getMessage());
}
?>
