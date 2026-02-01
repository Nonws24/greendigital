<?php
include('db/server.php');
session_start();


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login page</title>
    <?php include('_linkcss.php'); ?>
</head>

<body>

    <nav class="usernavbar">
        <div class="webname">
            <img src="img/logo.jpeg" width="50px" alt="">
            <h1>Green Digital</h1>

        </div>
        <ul>
            <a class="text-light btn btn-primary" href="index.php">กลับสู่หน้าหลัก</a>
        </ul>
    </nav>


    <div class="login_page">
        <div class="login_card">
            <form action="db/edit_password_db.php" method="post">
                <div class="text-center">
                    <img src="img/logo.jpeg" width="100px" alt="">
                    <h1>Green Digital</h1>
                    <h3>แก้ไขรหัสผ่าน</h3>
                </div>
                <?php include('_alert.php'); ?>
                <div class="mt-3">
                    <label class="form-label text-danger" for="">เลขบัตรประชาชน</label>
                    <input class="form-control" name="id_card" type="text" maxlength="13" oninput="this.value = this.value.replace(/[^0-9]/g, '');" placeholder="เลขบัตรประชาชน" require>
                </div>
                <div class="mt-3">
                    <label class="form-label text-danger" for="">รหัสผ่าน</label>
                    <input class="form-control" type="password" name="password" placeholder="รหัสผ่าน" required>
                </div>
                <div class="mt-3">
                    <label class="form-label text-danger" for="">ยืนยันรหัสผ่าน</label>
                    <input class="form-control" type="password" name="password2" placeholder="ยืนยันรหัสผ่าน" required>
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary w-100" type="submit" name="edit_password">เปลี่ยนรหัสผ่าน</button>
                </div>
                <div class="mt-3 text-center">
                    <p>กลับเข้าสู่ระบบ? <a href="login.php">เข้าสู่ระบบ</a></p>
                </div>
            </form>
        </div>
    </div>

</body>

</html>