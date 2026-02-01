<?php
include('db/server.php');
session_start();

if ($_SESSION['user']['role'] !== "admin") {
    $_SESSION['errors'] = "คุณไม่มีสิทเข้าถึงหน้านี้";
    header('location: login.php');
}

if (isset($_GET['type'])){
    $type = $_GET['type'];
}

$s = "";
$prepare = [];
$bind_param = [];

$sql = 'SELECT * FROM type_recycle ';

if (!empty($type)) {
    $s .= 's';
    $prepare[] = 'type LIKE ?';
    $bind_param[] = '%' . $type . '%';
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

$stmt_type = $conn->prepare('SELECT * FROM type_recycle');
$stmt_type->execute();
$result = $stmt_type->get_result();
$type_recy = $result->fetch_all(MYSQLI_ASSOC);

if (isset($_GET['delete'])){
    $delete = $conn->prepare('DELETE FROM type_recycle WHERE id = ?');
    $delete->bind_param('s',$_GET['delete']);
    $delete->execute();
    $_SESSION['success'] = "ลบข้อมูลสำเร็จ";
    header('location: admin_manage_type.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการชนิดขยะ - Admin</title>
    <?php include('_linkcss.php') ?>
</head>

<body>
    <div class="d-flex">
        <?php include("_sildbar_admin.php") ?>

        <div class="main-display w-100">
            <a id="sidebarBtn" class="sidebar-btn  me-3"> 〈 </a>
            <?php include("_header_admin.php") ?>

            <div class="container">
                <h1>จัดการชนิดขยะ</h1>

                <div class="card_search">
                    <form class="row" action="admin_manage_type.php" method="get">
                        <div class="col-sm ms-3">
                            <label class="form-label" for="">ชนิดขยะ</label>
                            <select class="form-control" name="type" type="text">
                                <option value="" selected disabled>---เลือกชนิดขยะ---</option>
                                <?php foreach($type_recy as $rows):  ?>
                                    <option value="<?= $rows['type'] ?>"><?= $rows['type'] ?> </option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-sm search_btn">
                            <button class="btn btn-primary" type="submit" name="search">ค้นหา</button>
                            <a class="btn btn-danger ms-3" href="admin_manage_type.php">ล้าง</a>
                        </div>
                    </form>
                </div>

                <a class="btn btn-success mt-3" href="?adduser">เพิ่มชนิดขยะ</a>
                <?php include('_alert.php') ?>
                <div class="class_table mt-3">
                    <table class="table text-center align-items-center">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>รายการขยะ</th>
                                <th>ราคาซื้อ</th>
                                <th>ราคาขาย</th>
                                <th class="text-primary">คะแนน/กก.</th> <th>โปรโมชั่น</th>
                                <th>จำนวน/โปรฯ</th>
                                <th>ลบ/แก้ไข</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $rows): ?>
                                <tr>
                                    <td><?= $rows['id'] ?></td>
                                    <td><?= $rows['type'] ?></td>
                                    <td><?= $rows['price'] ?></td>
                                    <td><?= $rows['sell'] ?></td>
                                    <td class="text-primary fw-bold"><?= isset($rows['point_per_kg']) ? $rows['point_per_kg'] : 1 ?></td> <td><?= $rows['promotion'] ?></td>
                                    <td><?= $rows['quantity'] ?></td>
                                    <td>
                                        <a class="btn btn-danger" onclick="return window.confirm('แน่ใจหรอว่าจะลบข้อมูลนี้')" href="admin_manage_type.php?delete=<?= $rows['id'] ?>">ลบ</a>
                                        <a class="btn btn-warning" href="?edit=<?= $rows['id'] ?>">แก้ไข</a>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>

                <?php if (isset($_GET['edit'])) : ?>
                    <?php
                    $stmt_edit = $conn->prepare('SELECT * FROM type_recycle WHERE id = ?');
                    $stmt_edit->bind_param('i', $_GET['edit']);
                    $stmt_edit->execute();
                    $result_edit = $stmt_edit->get_result();
                    $rows_edit = $result_edit->fetch_assoc();
                    ?>
                    <div class="edit_user_db">
                        <form action="db/add_type.php" method="post">
                            <div class="text-center d-flex justify-content-between">
                                <h3>แก้ไขชนิดขยะ</h3>
                                <a class="text-black" href="admin_manage_type.php"><h3>x</h3></a>
                            </div>
                            <div class="mt-3">
                                <input hidden type="text" name="id" value="<?= $rows_edit['id'] ?>">
                                <label class="form-label">ชนิดขยะ*</label>
                                <input class="form-control" type="text" name="type" value="<?= $rows_edit['type'] ?>" required>
                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                    <label class="form-label">ราคาซื้อ*</label>
                                    <input class="form-control" type="text" name="price" value="<?= $rows_edit['price'] ?>" required>
                                </div>
                                <div class="col">
                                    <label class="form-label">ราคาขาย*</label>
                                    <input class="form-control" type="text" name="sell" value="<?= $rows_edit['sell'] ?>" required>
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label text-primary">คะแนนต่อ กก.*</label>
                                <input class="form-control" type="number" name="point_per_kg" value="<?= isset($rows_edit['point_per_kg']) ? $rows_edit['point_per_kg'] : 1 ?>" required>
                            </div>

                            <div class="row mt-3">
                                <div class="col">
                                    <label class="form-label">โปรโมชั่น (แถม)</label>
                                    <input class="form-control" type="text" name="promotion" value="<?= $rows_edit['promotion'] ?>" required>
                                </div>
                                <div class="col">
                                    <label class="form-label">จำนวนที่ต้องถึง (กก.)</label>
                                    <input class="form-control" type="text" name="quantity" value="<?= $rows_edit['quantity'] ?>" required>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button class="btn btn-primary w-100" type="submit" name="edit_type">บันทึก</button>
                            </div>
                        </form>
                    </div>
                <?php endif ?>

                <?php if (isset($_GET['adduser'])) : ?>
                    <div class="edit_user_db">
                        <form action="db/add_type.php" method="post">
                            <div class="text-center d-flex justify-content-between">
                                <h3>เพิ่มชนิดขยะ</h3>
                                <a class="text-black" href="admin_manage_type.php"><h3>x</h3></a>
                            </div>
                            <div class="mt-3">
                                <input class="form-control" type="text" name="type" placeholder="ชื่อชนิด" required>
                            </div>
                            <div class="row mt-3">
                                <div class="col">
                                    <input class="form-control" type="text" name="price" placeholder="ราคาซื้อ" required>
                                </div>
                                <div class="col">
                                    <input class="form-control" type="text" name="sell" placeholder="ราคาขาย" required>
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label text-primary">กำหนดคะแนน (Point/Kg)</label>
                                <input class="form-control" type="number" name="point_per_kg" value="1" placeholder="คะแนนต่อ กก." required>
                            </div>

                            <div class="row mt-3">
                                <div class="col">
                                    <input class="form-control" type="text" name="promotion" placeholder="โปรโมชั่น (แถม)" required>
                                </div>
                                <div class="col">
                                    <input class="form-control" type="text" name="quantity" placeholder="จำนวนขั้นต่ำ" required>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button class="btn btn-primary w-100" type="submit" name="type_recy">บันทึก</button>
                            </div>
                        </form>
                    </div>
                <?php endif ?>

            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>