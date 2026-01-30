<?php
require_once 'includes/db.php';

try {
    $sql = "
    ALTER TABLE bookings
    ADD COLUMN IF NOT EXISTS check_in DATE NULL AFTER booking_date,
    ADD COLUMN IF NOT EXISTS check_out DATE NULL AFTER check_in,
    ADD COLUMN IF NOT EXISTS status ENUM('pending','approved','cancelled','completed') DEFAULT 'pending' AFTER check_out,
    ADD COLUMN IF NOT EXISTS total_price DECIMAL(10,2) DEFAULT 0.00 AFTER status,
    ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER total_price;
    ";

    $pdo->exec($sql);
    echo "Bookings table updated successfully.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
