<?php
include('db/server.php');
session_start();

if ($_SESSION['user']['role'] !== "admin") {
    $_SESSION['errors'] = "คุณไม่มีสิทเข้าถึงหน้านี้";
    header('location: login.php');
}
if (isset($_GET['username'])) {
    $username = $_GET['username'];
}
if (isset($_GET['status'])) {
    $status = $_GET['status'];
}
if (isset($_GET['type'])) {
    $type = $_GET['type'];
}

$s = "";
$prepare = [];
$bind_param = [];

$sql = 'SELECT u.username , r.type , r.id ,r.quantity , r.unit ,r.status ,r.image , r.details ,r.date ,r.sum_recycle ,r.sell FROM recycle r JOIN users u on r.user_id = u.id  ';

if (!empty($username)) {
    $s .= 's';
    $prepare[] = 'u.username LIKE ?';
    $bind_param[] = '%' . $username . '%';
}
if (!empty($status)) {
    $s .= 's';
    $prepare[] = 'r.status LIKE ?';
    $bind_param[] = '%' . $status . '%';
}
if (!empty($type)) {
    $s .= 's';
    $prepare[] = 'r.type LIKE ?';
    $bind_param[] = '%' . $type . '%';
}

if (count($prepare) > 0) {
    $sql .= ' WHERE ' . implode(' AND ', $prepare) . ' ORDER BY r.id DESC ';
}
$stmt = $conn->prepare($sql);
if (count($bind_param) > 0) {
    $stmt->bind_param($s, ...$bind_param);
}
// $stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);
$price_sum = 0;
$sell_sum = 0;
foreach ($users as $rows) {
    $price_sum += $rows['sum_recycle'];
    $sell_sum += $rows['sell'];
}



