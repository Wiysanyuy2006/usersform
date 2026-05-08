<?php
session_start();
// Include database connection
require_once 'db.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $username = trim($_POST['user']);
    $email = trim($_POST['mail']);
    $password = $_POST['pass'];
    $Fullname = trim($_POST['Fullname']);
    
    // Validate inputs
    if (empty($username) || empty($email) || empty($password) || empty($Fullname)) {
        header('Location: signup.php?error=Please fill in all fields');
        exit();
   }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: signup.php?error=Invalid email format');
        exit();
    }
    
    // Validate password strength (at least 6 characters)
    if (strlen($password) < 6) {
        header('Location: signup.php?error=Password must be at least 6 characters long');
        exit();
    }
    
    try {
        // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    // Prepare SQL query to insert new user
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, Fullname) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $email, $hashed_password, $Fullname]);
        
        // Success - redirect to login page
        header('Location: login.php?success=Account created successfully. Please login.');
        exit();
        
    } catch(PDOException $e) {
        // Check if error is due to duplicate entry
       if ($e->getCode() == 23000) {
            header('Location: signup.php?error=Username or email already exists');
        } else {
            header('Location: signup.php?error=Database error: ' . urlencode($e->getMessage()));
        }
        exit();
    }
    
} else {
    // If not POST request, redirect to signup
    header('Location: signup.php');
    exit();
}
?>