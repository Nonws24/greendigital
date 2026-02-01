<?php
include('db/server.php');
session_start();

if ($_SESSION['user']['role'] !== "admin") {
    $_SESSION['errors'] = "คุณไม่มีสิทเข้าถึงหน้านี้";
    header('location: login.php');
}


$stmt_content = $conn->prepare('SELECT * FROM content');
$stmt_content->execute();
$result_content = $stmt_content->get_result();
$content = $result_content->fetch_all(MYSQLI_ASSOC);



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
                <h1>จัดการเนื้อหาบนเว็ป</h1>
                <?php include('_alert.php') ?>
                <a class="btn btn-success mt-3" href="?add_content">เพิ่มเนื้อหา</a>
                <div class="card p-2 mt-3">
                    <table class="table text-center">
                        <tr>
                            <th>id</th>
                            <th>รูปภาพ</th>
                            <th>ชื่อกิจกรรม</th>
                            <th>คะแนน</th>
                            <th>ดู</th>
                            <th>ลบ/แก้ไข</th>
                        </tr>
                        <?php foreach($content as $rows) :?>
                        <tr>
                            <td><?= $rows['id'] ?></td>
                            <td><img src="<?= $rows['con_img'] ?>" width="100px" alt=""></td>
                            <td><?= $rows['content_name'] ?></td>
                            <td><?=  $rows['point']  ?></td>
                            <td><a href="admin_view_content.php?view_id=<?= $rows['id'] ?>" class="btn btn-primary">ดู</a></td>
                            <td>
                                <a onclick="return window.confirm('แน่ใจหรอว่าจะลบข้อมูลนี้')" href="db/delete_content.php?delete=<?= $rows['id'] ?>" class="btn btn-danger">ลบ</a>
                                <a href="?edit_content=<?= $rows['id'] ?>" class="btn btn-warning">แก้ไข</a>
                            </td>
                        </tr>
                        <?php endforeach ?>
                    </table>
                </div>
            </div>

            <?php if (isset($_GET['add_content'])) : ?>
                <div class="edit_user_db">
                    <form action="db/add_content.php" method="post" enctype="multipart/form-data">
                        <div class="text-center d-flex justify-content-between">
                            <h3>เพิ่มเนื้อหา</h3>
                            <a class="text-black" href="admin_manage_content.php">
                                <h3>x</h3>
                            </a>
                        </div>
                        <div class="mt-3">
                            <label class="form-label text-danger" for="">หัวเรื่อง</label>
                            <input class="form-control" type="text" name="content_name" placeholder="หัวเรื่อง" required>
                        </div>
                        <div class="mt-3">
                            <label class="form-label text-danger" for="">เนื้อหา</label>
                            <textarea class="form-control" type="text" name="content_info" placeholder="เนื้อหา" required></textarea>
                        </div>
                        <div class="mt-3">
                            <label class="form-label text-danger" for="">อัพโหลดไฟล์รูปภาพ</label>
                            <input class="form-control" type="file" name="file_img" accept="image/*"  required>
                        </div>
                        <div class="mt-3">
                            <label class="form-label text-danger" for="">คะแนน</label>
                            <input class="form-control" type="number" name="point"  required>
                        </div>
                        <div class="mt-3">
                            <label class="form-label text-danger" for="">อัพโหลดไฟล์ pdf*</label>
                            <input class="form-control" type="file" name="file_pdf" placeholder="ชื่อ-นามสกุล">
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-primary w-100" type="submit" name="add_content">บันทึก</button>
                        </div>
                    </form>
                </div>
            <?php endif ?>

            <?php if (isset($_GET['edit_content'])) : ?>
                <?php
                $stmt_update_con = $conn->prepare('SELECT * FROM content WHERE id = ?');
                $stmt_update_con->bind_param('i', $_GET['edit_content']);
                $stmt_update_con->execute();
                $result_content_up = $stmt_update_con->get_result();
                $content_edit = $result_content_up->fetch_assoc();
                ?>
                <div class="edit_user_db">
                    <form action="db/update_content.php" method="post" enctype="multipart/form-data">
                        <div class="text-center d-flex justify-content-between">
                            <h3>แก้ไข</h3>
                            <a class="text-black" href="admin_manage_content.php">
                                <h3>x</h3>
                            </a>
                        </div>
                        <div class="mt-3">
                            <label class="form-label text-danger" for="">หัวเรื่อง</label>
                            <input class="form-control" type="text" name="content_name" value="<?= $content_edit['content_name'] ?>" placeholder="หัวเรื่อง" required>
                        </div>
                        <div class="mt-3">
                            <label class="form-label text-danger" for="">เนื้อหา</label>
                            <textarea class="form-control" type="text" name="content_info" placeholder="เนื้อหา" required><?= $content_edit['content_info']  ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <label class="form-label" for="">เวลาเปิด</label>
                                <input type="datetime-local" name="show_strat" value="<?= $content_edit['show_start'] ?>" class="form-control">
                            </div>
                            <div class="col-sm">
                                <label class="form-label" for="">เวลาปิด</label>
                                <input type="datetime-local" name="show_end" value="<?= $content_edit['show_end'] ?>" class="form-control">
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="form-label text-danger" for="">คะแนน</label>
                            <input class="form-control" type="number" value="<?= $content_edit['point'] ?>" name="point"  required>
                        </div>
                        <div class="mt-3">
                            <input hidden type="text" name="id" value="<?= $_GET['edit_content'] ?>">
                            <label class="form-label text-danger" for="">อัพโหลดไฟล์รูปภาพ</label>
                            <input class="form-control" type="file" name="file_img" accept="image/*" placeholder="ชื่อผู้ใช้">
                        </div>
                        <div class="mt-3">
                            <label class="form-label text-danger" for="">อัพโหลดไฟล์ pdf*</label>
                            <input class="form-control" type="file" name="file_pdf" placeholder="ชื่อ-นามสกุล">
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-primary w-100" type="submit" name="edit_content">บันทึก</button>
                        </div>
                    </form>
                </div>
            <?php endif ?>

        </div>
    </div>
    <script src="script.js"></script>
</body>

</html>