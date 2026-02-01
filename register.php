<?php
include('db/server.php');
session_start();


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register page</title>
    <?php include('_linkcss.php'); ?>
</head>

<body>
    <nav class="usernavbar">
        <div class="webname">
        <img src="img/logo.jpeg" width="50px" alt="">
            <h1>Green Digital</h1>

        </div>
        <ul>
            <a class="text-light  btn btn-primary" href="index.php">กลับสู่หน้าหลัก</a>
        </ul>
    </nav>
    <div class="register_page">
        <form action="db/register_db.php" method="post" enctype="multipart/form-data">
            <div class="register_card">
                <div class="text-center">
                <img src="img/logo.jpeg" width="100px" alt="">
                    <h1>Green Digital</h1>
                    <h3>สมัครสมาชิก</h3>
                    <?php include('_alert.php') ?>
                </div>
            </div>


            <div class="mt-3 register_card">
                <input hidden type="text" name="role" value="user">
                <label class="form-label text-danger" for="">ชื่อผู้ใช้*</label>
                <input class="form-control" type="text" name="username" placeholder="ชื่อผู้ใช้" required>
            </div>
            <div class="register_card row">
                <div class="mt-3 col-sm">
                    <label class="form-label text-danger" for="">ชื่อ-นามสกุล*</label>
                    <input class="form-control" type="text" name="fullname" placeholder="ชื่อ-นามสกุล" required>
                </div>
                <div class="mt-3 col-sm">
                    <label class="form-label text-danger" for="">อีเมล*</label>
                    <input class="form-control" type="email" name="email" placeholder="อีเมล" required>
                </div>
                <div class="">
                    <label class="form-label mt-3 text-danger" for="">เลขบัตรประชาชน</label>
                    <input class="form-control" name="id_card" type="text" maxlength="13" oninput="this.value = this.value.replace(/[^0-9]/g, '');" placeholder="เลขบัตรประชาชน" require>
                </div>
            </div>
            <div class="mt-3 register_card">
                <label class="form-label text-danger" for="">รูปโปรไฟล์*</label>
                <input class="form-control" type="file" name="profile" accept="image/*" >
                <p class="mt-2">ขนาดไฟล์ต้องไม่เกิน 5MB</p>
            </div>
            <div class="register_card row">
                <div class="mt-3 col-sm">
                    <label class="form-label text-danger" for="">รหัสผ่าน*</label>
                    <input class="form-control" type="password" name="password" placeholder="รหัสผ่าน" required>
                    
                </div>
                <div class="mt-3 col-sm">
                    <label class="form-label text-danger" for="">ยืนยันรหัสผ่าน*</label>
                    <input class="form-control" type="password" name="password_confirm" placeholder="รหัสผ่าน" required>
                </div>
                <p class="mt-3">รหัสผ่านผ่านต้องมี อย่างน้อย 6-20 ตัวอักษร</p>
            </div>
            <div class="mt-3 register_card">
                <button class="btn btn-primary w-100" type="submit" name="reg_user">สมัครสมาชิก</button>
            </div>
            <div class="mt-3 text-center">
                <p>สมัครสมาชิกแล้ว? <a href="login.php">เข้าสู่ระบบ</a></p>
            </div>


        </form>
    </div>

</body>

</html>