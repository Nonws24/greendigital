<?php
include('db/server.php');
session_start();

if (!isset($_SESSION['user']['username'])) {
    $_SESSION['errors'] = 'เข้าสู่ระบบก่อน';
    header('location: login.php');
}

// --- [ใหม่] ฟังก์ชันแปลงวันที่เป็น วัน/เดือน/ปี (พ.ศ.) ---
function formatDateThai($date) {
    if (!$date || $date == '0000-00-00') return '-';
    $timestamp = strtotime($date);
    $year = date('Y', $timestamp) + 543; // บวก 543 เป็นปีไทย
    $month = date('m', $timestamp);
    $day = date('d', $timestamp);
    return "$day/$month/$year";
}

// --- 1. ดึงข้อมูลและคำนวณยอดรวมไฟฟ้า ---
$elec = "ไฟฟ้า";
$stmt = $conn->prepare('SELECT * FROM data_elec WHERE user_id = ? AND type = ? ORDER BY date ASC, id DESC'); 
$stmt->bind_param('is', $_SESSION['user']['id'], $elec);
$stmt->execute();
$result = $stmt->get_result();
$elec_row = $result->fetch_all(MYSQLI_ASSOC);

$total_elec_price = 0; 
foreach ($elec_row as $row) {
    $total_elec_price += $row['sum_power'];
    $save_elec += $row['save'];
}

// --- 2. ดึงข้อมูลและคำนวณยอดรวมน้ำ ---
$water = "น้ำ";
$stmt_water = $conn->prepare('SELECT * FROM data_elec WHERE user_id = ? AND type = ? ORDER BY date ASC, id DESC');
$stmt_water->bind_param('is', $_SESSION['user']['id'], $water);
$stmt_water->execute();
$result_water = $stmt_water->get_result();
$water_row = $result_water->fetch_all(MYSQLI_ASSOC);

