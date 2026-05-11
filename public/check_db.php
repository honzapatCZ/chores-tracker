<?php
// Check database connection and users
$host = 'db';
$db = 'chores_tracker';
$user = 'chores_user';
$pass = 'user_password';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== Connected to database ===\n\n";
    
    $stmt = $pdo->query("SELECT id, email, username, is_active FROM users");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Users:\n";
    foreach ($users as $u) {
        echo "  ID: {$u['id']}, Email: {$u['email']}, Username: {$u['username']}, Active: {$u['is_active']}\n";
    }
    
    $stmt = $pdo->query("SELECT password_hash FROM users WHERE email = 'admin@example.com'");
    $hash = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "\nAdmin password hash:\n";
    echo "  " . $hash['password_hash'] . "\n";
    
    // Test password
    $testPassword = 'password';
    echo "\nPassword 'password' verify: " . (password_verify($testPassword, $hash['password_hash']) ? 'YES' : 'NO') . "\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}