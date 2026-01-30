<?php require_once 'includes/db.php'; ?>
<?php require_once 'includes/functions.php'; ?>
<?php
if (isset($_POST['register'])) {
    $username = cleanInput($_POST['username']);
    $email = cleanInput($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = cleanInput($_POST['phone']);

    if ($password !== $confirm_password) {
        $error = "รหัสผ่านไม่ตรงกัน";
    } else {
        // Check if username/email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->rowCount() > 0) {
            $error = "ชื่อผู้ใช้หรืออีเมลนี้มีอยู่ในระบบแล้ว";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, email, phone, role) VALUES (?, ?, ?, ?, 'member')");
            
            if ($stmt->execute([$username, $hashed_password, $email, $phone])) {
                $success = "สมัครสมาชิกสำเร็จ! กำลังนำทางไปหน้าเข้าสู่ระบบ...";
                echo "<script>setTimeout(() => window.location.href='login.php', 2000);</script>";
            } else {
                $error = "เกิดข้อผิดพลาด กรุณาลองใหม่";
            }
        }
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="text-center mb-4">
                <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                <h1 class="h3 mb-3 fw-bold">สมัครสมาชิก</h1>
                <p class="text-muted">สร้างบัญชีใหม่เพื่อจองห้องพักของคุณ</p>
            </div>
            
            <div class="card border-0 shadow-lg mb-4">
                <div class="card-body p-4 p-md-5">
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <div><?php echo $error; ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if(isset($success)): ?>
                        <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <div><?php echo $success; ?></div>
                        </div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">ชื่อผู้ใช้</label>
                            <input type="text" name="username" class="form-control form-control-lg bg-light" placeholder="Username" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">อีเมล</label>
                            <input type="email" name="email" class="form-control form-control-lg bg-light" placeholder="example@email.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">เบอร์โทรศัพท์</label>
                            <input type="text" name="phone" class="form-control form-control-lg bg-light" placeholder="08xxxxxxxx" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">รหัสผ่าน</label>
                            <input type="password" name="password" class="form-control form-control-lg bg-light" placeholder="Password" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">ยืนยันรหัสผ่าน</label>
                            <input type="password" name="confirm_password" class="form-control form-control-lg bg-light" placeholder="Confirm Password" required>
                        </div>

                        <button type="submit" name="register" class="btn btn-primary w-100 btn-lg shadow-sm mb-3">
                            <i class="fas fa-user-check me-2"></i>ลงทะเบียน
                        </button>
                    </form>
                </div>
            </div>

            <div class="text-center">
                <p class="text-muted">มีบัญชีอยู่แล้ว?</p>
                <a href="login.php" class="btn btn-outline-secondary w-100">เข้าสู่ระบบ</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
