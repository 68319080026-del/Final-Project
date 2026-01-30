<?php require_once '../includes/db.php'; ?>
<?php require_once '../includes/functions.php'; ?>
<?php
if (!isLoggedIn() || $_SESSION['role'] !== 'member') {
    redirect('../login.php');
}
// Note: We don't include header here immediately because we want to preserve logic execution before output if needed.
// But mostly header is for output. Logic first.

$user_id = $_SESSION['user_id'];

// Handle Upload Slip
if (isset($_POST['upload_slip'])) {
    $booking_id = $_POST['booking_id'];
    
    if (isset($_FILES['slip']) && $_FILES['slip']['error'] == 0) {
        $ext = pathinfo($_FILES['slip']['name'], PATHINFO_EXTENSION);
        $filename = "slip_" . uniqid() . "." . $ext;
        
        // Ensure folder exists
        if (!file_exists("../images/slips")) {
            mkdir("../images/slips", 0777, true);
        }

        if (move_uploaded_file($_FILES['slip']['tmp_name'], "../images/slips/" . $filename)) {
            // Check if payment record exists
            $check = $pdo->prepare("SELECT id FROM payments WHERE booking_id = ?");
            $check->execute([$booking_id]);
            
            if ($check->rowCount() > 0) {
                // Update
                $pdo->prepare("UPDATE payments SET slip_image = ?, payment_date = NOW(), status = 'pending' WHERE booking_id = ?")->execute([$filename, $booking_id]);
            } else {
                // Insert
                $pdo->prepare("INSERT INTO payments (booking_id, slip_image) VALUES (?, ?)")->execute([$booking_id, $filename]);
            }
            $success = "อัปโหลดสลิปเรียบร้อย รอการตรวจสอบจากแอดมิน";
        } else {
            $error = "อัปโหลดไม่สำเร็จ";
        }
    }
}

