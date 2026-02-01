<?php
include "db/server.php";
session_start();

if ($_SESSION['user']['role'] !== "admin") {
    $_SESSION['errors'] = "คุณไม่มีสิทเข้าถึงหน้านี้";
    header('location: login.php');
}
// id ของ admin ที่ล็อกอินอยู่ (สมมติ = 1)
$admin_id = 1;

// ดึงรายชื่อ sender ล่าสุดที่ส่งข้อความถึง admin
$sql = "SELECT u.id, u.fullname,u.profile,SUM(m.is_read = 1) as sumread, COUNT(m.id) AS unread FROM messages m
        JOIN users u ON m.sender_id = u.id
        WHERE m.receiver_id = ? 
        GROUP BY u.id, u.fullname
        ORDER BY MAX(m.created_at) DESC 
        ";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$unread = $result->fetch_all(MYSQLI_ASSOC);
// print_r($unread);
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>Inbox Admin</title>
    <?php include('_linkcss.php'); ?>
    <style>
        body {
            font-family: Arial, sans-serif;

        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }

        .dot {
            display: inline-block;
            height: 12px;
            width: 12px;
            background-color: red;
            border-radius: 50%;
            margin-left: 5px;
        }
        .chat-box {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            align-items: center;
        }

        
    </style>
</head>

<body>

    <div class="d-flex ">
                <?php include("_sildbar_admin.php") ?>
        <div class="main-display w-100">
            <a id="sidebarBtn" class="sidebar-btn  me-3"> 〈 </a>
            <nav class="usernavbar">
                <div class="webname">
                    <img src="img/logo.jpeg" width="50px" alt="">
                    <h1>Green Digital</h1>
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
                <h2>📩 รายชื่อผู้ส่งข้อความถึง Admin</h2>

                <?php foreach ($unread as $row): ?>
                    <div class="card p-3 text-center mt-3 shadow" onclick="window.location.href='admin_chat.php?partner=<?= $row['id']; ?>'">
                        <div class="chat-box">
                            <div class="">
                                <img src="<?= $row['profile'] ?>" width="100px" alt="">
                            </div>
                            <div class="">
                                <h3><?= $row['fullname'] ?></h3>
                            </div>
                            <div class="">
                                <?php if ($row['unread'] != $row['sumread']): ?>
                                    <span class="dot"></span>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>

        </div>

    </div>
    <script src="script.js"></script>
</body>

</html>