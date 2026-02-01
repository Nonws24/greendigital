<?php
include('db/server.php');
session_start();

if (!isset($_SESSION['user']['username'])) {
    $_SESSION['errors'] = 'เข้าสู่ระบบก่อน';
    header('location: login.php');
}

// 1. ดึงข้อมูลประวัติการรีไซเคิล
$stmt = $conn->prepare('SELECT * FROM recycle WHERE user_id = ? ORDER BY id DESC');
$stmt->bind_param('i', $_SESSION['user']['id']);
$stmt->execute();
$result = $stmt->get_result();
$recycle = $result->fetch_all(MYSQLI_ASSOC);

$i = 1;

// 2. ดึงประเภทขยะ
$stmt_type = $conn->prepare('SELECT * FROM type_recycle');
$stmt_type->execute();
$result = $stmt_type->get_result();
$type_recy = $result->fetch_all(MYSQLI_ASSOC);

// 3. ดึงคะแนนสะสม
$stmt_user = $conn->prepare('SELECT points FROM users WHERE id = ?');
$stmt_user->bind_param('i', $_SESSION['user']['id']);
$stmt_user->execute();
$res_user = $stmt_user->get_result();
$user_data = $res_user->fetch_assoc();
$current_points = $user_data['points'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Digital Page</title>
    <?php include('_linkcss.php') ?>
    <style>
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
            
            <div class="container mb-4">
                <div class="card point-card p-4 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">คะแนนสะสมของคุณ (Green Points)</h4>
                            <h1 class="display-4 fw-bold mt-2">💎 <?= number_format($current_points) ?> คะแนน</h1>
                        </div>
                        <div>
                            <a href="rewards.php" class="btn btn-redeem btn-lg shadow">🎁 แลกของรางวัล</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container card text-center p-3">
                <h2>สถิติการรีไซเคิล</h2>
                <div class="row">
                    <div class="col">
                        <canvas class="myChart" id="myChart"></canvas>
                    </div>
                </div>
                <div id="diff"></div>
            </div>

            <div class="container d-flex mt-3">
                <a class="btn btn-warning p-2 shadow d-flex align-items-center" onclick="openPopup('#utility')">
                    <h2> ♻️ </h2> เพิ่มข้อมูล การรีไซเคิล
                </a>
            </div>

            <div class="utility_bg" id="utility">
                <form action="db/add_data.php" method="post" enctype="multipart/form-data">
                    <div class="d-flex justify-content-between">
                        <h3>เพิ่มข้อมูล การรีไซเคิล ♻️</h3>
                        <h3><a href="recycle.php">x</a></h3>
                    </div>
                    <input hidden type="text" name="user_id" value="<?= $_SESSION['user']['id'] ?>">
                    <input hidden type="text" name="section" value="การรีไซเคิล">
                    <div class="mt-3">
                        <select class="form-control" id="powerType" name="type" required>
                            <option value="" disabled selected>--เลือกชนิด การรีไซเคิล--</option>
                            <?php foreach($type_recy as $rows):  ?>
                                <option value="<?= $rows['type'] ?>"><?= $rows['type'] ?> [ราคา <?= $rows['price'] ?> บาท/กก.]</option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="form-elec">
                        <div class="mt-3">
                            <input type="file" class="form-control" accept="image/*" name="recycle_img" placeholder="แนบรูปภาพขยะรีไซเคิล" required >
                        </div>
                        <div class="mt-3">
                            <input class="form-control" type="number" name="quantity" step="0.01" placeholder="จำนวน กก." required>
                        </div>
                        <div class="mt-3">
                            <input class="form-control" type="date" name="date" required>
                        </div>
                        <div class="mt-3">
                            <input class="form-control" type="text" name="details" placeholder="รายละเอียดการใช้" required>
                        </div>
                        <div class="mt-3">
                            <div class="alert alert-info">
                                <small>* ทุกๆ 10 บาท จะได้รับ 1 คะแนนสะสม</small>
                            </div>
                            <button class="btn btn-primary w-100" type="submit" name="recycle">บันทึกข้อมูลและรับคะแนน</button>
                        </div>
                    </div>
                </form>
            </div>

            <div id="slipModal" class="slip-popup">
                <div class="slip-content">
                    <span class="close-slip" onclick="closeSlip()">×</span>
                    <h3>หลักฐานจากผู้ดูแลระบบ</h3>
                    <img id="slipImage" src="" alt="Admin Slip">
                    <div class="mt-3">
                        <button class="btn btn-secondary" onclick="closeSlip()">ปิด</button>
                    </div>
                </div>
            </div>

            <div class="container mt-3">
                <div class="">
                    <div class="col-sm card p-3">
                        <table class="table text-center align-middle">
                            <thead>
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>รูปภาพ</th>
                                    <th>ชนิด</th>
                                    <th>วัน/เดือน/ปี</th>
                                    <th>น้ำหนัก</th>
                                    <th class="text-warning">ราคา</th>
                                    <th class="text-info">คะแนน</th> 
                                    <th>สถานะ</th>
                                    <th>จัดการ</th> </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recycle as $rows ) : ?>
                                    <?php 
                                        $points_show = floor($rows['sum_recycle'] / 10); 
                                        // ตรวจสอบสถานะเพื่อแสดงผล
                                        $status_text = "";
                                        $status_class = "";
                                        
                                        if($rows['status'] === 'wait') {
                                            $status_text = "รอส่งขยะ";
                                            $status_class = "badge bg-warning text-dark";
                                        } elseif($rows['status'] === 'sent') {
                                            $status_text = "ส่งแล้ว/รอตรวจ";
                                            $status_class = "badge bg-info text-dark";
                                        } elseif($rows['status'] === 'completed' || $rows['status'] === 'sell') {
                                            $status_text = "สำเร็จ";
                                            $status_class = "badge bg-success";
                                        }
                                    ?>
                                    <tr>
                                        <td><?php echo $i  ?></td>
                                        <td><img src="<?= $rows['image'] ?>" width="80px" style="object-fit:cover; border-radius:5px;" alt=""></td>
                                        <td><?= $rows['type'] ?></td>
                                        <td><?= $rows['date'] ?> </td>
                                        <td><?= $rows['quantity'] ?> กก.</td>
                                        <td><?= number_format($rows['sum_recycle'], 2) ?> บ.</td>
                                        <td class="fw-bold text-info">+<?= $points_show ?> 💎</td> 
                                        
                                        <td><span class="<?= $status_class ?>"><?= $status_text ?></span></td>
                                        
                                        <td>
                                            <?php if($rows['status'] === 'wait') : ?>
                                                <a href="db/user_send_recycle.php?id=<?= $rows['id'] ?>" 
                                                   class="btn btn-primary btn-sm"
                                                   onclick="return confirm('ยืนยันว่าคุณได้ทำการส่งขยะเรียบร้อยแล้ว?');">
                                                   🚚 ยืนยันการส่ง
                                                </a>
                                            <?php elseif(($rows['status'] === 'completed' || $rows['status'] === 'sell') && !empty($rows['admin_slip'])) : ?>
                                                <button class="btn btn-outline-success btn-sm" 
                                                        onclick="viewSlip('<?= $rows['admin_slip'] ?>')">
                                                    📄 ดูสลิป
                                                </button>
                                            <?php elseif($rows['status'] === 'sent') : ?>
                                                <small class="text-muted">รอแอดมินยืนยัน</small>
                                            <?php else : ?>
                                                -
                                            <?php endif ?>
                                        </td>
                                    </tr>
                                    <?php $i++ ?>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <footer class="card text-center p-3 mt-4">
                &copy; วิทยาลัยการอาชีพเวียงสระ
            </footer>
        </div>

    </div>
    <script src="chart/dist/chart.umd.js"></script>
    <script src="script.js"></script>
    <script>
        // ฟังก์ชันสำหรับเปิด Popup รูปสลิป
        function viewSlip(imageUrl) {
            document.getElementById('slipImage').src = imageUrl;
            document.getElementById('slipModal').style.display = 'flex';
        }

        // ฟังก์ชันปิด Popup
        function closeSlip() {
            document.getElementById('slipModal').style.display = 'none';
        }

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
                            labels: data.labels_recycle,
                            datasets: [{
                                    label: " (ค่าไฟฟ้า ต่อวัน)",
                                    data: data.recycle,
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