$total_water_price = 0; 
foreach ($water_row as $row) {
    $total_water_price += $row['sum_power'];
    $save_water += $row['save'];
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Digital Page</title>
    <?php include('_linkcss.php') ?>
    <style>
        .summary-row {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .point-badge {
            font-size: 0.75rem;
            vertical-align: middle;
        }
        .savings-text {
            font-size: 0.85rem;
            display: block;
            color: #198754;
            font-weight: bold;
        }
        .footer-savings {
            font-size: 0.9rem;
            color: #198754;
            display: block;
            margin-top: 5px;
        }
        .point-card {
            background: linear-gradient(45deg, #11998e, #38ef7d);
            color: white;
            border-radius: 15px;
        }
        .btn-redeem {
            background-color: #fff;
            color: #11998e;
            font-weight: bold;
            border: none;
        }
        .btn-redeem:hover {
            background-color: #f0f0f0;
        }
        /* Style สำหรับ Popup รูปสลิป */
        .slip-popup {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        .slip-content {
            background: white;
            padding: 20px;
            border-radius: 10px;
            max-width: 90%;
            max-height: 90%;
            text-align: center;
            position: relative;
        }
        .slip-content img {
            max-width: 100%;
            max-height: 70vh;
            border: 1px solid #ddd;
        }
        .close-slip {
            position: absolute;
            top: 10px; right: 15px;
            font-size: 24px;
            cursor: pointer;
            color: #333;
        }
    </style>
</head>

<body>
    <div class="d-flex ">
        <?php include("_sildbar_user.php") ?>
        <div class="main-display w-100">
            <a id="sidebarBtn" class="sidebar-btn  me-3"> 〈 </a>
            <?php include("_header_user.php") ?>

            <div class="container">
                <?php include('_alert.php'); ?>
            </div>

            

            <div class="container mb-3">
                 <div class="alert alert-success d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <strong>🌱 สถิติการประหยัดพลังงาน</strong><br>
                        <small>ยอดรวมที่คุณลดค่าใช้จ่ายไปได้ทั้งหมด</small>
                    </div>
                    <div class="h3 mb-0 text-success fw-bold">
                        💰 ประหยัดรวม: <?= $save_elec + $save_water ?> บาท
                    </div>
                 </div>
            </div>

            <div class="container card text-center p-3">
                <h2>เปรียบเทียบค่าไฟ-น้ำ ต่อวัน</h2>
                <div class="row">
                    <div class="col">
                        <canvas class="myChart" id="myChart"></canvas>
                    </div>
                </div>
                <div id="diff"></div>
            </div>

            <div class="container d-flex mt-3">
                <a class="btn btn-primary p-2 shadow d-flex align-items-center" onclick="openPopup('#utility')">
                    <h2>⚡️</h2> คำนวนค่าไฟฟ้า
                </a>
                <a class="btn btn-primary p-2 shadow d-flex align-items-center ms-3" onclick="openPopup('#utility_water')">
                    <h2>💧</h2> คำนวนค่าน้ำ
                </a>
            </div>

            <div class="utility_bg" id="utility">
                <form action="db/add_data.php" method="post">
                    <div class="d-flex justify-content-between">
                        <h3>เพิ่มข้อมูล ไฟฟ้า ⚡️</h3>
                        <h3><a href="utility.php">x</a></h3>
                    </div>
                    <input hidden type="text" name="user_id" value="<?= $_SESSION['user']['id'] ?>">
                    <input hidden type="text" name="section" value="การใช้พลังงาน">
                    <input hidden type="text" name="type" value="ไฟฟ้า">
                    
                    <div class="form-elec">
                        <div class="mt-3">
                            <input class="form-control" type="number" name="quantity" step="0.01" placeholder="จำนวนหน่วย (Watts/Units)" required>
                        </div>
                        <div class="mt-3">
                            <input class="form-control" type="number" name="hours" placeholder="เวลาการใช้ (ชั่วโมง)" required>
                        </div>
                        <div class="mt-3">
                            <input class="form-control" type="number" name="unit" placeholder="ราคาต่อหน่วย (บาท)" required>
                        </div>
                        <div class="mt-3">
                            <input class="form-control" type="date" name="date" required>
                        </div>
                        <div class="mt-3">
                            <input class="form-control" type="text" name="details" placeholder="รายละเอียดการใช้" required>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-primary w-100 mt-2" type="submit" name="power">บันทึก</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="utility_bg" id="utility_water">
                <form action="db/add_data.php" method="post">
                    <div class="d-flex justify-content-between">
                        <h3>เพิ่มข้อมูล น้ำประปา 💧</h3>
                        <h3><a href="utility.php">x</a></h3>
                    </div>
                    <input hidden type="text" name="user_id" value="<?= $_SESSION['user']['id'] ?>">
                    <input hidden type="text" name="section" value="การใช้พลังงาน">
                    <input hidden type="text" name="type" value="น้ำ">
                    
                    <div class="form-water">
                        <div class="mt-3">
                            <input class="form-control" type="number" name="quantity" step="0.01" placeholder="ปริมาณการใช้ (ลูกบาศก์เมตร)" required>
                        </div>
                        <div class="mt-3">
                            <input class="form-control" type="number" name="unit" step="0.01" placeholder="ราคาต่อหน่วย" required>
                        </div>
                        <div class="mt-3">
                            <input class="form-control" type="date" name="date" required>
                        </div>
                        <div class="mt-3">
                            <input class="form-control" type="text" name="details" placeholder="รายละเอียดการใช้" required>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-primary w-100 mt-2" type="submit" name="water">บันทึก</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="container mt-3">
                <div class="row">
                    <div class="col-sm card p-3 me-2">
                        <h4 class="text-center">ตารางค่าไฟฟ้า ⚡️</h4>
                        <table class="table text-center table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>วัน/เดือน/ปี</th>
                                    <th>หน่วย</th>
                                    <th class="text-warning">ราคา (บาท)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                foreach ($elec_row as $curr): ?>
                                    <tr>
                                        <td><?= formatDateThai($curr['date']) ?> </td>
                                        <td><?= $curr['quantity'] ?> </td>
                                        <td>
                                            <?= $curr['sum_power'] ?>
                                            <?php if($curr['save'] != 0) : ?>
                                                <div class="text-success">
                                                    ▼ ประหยัด <?= $curr['save'] ?> บาท
                                                </div>
                                            <?php else : ?>
                                                <div>
                                                     -
                                                </div>
                                               
                                            <?php endif ;?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="summary-row">
                                    <td colspan="2" class="text-end">รวมทั้งหมด</td>
                                    <td class="text-warning">
                                        <?= number_format($total_elec_price, 2) ?> บาท
                                        <small class="footer-savings">
                                            (▼ ประหยัดไป <?= number_format($save_elec, 2) ?> บาท)
                                        </small>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="col-sm card p-3">
                        <h4 class="text-center">ตารางค่าน้ำ 💧</h4>
                        <table class="table text-center table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>วัน/เดือน/ปี</th>
                                    <th>หน่วย (ลบ.ม.)</th>
                                    <th class="text-primary">ราคา (บาท)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                foreach ($water_row as $curr): ?>
                                    <tr>
                                        <td><?= formatDateThai($curr['date']) ?> </td>
                                        <td><?= $curr['quantity'] ?> </td>
                                        <td>
                                            <?= $curr['sum_power'] ?>
                                            <?php if($curr['save'] != 0) : ?>
                                                <div class="text-success">
                                                    ▼ ประหยัด <?= $curr['save'] ?> บาท
                                                </div>
                                            <?php else : ?>
                                                <div>
                                                     -
                                                </div>
                                               
                                            <?php endif ;?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="summary-row">
                                    <td colspan="2" class="text-end">รวมทั้งหมด</td>
                                    <td class="text-primary">
                                        <?= number_format($total_water_price, 2) ?> บาท
                                        <small class="footer-savings">
                                            ( ▼ ประหยัดไป <?= number_format($save_water, 2) ?> บาท)
                                        </small>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <footer class="card text-center p-3 mt-3">
                &copy; วิทยาลัยการอาชีพเวียงสระ
            </footer>
        </div>

    </div>
    <script src="chart/dist/chart.umd.js"></script>
    <script src="script.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            fetch("db/data_api.php")
                .then((res) => res.json())
                .then(function(data) {
                    if (data.error) {
                        document.getElementById("diff").innerHTML = data.error;
                        return;
                    }

                    let ctx = document.getElementById("myChart").getContext("2d");
                    new Chart(ctx, {
                        type: "pie",
                        data: {
                            labels: data.labels,
                            datasets: [{
                                    label: " (ค่าไฟฟ้า ต่อวัน)",
                                    data: data.current,
                                },
                            ],
                        },

                    });
                    document.getElementById("diff").innerHTML =
                        "น้ำ: " + data.diff.water + " หน่วย, " +
                        "ไฟฟ้า: " + data.diff.electricity + " หน่วย";
                });
        });
    </script>
</body>
</html>