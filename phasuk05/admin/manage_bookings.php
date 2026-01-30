<?php require_once '../includes/db.php'; ?>
<?php require_once '../includes/functions.php'; ?>
<?php
if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}
require_once '../includes/header.php';

// Handle Actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    
    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'approved' WHERE id = ?");
        $stmt->execute([$id]);
        
        // Update Room Status
        $booking = $pdo->prepare("SELECT room_id FROM bookings WHERE id = ?");
        $booking->execute([$id]);
        $room_id = $booking->fetchColumn();
        
        $pdo->prepare("UPDATE rooms SET status = 'occupied' WHERE id = ?")->execute([$room_id]);
        
        $success = "อนุมัติการจองเรียบร้อย";
    } elseif ($action === 'reject') {
        // Get room_id before updating
        $stmt = $pdo->prepare("SELECT room_id FROM bookings WHERE id = ?");
        $stmt->execute([$id]);
        $room_id = $stmt->fetchColumn();

        $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?")->execute([$id]);
        
        // Always free up the room when cancelling
        if ($room_id) {
            $pdo->prepare("UPDATE rooms SET status = 'available' WHERE id = ?")->execute([$room_id]);
        }
        
        $success = "ยกเลิกการจองเรียบร้อย ห้องพักว่างแล้ว";
    } elseif ($action === 'verify_payment') {
        // Find payment id for this booking
        $stmt = $pdo->prepare("SELECT id FROM payments WHERE booking_id = ?");
        $stmt->execute([$id]);
        $payment_id = $stmt->fetchColumn();
        
        if ($payment_id) {
            $pdo->prepare("UPDATE payments SET status = 'verified' WHERE id = ?")->execute([$payment_id]);
            $success = "ยืนยันการชำระเงินเรียบร้อย";
        } else {
            $success = "ไม่พบข้อมูลการชำระเงิน"; // Or error handling
        }
    }
    // We redirect to clear GET params, but passing success via session would be better.
    // For simplicity, we'll just reload. Ideally we use session flash messages.
    // Or just show alert here if we don't redirect. But previous code redirected.
    // Let's use JS redirect with alert.
    echo "<script>window.location.href='manage_bookings.php?msg=".urlencode($success)."';</script>";
    exit;
}

$bookings = $pdo->query("
    SELECT b.*, u.username, r.room_number, p.slip_image, p.status as payment_status 
    FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    JOIN rooms r ON b.room_id = r.id 
    LEFT JOIN payments p ON b.id = p.booking_id
    ORDER BY b.created_at DESC
")->fetchAll();
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="h2 fw-bold mb-1">จัดการการจอง</h1>
            <p class="text-muted mb-0">ตรวจสอบและอนุมัติการจองห้องพัก</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary btn-sm rounded-pill px-3 active">ทั้งหมด</button>
            <button class="btn btn-outline-secondary btn-sm rounded-pill px-3">รอตรวจสอบ</button>
        </div>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <div><?php echo htmlspecialchars($_GET['msg']); ?></div>
        </div>
    <?php endif; ?>
    
    <div class="card border-0 shadow-lg overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-muted small fw-bold text-uppercase border-0">ID</th>
                        <th class="px-4 py-3 text-muted small fw-bold text-uppercase border-0">ผู้จอง</th>
                        <th class="px-4 py-3 text-muted small fw-bold text-uppercase border-0">ห้อง</th>
                        <th class="px-4 py-3 text-muted small fw-bold text-uppercase border-0">วันที่เข้าพัก</th>
                        <th class="px-4 py-3 text-muted small fw-bold text-uppercase border-0">สถานะจอง</th>
                        <th class="px-4 py-3 text-muted small fw-bold text-uppercase border-0">การชำระเงิน</th>
                        <th class="px-4 py-3 text-muted small fw-bold text-uppercase border-0 text-end">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php if (count($bookings) > 0): ?>
                        <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td class="px-4 py-3 small text-muted">#<?php echo $b['id']; ?></td>
                            <td class="px-4 py-3 fw-bold text-primary">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle bg-primary text-white rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                        <?php echo strtoupper(substr($b['username'], 0, 1)); ?>
                                    </div>
                                    <?php echo $b['username']; ?>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="badge bg-light text-dark border"><i class="fas fa-bed me-1"></i> <?php echo $b['room_number']; ?></span>
                            </td>
                            <td class="px-4 py-3 small">
                                <div class="text-muted"><i class="fas fa-calendar-alt me-1"></i> In: <?php echo date('d M', strtotime($b['check_in'])); ?></div>
                                <div class="text-muted"><i class="fas fa-sign-out-alt me-1"></i> Out: <?php echo date('d M', strtotime($b['check_out'])); ?></div>
                            </td>
                            <td class="px-4 py-3">
                                <?php
                                    $statusClass = 'bg-secondary';
                                    $statusIcon = 'fa-clock';
                                    if ($b['status'] == 'approved') { $statusClass = 'bg-success'; $statusIcon = 'fa-check-circle'; }
                                    if ($b['status'] == 'pending') { $statusClass = 'bg-warning text-dark'; $statusIcon = 'fa-hourglass-half'; }
                                    if ($b['status'] == 'cancelled') { $statusClass = 'bg-danger'; $statusIcon = 'fa-times-circle'; }
                                ?>
                                <span class="badge <?php echo $statusClass; ?> rounded-pill px-3 py-2">
                                    <i class="fas <?php echo $statusIcon; ?> me-1"></i> <?php echo ucfirst($b['status']); ?>
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <?php if ($b['slip_image']): ?>
                                    <div class="d-flex align-items-center">
                                        <a href="../images/slips/<?php echo $b['slip_image']; ?>" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill me-2">
                                            <i class="fas fa-receipt me-1"></i>สลิป
                                        </a>
                                        <?php if (($b['payment_status'] ?? 'pending') == 'verified'): ?>
                                            <i class="fas fa-check-circle text-success" title="Verified"></i>
                                        <?php else: ?>
                                            <a href="?action=verify_payment&id=<?php echo $b['id']; ?>" class="btn btn-outline-success btn-sm rounded-pill" onclick="return confirm('ยืนยันว่าสลิปถูกต้อง?');">
                                                <i class="fas fa-check me-1"></i>ยืนยัน
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted small">ยังไม่แนบ</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-end">
                                <?php if ($b['status'] === 'pending'): ?>
                                    <div class="btn-group shadow-sm">
                                        <a href="?action=approve&id=<?php echo $b['id']; ?>" class="btn btn-success btn-sm" onclick="return confirm('ยืนยันอนุมัติการจอง?');"><i class="fas fa-check"></i></a>
                                        <a href="?action=reject&id=<?php echo $b['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('ยืนยันยกเลิกการจอง?');"><i class="fas fa-times"></i></a>
                                    </div>
                                <?php elseif ($b['status'] === 'approved'): ?>
                                    <a href="?action=reject&id=<?php echo $b['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('ยืนยันยกเลิกการจอง? ห้องพักจะกลับมาว่าง');"><i class="fas fa-times me-1"></i>ยกเลิก</a>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i>
                                <p>ไม่พบรายการจอง</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

