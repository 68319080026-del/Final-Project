<?php require_once '../includes/db.php'; ?>
<?php require_once '../includes/functions.php'; ?>
<?php
if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}
require_once '../includes/header.php';

if (!isset($_GET['id'])) {
    redirect('manage_rooms.php');
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->execute([$id]);
$room = $stmt->fetch();

if (!$room) {
    redirect('manage_rooms.php');
}

// Handle Update
if (isset($_POST['update_room'])) {
    $room_number = cleanInput($_POST['room_number']);
    $type = cleanInput($_POST['type']);
    $price = cleanInput($_POST['price']);
    $details = cleanInput($_POST['details']);
    $status = cleanInput($_POST['status']);
    
    // Image Upload
    $image = $room['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = uniqid() . "." . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "../images/" . $image);
    }

    $sql = "UPDATE rooms SET room_number = ?, type = ?, price = ?, details = ?, status = ?, image = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$room_number, $type, $price, $details, $status, $image, $id])) {
        $success = "แก้ไขข้อมูลห้องพักเรียบร้อย";
        // Refresh data
        $stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
        $stmt->execute([$id]);
        $room = $stmt->fetch();
    } else {
        $error = "เกิดข้อผิดพลาดในการแก้ไขข้อมูล";
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-4">
                <a href="manage_rooms.php" class="btn btn-outline-secondary rounded-circle me-3">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="h3 fw-bold mb-0">แก้ไขข้อมูลห้องพัก <?php echo $room['room_number']; ?></h1>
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
            
            <div class="card border-0 shadow-lg">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label text-muted small fw-bold">เลขห้อง</label>
                                <input type="text" name="room_number" class="form-control form-control-lg bg-light" value="<?php echo $room['room_number']; ?>" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">ประเภท</label>
                                <select name="type" class="form-select form-select-lg bg-light" required>
                                    <option value="Standard" <?php echo $room['type'] == 'Standard' ? 'selected' : ''; ?>>Standard</option>
                                    <option value="Deluxe" <?php echo $room['type'] == 'Deluxe' ? 'selected' : ''; ?>>Deluxe</option>
                                    <option value="Suite" <?php echo $room['type'] == 'Suite' ? 'selected' : ''; ?>>Suite</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">สถานะ</label>
                                <select name="status" class="form-select form-select-lg bg-light" required>
                                    <option value="available" <?php echo $room['status'] == 'available' ? 'selected' : ''; ?>>ว่าง (Available)</option>
                                    <option value="occupied" <?php echo $room['status'] == 'occupied' ? 'selected' : ''; ?>>ไม่ว่าง (Occupied)</option>
                                    <option value="maintenance" <?php echo $room['status'] == 'maintenance' ? 'selected' : ''; ?>>ปรับปรุง (Maintenance)</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label text-muted small fw-bold">ราคา (บาท/เดือน)</label>
                                <input type="number" name="price" class="form-control form-control-lg bg-light" value="<?php echo $room['price']; ?>" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label text-muted small fw-bold">รูปภาพ</label>
                                <input type="file" name="image" class="form-control text-muted bg-light">
                                <?php if ($room['image']): ?>
                                    <div class="mt-3 p-2 border rounded bg-light d-inline-block">
                                        <img src="../images/<?php echo $room['image']; ?>" alt="Current Room Image" class="rounded" style="width: 150px; height: 100px; object-fit: cover;">
                                        <div class="small text-muted mt-1 text-center"><i class="fas fa-image me-1"></i>รูปปัจจุบัน</div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label text-muted small fw-bold">รายละเอียดเพิ่มเติม</label>
                                <textarea name="details" class="form-control bg-light" rows="5"><?php echo $room['details']; ?></textarea>
                            </div>

                            <div class="col-12 pt-3">
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="manage_rooms.php" class="btn btn-light btn-lg px-4">ยกเลิก</a>
                                    <button type="submit" name="update_room" class="btn btn-primary btn-lg px-5 shadow-sm">
                                        <i class="fas fa-save me-2"></i>บันทึกการแก้ไข
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

