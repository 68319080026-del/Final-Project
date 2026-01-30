<?php
require_once 'includes/db.php';

try {
    $sql = "
    ALTER TABLE rooms
    ADD COLUMN IF NOT EXISTS type VARCHAR(50) DEFAULT 'Standard' AFTER room_number,
    ADD COLUMN IF NOT EXISTS details TEXT NULL AFTER price,
    ADD COLUMN IF NOT EXISTS image VARCHAR(255) DEFAULT 'default.jpg' AFTER details;
    ";

    $pdo->exec($sql);
    echo "Rooms table updated successfully.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
