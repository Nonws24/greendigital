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
if (isset($_GET['status'])) {
    $status = $_GET['status'];
}
if (isset($_GET['type'])) {
    $type = $_GET['type'];
}


$s = "";
$prepare = [];
$bind_param = [];

$sql = 'SELECT u.username , r.type , r.id ,r.quantity , r.unit ,r.status ,r.image , r.details ,r.date ,r.sum_recycle FROM recycle r JOIN users u on r.user_id = u.id  ';

if (!empty($username)) {
    $s .= 's';
    $prepare[] = 'u.username LIKE ?';
    $bind_param[] = '%' . $username . '%';
}
if (!empty($status)) {
    $s .= 's';
    $prepare[] = 'r.status LIKE ?';
    $bind_param[] = '%' . $status . '%';
}
if (!empty($type)) {
    $s .= 's';
    $prepare[] = 'r.type LIKE ?';
    $bind_param[] = '%' . $type . '%';
}

if (count($prepare) > 0) {
    $sql .= ' WHERE ' . implode(' AND ', $prepare) . ' ORDER BY r.id DESC ';
}
$stmt = $conn->prepare($sql);
if (count($bind_param) > 0) {
    $stmt->bind_param($s, ...$bind_param);
}
// $stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);


if (isset($_GET['delete'])) {
    $delete_id =  $_GET['delete'];

    $stmt_delete = $conn->prepare('DELETE FROM recycle WHERE id = ?');
    $stmt_delete->bind_param('s', $delete_id);
    $stmt_delete->execute();
    $_SESSION['success'] = "ลบข้อมูลสำเร็จ";
    header('location: admin_manage_recycle.php');
}

