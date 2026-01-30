<?php require_once '../includes/db.php'; ?>
<?php require_once '../includes/functions.php'; ?>
<?php
if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Stats
$rooms_count = $pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn();
$members_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'member'")->fetchColumn();
$bookings_pending = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn();
$income_month = $pdo->query("
    SELECT SUM(b.total_price) 
    FROM bookings b 
    JOIN payments p ON b.id = p.booking_id 
    WHERE p.status = 'verified' 
    AND MONTH(p.created_at) = MONTH(CURRENT_DATE()) 
    AND YEAR(p.created_at) = YEAR(CURRENT_DATE())
")->fetchColumn() ?: 0;
?>
<?php require_once '../includes/header.php'; ?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="h2 fw-bold mb-1">Admin Dashboard</h1>
            <p class="text-muted mb-0">ภาพรวมระบบและการจัดการหอพัก</p>
        </div>
        <div>
            <span class="badge bg-danger px-3 py-2 rounded-pill shadow-sm"><i class="fas fa-user-shield me-2"></i>Administrator</span>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-lg text-white h-100" style="background: linear-gradient(135deg, #6c5ce7, #a29bfe);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-0 text-white-50">ห้องพักทั้งหมด</p>
                            <h2 class="display-4 fw-bold mb-0"><?php echo $rooms_count; ?></h2>
                        </div>
                        <div class="opacity-50"><i class="fas fa-bed fa-2x"></i></div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-top-0 p-3 pt-0">
                    <a href="manage_rooms.php" class="text-white text-decoration-none small opacity-75 hover-opacity-100">จัดการห้องพัก &rarr;</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-lg text-white h-100" style="background: linear-gradient(135deg, #0984e3, #74b9ff);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-0 text-white-50">สมาชิก</p>
                            <h2 class="display-4 fw-bold mb-0"><?php echo $members_count; ?></h2>
                        </div>
                        <div class="opacity-50"><i class="fas fa-users fa-2x"></i></div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-top-0 p-3 pt-0">
                    <a href="users.php" class="text-white text-decoration-none small opacity-75 hover-opacity-100">ดูรายชื่อสมาชิก &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-lg text-white h-100" style="background: linear-gradient(135deg, #d63031, #ff7675);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-0 text-white-50">รออนุมัติ</p>
                            <h2 class="display-4 fw-bold mb-0"><?php echo $bookings_pending; ?></h2>
                        </div>
                        <div class="opacity-50"><i class="fas fa-clock fa-2x"></i></div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-top-0 p-3 pt-0">
                    <a href="manage_bookings.php" class="text-white text-decoration-none small opacity-75 hover-opacity-100">ตรวจสอบการจอง &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-lg text-white h-100" style="background: linear-gradient(135deg, #00b894, #55efc4);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-0 text-white-50">รายได้เดือนนี้</p>
                            <h4 class="fw-bold mb-0">฿<?php echo number_format($income_month); ?></h4>
                        </div>
                        <div class="opacity-50"><i class="fas fa-coins fa-2x"></i></div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-top-0 p-3 pt-0">
                    <span class="small opacity-75">ยอดรวมที่ดำเนินการเสร็จสิ้น</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-5 text-center">
                <div class="py-4">
                    <i class="fas fa-tools fa-3x text-muted mb-3"></i>
                    <h3 class="text-muted">ระบบจัดการหอพัก</h3>
                    <p class="text-muted mb-4">เลือกเมนูจากด้านบนเพื่อจัดการข้อมูล</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="manage_rooms.php" class="btn btn-outline-primary"><i class="fas fa-bed me-2"></i>จัดการห้องพัก</a>
                        <a href="manage_bookings.php" class="btn btn-outline-primary"><i class="fas fa-clipboard-list me-2"></i>จัดการการจอง</a>
                        <a href="users.php" class="btn btn-outline-primary"><i class="fas fa-users-cog me-2"></i>จัดการสมาชิก</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

