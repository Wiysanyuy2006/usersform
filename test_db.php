<?php
// test_db.php - Test database connection
require_once 'db.php';

try {
    // Test query
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    
    echo "Database connection successful!<br>";
    echo "Number of users in database: " . $result['count'];
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>