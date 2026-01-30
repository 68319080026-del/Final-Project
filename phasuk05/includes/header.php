<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจองห้องพัก</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/phasuk05/css/style.css">
</head>
<body>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="/phasuk05/index.php">
            <i class="fas fa-building me-2"></i>ระบบจองห้องพัก
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="/phasuk05/index.php#rooms">ห้องพัก</a></li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="/phasuk05/index.php"><i class="fas fa-globe me-2"></i>หน้าเว็บไซต์</a></li>
                        <li class="nav-item"><a class="nav-link" href="/phasuk05/admin/index.php">จัดการระบบ</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="/phasuk05/member/my_bookings.php">ประวัติการจอง</a></li>
                    <?php endif; ?>
                    
                    <li class="nav-item ms-lg-3">
                        <a href="/phasuk05/logout.php" class="btn btn-outline-danger btn-sm px-4">
                            <i class="fas fa-sign-out-alt me-2"></i>ออกจากระบบ
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-lg-3">
                        <a href="/phasuk05/login.php" class="btn btn-outline-primary px-4 me-2">เข้าสู่ระบบ</a>
                    </li>
                    <li class="nav-item">
                        <a href="/phasuk05/register.php" class="btn btn-primary px-4">สมัครสมาชิก</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
