<?php
include('db/server.php');
session_start();

if ($_SESSION['user']['role'] !== "admin") {
    $_SESSION['errors'] = "คุณไม่มีสิทเข้าถึงหน้านี้";
    header('location: login.php');
}

// ลบของรางวัล
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // (Optional: ถ้าต้องการลบไฟล์รูปภาพออกจาก server ด้วย ให้เพิ่มโค้ดตรงนี้ โดยดึง path รูปเก่ามาก่อนแล้วใช้ unlink())
    $stmt = $conn->prepare("DELETE FROM rewards WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $_SESSION['success'] = "ลบของรางวัลเรียบร้อย";
    header('location: admin_manage_rewards.php');
}

// ดึงข้อมูลของรางวัล
$stmt = $conn->prepare("SELECT * FROM rewards ORDER BY point_cost ASC");
$stmt->execute();
$rewards = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการของรางวัล - Admin</title>
    <?php include('_linkcss.php') ?>
</head>
<body>
    <div class="d-flex">
        <?php include("_sildbar_admin.php") ?>
        <div class="main-display w-100">
            <a id="sidebarBtn" class="sidebar-btn me-3"> 〈 </a>
            <?php include("_header_admin.php") ?>

            <div class="container">
                <h1>จัดการสต็อกของรางวัล 🎁</h1>
                <a class="btn btn-success mt-3" href="?add_reward">เพิ่มของรางวัลใหม่</a>
                <?php include('_alert.php') ?>

                <div class="class_table mt-3">
                    <table class="table text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>รูปภาพ</th>
                                <th>ชื่อของรางวัล</th>
                                <th>รายละเอียด</th>
                                <th>ใช้คะแนน</th>
                                <th>คงเหลือ (ชิ้น)</th>
                                <th>จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rewards as $row): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($row['image'])): ?>
                                        <img src="<?= $row['image'] ?>" width="60" height="60" style="border-radius: 5px; object-fit: cover;">
                                    <?php else: ?>
                                        <span class="text-muted">ไม่มีรูป</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $row['name'] ?></td>
                                <td><?= $row['description'] ?></td>
                                <td class="text-primary fw-bold"><?= number_format($row['point_cost']) ?></td>
                                <td><?= number_format($row['stock']) ?></td>
                                <td>
                                    <a class="btn btn-warning btn-sm" href="?edit=<?= $row['id'] ?>">แก้ไข</a>
                                    <a class="btn btn-danger btn-sm" onclick="return confirm('ยืนยันการลบ?')" href="?delete=<?= $row['id'] ?>">ลบ</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (isset($_GET['add_reward']) || isset($_GET['edit'])) : 
                    $is_edit = isset($_GET['edit']);
                    $data = [];
                    if($is_edit){
                        $stmt_edit = $conn->prepare("SELECT * FROM rewards WHERE id = ?");
                        $stmt_edit->bind_param("i", $_GET['edit']);
                        $stmt_edit->execute();
                        $data = $stmt_edit->get_result()->fetch_assoc();
                    }
                ?>
                <div class="edit_user_db my-4 p-4 border rounded shadow-sm bg-white">
                    <form action="db/admin_reward_db.php" method="post" enctype="multipart/form-data">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="mb-0"><?= $is_edit ? 'แก้ไขของรางวัล' : 'เพิ่มของรางวัลใหม่' ?></h3>
                            <a href="admin_manage_rewards.php" class="btn btn-close"></a>
                        </div>
                        
                        <?php if($is_edit): ?>
                            <input type="hidden" name="id" value="<?= $data['id'] ?>">
                            <input type="hidden" name="old_image" value="<?= $data['image'] ?>">
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label">ชื่อของรางวัล <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" value="<?= $data['name'] ?? '' ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">รายละเอียด <span class="text-danger">*</span></label>
                                    <textarea name="description" class="form-control" rows="3" required><?= $data['description'] ?? '' ?></textarea>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <?php if ($is_edit && !empty($data['image'])): ?>
                                    <div class="mb-2 text-center">
                                        <label class="form-label d-block">รูปภาพปัจจุบัน</label>
                                        <img src="<?= $data['image'] ?>" alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                                    </div>
                                <?php endif; ?>

                                <div class="mb-3">
                                    <label class="form-label">รูปภาพ (อัปโหลดไฟล์) <?= $is_edit ? '' : '<span class="text-danger">*</span>' ?></label>
                                    <input type="file" name="image" class="form-control" accept="image/png, image/jpeg, image/jpg" <?= $is_edit ? '' : 'required' ?>>
                                    <small class="text-muted">รองรับไฟล์ PNG, JPG, JPEG (หากแก้ไข ไม่ต้องเลือกไฟล์ถ้าจะใช้รูปเดิม)</small>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label">ใช้คะแนนแลก <span class="text-danger">*</span></label>
                                <input type="number" name="point_cost" class="form-control" min="1" value="<?= $data['point_cost'] ?? '' ?>" required>
                            </div>
                            <div class="col">
                                <label class="form-label">จำนวนสต็อก <span class="text-danger">*</span></label>
                                <input type="number" name="stock" class="form-control" min="0" value="<?= $data['stock'] ?? '' ?>" required>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" name="<?= $is_edit ? 'edit_reward' : 'add_reward' ?>" class="btn btn-primary w-100 py-2">
                                <?= $is_edit ? 'บันทึกการแก้ไข' : 'บันทึกข้อมูล' ?>
                            </button>
                        </div>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>