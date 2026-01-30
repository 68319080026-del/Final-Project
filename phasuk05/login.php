<?php require_once 'includes/db.php'; ?>
<?php require_once 'includes/functions.php'; ?>
<?php
if (isset($_POST['login'])) {
    $username = cleanInput($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];
        
        if ($user['role'] == 'admin') {
            redirect('admin/index.php');
        } else {
            redirect('member/index.php');
        }
    } else {
        $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="text-center mb-4">
                <i class="fas fa-lock fa-3x text-primary mb-3"></i>
                <h1 class="h3 mb-3 fw-bold">เข้าสู่ระบบ</h1>
                <p class="text-muted">ยินดีต้อนรับกลับ! เข้าสู่ระบบเพื่อจัดการการจองของคุณ</p>
            </div>
            
            <div class="card border-0 shadow-lg mb-4">
                <div class="card-body p-4 p-md-5">
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <div><?php echo $error; ?></div>
                        </div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">ชื่อผู้ใช้</label>
                            <input type="text" name="username" class="form-control form-control-lg bg-light" placeholder="Username" required autofocus>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">รหัสผ่าน</label>
                            <input type="password" name="password" class="form-control form-control-lg bg-light" placeholder="Password" required>
                        </div>

                        <button type="submit" name="login" class="btn btn-primary w-100 btn-lg shadow-sm mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>เข้าสู่ระบบ
                        </button>
                    </form>
                </div>
            </div>

            <div class="text-center">
                <p class="text-muted">ยังไม่มีบัญชี?</p>
                <a href="register.php" class="btn btn-outline-secondary w-100">สมัครสมาชิกใหม่</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

