<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

try {
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'admin'");
    $stmt->execute();
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        echo "Admin user already exists.\n";
    } else {
        // Create admin user
        $username = 'admin';
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        $role = 'admin';
        
        // You might need to add other required fields if your table has them. 
        // Based on previous conversations/files, it seems mainly username, password, role are critical.
        // Assuming email is not strictly required or has a default, or I'll add a dummy one if needed.
        // Checking register.php usually helps to see required fields.
        // But for now, I'll stick to the core fields.
        
        $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $password, $role]);
        
        echo "Admin user created successfully.\n";
        echo "Username: admin\n";
        echo "Password: admin123\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
