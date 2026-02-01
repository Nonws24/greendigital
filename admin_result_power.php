<?php
include('db/server.php');
session_start();

if ($_SESSION['user']['role'] !== "admin") {
    $_SESSION['errors'] = "คุณไม่มีสิทเข้าถึงหน้านี้";
    header('location: login.php');
}


if (isset($_GET['username'])){
    $username = $_GET['username'];
}
if (isset($_GET['type'])){
    $type = $_GET['type'];
}


$s = "";
$prepare = [];
$bind_param = [];

$sql = 'SELECT e.id,  u.username ,e.type,e.unit,e.sum_power , e.quantity , e.hours ,e.unit ,e.date , e.details FROM data_elec e JOIN users u ON e.user_id = u.id ';

if (!empty($username)) {
    $s .= 's';
    $prepare[] = 'u.username LIKE ?';
    $bind_param[] = '%' . $username . '%';
}
if (!empty($type)) {
    $s .= 's';
    $prepare[] = 'e.type LIKE ?';
    $bind_param[] = '%' . $type . '%';
}

if (count($prepare) > 0) {
    $sql .= ' WHERE ' . implode(' AND ', $prepare);
}
$stmt = $conn->prepare($sql);
if (count($bind_param) > 0) {
    $stmt->bind_param($s, ...$bind_param);
}
// $stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);

$total_power = 0;
foreach ($users as $rows){
    $total_power += $rows['sum_power'];
}

$i = 1;


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <?php include('_linkcss.php') ?>
    <style>
        .result_header {
            display: none;
        }

        @media print {
            .sidebar{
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
                    <form class="row" action="admin_result_power.php" method="get">
                        <div class="col ms-3">
                            <label class="form-label" for="">ค้นหาชื่อผู้ใช้ พลังงาน</label>
                            <input class="form-control" type="text" name="username" value="<?php if (isset($_GET['username'])){ echo $username;} ?>" placeholder="ชื่อผู้ใช้">
                        </div>
                        <div class="col-sm ms-3">
                            <label class="form-label" for="">เลือกรายการ</label>
                            <select class="form-control" name="type" type="text">
                                <option value="" selected disabled>---เลือกรายการ---</option>
                                <option value="น้ำ">น้ำ</option>
                                <option value="ไฟฟ้า">ไฟฟ้า</option>
                            </select>
                        </div>
                        <div class="col-sm search_btn">
                            <button class="btn btn-primary" type="submit" name="search">ค้นหา</button>
                            <a class="btn btn-danger ms-3" href="admin_result_power.php">ล้าง</a>
                        </div>
                    </form>
                </div>
                <?php include('_alert.php'); ?>
                
                <div class="row">
                    <div class="container col-sm card text-center p-3">
                        <h2>เปรียบเทียบค่าไฟ-น้ำ ต่อวัน</h2>
                        <div class="row">
                            <div class="col">
                                <canvas class="myChart" id="myChart2"></canvas>
                            </div>
                        </div>
                        <div id="diff"></div>
                    </div>
                </div>
            </div>
            <div class="container ">
                <div class="row">
                    
                    <div class="col-sm card w-100">
                        <table class="table text-center align-items-center">
                        <tr>
                            <th>ID</th>
                            <th>ชื่อผู้ใช้</th>
                            <th>รายการ</th>
                            <th>หน่วย/บาท</th>
                            <th>ราคา</th>
                            
                        </tr>
                        <?php foreach ($users as $rows): ?>
                            <tr>
                                <td><?= $i ?></td>
                                <td><?= $rows['username'] ?></td>
                                <td><?= $rows['type'] ?></td>
                                <td><?= $rows['unit'] ?></td>
                                <td><?= $rows['sum_power'] ?></td>
                                
                            </tr>
                            <?php $i++ ?>
                        <?php endforeach ?>
                    </table>
                    <div class="row text-center">
                                    <div class="col-sm-10 p-2 border">
                                        รวม ค่าน้ำ ค่าไฟฟ้า
                                    </div>
                                    <div class="col-sm-2 p-2 border">
                                        <?= $total_power ?> บาท
                                    </div>
                                    
                                    

                                </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="print-btn btn btn-success" onclick="return window.print()">Print</div>
    <script src="chart.js/dist/chart.umd.js"></script>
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