$bookings = $pdo->prepare("
    SELECT b.*, r.room_number, r.price, p.slip_image, p.status as payment_status
    FROM bookings b 
    JOIN rooms r ON b.room_id = r.id 
    LEFT JOIN payments p ON b.id = p.booking_id
    WHERE b.user_id = ? 
    ORDER BY b.created_at DESC
");
$bookings->execute([$user_id]);
$list = $bookings->fetchAll();
?>
<?php require_once '../includes/header.php'; ?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="h2 fw-bold mb-1">ประวัติการจอง</h1>
            <p class="text-muted mb-0">รายการจองห้องพักและการชำระเงินของคุณ</p>
        </div>
        <a href="index.php" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-2"></i>กลับหน้าข้อมูลส่วนตัว
        </a>
    </div>

    <?php if(isset($success)): ?>
        <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <div><?php echo $success; ?></div>
        </div>
    <?php endif; ?>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <div><?php echo $error; ?></div>
        </div>
    <?php endif; ?>

    <?php if (count($list) > 0): ?>
        <div class="row g-4">
            <?php foreach ($list as $b): ?>
                <div class="col-lg-12">
                    <div class="card border-0 shadow-sm overflow-hidden">
                        <div class="card-body p-0">
                            <div class="row g-0">
                                <div class="col-md-8 p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <h4 class="mb-0 fw-bold me-3">ห้อง <?php echo $b['room_number']; ?></h4>
                                        <?php
                                            $statusClass = 'bg-secondary';
                                            $statusLabel = 'รอตรวจสอบ';
                                            if ($b['status'] == 'approved') { $statusClass = 'bg-success'; $statusLabel = 'อนุมัติแล้ว'; }
                                            if ($b['status'] == 'pending') { $statusClass = 'bg-warning text-dark'; $statusLabel = 'รออนุมัติ'; }
                                            if ($b['status'] == 'cancelled') { $statusClass = 'bg-danger'; $statusLabel = 'ยกเลิก'; }
                                        ?>
                                        <span class="badge <?php echo $statusClass; ?> rounded-pill px-3">
                                            <?php echo $statusLabel; ?>
                                        </span>
                                    </div>
                                    
                                    <div class="row g-3 mb-3">
                                        <div class="col-6 col-md-4">
                                            <small class="text-muted d-block uppercase fw-bold" style="font-size: 0.75rem;">CHECK-IN</small>
                                            <div class="fw-bold fs-5"><?php echo date('d M Y', strtotime($b['check_in'])); ?></div>
                                        </div>
                                        <div class="col-6 col-md-4">
                                            <small class="text-muted d-block uppercase fw-bold" style="font-size: 0.75rem;">CHECK-OUT</small>
                                            <div class="fw-bold fs-5"><?php echo date('d M Y', strtotime($b['check_out'])); ?></div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <small class="text-muted d-block uppercase fw-bold" style="font-size: 0.75rem;">TOTAL PRICE</small>
                                            <div class="fw-bold fs-5 text-primary">฿<?php echo number_format($b['total_price'], 2); ?></div>
                                        </div>
                                    </div>
                                    
                                    <div class="text-muted small">
                                        <i class="fas fa-clock me-1"></i> จองเมื่อ: <?php echo date('d/m/Y H:i', strtotime($b['created_at'])); ?>
                                    </div>
                                </div>

                                <div class="col-md-4 bg-light p-4 border-start">
                                    <h6 class="fw-bold mb-3">สถานะการชำระเงิน</h6>
                                    
                                    <?php if ($b['slip_image']): ?>
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <?php
                                                $payStatusClass = 'bg-secondary';
                                                $payStatusLabel = 'รอตรวจสอบ';
                                                $ps = $b['payment_status'] ?? 'pending';
                                                
                                                if ($ps == 'verified') { $payStatusClass = 'bg-success'; $payStatusLabel = 'ชำระแล้ว'; }
                                                if ($ps == 'rejected') { $payStatusClass = 'bg-danger'; $payStatusLabel = 'ปฏิเสธ'; }
                                                if ($ps == 'pending') { $payStatusClass = 'bg-warning text-dark'; $payStatusLabel = 'รอตรวจสอบ'; }
                                            ?>
                                            <span class="badge <?php echo $payStatusClass; ?> rounded-pill">
                                                <?php echo $payStatusLabel; ?>
                                            </span>
                                            <a href="../images/slips/<?php echo $b['slip_image']; ?>" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill">
                                                <i class="fas fa-file-image me-1"></i>ดูสลิป
                                            </a>
                                        </div>
                                        
                                        <?php if ($ps == 'pending'): ?>
                                            <div class="alert alert-info border-0 bg-white shadow-sm p-3 mb-0 small">
                                                <i class="fas fa-spinner fa-spin me-2 text-primary"></i>กำลังรอผู้ดูแลระบบตรวจสอบความถูกต้อง
                                            </div>
                                        <?php elseif ($ps == 'rejected'): ?>
                                            <div class="alert alert-danger border-0 bg-white shadow-sm p-3 mb-2 small">
                                                <i class="fas fa-times-circle me-2"></i>สลิปไม่ถูกต้อง กรุณาอัปโหลดใหม่
                                            </div>
                                            <!-- Allow re-upload if rejected -->
                                            <form method="POST" enctype="multipart/form-data">
                                                <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                                                <div class="mb-2">
                                                    <input type="file" name="slip" required class="form-control form-control-sm">
                                                </div>
                                                <button type="submit" name="upload_slip" class="btn btn-primary btn-sm w-100">อัปโหลดใหม่</button>
                                            </form>
                                        <?php endif; ?>
                                        
                                    <?php else: ?>
                                        <div class="alert alert-warning border-0 p-3 mb-3 small shadow-sm">
                                            <i class="fas fa-exclamation-triangle me-2"></i>กรุณาโอนเงินและแนบหลักฐาน
                                        </div>
                                        
                                        <div class="text-center mb-3">
                                            <button type="button" class="btn btn-outline-primary btn-sm w-100" data-bs-toggle="modal" data-bs-target="#qrModal">
                                                <i class="fas fa-qrcode me-2"></i>สแกน QR Code รับเงิน
                                            </button>
                                        </div>
                                        <form method="POST" enctype="multipart/form-data">
                                            <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label small text-muted">แนบไฟล์สลิป</label>
                                                <input type="file" name="slip" required class="form-control form-control-sm">
                                            </div>
                                            <button type="submit" name="upload_slip" class="btn btn-primary btn-sm w-100 shadow-sm">
                                                <i class="fas fa-upload me-2"></i>ยืนยันการโอนเงิน
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-calendar-times fa-4x text-muted opacity-25"></i>
            </div>
            <h3 class="fw-bold">คุณยังไม่มีประวัติการจอง</h3>
            <p class="text-muted mb-4">เริ่มต้นการจองห้องพักในฝันของคุณได้ง่ายๆ</p>
            <a href="../index.php#rooms" class="btn btn-primary btn-lg shadow-sm px-5">
                ค้นหาและจองห้องพัก
            </a>
        </div>
    <?php endif; ?>
</div>

</div>

<!-- Payment QR Modal -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold"><i class="fas fa-qrcode me-2 text-primary"></i>สแกนเพื่อชำระเงิน</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <div class="bg-light p-3 rounded-3 d-inline-block mb-3">
                    <!-- Placeholder QR Code for PromptPay -->
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=000-000-0000" alt="Payment QR Code" class="img-fluid" style="border-radius: 8px;">
                </div>
                <h5 class="fw-bold mb-1">พร้อมเพย์ (PromptPay)</h5>
                <p class="text-muted mb-3">000-000-0000</p>
                <p class="small text-muted mb-0">
                    <i class="fas fa-info-circle me-1"></i>
                    เมื่อโอนเงินเสร็จแล้ว กรุณาแนบสลิปหลักฐานการโอน
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
