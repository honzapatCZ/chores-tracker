<?php
// Debug script for authentication
// Run this inside the container or with proper DB connection

require_once '/var/www/vendor/autoload.php';

use App\Core\Database;

// Initialize database
$db = Database::getInstance();

// Check if users exist
$users = $db->fetchAll("SELECT id, email, username, role, is_active, points FROM users");

echo "=== Users in database ===\n";
foreach ($users as $user) {
    echo "ID: {$user['id']}, Email: {$user['email']}, Username: {$user['username']}, Role: {$user['role']}, Active: {$user['is_active']}, Points: {$user['points']}\n";
}

// Check password hash for admin
$admin = $db->fetch("SELECT password_hash FROM users WHERE email = ?", ['admin@example.com']);
if ($admin) {
    echo "\n=== Admin password hash ===\n";
    echo "Hash: " . $admin['password_hash'] . "\n";
    echo "Length: " . strlen($admin['password_hash']) . "\n";
    
    // Test password verification
    $testPassword = 'password';
    $verify = password_verify($testPassword, $admin['password_hash']);
    echo "Verify 'password': " . ($verify ? 'true' : 'false') . "\n";
}

// Check if the expected password hash matches
$expectedHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
echo "\n=== Hash comparison ===\n";
echo "Expected hash: " . $expectedHash . "\n";
if ($admin) {
    echo "Match: " . ($admin['password_hash'] === $expectedHash ? 'YES' : 'NO') . "\n";
}