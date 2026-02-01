<?php
session_start();
include('db/server.php');

if (!isset($_SESSION['user']['username'])){
    $_SESSION['errors'] = 'เข้าสู่ระบบก่อน';
    header('location: login.php');
}

$stmt = $conn->prepare('SELECT * FROM users WHERE id =?');
$stmt->bind_param('i', $_SESSION['user']['id']);
$stmt->execute();
$result = $stmt->get_result();
$edit_user = $result->fetch_assoc();


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Content</title>
    <?php include('_linkcss.php'); ?>
</head>

<body>
    <div class="d-flex ">
        <?php include("_sildbar_user.php") ?>
        <div class="main-display w-100">
            <a id="sidebarBtn" class="sidebar-btn  me-3"> 〈 </a>
            <?php include("_header_user.php") ?>

            <div class="container">
                <div class="card p-4 shadow edit_user_card">
                    <form action="db/update_user.php" method="post" enctype="multipart/form-data">
                        <div class="text-center">
                            <h3>แก้ไขผู้ใช้</h3>

                        </div>
                        <div class="text-center mt-3">
                            <img class="profile" src="<?= $edit_user['profile'] ?>" width="150px" alt="">
                        </div>
                        <div class="mt-3">
                            <input hidden type="text" name="id" value="<?= $edit_user['id'] ?>">
                            <label class="form-label text-danger" for="">ชื่อผู้ใช้*</label>
                            <input class="form-control" type="text" name="username" value="<?= $edit_user['username'] ?>" placeholder="ชื่อผู้ใช้" required>
                        </div>
                        <div class="mt-3">
                            <label class="form-label text-danger" for="">ชื่อ-นามสกุล*</label>
                            <input class="form-control" type="text" name="fullname" value="<?= $edit_user['fullname'] ?>" placeholder="ชื่อ-นามสกุล" required>
                        </div>
                        <div class="mt-3">
                            <label class="form-label text-danger" for="">อีเมล*</label>
                            <input class="form-control" type="text" name="email" value="<?= $edit_user['email'] ?>" placeholder="อีเมล" required>
                        </div>
                        <div class="mt-3">
                            <label hidden class="form-label text-danger" for="">บทบาท*</label>
                            <select class="form-control" name="role" id="" hidden>
                                <option value="user" <?= $rows_edit['role'] === 'user' ? 'selected' : '' ?>>user</option>
                                <option value="admin" <?= $rows_edit['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                            </select>
                        </div>
                        <div class="mt-3">
                            <label class="form-label mt-3 text-danger" for="">เลขบัตรประชาชน</label>
                            <input class="form-control" name="id_card" value="<?= $edit_user['id_card'] ?>" type="text" maxlength="13" oninput="this.value = this.value.replace(/[^0-9]/g, '');" placeholder="เลขบัตรประชาชน" require>
                        </div>
                        <div class="mt-3">
                            <label class="form-label text-danger" for="">รูปโปรไฟล์*</label>
                            <input class="form-control" type="file" name="profile" accept="image/*">
                        </div>
                        <hr>
                        <div class="text-danger">กรอกรหัสผ่านใหม่ถ้าต้องการเปลี่ยน</div>
                        <div class="mt-3">
                            <label class="form-label text-danger" for="">รหัสผ่าน*</label>
                            <input class="form-control" type="password" name="password" placeholder="รหัสผ่าน">
                            <p class="text-danger">รหัสผ่านผ่านต้องมี อย่างน้อย 6-20 ตัวอักษร</p>
                        </div>
                        <div class="mt-3">
                            <label class="form-label text-danger" for="">รหัสผ่าน*</label>
                            <input class="form-control" type="password" name="password_confirm" placeholder="ยืนยันรหัสผ่าน">
                            <p class="text-danger">รหัสผ่านผ่านต้องมี อย่างน้อย 6-20 ตัวอักษร</p>
                        </div>

                        <div class="mt-3">
                            <button class="btn btn-primary w-100" type="submit" name="edit_user">บันทึก</button>
                        </div>
                    </form>
                </div>
            </div>

            <footer class="card  text-center p-3">
                &copy; วิทยาลัยการอาชีพเวียงสระ
            </footer>
        </div>

    </div>
    <script src="script.js"></script>
</body>

</html>