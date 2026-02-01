<?php
require_once 'vendor/autoload.php';
session_start();
include('db/server.php');

// 1. เช็คสิทธิ์ Admin
if (($_SESSION['user']['role'] ?? '') !== "admin") {
    die("คุณไม่มีสิทธิ์เข้าถึงหน้านี้");
}

// 2. รับค่าการค้นหา (Logic เดียวกับหน้าเว็บ)
$username = $_GET['username'] ?? '';
$role     = $_GET['role'] ?? '';

$s = "";
$prepare = [];
$bind_param = [];

$sql = 'SELECT * FROM users ';


$s .= 's';
$prepare[] = 'role != ?';
$bind_param[] = 'admin';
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
$sql .= ' ORDER BY id ASC ';

$stmt = $conn->prepare($sql);
if (count($bind_param) > 0) {
    $stmt->bind_param($s, ...$bind_param);
}
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);

$i = 1;

$stmt = $conn->prepare("SELECT COUNT(*)as num_user  FROM users ");
$stmt->execute();
$result = $stmt->get_result();
$num_user = $result->fetch_assoc();


$mpdf = new \Mpdf\Mpdf([
    // 'format' => 'A4',
    // 'default_font_size' => 14,
    // 'default_font'=> 'sarabun',
    'tempDir' => 'tmp',
]);

ob_start();
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>รายงานข้อมูลสมาชิก</title>
    <!-- <link rel="stylesheet" href="bootstrap/dist/css/bootstrap.css">
    <link rel="stylesheet" href="style.css"> -->
    <style>
        body {
            font-family: "garuda", sans-serif;
        }

        body {
            font-family: "garuda", sans-serif;
        }

        h1,
        h3 {
            text-align: center;
            margin: 0;
        }

        .info-box {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            padding: 10px;
            font-size: 12pt;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
            font-size: 12pt;
        }

        .badge-admin {
            color: #004085;
            background-color: #cce5ff;
            padding: 2px 5px;
            border-radius: 4px;
            font-weight: bold;
        }

        .badge-user {
            color: #383d41;
            background-color: #e2e3e5;
            padding: 2px 5px;
            border-radius: 4px;
        }

        .status-ok {
            color: green;
            font-weight: bold;
        }

        .status-ban {
            color: red;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }
    </style>


    </stylbody>
</head>

<body>

    <div class="text-center">
        <img src="img/logo.jpeg" width="100px" alt="">
    </div>

    <h1>Green Digital Report</h1>
    <h3>รายงานรายชื่อผู้ใช้งาน</h3>
    <br>

    <div class="info-box">
        <div>วันที่: <?= date("d/m/Y H:i") ?></div>
        ชื่อผู้ใช้: <?= !empty($username) ? $username : '-' ?> |
        บทบาท: <?= !empty($role) ? $role : 'ทั้งหมด' ?> <br>
        จำนวนที่พบ: <?= count($users) ?> รายการ
        <br>

    </div>

    <table class="table border">
        <thead>
            <tr>
                <th width="10%">ลำดับ</th>
                <th width="20%">ชื่อผู้ใช้</th>
                <th width="25%">ชื่อ-นามสกุล</th>
                <th width="25%">อีเมล</th>
                <th width="10%">บทบาท</th>
                <th width="10%">สถานะ</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $row): ?>
                <tr>
                    <td><?= $i  ?> </td>
                    <td style="text-align: left;"><?= $row['username'] ?></td>
                    <td style="text-align: left;"><?= $row['fullname'] ?></td>
                    <td style="text-align: left;"><?= $row['email'] ?></td>
                    <td>
                        <?php if ($row['role'] == 'admin'): ?>
                            <span class="badge-admin">Admin</span>
                        <?php else: ?>
                            <span class="badge-user">User</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($row['status'] === 'allow'): ?>
                            <span class="status-ok">ปกติ</span>
                        <?php else: ?>
                            <span class="status-ban">ถูกระงับ</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php $i++ ?>
            <?php endforeach; ?>

            <?php if (count($users) == 0): ?>
                <tr>
                    <td colspan="6">ไม่พบข้อมูล</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tr>
            <th colspan="5" style="text-align: center;">รวม</th>
            <th> <?= count($users) ?> คน</th>
        </tr>
    </table>


    <div style="margin-top: 50px; text-align: right;">
        <p>ลงชื่อ ....................................................... ผู้ตรวจสอบ</p>
    </div>

</body>

</html>

<?php
$mpdf->WriteHTML(ob_get_clean());
$mpdf->Output('users_report.pdf', 'I');
?>