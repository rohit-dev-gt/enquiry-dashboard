<?php
// Create MySQL database for enquiry dashboard
try {
    $pdo = new PDO('mysql:host=127.0.0.1', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("CREATE DATABASE IF NOT EXISTS enquiry_dashboard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    echo "✓ Database 'enquiry_dashboard' created successfully!\n";
} catch(PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "\nPlease ensure:\n";
    echo "1. WAMP server is running\n";
    echo "2. MySQL service is started\n";
    echo "3. MySQL is accessible on port 3306\n";
    exit(1);
}
