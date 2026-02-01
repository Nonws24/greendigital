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
            <form action="db/login_db.php" method="post">
                <div class="text-center">
                    <img src="img/logo.jpeg" width="100px" alt="">
                    <h1>Green Digital</h1>
                    <h3>เข้าสู่ระบบ</h3>
                </div>
                <?php include('_alert.php'); ?>
                <div class="mt-3">
                    <label class="form-label" for="">ชื่อผู้ใช้</label>
                    <input class="form-control" type="text" name="username" placeholder="ชื่อผู้ใช้" required>
                </div>
                <div class="mt-3">
                    <label class="form-label" for="">รหัสผ่าน</label>
                    <input class="form-control" type="password" name="password" placeholder="รหัสผ่าน" required>
                </div>
                <div class="mt-3">
                    <a class="mt-2 " href="edit_password.php">ลืมรหัสผ่าน</a>
                </div>

                <div class="mt-3">
                    <button class="btn btn-primary w-100" type="submit" name="log_user">เข้าสู่ระบบ</button>
                </div>
                <div class="mt-3 text-center">
                    <p>ยังไม่ได้สมัครสมาชิก? <a href="register.php">สมัครสมาชิก</a></p>
                </div>
            </form>
        </div>
    </div>
    

</body>

</html>