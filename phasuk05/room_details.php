<?php require_once 'includes/db.php'; ?>
<?php require_once 'includes/functions.php'; ?>
<?php
if (!isset($_GET['id'])) {
    redirect('index.php');
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->execute([$id]);
$room = $stmt->fetch();

if (!$room) {
    redirect('index.php');
}

// Handle Booking
if (isset($_POST['book_now'])) {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
    
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $user_id = $_SESSION['user_id'];
    
    // Simple price calculation
    $total_price = $room['price']; 

    $stmt = $pdo->prepare("INSERT INTO bookings (user_id, room_id, check_in, check_out, total_price, status) VALUES (?, ?, ?, ?, ?, 'pending')");
    if ($stmt->execute([$user_id, $id, $check_in, $check_out, $total_price])) {
        showAlert("จองสำเร็จ! กรุณาชำระเงินและแนบสลิปในหน้าประวัติการจอง");
        redirect('member/my_bookings.php');
    } else {
        showAlert("เกิดข้อผิดพลาด", 'error');
    }
}
?>

<?php require_once 'includes/header.php'; ?>

<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">หน้าแรก</a></li>
            <li class="breadcrumb-item"><a href="index.php#rooms" class="text-decoration-none">ห้องพัก</a></li>
            <li class="breadcrumb-item active" aria-current="page">ห้อง <?php echo $room['room_number']; ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <div class="col-lg-7">
            <div class="card border-0 overflow-hidden shadow-lg">
                <img src="images/<?php echo $room['image']; ?>" alt="Room" class="img-fluid" style="width:100%; height:500px; object-fit:cover;" onerror="this.src='https://placehold.co/800x600?text=Room+Image'">
            </div>
        </div>
        
        <div class="col-lg-5">
            <div class="ps-lg-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="display-4 fw-bold mb-0">ห้อง <?php echo $room['room_number']; ?></h1>
                    <span class="badge <?php echo $room['status'] == 'available' ? 'bg-success' : 'bg-danger'; ?> fs-6 px-3 py-2 rounded-pill">
                        <?php echo $room['status'] == 'available' ? 'ว่าง' : 'ไม่ว่าง'; ?>
                    </span>
                </div>

                <h2 class="text-primary fw-bold mb-4">฿<?php echo number_format($room['price']); ?> <span class="text-muted fs-5 fw-normal">/ เดือน</span></h2>
                
                <div class="mb-4">
                    <h5 class="fw-bold"><i class="fas fa-info-circle me-2 text-primary"></i>รายละเอียด</h5>
                    <p class="text-muted lead fs-6"><?php echo nl2br($room['details']); ?></p>
                </div>
                
                <div class="mb-5">
                    <h5 class="fw-bold"><i class="fas fa-home me-2 text-primary"></i>ประเภทห้อง</h5>
                    <p class="text-muted"><?php echo $room['type']; ?></p>
                </div>

                <div class="card bg-light border-0 p-4 rounded-4">
                    <?php if ($room['status'] == 'available'): ?>
                        <?php if (isLoggedIn()): ?>
                            <?php if ($_SESSION['role'] == 'member'): ?>
                                <h4 class="fw-bold mb-4">📅 จองห้องพักนี้</h4>
                                <form method="POST">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label text-muted small">วันที่เข้าอยู่</label>
                                            <input type="date" name="check_in" class="form-control form-control-lg" required min="<?php echo date('Y-m-d'); ?>">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label text-muted small">ถึงวันที่ (โดยประมาณ)</label>
                                            <input type="date" name="check_out" class="form-control form-control-lg" required min="<?php echo date('Y-m-d'); ?>">
                                        </div>
                                        <div class="col-12 pt-2">
                                            <button type="submit" name="book_now" class="btn btn-primary w-100 btn-lg shadow-sm">
                                                ยืนยันการจอง <i class="fas fa-arrow-right ms-2"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            <?php else: ?>
                                <div class="alert alert-danger mb-0"><i class="fas fa-exclamation-circle me-2"></i>ผู้ดูแลระบบไม่สามารถจองได้</div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="text-center py-3">
                                <p class="mb-3">กรุณาเข้าสู่ระบบเพื่อทำการจอง</p>
                                <a href="login.php" class="btn btn-primary w-100 mb-2">เข้าสู่ระบบ</a>
                                <a href="register.php" class="btn btn-outline-primary w-100">สมัครสมาชิก</a>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <button class="btn btn-secondary w-100 btn-lg" disabled>⛔ ห้องพักไม่ว่าง</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

