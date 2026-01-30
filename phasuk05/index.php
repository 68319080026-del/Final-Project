<?php require_once 'includes/db.php'; ?>
<?php require_once 'includes/functions.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจองห้องพัก - ห้องพักรายเดือนระดับพรีเมียม</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="fas fa-building me-2"></i>ระบบจองห้องพัก
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="#rooms">ห้องพักของเรา</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item ms-lg-3">
                            <a href="admin/index.php" class="btn btn-danger btn-sm px-4">
                                <i class="fas fa-cogs me-2"></i>Admin
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item ms-lg-3">
                        <a href="member/index.php" class="btn btn-primary btn-sm px-4">
                            <i class="fas fa-user me-2"></i>จัดการบัญชี
                        </a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a href="logout.php" class="btn btn-outline-danger btn-sm px-3">
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-lg-3">
                        <a href="login.php" class="btn btn-outline-light px-4 me-2">เข้าสู่ระบบ</a>
                    </li>
                    <li class="nav-item">
                        <a href="register.php" class="btn btn-primary px-4">สมัครสมาชิก</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<header class="text-center py-5 mb-5" style="margin-top: 80px; background: linear-gradient(rgba(255,255,255,0.8), rgba(255,255,255,0.8)), url('images/hero-bg.jpg') no-repeat center center; background-size: cover;">
    <div class="container py-5">
        <span class="badge bg-primary px-3 py-2 mb-3 rounded-pill text-white">🔥 จองวันนี้รับสิทธิพิเศษมากมาย</span>
        <h1 class="display-3 fw-bold mb-3">ชีวิตดีๆ เริ่มต้นที่ <span class="text-gradient">ระบบจองห้องพัก</span></h1>
        <p class="lead text-muted mb-4 mx-auto" style="max-width: 600px;">
            หอพักใหม่ สะอาด ปลอดภัย เฟอร์นิเจอร์ครบ พร้อมเข้าอยู่<br>
            เดินทางสะดวก ใกล้แหล่งของกิน
        </p>
        <a href="#rooms" class="btn btn-primary btn-lg px-5 py-3 shadow-lg">
            <i class="fas fa-search me-2"></i>ค้นหาห้องพักของคุณ
        </a>
    </div>
</header>

<!-- Rooms Section -->
<section id="rooms" class="container mb-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">🏠 ห้องพักว่างพร้อมจอง</h2>
        <p class="text-muted">เลือกห้องที่ใช่ ในสไตล์ที่คุณชอบ</p>
    </div>

    <div class="row g-4">
        <?php
        $rooms = $pdo->query("SELECT * FROM rooms ORDER BY room_number ASC")->fetchAll();
        ?>
        <?php if (count($rooms) > 0): ?>
            <?php foreach ($rooms as $room): ?>
            <div class="col-md-4">
                <div class="card h-100 border-0">
                    <div class="position-relative">
                        <img src="images/<?php echo $room['image']; ?>" class="card-img-top" alt="Room Image" onerror="this.src='https://placehold.co/600x400?text=Room+Image'">
                        <?php if ($room['status'] == 'available'): ?>
                            <span class="position-absolute top-0 end-0 m-3 badge bg-success text-white shadow-sm">
                                ว่าง (Online)
                            </span>
                        <?php else: ?>
                            <span class="position-absolute top-0 end-0 m-3 badge bg-danger text-white shadow-sm">
                                ไม่ว่าง (Offline)
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title mb-0 fw-bold">ห้อง <?php echo $room['room_number']; ?></h5>
                            <small class="text-muted"><i class="fas fa-tag me-1"></i><?php echo $room['type']; ?></small>
                        </div>
                        <p class="card-text text-muted small mb-3">
                            <?php echo mb_strimwidth($room['details'], 0, 100, "..."); ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-end mt-auto">
                            <div>
                                <small class="text-muted d-block">ราคาเริ่มต้น</small>
                                <h4 class="text-primary mb-0 fw-bold">฿<?php echo number_format($room['price']); ?></h4>
                            </div>
                            <?php if ($room['status'] == 'available'): ?>
                                <a href="room_details.php?id=<?php echo $room['id']; ?>" class="btn btn-outline-primary rounded-circle p-2" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary rounded-circle p-2" disabled style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-lock"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="alert alert-info d-inline-block px-5">
                    <i class="fas fa-info-circle me-2"></i>ไม่พบข้อมูลห้องพัก
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Footer -->
<footer class="mt-auto">
    <div class="container text-center">
        <p class="text-muted mb-0">&copy; <?php echo date('Y'); ?> ระบบจองห้องพัก. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