$stmt_type = $conn->prepare('SELECT * FROM type_recycle');
$stmt_type->execute();
$result = $stmt_type->get_result();
$type_recy = $result->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <?php include('_linkcss.php') ?>
    <style>
        .print-btn {
            position: fixed;
            margin: 1rem;
            right: 0;
            bottom: 0;
        }

        .result_header {
            display: none;
        }

        @media print {
            .sidebar {
                display: none;
            }

            .sidebar-btn {
                display: none;
            }

            .usernavbar {
                display: none;
            }

            .result_header {
                display: block;
            }

            .container {
                padding: 0;
            }

            .card_search {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="result_header text-center">
        <h1>สรุปรายงาน</h1>
    </div>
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


                <div class="card_search">
                    <form class="row" action="admin_result_recycle.php" method="get">
                        <!-- <div class="col-sm d-flex align-items-end justify-content-center">
                            <div class='btn btn-success'>กำหนดราคา</div>
                        </div> -->
                        <div class="col-sm">
                            <label class="form-label" for="">ค้นหาชื่อผู้ใช้ รีไซเคิล</label>
                            <input class="form-control" type="text" name="username" value="<?php if (!empty($_GET['username'])) {
                                                                                                echo $username;
                                                                                            } ?>" placeholder="ชื่อผู้ใช้">
                        </div>
                        <div class="col-sm ms-3">
                            <label class="form-label" for="">เลือกสถานะ</label>
                            <select class="form-control" name="status" type="text">
                                <option value="">---เลือกสถานะ---</option>
                                <option value="sell" <?php if (isset($_GET['status']) === "sell"): ?>selected<?php endif ?>>ชำระแล้ว</option>
                                <option value="wait" <?php if (isset($_GET['status']) === "wait"): ?>selected<?php endif ?>>ค้างชำระ</option>
                            </select>
                        </div>
                        <div class="col-sm ms-3">
                            <label class="form-label" for="">เลือกชนิดขยะ</label>
                            <select class="form-control" name="type" type="text">
                                <option value="">---เลือกชนิดขยะ---</option>
                                <?php foreach ($type_recy as $rows):  ?>
                                    <option value="<?= $rows['type'] ?>"><?= $rows['type'] ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>

                        <div class="col-sm search_btn">
                            <button class="btn btn-primary ms-3" type="submit" name="search">ค้นหา</button>
                            <a class="btn btn-danger ms-3" href="admin_result_recycle.php">ล้าง</a>
                        </div>
                    </form>
                </div>
                <?php include('_alert.php'); ?>
                <div class="row">
                    <div class="container col-sm card text-center p-3">
                        <h2>จำนวนการรีไซเคิล</h2>
                        <div class="row">
                            <div class="col">
                                <canvas class="myChart" id="myChart"></canvas>
                            </div>
                        </div>
                        <div id="diff"></div>
                    </div>

                </div>
            </div>
            <div class="container ">
                <div class="row">
                    <div class="col-sm card w-100">
                        <table class="table text-center ">
                            <tr>
                                <th>ชื่อผู้ใช้</th>
                                <th>ชนิดของขยะ</th>
                                <th>วัน/เดือน/ปี</th>
                                <th>กก.</th>
                                <th>ราคาชื้อ</th>
                                <th>ราคาขาย</th>
                                <th>สถานะ</th>
                            </tr>
                            <?php foreach ($users as $rows) : ?>
                                <tr>
                                    <td><?= $rows['username'] ?></td>
                                    <td><?= $rows['type'] ?></td>
                                    <td><?= $rows['date'] ?> </td>
                                    <td><?= $rows['quantity'] ?> </td>
                                    <td><?= $rows['sum_recycle'] ?> บาท</td>
                                    <td><?= $rows['sell'] ?> บาท</td>
                                    <td>
                                        <?php if ($rows['status'] !== 'sell') : ?>
                                            <p class="btn btn-warning">รอดำเนินการ</p>
                                        <?php else : ?>
                                            <p class="btn btn-success">สำเร็จ</p>
                                        <?php endif ?>
                                    </td>


                                </tr>
                            <?php endforeach ?>
                        </table>
                        <div class="row text-center">
                            <div class="col-sm-8 p-2 border">
                                รวม
                            </div>
                            <div class="col-sm-2 p-2 border">
                                <?= $price_sum ?> ราคาชื้อ
                            </div>
                            <div class="col-sm-2 p-2 border">
                                <?= $sell_sum ?> ราคาขาย
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    
    <a href="print_recycle_report.php?<?= http_build_query($_GET) ?> " target="_blank" class="print-btn btn btn-danger">
        🖨️ Export PDF
    </a>
    
    <a href="print_recycle.php?<?= http_build_query($_GET)  ?> ?>"></a>
    <script src="chart.js/dist/chart.2541
    umd.js"></script>
    <script src="script.js"></script>
    <script>
        let notify_box = document.getElementById('notify_box')

        function notify() {
            fetch('db/notify.php')
                .then(res => res.json())
                .then(data => {
                    notify_box.innerHTML = '';
                    if (data.num_messages > 0) {
                        notify_box.innerHTML = `<div class="text-danger">มีข้อความใหม่ ${data.num_messages} ข้อความ</div>`;
                    }
                    //  console.log(data.num_messages);
                });

        }
        notify();
        // เรียก notify() ทุกๆ 5 วินาที
        setInterval(notify, 2000);



        fetch("db/admin_data_api.php")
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
                                label: " (จำนวนการรีไซเคิล)",
                                data: data.recycle,

                            },

                        ],
                    },

                });

                let ctx2 = document.getElementById("myChart2").getContext("2d");
                new Chart(ctx2, {
                    type: "pie",
                    data: {
                        labels: data.labels,
                        datasets: [{

                                data: data.current,

                            },

                        ],
                    },

                });
                document.getElementById("diff").innerHTML =
                    "น้ำ: " +
                    data.diff.water +
                    " หน่วย, " +
                    "ไฟฟ้า: " +
                    data.diff.electricity +
                    " หน่วย";
            });
    </script>

</body>

</html>