<?php
include('db/server.php');
session_start();

if ($_SESSION['user']['role'] !== "admin") {
    $_SESSION['errors'] = "คุณไม่มีสิทเข้าถึงหน้านี้";
    header('location: login.php');
}
if (isset($_GET['username'])){
    $username = $_GET['username'];
}
if (isset($_GET['role'])){
    $role = $_GET['role'];
}


$s = "";
$prepare = [];
$bind_param = [];

$sql = 'SELECT * FROM users ';

if (!empty($username)) {
    $s .= 's';
    $prepare[] = 'username LIKE ?';
    $bind_param[] = '%' . $username . '%';
}
if (!empty($role)) {
    $s .= 's';
    $prepare[] = 'role LIKE ?';
    $bind_param[] = '%' . $role . '%';
}

if (count($prepare) > 0) {
    $sql .= ' WHERE ' . implode(' AND ', $prepare);
}
$stmt = $conn->prepare($sql);
if (count($bind_param) > 0) {
    $stmt->bind_param($s, ...$bind_param);
}
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);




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
                <h1>จัดการข้อมูลลดขยะ</h1>

                <div class="card_search">
                    <form class="row" action="admin_manage_users.php" method="get">
                        <div class="col ms-3">
                            <label class="form-label" for="">ค้นหาชื่อผู้ใช้ </label>
                            <input class="form-control" type="text" name="username" value="<?= $username ?>" placeholder="ชื่อผู้ใช้">
                        </div>
                        <div class="col-sm ms-3">
                            <label class="form-label" for="">เลือกรายการ</label>
                            <select class="form-control" name="role" type="text">
                                <option value="" selected disabled>---เลือกรายการ---</option>
                                <option value="พลาสติก">พลาสติก</option>
                                <option value="กระดาษ">กระดาษ</option>
                                <option value="แก้ว">แก้ว</option>
                            </select>
                        </div>
                        <div class="col-sm search_btn">
                            <button class="btn btn-primary" type="submit" name="search">ค้นหา</button>
                            <a class="btn btn-danger ms-3" href="admin_manage_users.php">ล้าง</a>
                        </div>
                    </form>
                </div>

                <?php include('_alert.php') ?>
                <div class="class_table mt-3">
                    <table class="table text-center align-items-center">
                        <tr>
                            <th>ID</th>
                            <th>ชื่อผู้ใช้</th>
                            <th>รายการ</th>
                            <th>กิโลกรัม</th>
                            <th>ราคา</th>
                            
                            <th>จัดการข้อมูลลดขยะ</th>
                        </tr>
                        <?php foreach ($users as $rows): ?>
                            <tr>
                                <td><?= $rows['id'] ?></td>
                                <td><?= $rows['username'] ?></td>
                                <td><?= $rows['fullname'] ?></td>
                                <td><?= $rows['email'] ?></td>
                                <td></td>
                                <td>
                                    <a class="btn btn-warning" href="admin_view_power_user=<?= $rows['id'] ?>">แก้ไข</a>
                                    <a class="btn btn-danger" href="admin_view_recycle_user?recycle=<?= $rows['id'] ?>">ลบ</a>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>

</html>