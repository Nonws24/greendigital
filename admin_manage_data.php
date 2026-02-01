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
if (isset($_GET['type'])){
    $type = $_GET['type'];
}


$s = "";
$prepare = [];
$bind_param = [];

$sql = 'SELECT e.id,  u.username ,e.type,e.unit,e.sum_power , e.quantity , e.hours ,e.unit ,e.date , e.details FROM data_elec e JOIN users u ON e.user_id = u.id ';

if (!empty($username)) {
    $s .= 's';
    $prepare[] = 'u.username LIKE ?';
    $bind_param[] = '%' . $username . '%';
}
if (!empty($type)) {
    $s .= 's';
    $prepare[] = 'e.type LIKE ?';
    $bind_param[] = '%' . $type . '%';
}

if (count($prepare) > 0) {
    $sql .= ' WHERE ' . implode(' AND ', $prepare);
}
$stmt = $conn->prepare($sql);
if (count($bind_param) > 0) {
    $stmt->bind_param($s, ...$bind_param);
}
// $stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);

$i = 1;


if (isset($_GET['delete'])){
    $delete = $_GET['delete'];

    $stmt_delete = $conn->prepare('DELETE FROM data_elec WHERE id = ?');
    $stmt_delete->bind_param('s',$delete);
    
    if ($stmt_delete->execute()){
    $_SESSION['success'] = "ลบข้อมูลสำเร็จ";
    header('location: admin_manage_data.php');
    }
    
}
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
                <h1>จัดการข้อมูลการใช้พลังงาน</h1>

                <div class="card_search">
                    <form class="row" action="admin_manage_data.php" method="get">
                        <div class="col ms-3">
                            <label class="form-label" for="">ค้นหาชื่อผู้ใช้ พลังงาน</label>
                            <input class="form-control" type="text" name="username" value="<?php if (isset($_GET['username'])){ echo $username;} ?>" placeholder="ชื่อผู้ใช้">
                        </div>
                        <div class="col-sm ms-3">
                            <label class="form-label" for="">เลือกรายการ</label>
                            <select class="form-control" name="type" type="text">
                                <option value="" selected disabled>---เลือกรายการ---</option>
                                <option value="น้ำ">น้ำ</option>
                                <option value="ไฟฟ้า">ไฟฟ้า</option>
                            </select>
                        </div>
                        <div class="col-sm search_btn">
                            <button class="btn btn-primary" type="submit" name="search">ค้นหา</button>
                            <a class="btn btn-danger ms-3" href="admin_manage_data.php">ล้าง</a>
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
                            <th>หน่วย/บาท</th>
                            <th>ราคา</th>
                            <th>จัดการข้อมูลการใช้พลังงาน</th>
                        </tr>
                        <?php foreach ($users as $rows): ?>
                            <tr>
                                <td><?= $i ?></td>
                                <td><?= $rows['username'] ?></td>
                                <td><?= $rows['type'] ?></td>
                                <td><?= $rows['unit'] ?></td>
                                <td><?= $rows['sum_power'] ?></td>
                                <td>
                                    <a class="btn btn-warning" onclick="openPopup('#utility<?= $rows['id'] ?>')">แก้ไข</a>
                                    <a class="btn btn-danger" onclick="return window.confirm('แน่ใจหรอว่าจะลบข้อมูลนี้')" href="admin_manage_data.php?delete=<?= $rows['id'] ?>">ลบ</a>
                                </td>
                            </tr>
                            <?php $i++ ?>
                        <?php endforeach ?>
                    </table>
                </div>


                <?php foreach ($users as $rows): ?>
                <div class="utility_bg" id="utility<?= $rows['id'] ?>">
                    <form action="db/update_data.php" method="post">
                        <div class="d-flex justify-content-between">
                            <h3>เพิ่มข้อมูล การใช้พลังงาน🔋</h3>
                            <h3><a onclick="openPopup('#utility<?= $rows['id'] ?>')">x</a></h3>
                        </div>
                        <input hidden type="text" name="user_id" value="<?= $rows['id'] ?>">
                        <input hidden type="text" name="section" value="การใช้พลังงาน">
                        <div class="mt-3">
                            <select class="form-control" id="powerType" name="type" id="">
                                <option value="<?= $rows['type'] ?>"><?= $rows['type'] ?></option>
                            </select>
                        </div>
                        <div class="form-elec">
                            <div class="mt-3">
                                <label for="" class="form-label">หน่วย</label>
                                <input class="form-control" type="number" name="quantity" step="0.01" value="<?= $rows['quantity'] ?>" placeholder="">
                            </div>
                            <?php if ($rows['type'] !== 'น้ำ'): ?>
                            <div class="mt-3">
                                <label for="" class="form-label">จำนวนชั่วโมงที่ใช้ต่อวัน</label>
                                <input class="form-control" type="number" name="hours" value="<?= $rows['hours'] ?>" placeholder="">
                            </div>
                            <?php endif ?>
                            <div class="mt-3">
                                <label for="" class="form-label">บาท/หน่อย</label>
                                <input class="form-control" type="number" name="unit" value="<?= $rows['unit'] ?>" placeholder="">
                            </div>
                            <div class="mt-3">
                                <input class="form-control" type="date" name="date" value="<?= $rows['date'] ?>" placeholder="">
                            </div>
                            <div class="mt-3">
                                <input class="form-control" type="text" name="details" value="<?= $rows['details'] ?>"  placeholder="">
                            </div>
                            <div class="mt-3">
                                <button class="btn btn-primary w-100" type="submit" name="power">บันทึก</button>
                            </div>
                        </div>
                    </form>
                </div>
                <?php endforeach ?>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>

</html>