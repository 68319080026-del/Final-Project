<?php require_once '../includes/db.php'; ?>
<?php require_once '../includes/functions.php'; ?>
<?php
if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}
require_once '../includes/header.php';

// Handle Add Room
if (isset($_POST['add_room'])) {
    $room_number = cleanInput($_POST['room_number']);
    $type = cleanInput($_POST['type']);
    $price = cleanInput($_POST['price']);
    $details = cleanInput($_POST['details']);
    
    // Image Upload
    $image = "default.jpg";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        if (!file_exists("../images")) {
            mkdir("../images", 0777, true);
        }
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = uniqid() . "." . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "../images/" . $image);
    }

    $stmt = $pdo->prepare("INSERT INTO rooms (room_number, type, price, details, image) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$room_number, $type, $price, $details, $image])) {
        $success = "เพิ่มห้องพักสำเร็จ";
    } else {
        $error = "เกิดข้อผิดพลาดในการเพิ่มห้องพัก";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM rooms WHERE id = ?")->execute([$id]);
    echo "<script>window.location.href='manage_rooms.php';</script>";
    exit;
}

$rooms = $pdo->query("SELECT * FROM rooms ORDER BY room_number ASC")->fetchAll();
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="h2 fw-bold mb-1">จัดการห้องพัก</h1>
            <p class="text-muted mb-0">เพิ่ม ลบ หรือแก้ไขข้อมูลห้องพักในระบบ</p>
        </div>
        <button onclick="toggleAddForm()" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus-circle me-2"></i>เพิ่มห้องพักใหม่
        </button>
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

    <!-- Add Room Form (Hidden by default) -->
    <div id="addRoomForm" class="card border-0 shadow-lg mb-5" style="display:none;">
        <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0">
            <h5 class="fw-bold"><i class="fas fa-plus me-2 text-primary"></i>เพิ่มห้องพักใหม่</h5>
        </div>
        <div class="card-body p-4">
            <form method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">เลขห้อง</label>
                        <input type="text" name="room_number" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">ประเภท</label>
                        <select name="type" class="form-select" required>
                            <option value="Standard">Standard</option>
                            <option value="Deluxe">Deluxe</option>
                            <option value="Suite">Suite</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">ราคา (บาท/เดือน)</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">รูปภาพ</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted small fw-bold">รายละเอียด</label>
                        <textarea name="details" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="col-12 pt-2 text-end">
                        <button type="button" onclick="toggleAddForm()" class="btn btn-light me-2">ยกเลิก</button>
                        <button type="submit" name="add_room" class="btn btn-primary px-4">บันทึกข้อมูล</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Room Grid -->
    <div class="row g-4">
        <?php foreach ($rooms as $room): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <div class="position-relative">
                        <img src="../images/<?php echo $room['image']; ?>" alt="Room" class="img-fluid w-100" style="height: 200px; object-fit: cover;" onerror="this.src='https://placehold.co/600x400?text=Room+Image'">
                        <div class="position-absolute top-0 end-0 m-3">
                            <?php if ($room['status'] == 'available'): ?>
                                <span class="badge bg-success shadow-sm">ว่าง (Online)</span>
                            <?php else: ?>
                                <span class="badge bg-danger shadow-sm">ไม่ว่าง (Offline)</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold mb-0">ห้อง <?php echo $room['room_number']; ?></h5>
                            <small class="text-muted"><?php echo $room['type']; ?></small>
                        </div>
                        <p class="text-primary fw-bold mb-3">฿<?php echo number_format($room['price']); ?> <span class="text-muted fw-normal small">/เดือน</span></p>
                        <p class="text-muted small mb-4" style="height: 4.5em; overflow: hidden;"><?php echo $room['details']; ?></p>
                        
                        <div class="d-flex gap-2">
                            <a href="edit_room.php?id=<?php echo $room['id']; ?>" class="btn btn-outline-primary btn-sm flex-grow-1">
                                <i class="fas fa-edit me-1"></i>แก้ไข
                            </a>
                            <a href="?delete=<?php echo $room['id']; ?>" class="btn btn-outline-danger btn-sm flex-grow-1" onclick="return confirm('ยืนยันที่จะลบห้องพักนี้? ข้อมูลการจองที่เกี่ยวข้องอาจได้รับผลกระทบ');">
                                <i class="fas fa-trash-alt me-1"></i>ลบ
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function toggleAddForm() {
    var x = document.getElementById("addRoomForm");
    if (x.style.display === "none") {
        x.style.display = "block";
        // smooth scroll to form
        x.scrollIntoView({behavior: "smooth"});
    } else {
        x.style.display = "none";
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>

