<?php
require_once 'includes/db.php';

try {
    $stmt = $pdo->query("SELECT id, username, role, password FROM users");
    $users = $stmt->fetchAll();
    
    echo "Count: " . count($users) . "\n";
    foreach ($users as $user) {
        echo "ID: " . $user['id'] . ", Username: " . $user['username'] . ", Role: " . $user['role'] . ", Password Hash: " . substr($user['password'], 0, 10) . "...\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
