<?php
require_once __DIR__ . '/vendor/autoload.php';
session_start();
include('db/server.php');

// 1. เช็คสิทธิ์ Admin
if (($_SESSION['user']['role'] ?? '') !== "admin") {
    die("คุณไม่มีสิทธิ์เข้าถึงหน้านี้");
}

// 2. รับค่า view_id (สำคัญมาก) และค่าค้นหา
$view_id = $_GET['view_id'] ?? '';
$fullname = $_GET['fullname'] ?? '';

if (empty($view_id)) {
    die("ไม่พบรหัสกิจกรรม (view_id)");
}

// --- ดึงข้อมูลกิจกรรม (Header) ---
$stmt = $conn->prepare("SELECT * FROM content WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $view_id);
$stmt->execute();
$content = $stmt->get_result()->fetch_assoc();

// --- ดึงรายชื่อผู้เข้าร่วม (Table) ---
// หมายเหตุ: โค้ดเดิมของคุณไม่ได้กรองด้วย content_id (ดึงมาทั้งหมด) 
// แต่ผมคง Logic เดิมไว้เพื่อให้ PDF ตรงกับหน้าจอเป๊ะๆ ครับ
$sql = "SELECT * FROM register_content WHERE 1=1"; 
$types = "";
$params = [];

if (!empty($fullname)) {
    $sql .= " AND fullname LIKE ? ";
    $types .= "s";
    $params[] = "%$fullname%";
}

// ถ้าในอนาคตต้องการดึงเฉพาะคนของกิจกรรมนี้ ให้แก้บรรทัดนี้เป็น:
// $sql .= " AND content_id = ? "; ...

$stmt_reg = $conn->prepare($sql);
if (!empty($params)) {
    $stmt_reg->bind_param($types, ...$params);
}
$stmt_reg->execute();
$registrants = $stmt_reg->get_result()->fetch_all(MYSQLI_ASSOC);


// 3. ตั้งค่า mPDF
$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'default_font_size' => 14,
    'default_font' => 'sarabun', 
    'tempDir' => __DIR__ . '/tmp', // สำคัญสำหรับ Mac
]);

ob_start();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายงานผู้เข้าร่วมกิจกรรม</title>
    <link rel="stylesheet" href="bootstrap/dist/css/bootstrap.css">
    <link rel="stylesheet" href="style.css">
    <style>
        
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

        
    </style>
    
</head>
<body>

    <div class="text-center">
        <img src="img/logo.jpeg" width="100px" alt="">
    </div>
    
    <h1>Green Digital Report</h1>
    <h3>รายชื่อผู้ลงทะเบียนเข้าร่วมกิจกรรม</h3>
    <br>
    
    

    <div class="info-box">

        <h2>ชื่อกิจกรรม: <?= $content['content_name'] ?></h2>
        <p>รายละเอียด: <?= $content['content_info'] ?></p>
        <p style="font-size: 10pt;">ข้อมูล ณ วันที่: <?= date("d/m/Y H:i") ?></p>
    </div>

    <hr>
    
    

    <table>
        <thead>
            <tr>
                <th width="10%">ลำดับ</th>
                <th width="30%">ชื่อ-นามสกุล</th>
                <th width="35%">ที่อยู่</th>
                <th width="25%">เบอร์โทร</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $i = 1;
            foreach ($registrants as $row): 
            ?>
            <tr>
                <td><?= $i++ ?></td>
                <td class="text-left"><?= $row['fullname'] ?></td>
                <td class="text-left"><?= $row['address'] ?></td>
                <td><?= $row['phone_number'] ?></td>
            </tr>
            <?php endforeach; ?>

            <?php if(count($registrants) == 0): ?>
            <tr><td colspan="4">ไม่พบรายชื่อผู้ลงทะเบียน</td></tr>
            <?php endif; ?>
        </tbody>
        <tr>
            <th colspan="3" style="text-align: center;">รวม</th>
            <th> <?= count($registrants) ?>  คน</th>
        </tr>
        
    </table>
    
    <div style="margin-top: 50px; text-align: right;">
        <p>ลงชื่อ ....................................................... ผู้จัดทำ</p>
        <p>( วิทยาลัยการอาชีพเวียงสระ )</p>
    </div>

</body>
</html>

<?php
$mpdf->WriteHTML(ob_get_clean());
$mpdf->Output('activity_report_' . $view_id . '.pdf', 'I');
?>