<?php require_once '../includes/db.php'; ?>
<?php require_once '../includes/functions.php'; ?>
<?php
if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}
require_once '../includes/header.php';

$users = $pdo->query("SELECT * FROM users WHERE role = 'member' ORDER BY created_at DESC")->fetchAll();
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="h2 fw-bold mb-1">จัดการสมาชิก</h1>
            <p class="text-muted mb-0">รายชื่อสมาชิกทั้งหมดในระบบ</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-primary rounded-pill px-3 py-2 d-flex align-items-center shadow-sm">
                <i class="fas fa-users me-2"></i> สมาชิกทั้งหมด <?php echo count($users); ?> คน
            </span>
        </div>
    </div>
    
    <div class="card border-0 shadow-lg overflow-hidden">
        <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0">
            <h5 class="fw-bold"><i class="fas fa-list me-2 text-primary"></i>รายชื่อสมาชิก</h5>
        </div>
        <div class="table-responsive p-3">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="px-3 py-3 text-muted small fw-bold text-uppercase border-0">ID</th>
                        <th class="px-3 py-3 text-muted small fw-bold text-uppercase border-0">ชื่อผู้ใช้</th>
                        <th class="px-3 py-3 text-muted small fw-bold text-uppercase border-0">อีเมล</th>
                        <th class="px-3 py-3 text-muted small fw-bold text-uppercase border-0">เบอร์โทรศัพท์</th>
                        <th class="px-3 py-3 text-muted small fw-bold text-uppercase border-0">วันที่สมัคร</th>
                        <th class="px-3 py-3 text-muted small fw-bold text-uppercase border-0 text-end">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php if (count($users) > 0): ?>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td class="px-3 py-3 small text-muted">#<?php echo $u['id']; ?></td>
                            <td class="px-3 py-3 fw-bold text-primary">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle bg-light text-primary rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold" style="width: 35px; height: 35px;">
                                        <?php echo strtoupper(substr($u['username'], 0, 1)); ?>
                                    </div>
                                    <?php echo $u['username']; ?>
                                </div>
                            </td>
                            <td class="px-3 py-3 text-muted"><?php echo $u['email']; ?></td>
                            <td class="px-3 py-3 text-muted"><?php echo $u['phone']; ?></td>
                            <td class="px-3 py-3 text-muted small">
                                <i class="far fa-calendar-alt me-1"></i> <?php echo date('d M Y', strtotime($u['created_at'])); ?>
                            </td>
                            <td class="px-3 py-3 text-end">
                                <button class="btn btn-outline-secondary btn-sm rounded-circle" disabled title="แก้ไข (Coming Soon)">
                                    <i class="fas fa-cog"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-users-slash fa-3x mb-3 opacity-25"></i>
                                <p class="mb-0">ไม่พบข้อมูลสมาชิก</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

