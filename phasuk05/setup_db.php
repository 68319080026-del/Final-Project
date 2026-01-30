<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dormitory_db";

try {
    // เชื่อม MySQL (ยังไม่เลือก DB)
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // สร้างฐานข้อมูล
    $pdo->exec("
        CREATE DATABASE IF NOT EXISTS dormitory_db
        CHARACTER SET utf8mb4
        COLLATE utf8mb4_unicode_ci
    ");

    // เลือกฐานข้อมูล
    $pdo->exec("USE dormitory_db");

    // ตาราง users
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role VARCHAR(20) DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    ");

    // ตาราง rooms
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS rooms (
            id INT AUTO_INCREMENT PRIMARY KEY,
            room_number VARCHAR(20) NOT NULL,
            status ENUM('available','occupied') DEFAULT 'available',
            price DECIMAL(10,2),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    ");

    // ตาราง bookings
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS bookings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            room_id INT,
            booking_date DATE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
        ) ENGINE=InnoDB
    ");

    // ตาราง payments
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS payments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            booking_id INT,
            amount DECIMAL(10,2),
            payment_date DATE,
            FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
        ) ENGINE=InnoDB
    ");

    echo "✅ Setup database สำเร็จแล้ว";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
