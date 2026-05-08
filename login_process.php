<?php
// Start session
session_start();

// Include database connection
require_once 'db.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $Email = isset($_POST['mail']) ? trim($_POST['mail']) : '';
    $Password = isset($_POST['pass']) ? trim($_POST['pass']) : '';
    $role = isset($_POST['role']) ? trim($_POST['role']) : '';

    // ...existing code...
    
    // Validate inputs
    if ($Email === '' || $Password === '') {
        header('Location: login.php?error=Please fill in all fields');
        exit();
    }
    
    try {
        // Prepare SQL query to find user
    $stmt = $pdo->prepare("SELECT * FROM users WHERE Email = ?");
    $stmt->execute([$Email]);
    $user = $stmt->fetch();
        
        // Check if user exists and password is correct
        if ($user && isset($user['Password']) && password_verify($Password, $user['Password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'] ?? '';
            $_SESSION['Email'] = $user['Email'];
            $_SESSION['Fullname'] = $user['Fullname'] ?? '';
            $_SESSION['role'] = !empty($user['role']) ? $user['role'] : 'vendor';
            $_SESSION['Password'] = $user['Password'] ?? '';
            // Redirect based on role
            if ($_SESSION['role'] === 'admin') {
                header('Location: admin2.php');
                exit();
            } else if ($_SESSION['role'] === 'vendor') {
                header('Location:index.php');
                exit();
            }
            // Default redirect for other roles
            header('Location: index.php');
            exit();
        } else {
            // Invalid credentials
            header('Location: login.php?error=Invalid email or password');
            exit();
        }
        
    } catch(PDOException $e) {
        // Database error
       header('Location: login.php?error=Database error: ' . urlencode($e->getMessage()));
        exit();
    }
    
} else {
    // If not POST request, redirect to login
    header('Location: login.php');
    exit();
}
?>