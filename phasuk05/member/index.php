<?php require_once '../includes/db.php'; ?>
<?php require_once '../includes/functions.php'; ?>
<?php
if (!isLoggedIn()) {
    redirect('../login.php');
}
if ($_SESSION['role'] !== 'member') {
    // If admin tries to access member area, redirect to admin dashboard
    if ($_SESSION['role'] === 'admin') {
        redirect('../admin/index.php');
    }
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];

// Stats
$my_bookings_count = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
$my_bookings_count->execute([$user_id]);
$count = $my_bookings_count->fetchColumn();

// Update Profile
if (isset($_POST['update_profile'])) {
    $email = cleanInput($_POST['email']);
    $phone = cleanInput($_POST['phone']);
    $password = $_POST['password'];

    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET email = ?, phone = ?, password = ? WHERE id = ?");
        $stmt->execute([$email, $phone, $hashed, $user_id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET email = ?, phone = ? WHERE id = ?");
        $stmt->execute([$email, $phone, $user_id]);
    }
    $success = "อัปเดตข้อมูลส่วนตัวสำเร็จ";
}

$user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$user_id]);
$u = $user->fetch();
?>
<?php require_once '../includes/header.php'; ?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="h2 fw-bold mb-1">ยินดีต้อนรับ, <span class="text-primary"><?php echo $u['username']; ?></span></h1>
            <p class="text-muted mb-0">จัดการข้อมูลส่วนตัวและตรวจสอบสถานะการจองของคุณ</p>
        </div>
        <div>
            <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm"><i class="fas fa-id-card me-2"></i>Member</span>
        </div>
    </div>
    
    <div class="row g-4">
        <!-- Profile Section -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-user-edit me-2 text-primary"></i>แก้ไขข้อมูลส่วนตัว</h5>
                </div>
                <div class="card-body p-4">
                    <?php if(isset($success)): ?>
                        <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <div><?php echo $success; ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">อีเมล</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control bg-light border-start-0 ps-0" value="<?php echo $u['email']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">เบอร์โทรศัพท์</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-phone text-muted"></i></span>
                                    <input type="text" name="phone" class="form-control bg-light border-start-0 ps-0" value="<?php echo $u['phone']; ?>" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small fw-bold">เปลี่ยนรหัสผ่าน <small class="fw-normal text-muted">(เว้นว่างไว้หากไม่ต้องการเปลี่ยน)</small></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control bg-light border-start-0 ps-0" placeholder="••••••••">
                                </div>
                            </div>
                            <div class="col-12 pt-2">
                                <button type="submit" name="update_profile" class="btn btn-primary px-4 shadow-sm">
                                    <i class="fas fa-save me-2"></i>บันทึกการเปลี่ยนแปลง
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="col-lg-4">
            <div class="row g-4">
                <div class="col-12">
                    <div class="card border-0 shadow-lg text-white" style="background: linear-gradient(135deg, var(--primary), var(--secondary));">
                        <div class="card-body p-4 text-center">
                            <div class="mb-3 opacity-50"><i class="fas fa-calendar-check fa-3x"></i></div>
                            <h4 class="mb-0 text-white-50">การจองทั้งหมด</h4>
                            <h1 class="display-3 fw-bold mb-0"><?php echo $count; ?></h1>
                            <p class="mb-0 text-white-50 mb-2">รายการ</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-12">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3"><i class="fas fa-compass me-2 text-primary"></i>เมนูลัด</h5>
                            <div class="d-grid gap-2">
                                <a href="my_bookings.php" class="btn btn-outline-primary text-start p-3">
                                    <i class="fas fa-history me-2"></i>ดูประวัติการจอง <i class="fas fa-arrow-right float-end mt-1"></i>
                                </a>
                                <a href="../index.php#rooms" class="btn btn-primary text-start p-3 shadow-sm">
                                    <i class="fas fa-plus-circle me-2"></i>จองห้องพักใหม่ <i class="fas fa-arrow-right float-end mt-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

