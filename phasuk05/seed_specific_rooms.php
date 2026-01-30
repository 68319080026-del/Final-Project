<?php
require_once 'includes/db.php';

$rooms = [
    ['101', 'Standard', 3500.00, 'ชั้น 1 ห้องกว้าง สะอาด', 'available'],
    ['102', 'Standard', 3500.00, 'ชั้น 1 ห้องกว้าง สะอาด', 'available'],
    ['103', 'Standard', 3500.00, 'ชั้น 1 ห้องกว้าง สะอาด', 'available'],
    ['201', 'Deluxe', 4000.00, 'ชั้น 2 วิวสวย ระเบียงกว้าง', 'available'],
    ['202', 'Deluxe', 4000.00, 'ชั้น 2 วิวสวย ระเบียงกว้าง', 'available'],
    ['203', 'Deluxe', 4000.00, 'ชั้น 2 วิวสวย ระเบียงกว้าง', 'available']
];

try {
    $stmt = $pdo->prepare("INSERT IGNORE INTO rooms (room_number, type, price, details, status) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($rooms as $room) {
        $check = $pdo->prepare("SELECT COUNT(*) FROM rooms WHERE room_number = ?");
        $check->execute([$room[0]]);
        if ($check->fetchColumn() == 0) {
            $stmt->execute($room);
            echo "Added room {$room[0]}\n";
        } else {
            echo "Room {$room[0]} already exists.\n";
        }
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