$stmt_type = $conn->prepare('SELECT * FROM type_recycle');
$stmt_type->execute();
$result = $stmt_type->get_result();
$type_recy = $result->fetch_all(MYSQLI_ASSOC);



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
                <h1>จัดการข้อมูลรีไซเคิล</h1>

                <div class="card_search">
                    <form class="row" action="admin_manage_recycle.php" method="get">
                        <!-- <div class="col-sm d-flex align-items-end justify-content-center">
                            <div class='btn btn-success'>กำหนดราคา</div>
                        </div> -->
                        <div class="col-sm">
                            <label class="form-label" for="">ค้นหาชื่อผู้ใช้ รีไซเคิล</label>
                            <input class="form-control" type="text" name="username" value="<?php if (!empty($_GET['username'])) {
                                                                                                echo $username;
                                                                                            } ?>" placeholder="ชื่อผู้ใช้">
                        </div>
                        <div class="col-sm ms-3">
                            <label class="form-label" for="">เลือกสถานะ</label>
                            <select class="form-control" name="status" type="text">
                                <option value="">---เลือกสถานะ---</option>
                                <option value="sell" <?php if (isset($_GET['status']) === "sell"): ?>selected<?php endif ?>>ชำระแล้ว</option>
                                <option value="wait" <?php if (isset($_GET['status']) === "wait"): ?>selected<?php endif ?>>ค้างชำระ</option>
                            </select>
                        </div>
                        <div class="col-sm ms-3">
                            <label class="form-label" for="">เลือกชนิดขยะ</label>
                            <select class="form-control" name="type" type="text">
                                <option value="">---เลือกชนิดขยะ---</option>
                                <?php foreach ($type_recy as $rows):  ?>
                                    <option value="<?= $rows['type'] ?>"><?= $rows['type'] ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>

                        <div class="col-sm search_btn">
                            <button class="btn btn-primary ms-3" type="submit" name="search">ค้นหา</button>
                            <a class="btn btn-danger ms-3" href="admin_manage_recycle.php">ล้าง</a>
                        </div>
                    </form>
                </div>

                <div class="utility_bg" id="price">
                    <form action="db/add_type.php" method="post" enctype="multipart/form-data">
                        <div class="d-flex justify-content-between">
                            <h3>แก้ไขราคา ♻️</h3>
                            <h3><a onclick="openPopup('#price')">x</a></h3>
                        </div>
                        <div>
                            <select class="form-control" name="type" id="">
                                <?php foreach ($type_recy as $rows):  ?>
                                    <option value="<?= $rows['type'] ?>"><?= $rows['type'] ?> [ราคา <?= $rows['price'] ?> บาท/กก.]</option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="mt-3">
                            <label class="form-label" for="">แก้ไขราคา</label>
                            <input type="number" class="form-control" name="price" placeholder="บาท/กก.">
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-warning w-100" type="submit" name="edit_type">แก้ไข</button>
                        </div>
                    </form>
                </div>

                <div class="utility_bg" id="type_recycle">
                    <form action="db/add_type.php" method="post" enctype="multipart/form-data">
                        <div class="d-flex justify-content-between">
                            <h3>เพิ่มข้อมูล รายการ ♻️</h3>
                            <h3><a onclick="openPopup('#type_recycle')">x</a></h3>
                        </div>
                        <div>
                            <label for="" class="form-label">ชนิดรายการ</label>
                            <input class="form-control" type="text" name="type">
                        </div>
                        <div class="mt-3">
                            <label for="" class="form-label">กำหนดราคา</label>
                            <input class="form-control" type="number" name="price">
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-primary w-100" type="submit" name="type_recy">บันทึก</button>
                        </div>
                    </form>
                </div>

                <?php include('_alert.php') ?>
                <div class="class_table mt-3">
                    <table class="table text-center align-items-center">
                        <tr>
                            <th>ID</th>
                            <th>ชื่อผู้ใช้</th>
                            <th>รูปภาพขยะ</th>
                            <th>รายการ</th>
                            <th>กิโลกรัม</th>
                            <th>บาท/กก.</th>
                            <th>ราคา</th>
                            <th>สถานะ</th>
                            <th>จัดการข้อมูลรีไซเคิล</th>
                        </tr>
                        <?php foreach ($users as $rows): ?>
                            <tr>
                                <td><?= $rows['id'] ?></td>
                                <td><?= $rows['username'] ?></td>
                                <td><img src="<?= $rows['image'] ?>" width='100px' style="object-fit:cover; border-radius:5px;" alt=""></td>
                                <td><?= $rows['type'] ?></td>
                                <td><?= $rows['quantity'] ?></td>
                                <td><?= $rows['unit'] ?></td>
                                <td><?= $rows['sum_recycle'] ?></td>
                                <td>
                                    <a class="btn btn-warning btn-sm" onclick="openPopup('#utility<?= $rows['id'] ?>')">แก้ไข</a>
                                    <a class="btn btn-danger btn-sm" onclick="return window.confirm('🗑 แน่ใจหรอว่าจะลบข้อมูล #id <?= $rows['id'] ?>')" href="admin_manage_recycle.php?delete=<?= $rows['id'] ?>">ลบ</a>
                                </td>
                                <td>
                                    <?php if ($rows['status'] === "completed" || $rows['status'] === "sell") : ?>
                                        <button class="btn btn-success btn-sm" disabled>ชำระแล้ว</button>
                                    <?php else : ?>
                                        <button class="btn btn-primary btn-sm" onclick="openPopup('#slipModal<?= $rows['id'] ?>')">
                                            💰 แจ้งชำระ/แนบสลิป
                                        </button>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </table>

                    <?php foreach ($users as $rows): ?>
                        <div class="utility_bg" id="slipModal<?= $rows['id'] ?>">
                            <form action="db/sell_recycle.php" method="post" enctype="multipart/form-data">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h4 class="text-primary">ยืนยันการชำระเงิน #ID <?= $rows['id'] ?></h4>
                                    <h3><a href="#" onclick="openPopup('#slipModal<?= $rows['id'] ?>')" class="text-dark" style="text-decoration:none;">&times;</a></h3>
                                </div>

                                <input hidden type="text" name="id" value="<?= $rows['id'] ?>">

                                <div class="alert alert-info text-start">
                                    <strong>ยอดที่ต้องชำระ:</strong> <?= $rows['sum_recycle'] ?> บาท<br>
                                    <strong>ผู้รับเงิน:</strong> <?= $rows['username'] ?>
                                </div>

                                <div class="mt-3 text-start">
                                    <label class="form-label">แนบรูปสลิปการโอนเงิน <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" name="admin_slip" accept="image/*" required>
                                </div>

                                <div class="mt-4">
                                    <button class="btn btn-success w-100 py-2" type="submit" name="confirm_payment">
                                        ✅ ยืนยันการชำระเงิน
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="utility_bg" id="utility<?= $rows['id'] ?>">
                            <form action="db/update_data.php" method="post" enctype="multipart/form-data">
                                <div class="d-flex justify-content-between">
                                    <h3>แก้ไขข้อมูล #id <?= $rows['id'] ?> ♻️</h3>
                                    <h3><a onclick="openPopup('#utility<?= $rows['id'] ?>')">x</a></h3>
                                </div>
                                <input hidden type="text" name="id" value="<?= $rows['id'] ?>">
                                <div class="mt-3">
                                    <button class="btn btn-primary w-100" type="submit" name="recycle">บันทึก</button>
                                </div>
                            </form>
                        </div>
                    <?php endforeach ?>
                    <?php foreach ($users as $rows): ?>
                        <div class="utility_bg" id="utility<?= $rows['id'] ?>">
                            <form action="db/update_data.php" method="post" enctype="multipart/form-data">
                                <div class="d-flex justify-content-between">
                                    <h3>เพิ่มข้อมูล การรีไซเคิล #id <?= $rows['id'] ?> ♻️</h3>
                                    <h3><a onclick="openPopup('#utility<?= $rows['id'] ?>')">x</a></h3>
                                </div>
                                <input hidden type="text" name="id" value="<?= $rows['id'] ?>">
                                <input hidden type="text" name="section" value="การรีไซเคิล">
                                <div class="mt-3">
                                    <select class="form-control" id="powerType" name="type" id="">
                                        <option value="<?= $rows['type'] ?>" selected><?= $rows['type'] ?></option>
                                        <option value="แก้ว">แก้ว</option>
                                        <option value="กระดาษ">กระดาษ</option>
                                        <option value="พลาสติก">พลาสติก</option>
                                    </select>
                                </div>
                                <div class="form-elec">
                                    <div class="mt-3">
                                        <input type="file" class="form-control" accept="image/*" name="recycle" placeholder="แนบรูปภาพขยะรีไซเคิล" require>
                                    </div>
                                    <div class="mt-3">
                                        <input class="form-control" type="number" name="quantity" step="0.01" value="<?= $rows['quantity'] ?>" placeholder="จำนวน กก." require>
                                    </div>
                                    <div class="mt-3">
                                        <input class="form-control" type="number" name="unit" value="<?= $rows['unit'] ?>" placeholder="ราคา กก." require>
                                    </div>
                                    <div class="mt-3">
                                        <input class="form-control" type="date" name="date" value="<?= $rows['date'] ?>" placeholder="" require>
                                    </div>
                                    <div class="mt-3">
                                        <input class="form-control" type="text" name="details" value="<?= $rows['details'] ?>" placeholder="รายละเอียดการใช้" require>
                                    </div>
                                    <div class="mt-3">
                                        <button class="btn btn-primary w-100" type="submit" name="recycle">บันทึก</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>

</html>