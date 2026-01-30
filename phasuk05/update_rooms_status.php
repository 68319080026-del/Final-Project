<?php
require_once 'includes/db.php';

// Rooms to ensure exist and set to occupied
$rooms_to_update = ['101', '102', '103'];

try {
    foreach ($rooms_to_update as $room_number) {
        // Check if room exists
        $stmt = $pdo->prepare("SELECT id FROM rooms WHERE room_number = ?");
        $stmt->execute([$room_number]);
        $room = $stmt->fetch();

        if ($room) {
            // Update existing room to occupied
            $stmt = $pdo->prepare("UPDATE rooms SET status = 'occupied' WHERE room_number = ?");
            $stmt->execute([$room_number]);
            echo "Room $room_number status updated to 'occupied'.\n";
        } else {
            // Create new room if not exists (assume random inputs for demo)
            $stmt = $pdo->prepare("INSERT INTO rooms (room_number, type, price, status, details, image) VALUES (?, 'Standard', 3500, 'occupied', 'Room seeded by script', 'default.jpg')");
            $stmt->execute([$room_number]);
            echo "Room $room_number created and set to 'occupied'.\n";
        }
    }
    echo "Database update completed successfully.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
