<?php
include('db/server.php');
session_start();

if ($_SESSION['user']['role'] !== "admin") {
    $_SESSION['errors'] = "คุณไม่มีสิทเข้าถึงหน้านี้";
    header('location: login.php');
}
if (isset($_GET['username'])) {
    $username = $_GET['username'];
}
if (isset($_GET['role'])) {
    $role = $_GET['role'];
}


$s = "";
$prepare = [];
$bind_param = [];

$sql = 'SELECT * FROM users ';
if (isset($_GET['username'])) {
    if (!empty($username)) {
        $s .= 's';
        $prepare[] = 'username LIKE ?';
        $bind_param[] = '%' . $username . '%';
    }
}

if (!empty($role)) {
    $s .= 's';
    $prepare[] = 'role LIKE ?';
    $bind_param[] = '%' . $role . '%';
}

if (count($prepare) > 0) {
    $sql .= ' WHERE ' . implode(' AND ', $prepare) . ' ORDER BY id ASC ';
} else {
    $sql .= ' ORDER BY id ASC ';
}
$stmt = $conn->prepare($sql);
if (count($bind_param) > 0) {
    $stmt->bind_param($s, ...$bind_param);
}
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);




$stmt_alert = $conn->prepare('UPDATE users SET alert_newuser = "no" WHERE alert_newuser = "alert"');
$stmt_alert->execute();




?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <?php include('_linkcss.php') ?>
</head>

