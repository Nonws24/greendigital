<?php
require_once('vendor/autoload.php');
session_start();
include('db/server.php');

if (($_SESSION['user']['role'] ?? '') !== "admin") die("Access Denied");

// 1. รับค่าแบบสั้น
$username = $_GET['username'] ?? '';
$status   = $_GET['status'] ?? '';
$type     = $_GET['type'] ?? '';

// 2. SQL แบบกระชับ (ใช้ WHERE 1=1 ช่วยให้ต่อ AND ง่าย)
$sql = "SELECT u.username, r.* FROM recycle r JOIN users u ON r.user_id = u.id WHERE 1=1";
$params = []; $types = "";

if ($username) { 
    $sql .= " AND u.username LIKE ?"; 
    $types .= "s"; 
    $params[] = "%$username%"; }
if ($status)   { 
    $sql .= " AND r.status LIKE ?";   
    $types .= "s"; 
    $params[] = "%$status%"; }
if ($type)     { 
    $sql .= " AND r.type LIKE ?";     
    $types .= "s"; 
    $params[] = "%$type%"; }
$sql .= " ORDER BY r.id DESC";

$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// เริ่ม mPDF
$mpdf = new \Mpdf\Mpdf([
    'tempDir'=>'tmp',
    'format'=>'a4'
]);
ob_start();
?>
<!-- <link rel="stylesheet" href="bootstrap/dist/css/bootstrap.css">
    <link rel="stylesheet" href="style.css"> -->
    <style>
        body {
            font-family: "garuda";
        }

        h2,h3 {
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


<div class="text-center">
        <img src="img/logo.jpeg" width="100px" alt="">
    </div>
    
    <h2 class="text-center">Green Digital Report</h2>
    <h3 class="text-center">สรุปรายการรีไซเคิล</h3>
    <br>

    <div class="info-box">
        <div>วันที่: <?= date("d/m/Y H:i") ?></div>
        <div>เงื่อนไข: <?= "$username |สถานะ: $status |ชนิดขยะ: $type" ?> </div>
        <div class="">จำนวน: <?= count($users) ?> รายการ</div>
    </div>




<table>
    <thead>
        <tr>
            <th>#</th> <th>ชื่อผู้ใช้</th> <th>ชนิด</th> <th>วันที่</th> <th>กก.</th> <th>ซื้อ</th> <th>ขาย</th> <th>สถานะ</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $buy_total = 0; $sell_total = 0; $i = 1;
        if (count($users) > 0) {
            foreach ($users as $r) {
                $buy_total += $r['sum_recycle']; // บวกยอดรวมในลูปนี้เลย
                $sell_total += $r['sell'];
                $stat_color = ($r['status'] == 'sell') ? 'green' : '#856404';
                $stat_text  = ($r['status'] == 'sell') ? 'สำเร็จ' : 'รอ';
                echo "<tr>
                    <td>" . $i++ . "</td>
                    <td style='text-align:left'>{$r['username']}</td>
                    <td>{$r['type']}</td>
                    <td>" . date('d/m/Y', strtotime($r['date'])) . "</td>
                    <td>{$r['quantity']}</td>
                    <td>" . number_format($r['sum_recycle'], 2) . "</td>
                    <td>" . number_format($r['sell'], 2) . "</td>
                    <td style='color:$stat_color; font-weight:bold'>$stat_text</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='8'>ไม่พบข้อมูล</td></tr>";
        }
        ?>
    </tbody>
    <tfoot>
        <tr class="sum">
            <th colspan="5" style="text-align: right;">รวม / กำไรสุทธิ</th>
            <th><?= number_format($buy_total, 2) ?></th>
            <th><?= number_format($sell_total, 2) ?></th>
            <th style="background: #d4edda; color: green;"><?= number_format($sell_total - $buy_total, 2) ?></th>
        </tr>
    </tfoot>
</table>
<div style="margin-top: 40px; text-align: right;">ลงชื่อ ....................................... ผู้ตรวจสอบ</div>

<?php
$mpdf->WriteHTML(ob_get_clean());
$mpdf->Output('recycle.pdf','I');
?>