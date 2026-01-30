<?php
require_once 'includes/db.php';

$image = '6968b6a962af4.png';

$rooms = [
    [
        'room_number' => '101',
        'type' => 'Standard',
        'price' => 3500.00,
        'status' => 'occupied',
        'details' => 'ห้องพักมาตรฐาน เตียงเดี่ยว พร้อมพัดลมและเฟอร์นิเจอร์พื้นฐาน',
        'image' => $image
    ],
    [
        'room_number' => '102',
        'type' => 'Standard',
        'price' => 3500.00,
        'status' => 'occupied',
        'details' => 'ห้องพักมาตรฐาน เตียงเดี่ยว พร้อมพัดลมและเฟอร์นิเจอร์พื้นฐาน ชั้น 1',
        'image' => $image
    ],
    [
        'room_number' => '103',
        'type' => 'Standard',
        'price' => 3500.00,
        'status' => 'occupied',
        'details' => 'ห้องพักมาตรฐาน เตียงเดี่ยว พร้อมพัดลมและเฟอร์นิเจอร์พื้นฐาน',
        'image' => $image
    ],
    [
        'room_number' => '201',
        'type' => 'Deluxe',
        'price' => 4500.00,
        'status' => 'available',
        'details' => 'ห้องพักดีลักซ์ เตียงใหญ่ พร้อมเครื่องปรับอากาศและระเบียงส่วนตัว',
        'image' => $image
    ],
    [
        'room_number' => '202',
        'type' => 'Deluxe',
        'price' => 4500.00,
        'status' => 'available',
        'details' => 'ห้องพักดีลักซ์ เตียงใหญ่ พร้อมเครื่องปรับอากาศและระเบียงส่วนตัว วิวสวน',
        'image' => $image
    ],
    [
        'room_number' => '301',
        'type' => 'VIP',
        'price' => 6000.00,
        'status' => 'available',
        'details' => 'ห้อง VIP ขนาดใหญ่ แยกโซนห้องนั่งเล่น พร้อมเฟอร์นิเจอร์ครบครัน ทีวี ตู้เย็น',
        'image' => $image
    ]
];

foreach ($rooms as $room) {
    // Check if room exists
    $stmt = $pdo->prepare("SELECT id FROM rooms WHERE room_number = ?");
    $stmt->execute([$room['room_number']]);
    
    if ($stmt->rowCount() == 0) {
        $sql = "INSERT INTO rooms (room_number, type, price, status, details, image) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $room['room_number'],
            $room['type'],
            $room['price'],
            $room['status'],
            $room['details'],
            $room['image']
        ]);
        echo "Created Room " . $room['room_number'] . "<br>";
    } else {
        // Update existing room status
        $updateSql = "UPDATE rooms SET status = ? WHERE room_number = ?";
        $updateStmt = $pdo->prepare($updateSql);
        $updateStmt->execute([$room['status'], $room['room_number']]);
        echo "Updated Room " . $room['room_number'] . " status to " . $room['status'] . "<br>";
    }
}

echo "Seeding completed! <a href='index.php'>Go to Home</a>";
?>