<body>
    <div class="d-flex">
        <?php include("_sildbar_admin.php") ?>

        <div class="main-display w-100">
            <a id="sidebarBtn" class="sidebar-btn  me-3"> 〈 </a>
            <nav class="usernavbar">
                <div class="webname">

                    <h1>Green Digital</h1>
                    <!-- <p>ยอดการเข้าชม <?= $new_views ?></p> -->
                </div>
                <ul>
                    <?php if (isset($_SESSION['user'])) : ?>
                        <div class="username me-3"><?= $_SESSION['user']['fullname'] ?></div>
                        <a href="db/logout.php" onclick="return window.confirm('คุณแน่ใจหรอที่จะออกจากระบบ')" class="text-light btn btn-danger">ออกจากระบบ</a>
                    <?php else: ?>
                        <a class="btn-login" href="login.php">เข้าสู่ระบบ</a>
                        <a class="btn-register" href="register.php">สมัครสมาชิก</a>
                    <?php endif ?>
                </ul>
            </nav>

            <div class="container">
                <h1>จัดการผู้ใช้</h1>

                <div class="card_search">
                    <form class="row" action="admin_manage_users.php" method="get">
                        <div class="col ms-3">
                            <label class="form-label" for="">ค้นหาชื่อผู้ใช้</label>
                            <input class="form-control" type="text" name="username" value="<?php if (isset($username)) {
                                                                                                echo $username;
                                                                                            } ?>" placeholder="ชื่อผู้ใช้">
                        </div>
                        <div class="col-sm ms-3">
                            <label class="form-label" for="">บทบาท</label>
                            <select class="form-control" name="role" type="text">
                                <option value="" selected disabled>---เลือกบทบาท---</option>
                                <option value="user">user</option>
                                <option value="admin">admin</option>
                            </select>
                        </div>
                        <div class="col-sm search_btn">
                            <button class="btn btn-primary" type="submit" name="search">ค้นหา</button>
                            <a class="btn btn-danger ms-3" href="admin_manage_users.php">ล้าง</a>
                        </div>
                    </form>
                </div>

                <a class="btn btn-success mt-3" href="?adduser">เพิ่มผู้ใช้</a>
                <?php include('_alert.php') ?>
                <div class="class_table mt-3">
                    <table class="table text-center align-items-center">
                        <tr>
                            <th>ID</th>
                            <th>ชื่อผู้ใช้</th>
                            <th>ชื่อ-นามสกุล</th>
                            <th>Email</th>
                            <th>จัดการสิทธ์</th>
                            <th>ลบ/แก้ไข</th>
                        </tr>
                        <?php foreach ($users as $rows): ?>
                            <tr>
                                <td><?= $rows['id'] ?></td>
                                <td><?= $rows['username'] ?></td>
                                <td><?= $rows['fullname'] ?></td>
                                <td><?= $rows['email'] ?></td>
                                <td>
                                    <?php if ($rows['role'] !== 'admin') : ?>
                                        <?php if ($rows['status'] === 'allow') : ?>
                                            <a class="btn btn-success" href="db/notallowed.php?not_all=<?= $rows['id'] ?>">เปิด</a>
                                        <?php else : ?>
                                            <a class="btn btn-danger" href="db/notallowed.php?allow=<?= $rows['id'] ?>">ปิด</a>
                                        <?php endif ?>
                                    <?php else : ?>
                                        ไม่สามารแก้ไขสิทธ์ได้
                                    <?php endif ?>
                                </td>
                                <td>
                                    <?php if ($rows['role'] !== 'admin') : ?>
                                        <a onclick="return window.confirm('คุณแน่ใจหรอว่าจะลบผู้ใช้นี้')" class="btn btn-danger" href="db/delete_user.php?delete=<?= $rows['id'] ?>">ลบ</a>
                                    <?php else : ?>
                                        <a class="btn btn-primary" href="">ลบ</a>
                                    <?php endif ?>
                                    <a class="btn btn-warning" href="?edit=<?= $rows['id'] ?>">แก้ไข</a>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </table>
                </div>


                <?php if (isset($_GET['edit'])) : ?>
                    <?php
                    $stmt_edit = $conn->prepare('SELECT * FROM users WHERE id = ?');
                    $stmt_edit->bind_param('i', $_GET['edit']);
                    $stmt_edit->execute();
                    $result_edit = $stmt_edit->get_result();
                    $rows_edit = $result_edit->fetch_assoc();
                    ?>
                    <div class="edit_user_db">
                        <form action="db/update_user.php" method="post" enctype="multipart/form-data">
                            <div class="text-center d-flex justify-content-between">
                                <h3>แก้ไขผู้ใช้</h3>
                                <a class="text-black" href="admin_manage_users.php">
                                    <h3>x</h3>
                                </a>
                            </div>
                            <div class="mt-3">
                                <input hidden type="text" name="id" value="<?= $rows_edit['id'] ?>">
                                <!-- <label class="form-label text-danger" for="">ชื่อผู้ใช้*</label> -->
                                <input class="form-control" type="text" name="username" value="<?= $rows_edit['username'] ?>" placeholder="ชื่อผู้ใช้" required>
                            </div>
                            <div class="mt-3">
                                <!-- <label class="form-label text-danger" for="">ชื่อ-นามสกุล*</label> -->
                                <input class="form-control" type="text" name="fullname" value="<?= $rows_edit['fullname'] ?>" placeholder="ชื่อ-นามสกุล" required>
                            </div>
                            <div class="mt-3">
                                <!-- <label class="form-label text-danger" for="">อีเมล*</label> -->
                                <input class="form-control" type="text" name="email" value="<?= $rows_edit['email'] ?>" placeholder="อีเมล" required>
                            </div>
                            <div class="mt-3">
                                <label class="form-label text-danger" for="">บทบาท*</label>
                                <select class="form-control" name="role" id="">
                                    <option value="user" <?= $rows_edit['role'] === 'user' ? 'selected' : '' ?>>user</option>
                                    <option value="admin" <?= $rows_edit['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                                </select>
                            </div>
                            <div class="mt-3">
                                <label class="form-label text-danger" for="">รูปโปรไฟล์*</label>
                                <input class="form-control" type="file" name="profile" accept="image/*">
                            </div>
                            <hr>
                            <div class="text-danger">กรอกรหัสผ่านใหม่ถ้าต้องการเปลี่ยน</div>
                            <div class="mt-3">
                                <!-- <label class="form-label text-danger" for="">รหัสผ่าน*</label> -->
                                <input class="form-control" type="password" name="password" placeholder="รหัสผ่าน">
                                <p class="text-danger">รหัสผ่านผ่านต้องมี อย่างน้อย 6-20 ตัวอักษร</p>
                            </div>
                            <div class="mt-3">
                                <!-- <label class="form-label text-danger" for="">รหัสผ่าน*</label> -->
                                <input class="form-control" type="password" name="password_confirm" placeholder="ยืนยันรหัสผ่าน">
                                <p class="text-danger">รหัสผ่านผ่านต้องมี อย่างน้อย 6-20 ตัวอักษร</p>
                            </div>

                            <div class="mt-3">
                                <button class="btn btn-primary w-100" type="submit" name="edit_user">บันทึก</button>
                            </div>
                        </form>
                    </div>
                <?php endif ?>

                <?php if (isset($_GET['adduser'])) : ?>
                    <div class="edit_user_db">
                        <form action="db/register_db.php" method="post">
                            <div class="text-center d-flex justify-content-between">
                                <h3>เพิ่มผู้ใช้</h3>
                                <a class="text-black" href="admin_manage_users.php">
                                    <h3>x</h3>
                                </a>
                            </div>
                            <div class="mt-3">
                                <input class="form-control" type="text" name="username" placeholder="ชื่อผู้ใช้" required>
                            </div>
                            <div class="mt-3">
                                <input class="form-control" type="text" name="fullname" placeholder="ชื่อ-นามสกุล" required>
                            </div>
                            <div class="mt-3">
                                <input class="form-control" type="text" name="email" placeholder="อีเมล" required>
                            </div>
                            <div class="mt-3">
                                <label class="form-label text-danger" for="">บทบาท*</label>
                                <select class="form-control" name="role" id="">
                                    <option value="" selected disabled>เลือกบทบาท</option>
                                    <option value="user">user</option>
                                    <option value="admin">admin</option>
                                </select>
                            </div>
                            <div class="mt-3">
                                <label class="form-label text-danger" for="">รูปโปรไฟล์*</label>
                                <input class="form-control" type="file" name="profile" required>
                            </div>
                            <div class="mt-3">

                                <input class="form-control" type="password" name="password" placeholder="รหัสผ่าน" required>
                                <p>รหัสผ่านผ่านต้องมี อย่างน้อย 6-20 ตัวอักษร</p>
                            </div>
                            <div class="mt-3">

                                <input class="form-control" type="password" name="password_confirm" placeholder="ยืนยันรหัสผ่าน" required>
                                <p>รหัสผ่านผ่านต้องมี อย่างน้อย 6-20 ตัวอักษร</p>
                            </div>
                            <div class="mt-3">
                                <button class="btn btn-primary w-100" type="submit" name="reg_user">บันทึก</button>
                            </div>
                        </form>
                    </div>
                <?php endif ?>

                <a href="print_users_report.php?<?= http_build_query($_GET) ?>" target="_blank" class="print-btn btn btn-danger">
                    🖨️ Export PDF
                </a>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>

</html>