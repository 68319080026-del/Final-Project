<?php
require_once 'includes/db.php';

try {
    $sql = "
    ALTER TABLE payments
    ADD COLUMN IF NOT EXISTS slip_image VARCHAR(255) NULL AFTER amount,
    ADD COLUMN IF NOT EXISTS status ENUM('pending','verified','rejected') DEFAULT 'pending' AFTER slip_image,
    ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER status;
    ";

    $pdo->exec($sql);
    echo "Payments table updated successfully.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
